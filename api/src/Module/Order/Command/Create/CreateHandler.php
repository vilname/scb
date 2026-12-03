<?php

declare(strict_types=1);

namespace App\Module\Order\Command\Create;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Module\Order\Event\CreateOrderEvent;
use App\Module\Order\Repository\ProductRepository;
use App\Util\Constant;
use App\Util\Enum\OrderStatus;
use App\Util\Enum\ProductStatus;
use App\Util\Helper\StringHelper;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class CreateHandler
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ProductRepository $productRepository,
        private readonly MessageBusInterface $messageBus,
    ) {}

    /**
     * @param CreateCommand[] $arrCommand
     * @return void
     * @throws Exception|ExceptionInterface
     */
    public function handler(array $arrCommand): void
    {
        $productIds = array_map(fn(CreateCommand $command) => $command->productId, $arrCommand);

        $this->entityManager->beginTransaction();

        try {
            $products = $this->productRepository->findByIdsWithLock($productIds);
            $productsWithKeyId = [];

            foreach ($products as $product) {
                $productsWithKeyId[$product->getId()] = $product;
            }

            $products = null;

            $dealerId = $arrCommand[0]->dealerId;
            $order = new Order();
            $order->createMap($dealerId, OrderStatus::PENDING);

            $total = '0.0'; // итоговая цена заказа
            foreach ($arrCommand as $command) {
                $product = $productsWithKeyId[$command->productId];

                // Разрешаем покупать продукты только те которые имеют статус ACTIVE
                if ($product->getStatus() !== ProductStatus::ACTIVE) {
                    throw new Exception(Constant::PRODUCT_IS_NOT_AVAILABLE_FOR_BUY);
                }

                $itemTotal = bcmul((string) $product->getPrice(), $command->quantity, 1);
                $total = bcadd($total, $itemTotal, 1);

                if (bccomp($product->getStock(), $command->quantity, 1) < 0) {
                    $message = sprintf(Constant::EXCEEDS_AVAILABLE_QUANTITY_EXCEPTION, StringHelper::rTrimZeros($product->getStock()), $product->getUnit());

                    throw new Exception($message);
                }

                $product->downCountStock($command->quantity);

                $orderItem = new OrderItem();
                $orderItem->createMap($command, $product);
                $order->addOrderItem($orderItem);
            }

            $order->setTotal($total);

            $this->entityManager->persist($order);
            $this->entityManager->flush();

            $this->messageBus->dispatch(new CreateOrderEvent($order->getId(), "Создан заказ"));

            $this->entityManager->commit();
        } catch (Exception $exception) {
            $this->entityManager->rollback();

            throw $exception;
        }
    }
}

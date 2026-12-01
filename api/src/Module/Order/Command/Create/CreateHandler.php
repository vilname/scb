<?php

declare(strict_types=1);

namespace App\Module\Order\Command\Create;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Module\Order\Repository\ProductRepository;
use App\Util\Constant;
use App\Util\Enum\OrderStatus;
use Doctrine\ORM\EntityManagerInterface;
use Exception;

class CreateHandler
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ProductRepository $productRepository,
    ) {}

    /**
     * @param CreateCommand[] $arrCommand
     * @return void
     * @throws Exception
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

            $total = 0;
            foreach ($arrCommand as $command) {
                $product = $productsWithKeyId[$command->productId];
                $product->downCountStock($command->quantity);

                $total += $product->getPrice() * $command->quantity;

                if ($product->getStock() < 0) {
                    throw new Exception(Constant::PRODUCT_LESS_THAN_ZERO_EXCEPTION);
                }

                if ($product->getStock() < $command->quantity) {
                    $message = sprintf(Constant::EXCEEDS_AVAILABLE_QUANTITY_EXCEPTION, $product->getStock(), $product->getUnit());

                    throw new Exception($message);
                }

                $orderItem = new OrderItem();
                $orderItem->createMap($command, $product);
                $order->addOrderItem($orderItem);

            }

            $order->setTotal($total);

            $this->entityManager->persist($order);
            $this->entityManager->flush();
            $this->entityManager->commit();
        } catch (Exception $exception) {
            $this->entityManager->rollback();

            throw $exception;
        }
    }
}

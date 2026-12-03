<?php

declare(strict_types=1);

namespace App\Module\Order\Command\ChangeStatus;

use App\Entity\Order;
use App\Entity\Product;
use App\Module\Order\Repository\OrderRepository;
use App\Util\Constant;
use Doctrine\ORM\EntityManagerInterface;
use Exception;

class ChangeStatusHandler
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly OrderRepository $orderRepository,
    ) {}

    public function handler(int $id, ChangeStatusCommand $command): void
    {
        $this->entityManager->wrapInTransaction(function () use ($id, $command) {
            /** @var Order $order */
            $order = $this->orderRepository->findWithItemsAndProductsForUpdate($id);
            if ($order === null) {
                throw new Exception(sprintf(Constant::ORDER_NOT_FOUND_EXCEPTION, $id));
            }

            if ($command->status === $order->getStatus()) {
                return;
            }

            $addOrDownStock = $order->getStatus()->addOrDownStock($command->status);

            foreach ($order->getOrderItems() as $orderItem) {
                /** @var Product $product */
                $product = $orderItem->getProduct();
                $quantity = $orderItem->getQuantity();

                if ($addOrDownStock === 1) {
                    $product->addCountStock($quantity);
                } else {
                    $product->downCountStock($quantity);
                }
            }


            $order->setStatus($command->status);
        });
    }
}

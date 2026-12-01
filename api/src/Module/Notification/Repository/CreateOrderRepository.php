<?php

declare(strict_types=1);

namespace App\Module\Notification\Repository;

use App\Module\Order\Event\CreateOrderEvent;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;

class CreateOrderRepository
{
    public function __construct(
        private readonly Connection $connection,
    ) {}

    /**
     * @param CreateOrderEvent $event
     * @return int
     * @throws Exception
     */
    public function insertCreateOrderEvent(CreateOrderEvent $event): int
    {
        return $this->connection->executeStatement(
            'INSERT INTO create_order_events (order_id, message, created_at)
             VALUES (:orderId, :message, :createdAt)
             ON DUPLICATE KEY UPDATE order_id = order_id',
            [
                'orderId' => $event->number,
                'message' => $event->message,
                'createdAt' => new \DateTimeImmutable()->format("Y-m-d H:i:s"),
            ]
        );
    }
}

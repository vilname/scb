<?php

declare(strict_types=1);

namespace App\Module\Order\Query\Element;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Util\Enum\OrderStatus;
use App\Util\Helper\StringHelper;

class ElementResult
{
    public int $id;
    public int $dealerId;
    public OrderStatus $status;
    public string $total;

    /**
     * @var OrderItemResult[]
     */
    public array $orderItems;

    public function __construct(Order $order)
    {
        $this->id = $order->getId();
        $this->dealerId = $order->getDealerId();
        $this->status = $order->getStatus();
        $this->total = StringHelper::rTrimZeros($order->getTotal());
        $this->orderItems = array_map(fn(OrderItem $orderItem) => new OrderItemResult($orderItem), $order->getOrderItems()->toArray());
    }
}

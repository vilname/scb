<?php

declare(strict_types=1);

namespace App\Module\Order\Query\Element;

use App\Entity\OrderItem;

class OrderItemResult
{
    public int $id;
    public string $quantity;
    public int $price;
    public ProductResult $product;

    public function __construct(OrderItem $orderItem)
    {
        $this->id = $orderItem->getId();
        $this->quantity = $orderItem->getQuantity();
        $this->price = $orderItem->getPrice();
        $this->product = new ProductResult($orderItem->getProduct());
    }
}

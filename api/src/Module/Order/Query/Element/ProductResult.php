<?php

declare(strict_types=1);

namespace App\Module\Order\Query\Element;

use App\Entity\Product;

class ProductResult
{
    public int $id;
    public string $name;

    public function __construct(Product $product)
    {
        $this->id = $product->getId();
        $this->name = $product->getName();
    }
}

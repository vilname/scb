<?php

declare(strict_types=1);

namespace App\Module\Product\Query\List;

use App\Entity\Product;

class ListResult
{
    public int $id;
    public string $sku;
    public string $name;
    public int $price;
    public int $stock;
    public string $unit;
    public string $status;
    public CategoryResult $category;

    public function __construct(Product $product)
    {
        $this->id = $product->getId();
        $this->sku = $product->getSku();
        $this->name = $product->getName();
        $this->price = $product->getPrice();
        $this->stock = $product->getStock();
        $this->unit = $product->getUnit();
        $this->status = $product->getStatus()->value;
        $this->category = new CategoryResult($product->getCategory());
    }
}

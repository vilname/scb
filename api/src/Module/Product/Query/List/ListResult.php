<?php

declare(strict_types=1);

namespace App\Module\Product\Query\List;

use App\Entity\Product;

readonly class ListResult
{
    private int $id;
    private string $sku;
    private string $name;
    private int $price;
    private int $stock;
    private string $unit;
    private string $status;
    private CategoryResult $category;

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

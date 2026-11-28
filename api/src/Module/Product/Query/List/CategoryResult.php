<?php

declare(strict_types=1);

namespace App\Module\Product\Query\List;

use App\Entity\Category;

readonly class CategoryResult
{
    private int $id;
    private string $name;

    public function __construct(Category $category)
    {
        $this->id = $category->getId();
        $this->name = $category->getName();
    }
}

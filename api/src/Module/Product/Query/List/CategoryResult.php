<?php

declare(strict_types=1);

namespace App\Module\Product\Query\List;

use App\Entity\Category;

class CategoryResult
{
    public int $id;
    public string $name;

    public function __construct(Category $category)
    {
        $this->id = $category->getId();
        $this->name = $category->getName();
    }
}

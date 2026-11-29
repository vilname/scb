<?php

declare(strict_types=1);

namespace App\Module\Category\Query\List;

use App\Entity\Category;

class ListResult
{
    public int $id;
    public string $name;
    public int $count;

    public function __construct(Category $category)
    {
        $this->id = $category->getId();
        $this->name = $category->getName();
        $this->count = $category->getCount();
    }
}

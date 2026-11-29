<?php

declare(strict_types=1);

namespace App\Module\Category\Query\List;

use App\Entity\Category;
use App\Module\Category\Repository\CategoryRepository;

class ListHandler
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository,
    ) {}

    /**
     * @return ListResult[]
     */
    public function handler(): array
    {
        $categories = $this->categoryRepository->findAll();

        return array_map(fn(Category $category) => new ListResult($category), $categories);
    }
}

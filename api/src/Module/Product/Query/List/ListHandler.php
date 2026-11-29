<?php

declare(strict_types=1);

namespace App\Module\Product\Query\List;

use App\Entity\Product;
use App\Module\Product\Repository\ProductRepository;
use App\Util\Dto\PaginationDto;
use App\Util\Result\PaginationResult;
use App\Util\Result\ResultWithPagination;

class ListHandler
{
    public function __construct(
        private readonly ProductRepository    $productRepository,
        private readonly ResultWithPagination $paginationResult,
    ) {}

    public function handler(ListQuery $query, PaginationDto $pagination): ResultWithPagination
    {
        $products = $this->productRepository->findByFilterAndPagination($query, $pagination);
        $total = $this->productRepository->getCount($query);

        $result = array_map(function (Product $product) {

            return new ListResult($product);
        }, $products);

        return $this->paginationResult->setResult($result, new PaginationResult($total, $pagination));
    }
}

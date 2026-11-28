<?php

declare(strict_types=1);

namespace App\Module\Product\Query\List;

use App\Entity\Product;
use App\Module\Product\Repository\ProductRepository;
use App\Unit\Result\PaginationResult;
use App\Unit\Result\ResultWithPagination;
use App\Util\Dto\PaginationDto;

readonly class ListHandler
{
    public function __construct(
        private ProductRepository    $productRepository,
        private ResultWithPagination $paginationResult,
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

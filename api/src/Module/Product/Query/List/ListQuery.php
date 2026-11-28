<?php

declare(strict_types=1);

namespace App\Module\Product\Query\List;

use App\Util\Enum\ProductStatus;

readonly class ListQuery
{
    private ?string $sort;
    private ?string $order;
    private ?int $categoryId;
    private ?ProductStatus $status;
    private ?string $searchNameOrSku;
    private ?int $minPrice;
    private ?int $maxPrice;

    public function __construct(array $data = [])
    {
        $this->sort = $data['sort'] ?? 'name';
        $this->order = $data['order'] ?? 'asc';
        $this->categoryId = $data['categoryId'] ?? null;
        $this->status = !empty($data['status']) ? ProductStatus::from($data['status']) : null;
        $this->searchNameOrSku = $data['searchNameOrSku'] ?? null;
        $this->minPrice = $data['minPrice'] ?? null;
        $this->maxPrice = $data['maxPrice'] ?? null;
    }

    public function getSort(): ?string
    {
        return $this->sort;
    }

    public function getOrder(): ?string
    {
        return $this->order;
    }

    public function getCategoryId(): ?int
    {
        return $this->categoryId;
    }

    public function getStatus(): ?ProductStatus
    {
        return $this->status;
    }

    public function getSearchNameOrSku(): ?string
    {
        return $this->searchNameOrSku;
    }

    public function getMinPrice(): ?int
    {
        return $this->minPrice;
    }

    public function getMaxPrice(): ?int
    {
        return $this->maxPrice;
    }
}

<?php

declare(strict_types=1);

namespace App\Module\Product\Query\List;

use App\Util\Enum\ProductStatus;

readonly class ListQuery
{
    private ?string $sort;
    private array $categoryIds;

    /**
     * @var ProductStatus[]
     */
    private array $statuses;
    private ?string $searchNameOrSku;
    private ?int $minPrice;
    private ?int $maxPrice;

    public function __construct(array $data = [])
    {
        $this->sort = $data['sort'] ?? 'name:asc';
        $this->categoryIds = !empty($data['categoryIds']) ? explode(",", $data['categoryIds']) : [];
        $this->statuses = !empty($data['statuses']) ? array_map(fn(string $status) => ProductStatus::from($status), explode(",", $data['statuses'])) : [];
        $this->searchNameOrSku = $data['searchNameOrSku'] ?? null;
        $this->minPrice = !empty($data['minPrice']) ? intval($data['minPrice']) : null;
        $this->maxPrice = !empty($data['maxPrice']) ? intval($data['maxPrice']) : null;
    }

    public function getSort(): ?string
    {
        return $this->sort;
    }

    public function getCategoryIds(): array
    {
        return $this->categoryIds;
    }

    public function getStatuses(): array
    {
        return $this->statuses;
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

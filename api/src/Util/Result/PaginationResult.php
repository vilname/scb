<?php

namespace App\Unit\Result;

use App\Util\Dto\PaginationDto;

readonly class PaginationResult
{
    private int $page;

    private int $limit;

    private int $total;

    public function __construct(int $total, PaginationDto $paginationDto)
    {
        $this->page = $paginationDto->page;
        $this->limit = $paginationDto->limit;
        $this->total = $total;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function getLimit(): int
    {
        return $this->limit;
    }

    public function getTotal(): int
    {
        return $this->total;
    }
}

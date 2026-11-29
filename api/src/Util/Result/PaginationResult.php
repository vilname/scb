<?php

namespace App\Util\Result;

use App\Util\Dto\PaginationDto;

class PaginationResult
{
    public int $page;

    public int $limit;

    public int $total;

    public function __construct(int $total, PaginationDto $paginationDto)
    {
        $this->page = $paginationDto->page;
        $this->limit = $paginationDto->limit;
        $this->total = $total;
    }
}

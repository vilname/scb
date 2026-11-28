<?php

declare(strict_types=1);

namespace App\Util\Dto;

use App\Util\Constant;

class PaginationDto
{
    public int $offset;
    public int $limit;
    public int $page;

    public function __construct(int $page = 0, int $limit = 0)
    {
        $page = empty($page) ? 1 : $page;
        $limit = empty($limit) ? Constant::LIMIT_DEFAULT : $limit;

        $this->offset = ($page - 1) * $limit;
        $this->limit = $limit;
        $this->page = $page;
    }
}

<?php

namespace App\Util\Result;

class ResultWithPagination
{
    public array $data;
    public PaginationResult $pagination;

    public function setResult(array $result, PaginationResult $pagination): self
    {
        $this->data = $result;
        $this->pagination = $pagination;

        return $this;
    }
}

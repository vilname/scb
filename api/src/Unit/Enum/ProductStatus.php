<?php

declare(strict_types=1);

namespace App\Unit\Enum;

enum ProductStatus: string
{
    case ACTIVE   = 'active';
    case ARCHIVED = 'archived';
    case OUT_OF_STOCK = 'out_of_stock';
}

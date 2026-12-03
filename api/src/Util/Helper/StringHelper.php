<?php

declare(strict_types=1);

namespace App\Util\Helper;

class StringHelper
{
    public static function rTrimZeros(string $stock): string
    {
        return rtrim(rtrim($stock, '0'), '.');
    }
}

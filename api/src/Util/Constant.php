<?php

declare(strict_types=1);

namespace App\Util;

class Constant
{
    const int LIMIT_DEFAULT = 10;
    const int DEALER_ID = 1;

    const string POSITIVE_ERROR_MESSAGE = 'Количество должно быть больше нуля';
    const string PRODUCT_LESS_THAN_ZERO_EXCEPTION = 'Продуктов не может быть на складе меньше нуля';
    const string EXCEEDS_AVAILABLE_QUANTITY_EXCEPTION = 'Доступно только  %s %s';
    const string ORDER_NOT_FOUND_EXCEPTION = 'Заказ с id = %s не найден';

}

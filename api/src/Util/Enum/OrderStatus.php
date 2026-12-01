<?php

namespace App\Util\Enum;

enum OrderStatus: string
{
    case DRAFT     = 'draft'; // черновик
    case PENDING   = 'pending'; // в обработке
    case CONFIRMED = 'confirmed'; // подтвержден
    case SHIPPED   = 'shipped'; // отгружен
    case CANCELLED = 'cancelled'; // отменен

    // если меняем статус заказа на эти то нужно вернуть на склад указанное в заказе количество товара
    public function unaccountedStatuses(): bool
    {
        return match ($this) {
            self::DRAFT, self::CANCELLED => true,
            default => false,
        };
    }

    /**
     * @param OrderStatus $outStatus
     * @return int
     *
     * 1 - увеличиваем количество товаров на складе
     * 0 - ничего не делаем
     * -1 - уменьшаем количество товаров на складе
     */
    public function addOrDownStock(OrderStatus $outStatus): int
    {
        $thisOrderStatus = $this->unaccountedStatuses();
        $outOrderStatus = $outStatus->unaccountedStatuses();

        return $outOrderStatus <=> $thisOrderStatus;
    }
}

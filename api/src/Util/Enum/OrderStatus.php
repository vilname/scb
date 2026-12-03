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
            self::CANCELLED => true,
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

    /**
     * Проверяет, можно ли перевести заказ из текущего статуса в новый
     */
    public function canTransitionTo(OrderStatus $newStatus): bool
    {
        return match ($this) {
            // Из черновика можно отправить в обработку или отменить
            self::DRAFT => in_array($newStatus, [self::PENDING, self::CANCELLED]),

            // Из обработки можно подтвердить или отменить
            self::PENDING => in_array($newStatus, [self::CONFIRMED, self::CANCELLED]),

            // Из подтвержденного можно отгрузить или отменить (если еще не поздно)
            self::CONFIRMED => in_array($newStatus, [self::SHIPPED, self::CANCELLED]),

            // Отгруженный заказ менять нельзя (финальный статус)
            self::SHIPPED => false,

            // Отмененный заказ восстанавливать нельзя (или можно, если нужно)
            self::CANCELLED => false,
        };
    }

}

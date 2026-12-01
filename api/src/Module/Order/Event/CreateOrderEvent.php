<?php

declare(strict_types=1);

namespace App\Module\Order\Event;

class CreateOrderEvent
{
    public int $number;
    public string $message;

    public function __construct(int $number, string $message)
    {
        $this->number = $number;
        $this->message = $message;
    }
}

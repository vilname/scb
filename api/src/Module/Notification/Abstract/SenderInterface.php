<?php

namespace App\Module\Notification\Abstract;

interface SenderInterface
{
    public function send(string $message): void;
}

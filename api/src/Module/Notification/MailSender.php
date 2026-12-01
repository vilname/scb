<?php

declare(strict_types=1);

namespace App\Module\Notification;

use App\Module\Notification\Abstract\SenderInterface;

class MailSender implements SenderInterface
{

    public function send(string $message): void
    {
        // TODO: Implement send() method.
    }
}

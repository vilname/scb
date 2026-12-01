<?php

declare(strict_types=1);

namespace App\Module\Notification\Listener;

use App\Module\Notification\MailSender;
use App\Module\Notification\Repository\CreateOrderRepository;
use App\Module\Order\Event\CreateOrderEvent;
use Doctrine\DBAL\Exception;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class CreateOrderListener
{
    public function __construct(
        private readonly MailSender $mailSender,
        private readonly CreateOrderRepository $createOrderRepository,
    ) {}


    /**
     * @throws Exception
     */
    public function __invoke(CreateOrderEvent $event): void
    {
        $isNew = $this->createOrderRepository->insertCreateOrderEvent($event);

        // такое сообщение ранее уже отправляли
        if(!$isNew) {
            return;
        }

        $this->mailSender->send($event->message);
    }
}

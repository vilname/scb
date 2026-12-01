<?php

declare(strict_types=1);

namespace App\Module\Order\Command\ChangeStatus;

use App\Util\Abstract\Interface\CommandQueryInterface;
use App\Util\Enum\OrderStatus;
use Symfony\Component\Validator\Constraints as Assert;

class ChangeStatusCommand implements CommandQueryInterface
{
    #[Assert\NotBlank]
    public OrderStatus $status;

    public function __construct(array $data)
    {
        $this->status = !empty($data['status']) ? OrderStatus::from($data['status']) : null;
    }
}

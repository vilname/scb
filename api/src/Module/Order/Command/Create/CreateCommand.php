<?php

declare(strict_types=1);

namespace App\Module\Order\Command\Create;

use App\Util\Abstract\Interface\CommandQueryInterface;
use Symfony\Component\Validator\Constraints as Assert;

use App\Util\Constant;

class CreateCommand implements CommandQueryInterface
{
    #[Assert\NotBlank]
    public int $dealerId;

    #[Assert\NotBlank]
    public ?int $productId;

    #[Assert\NotBlank]
    #[Assert\Positive(message: Constant::POSITIVE_ERROR_MESSAGE)]
    public ?int $quantity;

    public function __construct(array $data)
    {
        $this->dealerId = Constant::DEALER_ID;
        $this->productId = !empty($data['productId']) ? intval($data['productId']) : null;
        $this->quantity = !empty($data['quantity']) ? intval($data['quantity']) : null;
    }
}

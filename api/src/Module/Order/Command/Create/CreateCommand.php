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
    #[Assert\Regex(
        pattern: '/^\d+([.,]\d{1,3})?$/',
        message: 'Количество должно быть числом с не более чем 3 знаками после запятой'
    )]
    #[Assert\Positive(message: Constant::POSITIVE_ERROR_MESSAGE)]
    public ?string $quantity;

    public function __construct(array $data)
    {
        $this->dealerId = Constant::DEALER_ID;
        $this->productId = !empty($data['productId']) ? intval($data['productId']) : null;
        $this->quantity  = isset($data['quantity']) && $data['quantity'] !== ''
            ? str_replace(',', '.', (string) $data['quantity'])
            : null;
    }
}

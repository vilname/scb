<?php

declare(strict_types=1);

namespace App\Module\Order\Query\Element;

use App\Module\Order\Repository\OrderRepository;
use App\Util\Constant;
use Exception;

class ElementHandler
{
    public function __construct(
        private readonly OrderRepository $orderRepository,
    ) {}

    /**
     * @param int $id
     * @return ElementResult
     * @throws Exception
     */
    public function handler(int $id): ElementResult
    {
        $order = $this->orderRepository->findWithItemsAndProducts($id);
        if ($order === null) {
            throw new Exception(sprintf(Constant::ORDER_NOT_FOUND_EXCEPTION, $id));
        }

        return new ElementResult($order);
    }
}

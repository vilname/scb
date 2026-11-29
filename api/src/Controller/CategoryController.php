<?php

declare(strict_types=1);

namespace App\Controller;

use App\Module\Category\Query\List\ListHandler;
use App\Util\Abstract\CustomAbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/categories')]
class CategoryController extends CustomAbstractController
{
    public function __construct(
        private readonly ListHandler $listHandler,
    ) {}

    #[Route('', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $result = $this->listHandler->handler();

        return $this->json($result);
    }
}

<?php

declare(strict_types=1);

namespace App\Controller;

use App\Module\Product\Query\List\ListHandler;
use App\Module\Product\Query\List\ListQuery;
use App\Unit\Abstract\CustomAbstractController;
use App\Util\Dto\PaginationDto;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/products', name: 'api_products_')]
class ProductController extends CustomAbstractController
{
    public function __construct(
        private readonly ListHandler $listHandler,
    ) {}

    #[Route('/list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $data = $request->query->all();

        $page = $request->query->getInt('page');
        $limit = $request->query->getInt('limit');

        $query = new ListQuery($data);
        $result = $this->listHandler->handler($query, new PaginationDto($page, $limit));

        return $this->json($result);
    }
}

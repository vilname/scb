<?php

declare(strict_types=1);

namespace App\Controller;

use App\Module\Order\Command\Create\CreateCommand;
use App\Module\Order\Command\Create\CreateHandler;
use App\Util\Abstract\CustomAbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Exception;

#[Route('/orders')]
class OrderController extends CustomAbstractController
{
    public function __construct(
        private readonly CreateHandler $createHandler,
    ) {}

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $arrData = json_decode($request->getContent(), true);
        $commands = [];

        foreach ($arrData as $data) {
            $command = new CreateCommand($data);

            $messages = $this->validate($command);
            if (count($messages) !== 0) {
                return $this->json($messages, Response::HTTP_BAD_REQUEST);
            }

            $commands[] = $command;
        }

        try {
            $this->createHandler->handler($commands);

        } catch (Exception $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        return $this->json([]);
    }
}

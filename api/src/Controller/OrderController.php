<?php

declare(strict_types=1);

namespace App\Controller;

use App\Module\Order\Command\ChangeStatus\ChangeStatusCommand;
use App\Module\Order\Command\ChangeStatus\ChangeStatusHandler;
use App\Module\Order\Command\Create\CreateCommand;
use App\Module\Order\Command\Create\CreateHandler;
use App\Module\Order\Query\Element\ElementHandler;
use App\Util\Abstract\CustomAbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Exception;

#[Route('/orders')]
class OrderController extends CustomAbstractController
{
    public function __construct(
        private readonly ElementHandler $elementHandler,
        private readonly CreateHandler $createHandler,
        private readonly ChangeStatusHandler $changeStatusHandler,
    ) {}

    #[Route('/{id}', methods: ['GET'])]
    public function element(int $id): JsonResponse
    {
        try {
            $result = $this->elementHandler->handler($id);
        } catch (\Exception $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        return $this->json($result);
    }

    /**
     * @throws ExceptionInterface
     */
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

    #[Route('/{id}/status', methods: ['PATCH'])]
    public function changeStatus(Request $request, int $id): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $command = new ChangeStatusCommand($data);

        $messages = $this->validate($command);
        if (count($messages) !== 0) {
            return $this->json($messages, Response::HTTP_BAD_REQUEST);
        }

        try {
            $this->changeStatusHandler->handler($id, $command);
        } catch (\Exception $exception) {
            return $this->json(['error' => $exception->getMessage()], Response::HTTP_BAD_REQUEST);
        }

        return $this->json([]);
    }
}

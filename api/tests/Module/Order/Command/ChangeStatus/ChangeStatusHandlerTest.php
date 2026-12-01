<?php

declare(strict_types=1);

namespace App\Tests\Module\Order\Command\ChangeStatus;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Product;
use App\Module\Order\Command\ChangeStatus\ChangeStatusCommand;
use App\Module\Order\Command\ChangeStatus\ChangeStatusHandler;
use App\Module\Order\Repository\OrderRepository;
use App\Util\Constant;
use App\Util\Enum\OrderStatus;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;

#[AllowMockObjectsWithoutExpectations]
class ChangeStatusHandlerTest extends TestCase
{
    private EntityManagerInterface $entityManager;
    private OrderRepository $orderRepository;
    private ChangeStatusHandler $handler;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->orderRepository = $this->createMock(OrderRepository::class);

        $this->handler = new ChangeStatusHandler(
            $this->entityManager,
            $this->orderRepository
        );
    }

    /**
     * Если id заказа нет то должны получить ошибку
     *
     * @return void
     */
    public function testThrowsExceptionWhenOrderNotFound(): void
    {
        $this->orderRepository
            ->method('findWithItemsAndProductsForUpdate')
            ->willReturn(null);

        $this->entityManager
            ->method('wrapInTransaction')
            ->willReturnCallback(fn($callback) => $callback());

        $this->expectException(Exception::class);
        $this->expectExceptionMessageIsOrContains(sprintf(Constant::ORDER_NOT_FOUND_EXCEPTION, 999));

        $command = new ChangeStatusCommand(['status' => OrderStatus::CONFIRMED->value]);
        $this->handler->handler(999, $command);
    }

    /**
     * Статусы из базы у заказа и входящий статус одинаковые, метод до конца отработать не должен
     *
     * @return void
     */
    public function testDoesNothingIfStatusIsSame(): void
    {
        $order = $this->createMock(Order::class);
        $order->method('getStatus')->willReturn(OrderStatus::CONFIRMED);

        $this->orderRepository
            ->method('findWithItemsAndProductsForUpdate')
            ->willReturn($order);

        // Ожидаем, что setStatus не будет вызван
        $order->expects($this->never())->method('setStatus');

        // Ожидаем, что транзакция закоммитится
        $this->entityManager
            ->expects($this->once())
            ->method('wrapInTransaction')
            ->willReturnCallback(fn($callback) => $callback());

        $command = new ChangeStatusCommand(['status' => OrderStatus::CONFIRMED->value]);
        $this->handler->handler(1, $command);
    }

    /**
     * Отменяем заказ, при отмене заказа остатки долджны вернуться на склад
     *
     * @return void
     */
    public function testIncreasesStockWhenStatusChangesToCancelled(): void
    {
        // 1. Создаём мок продукта
        $product = $this->createMock(Product::class);
        $product->expects($this->once())
            ->method('addCountStock')
            ->with(5); // Ожидаем +5

        // 2. Создаём мок позиции заказа
        $orderItem = $this->createMock(OrderItem::class);
        $orderItem->method('getProduct')->willReturn($product);
        $orderItem->method('getQuantity')->willReturn(5);

        // 3. Создаём заказ с одной позицией
        $order = $this->createMock(Order::class);
        $order->method('getStatus')->willReturn(OrderStatus::CONFIRMED);
        $order->method('getOrderItems')->willReturn(new ArrayCollection([$orderItem]));

        // Ожидаем, что статус изменится
        $order->expects($this->once())
            ->method('setStatus')
            ->with(OrderStatus::CANCELLED);

        // 4. Мокаем репозиторий
        $this->orderRepository
            ->method('findWithItemsAndProductsForUpdate')
            ->willReturn($order);

        $this->entityManager
            ->method('wrapInTransaction')
            ->willReturnCallback(fn($callback) => $callback());

        // 5. Запускаем
        $command = new ChangeStatusCommand(['status' => OrderStatus::CANCELLED->value]);
        $this->handler->handler(1, $command);
    }

    /**
     * Подтверждаем заказ и убеждаемся что товар списывается со склада
     *
     * @return void
     */
    public function testDecreasesStockWhenStatusChangesToConfirmed(): void
    {
        $product = $this->createMock(Product::class);
        $product->expects($this->once())
            ->method('downCountStock')
            ->with(3);

        $orderItem = $this->createMock(OrderItem::class);
        $orderItem->method('getProduct')->willReturn($product);
        $orderItem->method('getQuantity')->willReturn(3);

        $order = $this->createMock(Order::class);
        $order->method('getStatus')->willReturn(OrderStatus::DRAFT);
        $order->method('getOrderItems')->willReturn(new ArrayCollection([$orderItem]));
        $order->expects($this->once())
            ->method('setStatus')
            ->with(OrderStatus::CONFIRMED);

        $this->orderRepository
            ->method('findWithItemsAndProductsForUpdate')
            ->willReturn($order);

        $this->entityManager
            ->method('wrapInTransaction')
            ->willReturnCallback(fn($callback) => $callback());

        $command = new ChangeStatusCommand(['status' => OrderStatus::CONFIRMED->value]);
        $this->handler->handler(1, $command);
    }
}

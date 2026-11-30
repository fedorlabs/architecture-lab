<?php

declare(strict_types=1);

namespace ArchitectureLab\Tests\Patterns;

use ArchitectureLab\Patterns\Cqrs\Production\CancelOrderCommand;
use ArchitectureLab\Patterns\Cqrs\Production\CqrsFactory;
use ArchitectureLab\Patterns\Cqrs\Production\GetOrderListQuery;
use ArchitectureLab\Patterns\Cqrs\Production\Order;
use ArchitectureLab\Patterns\Cqrs\Production\OrderListItem;
use ArchitectureLab\Patterns\Cqrs\Production\PlaceOrderCommand;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CqrsFactory::class)]
#[CoversClass(Order::class)]
#[CoversClass(OrderListItem::class)]
#[CoversClass(PlaceOrderCommand::class)]
#[CoversClass(CancelOrderCommand::class)]
#[CoversClass(GetOrderListQuery::class)]
final class CqrsTest extends TestCase
{
    public function testProjectionReflectsPlacedAndCancelledOrders(): void
    {
        $cqrs = CqrsFactory::create();
        $cqrs->commandBus->dispatch(new PlaceOrderCommand('ord_2001', 'cust_1', 5_000));
        $cqrs->commandBus->dispatch(new PlaceOrderCommand('ord_2002', 'cust_2', 7_000));
        $cqrs->commandBus->dispatch(new CancelOrderCommand('ord_2002'));

        /** @var list<OrderListItem> $board_items */
        $board_items = $cqrs->queryBus->ask(new GetOrderListQuery());
        $board_statuses = array_map(static fn (OrderListItem $item): string => $item->status, $board_items);

        /** @var list<OrderListItem> $active_items */
        $active_items = $cqrs->queryBus->ask(new GetOrderListQuery(Order::STATUS_PLACED));

        $this->assertSame(['placed', 'cancelled'], $board_statuses);
        $this->assertCount(1, $active_items);
        $this->assertSame('ord_2001', $active_items[0]->orderId);
    }

    public function testOrderCannotBeCancelledTwice(): void
    {
        $order = Order::place('ord_1', 'cust_1', 1_000);
        $order->cancel();

        $this->expectException(\DomainException::class);

        $order->cancel();
    }

    public function testOrderRequiresPositiveTotal(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Order::place('ord_1', 'cust_1', 0);
    }
}

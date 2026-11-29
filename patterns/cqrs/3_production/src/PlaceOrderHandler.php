<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

final class PlaceOrderHandler
{
    public function __construct(
        private readonly OrderStore $orders,
        private readonly OrderProjector $projector,
    ) {
    }

    public function __invoke(PlaceOrderCommand $command): void
    {
        $order = Order::place($command->orderId, $command->customerId, $command->total);
        $this->orders->save($order);

        // После успешной записи write-сторона сообщает, что произошло,
        // и read-модель обновляется из события, а не из сущности.
        $this->projector->project(new OrderPlaced($order->id(), $order->customerId(), $order->total()));
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

final class CancelOrderHandler
{
    public function __construct(
        private readonly OrderStore $orders,
        private readonly OrderProjector $projector,
    ) {
    }

    public function __invoke(CancelOrderCommand $command): void
    {
        $order = $this->orders->get($command->orderId);
        $order->cancel();
        $this->orders->save($order);

        $this->projector->project(new OrderCancelled($order->id()));
    }
}

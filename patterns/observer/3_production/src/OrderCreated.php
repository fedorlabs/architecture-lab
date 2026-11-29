<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Production;

final class OrderCreated implements DomainEvent
{
    public function __construct(private readonly string $order_id)
    {
    }

    public function name(): string
    {
        return 'order.created';
    }

    public function orderId(): string
    {
        return $this->order_id;
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Simple;

final class OrderCreated
{
    public function __construct(private readonly string $order_id)
    {
    }

    public function orderId(): string
    {
        return $this->order_id;
    }
}

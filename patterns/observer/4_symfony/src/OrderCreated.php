<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Symfony;

use Symfony\Contracts\EventDispatcher\Event;

final class OrderCreated extends Event
{
    public const NAME = 'order.created';

    public function __construct(private readonly string $order_id)
    {
    }

    public function orderId(): string
    {
        return $this->order_id;
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

final class InMemoryOrderStore implements OrderStore
{
    /** @var array<string, Order> */
    private array $orders = [];

    public function get(string $order_id): Order
    {
        if (!isset($this->orders[$order_id])) {
            throw new \InvalidArgumentException(sprintf('Unknown order "%s".', $order_id));
        }

        return $this->orders[$order_id];
    }

    public function save(Order $order): void
    {
        $this->orders[$order->id()] = $order;
    }
}

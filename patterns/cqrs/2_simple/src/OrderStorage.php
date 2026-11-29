<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Simple;

/**
 * Общее хранилище: в simple-варианте чтение и запись смотрят в одну БД,
 * разделение пока только на уровне классов.
 */
final class OrderStorage
{
    /** @var array<string, Order> */
    private array $orders = [];

    public function save(Order $order): void
    {
        $this->orders[$order->id()] = $order;
    }

    public function get(string $order_id): Order
    {
        if (!isset($this->orders[$order_id])) {
            throw new \InvalidArgumentException(sprintf('Unknown order "%s".', $order_id));
        }

        return $this->orders[$order_id];
    }

    /**
     * @return list<Order>
     */
    public function all(): array
    {
        return array_values($this->orders);
    }
}

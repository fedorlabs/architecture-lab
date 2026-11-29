<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

/**
 * Проекция — готовая к чтению модель, которую проектор собирает из событий.
 * В бою это отдельная таблица или даже отдельная БД, оптимизированная под чтение.
 */
final class OrderListProjection
{
    /** @var array<string, OrderListItem> */
    private array $items = [];

    public function upsert(OrderListItem $item): void
    {
        $this->items[$item->orderId] = $item;
    }

    public function markCancelled(string $order_id): void
    {
        if (isset($this->items[$order_id])) {
            $this->items[$order_id] = $this->items[$order_id]->withStatus(Order::STATUS_CANCELLED);
        }
    }

    /**
     * @return list<OrderListItem>
     */
    public function all(): array
    {
        return array_values($this->items);
    }
}

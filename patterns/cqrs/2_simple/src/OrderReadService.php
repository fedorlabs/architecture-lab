<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Simple;

/**
 * Только чтение. Возвращает плоские структуры под конкретный экран
 * и никогда не трогает инварианты: отсюда нельзя изменить заказ.
 */
final class OrderReadService
{
    public function __construct(private readonly OrderStorage $storage)
    {
    }

    /**
     * @return list<array{order_id: string, customer_id: string, total: int, status: string}>
     */
    public function listForBoard(?string $status = null): array
    {
        $result = [];

        foreach ($this->storage->all() as $order) {
            if ($status !== null && $order->status() !== $status) {
                continue;
            }

            $result[] = [
                'order_id' => $order->id(),
                'customer_id' => $order->customerId(),
                'total' => $order->total(),
                'status' => $order->status(),
            ];
        }

        return $result;
    }
}

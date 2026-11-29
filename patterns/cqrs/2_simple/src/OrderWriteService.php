<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Simple;

/**
 * Только команды. Здесь живут инварианты записи — и ничего больше.
 */
final class OrderWriteService
{
    public function __construct(private readonly OrderStorage $storage)
    {
    }

    public function placeOrder(string $order_id, string $customer_id, int $total): void
    {
        $this->storage->save(Order::place($order_id, $customer_id, $total));
    }

    public function cancelOrder(string $order_id): void
    {
        $order = $this->storage->get($order_id);
        $order->cancel();
        $this->storage->save($order);
    }
}

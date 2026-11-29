<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Bad;

final class OrderBoardService
{
    /** @var array<string, array{customer_id: string, total: int, status: string}> */
    private array $orders = [];

    /**
     * Плохо не из-за массивов самих по себе.
     * Плохо потому, что один класс отвечает и за инварианты записи,
     * и за экранные выборки: новый фильтр для отчета рискует сломать
     * оформление заказа, а write-инварианты мешают свободно строить сводки.
     */
    public function placeOrder(string $order_id, string $customer_id, int $total): void
    {
        if ($total <= 0) {
            throw new \InvalidArgumentException('Order total must be positive.');
        }

        $this->orders[$order_id] = [
            'customer_id' => $customer_id,
            'total' => $total,
            'status' => 'placed',
        ];
    }

    public function cancelOrder(string $order_id): void
    {
        if (!isset($this->orders[$order_id])) {
            throw new \InvalidArgumentException(sprintf('Unknown order "%s".', $order_id));
        }

        if ($this->orders[$order_id]['status'] === 'cancelled') {
            throw new \DomainException(sprintf('Order "%s" is already cancelled.', $order_id));
        }

        $this->orders[$order_id]['status'] = 'cancelled';
    }

    /**
     * С каждым новым экраном сюда добавляются параметры фильтрации и агрегации.
     * Через год здесь будет десяток флагов и ни один метод не будет простым.
     *
     * @return list<array{order_id: string, customer_id: string, total: int, status: string}>
     */
    public function adminList(?string $status = null): array
    {
        $result = [];

        foreach ($this->orders as $order_id => $order) {
            if ($status !== null && $order['status'] !== $status) {
                continue;
            }

            $result[] = ['order_id' => $order_id] + $order;
        }

        return $result;
    }

    public function totalByCustomer(string $customer_id): int
    {
        $total = 0;

        foreach ($this->orders as $order) {
            if ($order['customer_id'] === $customer_id && $order['status'] === 'placed') {
                $total += $order['total'];
            }
        }

        return $total;
    }
}

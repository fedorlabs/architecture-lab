<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Strategy\Bad;

final class DiscountCalculator
{
    /**
     * Плохо не из-за `match` само по себе.
     * Плохо потому, что при 20+ правилах здесь появятся приоритеты, исключения и скрытые зависимости.
     *
     * @param array{customer_type?: string, has_birthday?: bool, total?: int} $order_data
     */
    public function calculate(array $order_data): int
    {
        if (!array_key_exists('total', $order_data)) {
            throw new \InvalidArgumentException('Order total is required.');
        }

        $total = $order_data['total'];

        if (isset($order_data['customer_type']) && $order_data['customer_type'] === 'vip') {
            return (int) round($total * 0.15);
        }

        if (isset($order_data['has_birthday']) && $order_data['has_birthday'] === true) {
            return (int) round($total * 0.10);
        }

        if (isset($order_data['customer_type']) && $order_data['customer_type'] === 'black_friday') {
            return (int) round($total * 0.25);
        }

        return 0;
    }
}

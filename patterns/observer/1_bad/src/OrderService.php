<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Bad;

final class OrderService
{
    /**
     * @return list<string>
     */
    public function create(string $order_id): array
    {
        $actions = [];
        $actions[] = 'Order ' . $order_id . ' created';
        $actions[] = 'Email sent for ' . $order_id;
        $actions[] = 'Invoice created for ' . $order_id;
        $actions[] = 'Analytics pushed for ' . $order_id;

        return $actions;
    }
}

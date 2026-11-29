<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Strategy\Production;

use ArchitectureLab\Modules\Orders\Order;

final class VipDiscount implements DiscountStrategy
{
    public function code(): string
    {
        return 'vip';
    }

    public function calculate(Order $order): int
    {
        if ($order->customerType() !== 'vip') {
            return 0;
        }

        return (int) round($order->total() * 0.15);
    }
}

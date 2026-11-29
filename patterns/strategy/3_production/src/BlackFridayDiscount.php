<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Strategy\Production;

use ArchitectureLab\Modules\Orders\Order;

final class BlackFridayDiscount implements DiscountStrategy
{
    public function code(): string
    {
        return 'black_friday';
    }

    public function calculate(Order $order): int
    {
        return (int) round($order->total() * 0.25);
    }
}

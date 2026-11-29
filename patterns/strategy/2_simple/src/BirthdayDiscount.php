<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Strategy\Simple;

use ArchitectureLab\Modules\Orders\Order;

final class BirthdayDiscount implements DiscountStrategy
{
    public function supports(Order $order): bool
    {
        return $order->hasBirthday();
    }

    public function calculate(Order $order): int
    {
        return (int) round($order->total() * 0.10);
    }
}

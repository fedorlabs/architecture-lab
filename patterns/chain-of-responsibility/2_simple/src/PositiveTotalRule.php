<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Simple;

use ArchitectureLab\Modules\Orders\Order;

final class PositiveTotalRule implements OrderValidationRule
{
    public function validate(Order $order): ?string
    {
        if ($order->total() <= 0) {
            return 'Order total must be greater than zero.';
        }

        return null;
    }
}

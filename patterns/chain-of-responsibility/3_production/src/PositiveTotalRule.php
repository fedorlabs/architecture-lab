<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Production;

use ArchitectureLab\Modules\Orders\Order;

final class PositiveTotalRule implements OrderValidationRule
{
    public function validate(Order $order): ?ValidationViolation
    {
        if ($order->total() <= 0) {
            return new ValidationViolation('order.invalid_total', 'Order total must be greater than zero.');
        }

        return null;
    }
}

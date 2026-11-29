<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Production;

use ArchitectureLab\Modules\Orders\Order;

final class HasItemsRule implements OrderValidationRule
{
    public function validate(Order $order): ?ValidationViolation
    {
        if ($order->itemsCount() === 0) {
            return new ValidationViolation('order.empty_items', 'Order must contain at least one item.');
        }

        return null;
    }
}

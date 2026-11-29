<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Simple;

use ArchitectureLab\Modules\Orders\Order;

final class HasItemsRule implements OrderValidationRule
{
    public function validate(Order $order): ?string
    {
        if ($order->itemsCount() === 0) {
            return 'Order must contain at least one item.';
        }

        return null;
    }
}

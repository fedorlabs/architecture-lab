<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Simple;

use ArchitectureLab\Modules\Orders\Order;

final class CustomerIsAllowedRule implements OrderValidationRule
{
    public function validate(Order $order): ?string
    {
        if ($order->isCustomerBlocked()) {
            return 'Blocked customer cannot place an order.';
        }

        return null;
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Production;

use ArchitectureLab\Modules\Orders\Order;

final class CustomerIsAllowedRule implements OrderValidationRule
{
    public function validate(Order $order): ?ValidationViolation
    {
        if ($order->isCustomerBlocked()) {
            return new ValidationViolation('customer.blocked', 'Blocked customer cannot place an order.');
        }

        return null;
    }
}

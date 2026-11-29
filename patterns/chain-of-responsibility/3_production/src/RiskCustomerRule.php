<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Production;

use ArchitectureLab\Modules\Orders\Order;

final class RiskCustomerRule implements OrderValidationRule
{
    public function validate(Order $order): ?ValidationViolation
    {
        if ($order->customerType() === 'risk') {
            return new ValidationViolation('customer.manual_review', 'Risk customer requires manual review.');
        }

        return null;
    }
}

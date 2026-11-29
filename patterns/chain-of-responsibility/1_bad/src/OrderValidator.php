<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Bad;

use ArchitectureLab\Modules\Orders\Order;

final class OrderValidator
{
    /**
     * @return list<string>
     */
    public function validate(Order $order): array
    {
        $errors = [];

        if ($order->itemsCount() === 0) {
            $errors[] = 'Order must contain at least one item.';
        }

        if ($order->total() <= 0) {
            $errors[] = 'Order total must be greater than zero.';
        }

        if ($order->isCustomerBlocked()) {
            $errors[] = 'Blocked customer cannot place an order.';
        }

        if ($order->customerType() === 'risk') {
            $errors[] = 'Risk customer requires manual review.';
        }

        return $errors;
    }
}

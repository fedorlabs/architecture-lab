<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Production;

use ArchitectureLab\Modules\Orders\Order;

interface OrderValidationRule
{
    public function validate(Order $order): ?ValidationViolation;
}

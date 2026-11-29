<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\ChainOfResponsibility\Simple;

use ArchitectureLab\Modules\Orders\Order;

interface OrderValidationRule
{
    public function validate(Order $order): ?string;
}

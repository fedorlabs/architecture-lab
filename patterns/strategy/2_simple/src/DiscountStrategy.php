<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Strategy\Simple;

use ArchitectureLab\Modules\Orders\Order;

interface DiscountStrategy
{
    public function supports(Order $order): bool;

    public function calculate(Order $order): int;
}

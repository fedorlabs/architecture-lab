<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Strategy\Production;

use ArchitectureLab\Modules\Orders\Order;

interface DiscountStrategy
{
    public function code(): string;

    public function calculate(Order $order): int;
}

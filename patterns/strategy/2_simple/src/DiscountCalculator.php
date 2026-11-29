<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Strategy\Simple;

use ArchitectureLab\Modules\Orders\Order;

final class DiscountCalculator
{
    /**
     * @param list<DiscountStrategy> $strategies
     */
    public function __construct(private readonly array $strategies)
    {
    }

    public function calculate(Order $order): int
    {
        foreach ($this->strategies as $strategy) {
            if ($strategy->supports($order)) {
                return $strategy->calculate($order);
            }
        }

        return 0;
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Strategy\Production;

use ArchitectureLab\Modules\Orders\Order;

final class ConfiguredDiscountCalculator
{
    /**
     * @param list<string> $enabled_strategy_codes
     */
    public function __construct(
        private readonly DiscountRegistry $registry,
        private readonly array $enabled_strategy_codes,
    ) {
    }

    public function calculate(Order $order): int
    {
        $discount = 0;

        foreach ($this->enabled_strategy_codes as $strategy_code) {
            $strategy = $this->registry->get($strategy_code);
            $discount = max($discount, $strategy->calculate($order));
        }

        return $discount;
    }
}

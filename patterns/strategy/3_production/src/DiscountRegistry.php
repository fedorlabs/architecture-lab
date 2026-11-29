<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Strategy\Production;

final class DiscountRegistry
{
    /** @var array<string, DiscountStrategy> */
    private array $strategies_by_code = [];

    /**
     * @param iterable<DiscountStrategy> $strategies
     */
    public function __construct(iterable $strategies)
    {
        foreach ($strategies as $strategy) {
            $code = $strategy->code();

            if (isset($this->strategies_by_code[$code])) {
                throw new \LogicException(sprintf('Duplicate discount strategy "%s".', $code));
            }

            $this->strategies_by_code[$code] = $strategy;
        }
    }

    public function get(string $code): DiscountStrategy
    {
        if (!isset($this->strategies_by_code[$code])) {
            throw new \InvalidArgumentException(sprintf('Unknown discount strategy "%s".', $code));
        }

        return $this->strategies_by_code[$code];
    }
}

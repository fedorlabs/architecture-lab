<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Production;

final class MetricsRegistry
{
    /** @var array<string, int> */
    private array $counters = [];

    public function increment(string $name): void
    {
        $this->counters[$name] = ($this->counters[$name] ?? 0) + 1;
    }

    public function addTime(string $name, float $milliseconds): void
    {
        $this->counters[$name] = (int) (($this->counters[$name] ?? 0) + $milliseconds);
    }

    /**
     * @return array<string, int>
     */
    public function counters(): array
    {
        return $this->counters;
    }
}

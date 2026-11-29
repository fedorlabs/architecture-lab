<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

/**
 * Read-модель: денормализованная строка под конкретный экран.
 * Менять заказ через нее нельзя — только читать.
 */
final readonly class OrderListItem
{
    public function __construct(
        public string $orderId,
        public string $customerId,
        public int $total,
        public string $status,
    ) {
    }

    public function withStatus(string $status): self
    {
        return new self($this->orderId, $this->customerId, $this->total, $status);
    }
}

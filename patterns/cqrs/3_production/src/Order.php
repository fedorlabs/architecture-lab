<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

/**
 * Write-модель: защищает инварианты и ничего не знает о том,
 * как заказы показывают на экранах. Read-запросы сюда не приходят вообще.
 */
final class Order
{
    public const STATUS_PLACED = 'placed';
    public const STATUS_CANCELLED = 'cancelled';

    private string $status = self::STATUS_PLACED;

    private function __construct(
        private readonly string $id,
        private readonly string $customer_id,
        private readonly int $total,
    ) {
    }

    public static function place(string $id, string $customer_id, int $total): self
    {
        if ($total <= 0) {
            throw new \InvalidArgumentException('Order total must be positive.');
        }

        return new self($id, $customer_id, $total);
    }

    public function cancel(): void
    {
        if ($this->status === self::STATUS_CANCELLED) {
            throw new \DomainException(sprintf('Order "%s" is already cancelled.', $this->id));
        }

        $this->status = self::STATUS_CANCELLED;
    }

    public function id(): string
    {
        return $this->id;
    }

    public function customerId(): string
    {
        return $this->customer_id;
    }

    public function total(): int
    {
        return $this->total;
    }

    public function status(): string
    {
        return $this->status;
    }
}

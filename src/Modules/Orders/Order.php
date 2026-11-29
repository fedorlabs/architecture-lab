<?php

declare(strict_types=1);

namespace ArchitectureLab\Modules\Orders;

final class Order
{
    public function __construct(
        private readonly string $id,
        private readonly int $total,
        private readonly string $customer_type,
        private readonly bool $has_birthday,
        private readonly int $items_count = 1,
        private readonly bool $customer_blocked = false,
    ) {
        if ($total < 0) {
            throw new \InvalidArgumentException('Order total must be greater than or equal to zero.');
        }

        if ($items_count < 0) {
            throw new \InvalidArgumentException('Order items count must be greater than or equal to zero.');
        }
    }

    public function id(): string
    {
        return $this->id;
    }

    public function total(): int
    {
        return $this->total;
    }

    public function customerType(): string
    {
        return $this->customer_type;
    }

    public function hasBirthday(): bool
    {
        return $this->has_birthday;
    }

    public function itemsCount(): int
    {
        return $this->items_count;
    }

    public function isCustomerBlocked(): bool
    {
        return $this->customer_blocked;
    }
}

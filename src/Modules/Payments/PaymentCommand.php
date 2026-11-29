<?php

declare(strict_types=1);

namespace ArchitectureLab\Modules\Payments;

final class PaymentCommand
{
    public function __construct(
        private readonly string $method,
        private readonly int $amount,
    ) {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Payment amount must be greater than zero.');
        }
    }

    public function method(): string
    {
        return $this->method;
    }

    public function amount(): int
    {
        return $this->amount;
    }
}

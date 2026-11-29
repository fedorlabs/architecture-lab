<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Factory\Simple;

final class PaymentFactory
{
    public function create(string $method): Payment
    {
        return match ($method) {
            'card' => new CardPayment(),
            'crypto' => new CryptoPayment(),
            'bank_transfer' => new BankTransferPayment(),
            default => throw new \InvalidArgumentException(sprintf('Unknown payment method "%s".', $method)),
        };
    }
}

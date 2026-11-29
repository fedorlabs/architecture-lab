<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Factory\Production;

final class CryptoGateway implements PaymentGateway
{
    public function code(): string
    {
        return 'crypto';
    }

    public function charge(int $amount): string
    {
        return 'Crypto gateway charged ' . $amount;
    }
}

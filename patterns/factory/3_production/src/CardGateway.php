<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Factory\Production;

final class CardGateway implements PaymentGateway
{
    public function code(): string
    {
        return 'card';
    }

    public function charge(int $amount): string
    {
        return 'Card gateway charged ' . $amount;
    }
}

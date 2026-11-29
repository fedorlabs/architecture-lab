<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Factory\Simple;

final class CryptoPayment implements Payment
{
    public function pay(int $amount): string
    {
        return 'Paid ' . $amount . ' by crypto';
    }
}

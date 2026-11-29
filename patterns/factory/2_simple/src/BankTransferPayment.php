<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Factory\Simple;

final class BankTransferPayment implements Payment
{
    public function pay(int $amount): string
    {
        return 'Payment invoice created for ' . $amount;
    }
}

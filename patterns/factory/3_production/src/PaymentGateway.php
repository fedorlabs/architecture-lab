<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Factory\Production;

interface PaymentGateway
{
    public function code(): string;

    public function charge(int $amount): string;
}

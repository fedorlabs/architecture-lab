<?php

declare(strict_types=1);

namespace ArchitectureLab\Modules\Payments;

use ArchitectureLab\Patterns\Factory\Production\PaymentGateway;

final class PaymentProcessor
{
    public function __construct(private readonly PaymentGateway $gateway)
    {
    }

    public function process(PaymentCommand $command): string
    {
        return $this->gateway->charge($command->amount());
    }
}

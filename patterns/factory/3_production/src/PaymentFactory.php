<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Factory\Production;

use ArchitectureLab\Modules\Payments\PaymentCommand;
use ArchitectureLab\Modules\Payments\PaymentProcessor;

final class PaymentFactory
{
    public function __construct(private readonly PaymentGatewayRegistry $registry)
    {
    }

    public function create(PaymentCommand $command): PaymentProcessor
    {
        $gateway = $this->registry->get($command->method());

        return new PaymentProcessor($gateway);
    }
}

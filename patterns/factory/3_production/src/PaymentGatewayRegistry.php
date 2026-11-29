<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Factory\Production;

final class PaymentGatewayRegistry
{
    /** @var array<string, PaymentGateway> */
    private array $gateways_by_code = [];

    /**
     * @param iterable<PaymentGateway> $gateways
     */
    public function __construct(iterable $gateways)
    {
        foreach ($gateways as $gateway) {
            $code = $gateway->code();

            if (isset($this->gateways_by_code[$code])) {
                throw new \LogicException(sprintf('Duplicate payment gateway "%s".', $code));
            }

            $this->gateways_by_code[$code] = $gateway;
        }
    }

    public function get(string $code): PaymentGateway
    {
        if (!isset($this->gateways_by_code[$code])) {
            throw new \InvalidArgumentException(sprintf('Unknown payment gateway "%s".', $code));
        }

        return $this->gateways_by_code[$code];
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Factory\Bad;

final class PaymentController
{
    /**
     * @param array{method?: string, amount?: int} $request_data
     */
    public function pay(array $request_data): string
    {
        if (!array_key_exists('method', $request_data)) {
            throw new \InvalidArgumentException('Payment method is required.');
        }

        if (!array_key_exists('amount', $request_data)) {
            throw new \InvalidArgumentException('Payment amount is required.');
        }

        $method = $request_data['method'];
        $amount = $request_data['amount'];

        return match ($method) {
            'card' => 'Paid ' . $amount . ' by card',
            'crypto' => 'Paid ' . $amount . ' by crypto',
            'bank_transfer' => 'Payment invoice created for ' . $amount,
            default => throw new \InvalidArgumentException(sprintf('Unknown payment method "%s".', $method)),
        };
    }
}

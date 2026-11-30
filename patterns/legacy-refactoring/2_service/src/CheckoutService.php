<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\LegacyRefactoring\Service;

use ArchitectureLab\Modules\Notifications\NotificationLog;

/**
 * Шаг 2: логика вынесена из контроллера, ее уже можно тестировать без HTTP.
 * Но внутри все те же растущие if/match — следующий шаг разведет их паттернами.
 */
final class CheckoutService
{
    public function __construct(private readonly NotificationLog $log)
    {
    }

    /**
     * @param array{order_id: string, total: int, customer_type: string, payment_method: string, email: string} $payload
     */
    public function checkout(array $payload): string
    {
        if ($payload['total'] <= 0) {
            throw new \InvalidArgumentException('Order total must be positive.');
        }

        if ($payload['customer_type'] === 'blocked') {
            throw new \DomainException('Customer is not allowed to order.');
        }

        $discount = 0;

        if ($payload['customer_type'] === 'vip') {
            $discount = (int) round($payload['total'] * 0.15);
        }

        $amount = $payload['total'] - $discount;
        $charged = match ($payload['payment_method']) {
            'card' => 'Card gateway charged ' . $amount,
            'crypto' => 'Crypto gateway charged ' . $amount,
            default => throw new \InvalidArgumentException(sprintf('Unknown payment method "%s".', $payload['payment_method'])),
        };

        $this->log->add('confirmation sent to ' . $payload['email']);
        $this->log->add('audit: order created ' . $payload['order_id']);

        return $charged;
    }
}

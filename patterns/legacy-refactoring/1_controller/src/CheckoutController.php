<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\LegacyRefactoring\FatController;

use ArchitectureLab\Modules\Notifications\NotificationLog;

/**
 * Типичный legacy-контроллер: валидация, скидки, оплата и уведомления в одном методе.
 */
final class CheckoutController
{
    public function __construct(private readonly NotificationLog $log)
    {
    }

    /**
     * Плохо не из-за длины метода самой по себе.
     * Плохо потому, что любой новый шаг checkout — промокод, способ оплаты,
     * реакция на заказ — правит именно этот метод, а проверить каждый шаг
     * отдельно невозможно: они доступны только через весь сценарий целиком.
     *
     * @param array{order_id: string, total: int, customer_type: string, payment_method: string, email: string} $payload
     */
    public function checkout(array $payload): string
    {
        // Валидация
        if ($payload['total'] <= 0) {
            throw new \InvalidArgumentException('Order total must be positive.');
        }

        if ($payload['customer_type'] === 'blocked') {
            throw new \DomainException('Customer is not allowed to order.');
        }

        // Скидки: со временем здесь появятся приоритеты и исключения правил
        $discount = 0;

        if ($payload['customer_type'] === 'vip') {
            $discount = (int) round($payload['total'] * 0.15);
        }

        // Оплата: каждый новый метод добавляет ветку в match
        $amount = $payload['total'] - $discount;
        $charged = match ($payload['payment_method']) {
            'card' => 'Card gateway charged ' . $amount,
            'crypto' => 'Crypto gateway charged ' . $amount,
            default => throw new \InvalidArgumentException(sprintf('Unknown payment method "%s".', $payload['payment_method'])),
        };

        // Side effects: письмо и аудит живут прямо здесь
        $this->log->add('confirmation sent to ' . $payload['email']);
        $this->log->add('audit: order created ' . $payload['order_id']);

        return $charged;
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\LegacyRefactoring\Service;

/**
 * Контроллер после первого шага рефакторинга: только принимает запрос
 * и делегирует сервису. Логика не изменилась — она просто переехала.
 */
final class CheckoutController
{
    public function __construct(private readonly CheckoutService $checkout_service)
    {
    }

    /**
     * @param array{order_id: string, total: int, customer_type: string, payment_method: string, email: string} $payload
     */
    public function checkout(array $payload): string
    {
        return $this->checkout_service->checkout($payload);
    }
}

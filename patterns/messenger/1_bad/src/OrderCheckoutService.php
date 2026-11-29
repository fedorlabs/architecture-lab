<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Bad;

use ArchitectureLab\Modules\Notifications\NotificationLog;

final class OrderCheckoutService
{
    public function __construct(private readonly NotificationLog $log)
    {
    }

    /**
     * Плохо не из-за последовательных вызовов самих по себе.
     * Плохо потому, что заказ ждет письмо, счет и аналитику:
     * медленный внешний сервис делает медленным checkout,
     * а падение необязательной аналитики откатывает уже созданный заказ.
     */
    public function checkout(string $order_id, string $customer_email): void
    {
        // Заказ уже провалидирован и сохранен, остались side effects.

        $this->sendConfirmationEmail($order_id, $customer_email); // ~300ms, может упасть
        $this->generateInvoice($order_id); // ~2s, внешний API
        $this->trackAnalytics($order_id); // заказу вообще не нужен
    }

    private function sendConfirmationEmail(string $order_id, string $customer_email): void
    {
        $this->log->add('confirmation sent to ' . $customer_email);
    }

    private function generateInvoice(string $order_id): void
    {
        $this->log->add('invoice generated for ' . $order_id);
    }

    private function trackAnalytics(string $order_id): void
    {
        $this->log->add('analytics tracked for ' . $order_id);
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Simple;

use ArchitectureLab\Modules\Notifications\NotificationLog;

/**
 * Checkout теперь завершается сразу: side effects превратились в задачи очереди
 * и выполнятся позже, когда кто-то вызовет InMemoryQueue::runAll().
 */
final class OrderCheckoutService
{
    public function __construct(
        private readonly InMemoryQueue $queue,
        private readonly NotificationLog $log,
    ) {
    }

    public function checkout(string $order_id, string $customer_email): void
    {
        // Заказ провалидирован и сохранен. Дальше — только постановка задач.
        $this->queue->push(new SendOrderConfirmationEmail($this->log, $customer_email));
        $this->queue->push(new GenerateInvoice($this->log, $order_id));
    }
}

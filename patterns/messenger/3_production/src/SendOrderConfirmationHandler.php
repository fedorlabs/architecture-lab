<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Production;

use ArchitectureLab\Modules\Notifications\NotificationLog;

/**
 * Обработчик с защитой от дублей: если сообщение с таким id уже обработано,
 * повторная доставка просто фиксируется в логе без повторного side effect.
 */
final class SendOrderConfirmationHandler
{
    public function __construct(
        private readonly NotificationLog $log,
        private readonly ProcessedMessageRegistry $registry,
    ) {
    }

    public function __invoke(OrderConfirmationRequested $message): void
    {
        if ($this->registry->isProcessed($message->messageId)) {
            $this->log->add('duplicate skipped: ' . $message->messageId);

            return;
        }

        // Здесь была бы реальная отправка письма.
        $this->registry->markProcessed($message->messageId);
        $this->log->add('confirmation sent to ' . $message->customerEmail);
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Production;

use ArchitectureLab\Modules\Notifications\NotificationLog;

/**
 * Обработчик, который имитирует нестабильный внешний API:
 * первая попытка по каждому сообщению падает, повторная успешна.
 * Именно такой случай покрывает retry из коробки в Messenger.
 */
final class GenerateInvoiceHandler
{
    /** @var array<string, true> */
    private array $failed_once = [];

    public function __construct(private readonly NotificationLog $log)
    {
    }

    public function __invoke(InvoiceGenerationRequested $message): void
    {
        if (!isset($this->failed_once[$message->messageId])) {
            $this->failed_once[$message->messageId] = true;

            throw new \RuntimeException('Invoice API is temporarily unavailable.');
        }

        $this->log->add('invoice generated for ' . $message->orderId);
    }
}

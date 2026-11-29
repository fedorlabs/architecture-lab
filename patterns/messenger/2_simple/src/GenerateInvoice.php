<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Simple;

use ArchitectureLab\Modules\Notifications\NotificationLog;

final class GenerateInvoice implements QueueJob
{
    /** @var array<string, true> */
    private array $failed_once = [];

    public function __construct(
        private readonly NotificationLog $log,
        private readonly string $order_id,
    ) {
    }

    public function handle(): void
    {
        // Имитация нестабильного внешнего API: первая попытка падает, повторная успешна.
        if (!isset($this->failed_once[$this->order_id])) {
            $this->failed_once[$this->order_id] = true;

            throw new \RuntimeException('Invoice API is temporarily unavailable.');
        }

        $this->log->add('invoice generated for ' . $this->order_id);
    }
}

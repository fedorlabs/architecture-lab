<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Simple;

use ArchitectureLab\Modules\Notifications\NotificationLog;

final class SendOrderConfirmationEmail implements QueueJob
{
    public function __construct(
        private readonly NotificationLog $log,
        private readonly string $customer_email,
    ) {
    }

    public function handle(): void
    {
        $this->log->add('confirmation sent to ' . $this->customer_email);
    }
}

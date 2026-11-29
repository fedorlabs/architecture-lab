<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Production;

final readonly class InvoiceGenerationRequested
{
    public function __construct(
        public string $messageId,
        public string $orderId,
    ) {
    }
}

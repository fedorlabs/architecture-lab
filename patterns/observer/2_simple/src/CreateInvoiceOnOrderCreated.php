<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Simple;

final class CreateInvoiceOnOrderCreated implements OrderCreatedListener
{
    public function handle(OrderCreated $event): string
    {
        return 'Invoice created for ' . $event->orderId();
    }
}

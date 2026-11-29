<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Simple;

final class SendEmailOnOrderCreated implements OrderCreatedListener
{
    public function handle(OrderCreated $event): string
    {
        return 'Email sent for ' . $event->orderId();
    }
}

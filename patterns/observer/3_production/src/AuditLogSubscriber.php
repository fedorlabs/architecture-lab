<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Production;

use ArchitectureLab\Modules\Notifications\NotificationLog;

final class AuditLogSubscriber implements EventSubscriber
{
    public function __construct(private readonly NotificationLog $notification_log)
    {
    }

    public function subscribedTo(): string
    {
        return 'order.created';
    }

    public function handle(DomainEvent $event): void
    {
        if (!$event instanceof OrderCreated) {
            throw new \InvalidArgumentException('AuditLogSubscriber expects OrderCreated event.');
        }

        $this->notification_log->add('audit: order created ' . $event->orderId());
    }
}

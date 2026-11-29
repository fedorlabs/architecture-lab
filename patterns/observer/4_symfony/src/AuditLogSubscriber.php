<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Symfony;

use ArchitectureLab\Modules\Notifications\NotificationLog;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class AuditLogSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly NotificationLog $notification_log)
    {
    }

    /**
     * @return array<string, string>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            OrderCreated::NAME => 'onOrderCreated',
        ];
    }

    public function onOrderCreated(OrderCreated $event): void
    {
        $this->notification_log->add('audit: order created ' . $event->orderId());
    }
}

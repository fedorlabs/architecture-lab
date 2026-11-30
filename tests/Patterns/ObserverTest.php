<?php

declare(strict_types=1);

namespace ArchitectureLab\Tests\Patterns;

use ArchitectureLab\Modules\Notifications\NotificationLog;
use ArchitectureLab\Patterns\Observer\Production\AuditLogSubscriber;
use ArchitectureLab\Patterns\Observer\Production\EventBus;
use ArchitectureLab\Patterns\Observer\Production\OrderCreated;
use ArchitectureLab\Patterns\Observer\Symfony\AuditLogSubscriber as SymfonyAuditLogSubscriber;
use ArchitectureLab\Patterns\Observer\Symfony\OrderCreated as SymfonyOrderCreated;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcher;

#[CoversClass(EventBus::class)]
#[CoversClass(AuditLogSubscriber::class)]
#[CoversClass(OrderCreated::class)]
#[CoversClass(SymfonyAuditLogSubscriber::class)]
#[CoversClass(SymfonyOrderCreated::class)]
final class ObserverTest extends TestCase
{
    public function testEventBusNotifiesSubscriber(): void
    {
        $log = new NotificationLog();
        $bus = new EventBus([new AuditLogSubscriber($log)]);

        $bus->dispatch(new OrderCreated('ord_1001'));

        $this->assertSame(['audit: order created ord_1001'], $log->messages());
    }

    public function testEventBusIgnoresEventsWithoutSubscribers(): void
    {
        $log = new NotificationLog();
        $bus = new EventBus([]);

        $bus->dispatch(new OrderCreated('ord_1001'));

        $this->assertSame([], $log->messages());
    }

    public function testSymfonyDispatcherNotifiesSubscriber(): void
    {
        $log = new NotificationLog();
        $dispatcher = new EventDispatcher();
        $dispatcher->addSubscriber(new SymfonyAuditLogSubscriber($log));

        $dispatcher->dispatch(new SymfonyOrderCreated('ord_1001'), SymfonyOrderCreated::NAME);

        $this->assertSame(['audit: order created ord_1001'], $log->messages());
    }
}

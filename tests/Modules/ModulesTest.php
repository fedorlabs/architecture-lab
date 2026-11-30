<?php

declare(strict_types=1);

namespace ArchitectureLab\Tests\Modules;

use ArchitectureLab\Modules\Notifications\NotificationLog;
use ArchitectureLab\Modules\Orders\Order;
use ArchitectureLab\Modules\Payments\PaymentCommand;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Order::class)]
#[CoversClass(PaymentCommand::class)]
#[CoversClass(NotificationLog::class)]
final class ModulesTest extends TestCase
{
    public function testOrderExposesAccessors(): void
    {
        $order = new Order('ord_1', 10_000, 'vip', true, 3, false);

        $this->assertSame('ord_1', $order->id());
        $this->assertSame(10_000, $order->total());
        $this->assertSame('vip', $order->customerType());
        $this->assertTrue($order->hasBirthday());
        $this->assertSame(3, $order->itemsCount());
        $this->assertFalse($order->isCustomerBlocked());
    }

    public function testOrderRejectsNegativeTotal(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Order('ord_1', -1, 'regular', false);
    }

    public function testOrderRejectsNegativeItemsCount(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Order('ord_1', 100, 'regular', false, -1);
    }

    public function testPaymentCommandRejectsNonPositiveAmount(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new PaymentCommand('card', 0);
    }

    public function testNotificationLogCollectsMessages(): void
    {
        $log = new NotificationLog();
        $log->add('first');
        $log->add('second');

        $this->assertSame(['first', 'second'], $log->messages());
    }
}

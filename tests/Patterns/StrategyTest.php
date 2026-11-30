<?php

declare(strict_types=1);

namespace ArchitectureLab\Tests\Patterns;

use ArchitectureLab\Modules\Orders\Order;
use ArchitectureLab\Patterns\Strategy\Production\BlackFridayDiscount;
use ArchitectureLab\Patterns\Strategy\Production\ConfiguredDiscountCalculator;
use ArchitectureLab\Patterns\Strategy\Production\DiscountRegistry;
use ArchitectureLab\Patterns\Strategy\Production\VipDiscount;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ConfiguredDiscountCalculator::class)]
#[CoversClass(DiscountRegistry::class)]
#[CoversClass(VipDiscount::class)]
#[CoversClass(BlackFridayDiscount::class)]
final class StrategyTest extends TestCase
{
    public function testVipDiscountAppliesToVipCustomersOnly(): void
    {
        $discount = new VipDiscount();

        $this->assertSame(1_500, $discount->calculate(new Order('ord_1', 10_000, 'vip', false)));
        $this->assertSame(0, $discount->calculate(new Order('ord_2', 10_000, 'regular', false)));
    }

    public function testBlackFridayDiscountAppliesToEveryone(): void
    {
        $discount = new BlackFridayDiscount();

        $this->assertSame(2_500, $discount->calculate(new Order('ord_1', 10_000, 'regular', false)));
    }

    public function testCalculatorTakesBestEnabledDiscount(): void
    {
        $calculator = new ConfiguredDiscountCalculator(
            new DiscountRegistry([new VipDiscount(), new BlackFridayDiscount()]),
            ['vip', 'black_friday'],
        );

        $this->assertSame(2_500, $calculator->calculate(new Order('ord_1', 10_000, 'vip', false)));
    }

    public function testRegistryRejectsUnknownStrategy(): void
    {
        $registry = new DiscountRegistry([new VipDiscount()]);

        $this->expectException(\InvalidArgumentException::class);

        $registry->get('unknown');
    }

    public function testRegistryRejectsDuplicateStrategy(): void
    {
        $this->expectException(\LogicException::class);

        new DiscountRegistry([new VipDiscount(), new VipDiscount()]);
    }
}

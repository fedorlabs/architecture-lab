<?php

declare(strict_types=1);

namespace ArchitectureLab\Tests\Patterns;

use ArchitectureLab\Modules\Notifications\NotificationLog;
use ArchitectureLab\Modules\Orders\Order;
use ArchitectureLab\Modules\Payments\PaymentCommand;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\CustomerIsAllowedRule;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\FailurePolicy;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\HasItemsRule;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\OrderValidationPipeline;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\PositiveTotalRule;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\RiskCustomerRule;
use ArchitectureLab\Patterns\Factory\Production\CardGateway;
use ArchitectureLab\Patterns\Factory\Production\CryptoGateway;
use ArchitectureLab\Patterns\Factory\Production\PaymentFactory;
use ArchitectureLab\Patterns\Factory\Production\PaymentGatewayRegistry;
use ArchitectureLab\Patterns\LegacyRefactoring\Patterns\CheckoutFlow;
use ArchitectureLab\Patterns\Observer\Production\AuditLogSubscriber;
use ArchitectureLab\Patterns\Observer\Production\EventBus;
use ArchitectureLab\Patterns\Strategy\Production\BlackFridayDiscount;
use ArchitectureLab\Patterns\Strategy\Production\ConfiguredDiscountCalculator;
use ArchitectureLab\Patterns\Strategy\Production\DiscountRegistry;
use ArchitectureLab\Patterns\Strategy\Production\VipDiscount;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CheckoutFlow::class)]
final class LegacyRefactoringTest extends TestCase
{
    public function testCheckoutChargesDiscountedAmountAndDispatchesEvent(): void
    {
        $log = new NotificationLog();
        $flow = $this->createCheckoutFlow($log);
        $order = new Order('ord_1001', 10_000, 'vip', false);

        $result = $flow->checkout($order, new PaymentCommand('card', $order->total()));

        $this->assertSame('Card gateway charged 7500', $result);
        $this->assertSame(['audit: order created ord_1001'], $log->messages());
    }

    public function testCheckoutRejectsInvalidOrder(): void
    {
        $flow = $this->createCheckoutFlow(new NotificationLog());
        $order = new Order('ord_1', 0, 'regular', false, 0);

        $this->expectException(\DomainException::class);

        $flow->checkout($order, new PaymentCommand('card', 100));
    }

    private function createCheckoutFlow(NotificationLog $log): CheckoutFlow
    {
        $validation_pipeline = new OrderValidationPipeline(
            [
                new HasItemsRule(),
                new PositiveTotalRule(),
                new CustomerIsAllowedRule(),
                new RiskCustomerRule(),
            ],
            FailurePolicy::CollectAll,
        );

        $discount_calculator = new ConfiguredDiscountCalculator(
            new DiscountRegistry([new VipDiscount(), new BlackFridayDiscount()]),
            ['vip', 'black_friday'],
        );

        $payment_factory = new PaymentFactory(new PaymentGatewayRegistry([
            new CardGateway(),
            new CryptoGateway(),
        ]));

        return new CheckoutFlow(
            $validation_pipeline,
            $discount_calculator,
            $payment_factory,
            new EventBus([new AuditLogSubscriber($log)]),
        );
    }
}

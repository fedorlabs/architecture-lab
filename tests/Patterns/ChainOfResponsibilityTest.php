<?php

declare(strict_types=1);

namespace ArchitectureLab\Tests\Patterns;

use ArchitectureLab\Modules\Orders\Order;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\CustomerIsAllowedRule;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\FailurePolicy;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\HasItemsRule;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\OrderValidationPipeline;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\PositiveTotalRule;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\RiskCustomerRule;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\ValidationResult;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\ValidationViolation;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(OrderValidationPipeline::class)]
#[CoversClass(HasItemsRule::class)]
#[CoversClass(PositiveTotalRule::class)]
#[CoversClass(CustomerIsAllowedRule::class)]
#[CoversClass(RiskCustomerRule::class)]
#[CoversClass(ValidationResult::class)]
#[CoversClass(ValidationViolation::class)]
final class ChainOfResponsibilityTest extends TestCase
{
    public function testValidOrderPassesPipeline(): void
    {
        $pipeline = $this->createPipeline(FailurePolicy::CollectAll);

        $result = $pipeline->validate(new Order('ord_1', 10_000, 'vip', false));

        $this->assertTrue($result->isValid());
        $this->assertSame([], $result->violations());
    }

    public function testCollectAllGathersEveryViolation(): void
    {
        $pipeline = $this->createPipeline(FailurePolicy::CollectAll);

        $result = $pipeline->validate(new Order('ord_1', 0, 'regular', false, 0));

        $this->assertFalse($result->isValid());
        $this->assertCount(2, $result->violations());
        $this->assertSame('order.empty_items', $result->violations()[0]->code());
    }

    public function testStopOnFirstReturnsOnlyFirstViolation(): void
    {
        $pipeline = $this->createPipeline(FailurePolicy::StopOnFirst);

        $result = $pipeline->validate(new Order('ord_1', 0, 'regular', false, 0));

        $this->assertFalse($result->isValid());
        $this->assertCount(1, $result->violations());
        $this->assertSame('order.empty_items', $result->violations()[0]->code());
    }

    public function testBlockedCustomerIsRejected(): void
    {
        $pipeline = $this->createPipeline(FailurePolicy::CollectAll);

        $result = $pipeline->validate(new Order('ord_1', 10_000, 'regular', false, 1, true));

        $this->assertFalse($result->isValid());
    }

    private function createPipeline(FailurePolicy $failure_policy): OrderValidationPipeline
    {
        return new OrderValidationPipeline(
            [
                new HasItemsRule(),
                new PositiveTotalRule(),
                new CustomerIsAllowedRule(),
                new RiskCustomerRule(),
            ],
            $failure_policy,
        );
    }
}

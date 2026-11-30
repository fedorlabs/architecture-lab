<?php

declare(strict_types=1);

namespace ArchitectureLab\Tests\Patterns;

use ArchitectureLab\Modules\Payments\PaymentCommand;
use ArchitectureLab\Modules\Payments\PaymentProcessor;
use ArchitectureLab\Patterns\Factory\Production\CardGateway;
use ArchitectureLab\Patterns\Factory\Production\CryptoGateway;
use ArchitectureLab\Patterns\Factory\Production\PaymentFactory;
use ArchitectureLab\Patterns\Factory\Production\PaymentGatewayRegistry;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(PaymentFactory::class)]
#[CoversClass(PaymentGatewayRegistry::class)]
#[CoversClass(CardGateway::class)]
#[CoversClass(CryptoGateway::class)]
#[CoversClass(PaymentProcessor::class)]
final class FactoryTest extends TestCase
{
    public function testFactoryCreatesCardProcessor(): void
    {
        $factory = $this->createFactory();

        $processor = $factory->create(new PaymentCommand('card', 10_000));

        $this->assertSame('Card gateway charged 10000', $processor->process(new PaymentCommand('card', 10_000)));
    }

    public function testFactoryCreatesCryptoProcessor(): void
    {
        $factory = $this->createFactory();

        $processor = $factory->create(new PaymentCommand('crypto', 5_000));

        $this->assertStringContainsString('5000', $processor->process(new PaymentCommand('crypto', 5_000)));
    }

    public function testRegistryRejectsUnknownGateway(): void
    {
        $factory = $this->createFactory();

        $this->expectException(\InvalidArgumentException::class);

        $factory->create(new PaymentCommand('cash', 1_000));
    }

    public function testRegistryRejectsDuplicateGateway(): void
    {
        $this->expectException(\LogicException::class);

        new PaymentGatewayRegistry([new CardGateway(), new CardGateway()]);
    }

    private function createFactory(): PaymentFactory
    {
        return new PaymentFactory(new PaymentGatewayRegistry([
            new CardGateway(),
            new CryptoGateway(),
        ]));
    }
}

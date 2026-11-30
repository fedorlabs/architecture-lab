<?php

declare(strict_types=1);

namespace ArchitectureLab\Tests\Patterns;

use ArchitectureLab\Modules\Notifications\NotificationLog;
use ArchitectureLab\Patterns\Messenger\Production\GenerateInvoiceHandler;
use ArchitectureLab\Patterns\Messenger\Production\InvoiceGenerationRequested;
use ArchitectureLab\Patterns\Messenger\Production\MapContainer;
use ArchitectureLab\Patterns\Messenger\Production\MessengerFactory;
use ArchitectureLab\Patterns\Messenger\Production\OrderConfirmationRequested;
use ArchitectureLab\Patterns\Messenger\Production\ProcessedMessageRegistry;
use ArchitectureLab\Patterns\Messenger\Production\SendOrderConfirmationHandler;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(MessengerFactory::class)]
#[CoversClass(SendOrderConfirmationHandler::class)]
#[CoversClass(GenerateInvoiceHandler::class)]
#[CoversClass(ProcessedMessageRegistry::class)]
#[CoversClass(MapContainer::class)]
#[CoversClass(OrderConfirmationRequested::class)]
#[CoversClass(InvoiceGenerationRequested::class)]
final class MessengerTest extends TestCase
{
    public function testDuplicateMessageIsProcessedOnlyOnce(): void
    {
        $log = new NotificationLog();
        $messenger = MessengerFactory::create($log, new ProcessedMessageRegistry());

        $confirmation = new OrderConfirmationRequested('msg-1', 'ord_1001', 'customer@example.com');
        $messenger->bus->dispatch($confirmation);
        $messenger->bus->dispatch($confirmation);

        $messenger->worker->run(['sleep' => 100, 'time_limit' => 1]);

        $this->assertContains('confirmation sent to customer@example.com', $log->messages());
        $this->assertContains('duplicate skipped: msg-1', $log->messages());
        $this->assertSame(
            1,
            \count(array_filter(
                $log->messages(),
                static fn (string $message): bool => $message === 'confirmation sent to customer@example.com',
            )),
        );
    }

    public function testFailedMessageIsRetriedUntilHandled(): void
    {
        $log = new NotificationLog();
        $messenger = MessengerFactory::create($log, new ProcessedMessageRegistry());

        $messenger->bus->dispatch(new InvoiceGenerationRequested('msg-2', 'ord_1001'));

        $messenger->worker->run(['sleep' => 100, 'time_limit' => 1]);

        $this->assertContains('invoice generated for ord_1001', $log->messages());
    }

    public function testProcessedMessageRegistryTracksIds(): void
    {
        $registry = new ProcessedMessageRegistry();

        $this->assertFalse($registry->isProcessed('msg-1'));

        $registry->markProcessed('msg-1');

        $this->assertTrue($registry->isProcessed('msg-1'));
    }
}

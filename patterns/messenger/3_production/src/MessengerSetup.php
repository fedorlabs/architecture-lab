<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Production;

use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;
use Symfony\Component\Messenger\Worker;

/**
 * Собранный контур Messenger: шина, транспорт и воркер в одном месте,
 * чтобы smoke-сценарий не знал деталей сборки.
 */
final readonly class MessengerSetup
{
    public function __construct(
        public MessageBusInterface $bus,
        public InMemoryTransport $transport,
        public Worker $worker,
    ) {
    }
}

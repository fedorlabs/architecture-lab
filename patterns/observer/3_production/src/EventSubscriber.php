<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Production;

interface EventSubscriber
{
    public function subscribedTo(): string;

    public function handle(DomainEvent $event): void;
}

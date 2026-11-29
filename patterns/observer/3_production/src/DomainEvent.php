<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Production;

interface DomainEvent
{
    public function name(): string;
}

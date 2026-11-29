<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Simple;

interface OrderCreatedListener
{
    public function handle(OrderCreated $event): string;
}

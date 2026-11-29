<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

final readonly class PlaceOrderCommand
{
    public function __construct(
        public string $orderId,
        public string $customerId,
        public int $total,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

final readonly class GetOrderListQuery
{
    public function __construct(public ?string $status = null)
    {
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

/**
 * Собранный CQRS-контур: две шины и проекция в одном месте,
 * чтобы smoke-сценарий не знал деталей сборки.
 */
final readonly class CqrsSetup
{
    public function __construct(
        public CommandBus $commandBus,
        public QueryBus $queryBus,
        public OrderListProjection $projection,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

final class SimpleQueryBus implements QueryBus
{
    /**
     * @param array<class-string, callable(object): mixed> $handlers
     */
    public function __construct(private readonly array $handlers)
    {
    }

    public function ask(object $query): mixed
    {
        $handler = $this->handlers[$query::class]
            ?? throw new \LogicException(sprintf('No handler for query "%s".', $query::class));

        return $handler($query);
    }
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

final class SimpleCommandBus implements CommandBus
{
    /**
     * @param array<class-string, callable(object): void> $handlers
     */
    public function __construct(private readonly array $handlers)
    {
    }

    public function dispatch(object $command): void
    {
        $handler = $this->handlers[$command::class]
            ?? throw new \LogicException(sprintf('No handler for command "%s".', $command::class));

        $handler($command);
    }
}

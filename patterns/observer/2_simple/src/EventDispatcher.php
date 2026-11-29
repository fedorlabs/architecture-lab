<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Simple;

final class EventDispatcher
{
    /**
     * @param list<OrderCreatedListener> $listeners
     */
    public function __construct(private readonly array $listeners)
    {
    }

    /**
     * @return list<string>
     */
    public function dispatch(OrderCreated $event): array
    {
        $results = [];

        foreach ($this->listeners as $listener) {
            $results[] = $listener->handle($event);
        }

        return $results;
    }
}

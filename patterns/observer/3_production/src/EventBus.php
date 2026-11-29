<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Observer\Production;

final class EventBus
{
    /** @var array<string, list<EventSubscriber>> */
    private array $subscribers_by_event = [];

    /**
     * @param iterable<EventSubscriber> $subscribers
     */
    public function __construct(iterable $subscribers)
    {
        foreach ($subscribers as $subscriber) {
            $event_name = $subscriber->subscribedTo();
            $this->subscribers_by_event[$event_name][] = $subscriber;
        }
    }

    public function dispatch(DomainEvent $event): void
    {
        $event_name = $event->name();

        if (!isset($this->subscribers_by_event[$event_name])) {
            return;
        }

        foreach ($this->subscribers_by_event[$event_name] as $subscriber) {
            $subscriber->handle($event);
        }
    }
}

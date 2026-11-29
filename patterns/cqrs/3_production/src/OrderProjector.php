<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

/**
 * Превращает события write-стороны в обновления read-модели.
 * Здесь вызов синхронный и прямой; в бою события ушли бы в шину
 * (и проекция стала бы eventually consistent — это надо явно учитывать).
 */
final class OrderProjector
{
    public function __construct(private readonly OrderListProjection $projection)
    {
    }

    public function project(OrderPlaced|OrderCancelled $event): void
    {
        if ($event instanceof OrderPlaced) {
            $this->projection->upsert(new OrderListItem(
                $event->orderId,
                $event->customerId,
                $event->total,
                Order::STATUS_PLACED,
            ));

            return;
        }

        $this->projection->markCancelled($event->orderId);
    }
}

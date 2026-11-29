<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

/**
 * Query-обработчик читает только проекцию.
 * Write-модель, ее инварианты и хранилище ему недоступны физически —
 * их здесь просто нет в конструкторе.
 */
final class GetOrderListHandler
{
    public function __construct(private readonly OrderListProjection $projection)
    {
    }

    /**
     * @return list<OrderListItem>
     */
    public function __invoke(GetOrderListQuery $query): array
    {
        $items = $this->projection->all();

        if ($query->status === null) {
            return $items;
        }

        return array_values(array_filter(
            $items,
            static fn (OrderListItem $item): bool => $item->status === $query->status,
        ));
    }
}

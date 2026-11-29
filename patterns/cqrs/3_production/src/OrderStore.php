<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

/**
 * Хранилище write-модели. У него намеренно нет методов выборки для экранов:
 * найти по id и сохранить — все, что нужно для выполнения команды.
 */
interface OrderStore
{
    public function get(string $order_id): Order;

    public function save(Order $order): void;
}

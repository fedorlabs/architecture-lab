<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

/**
 * Шина запросов: только читает и возвращает данные.
 * Запрос по определению не может изменить состояние.
 */
interface QueryBus
{
    public function ask(object $query): mixed;
}

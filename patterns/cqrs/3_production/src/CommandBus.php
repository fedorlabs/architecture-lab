<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

/**
 * Шина команд: принимает намерение что-то изменить.
 * Ничего не возвращает — команда либо выполнена, либо упала с ошибкой.
 */
interface CommandBus
{
    public function dispatch(object $command): void;
}

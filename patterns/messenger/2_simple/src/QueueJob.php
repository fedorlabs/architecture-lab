<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Simple;

/**
 * Единица отложенной работы: объект, который умеет выполнять себя сам.
 */
interface QueueJob
{
    public function handle(): void;
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Production;

/**
 * Реестр обработанных сообщений — основа идемпотентности.
 * В бою это была бы таблица в БД или Redis с TTL; здесь — in-memory,
 * чтобы механика была видна без инфраструктуры.
 */
final class ProcessedMessageRegistry
{
    /** @var array<string, true> */
    private array $processed_ids = [];

    public function isProcessed(string $message_id): bool
    {
        return isset($this->processed_ids[$message_id]);
    }

    public function markProcessed(string $message_id): void
    {
        $this->processed_ids[$message_id] = true;
    }
}

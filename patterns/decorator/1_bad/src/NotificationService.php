<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Bad;

final class NotificationService
{
    /** @var list<string> */
    private array $log = [];

    /** @var array<string, int> */
    private array $metrics = [];

    /** @var array<string, true> */
    private array $sent_hashes = [];

    /**
     * Плохо не из-за того, что здесь есть логирование, метрики и защита от дублей.
     * Плохо потому, что каждая cross-cutting функция живет внутри метода отправки:
     * изменить порядок, отключить метрики в тестах или переиспользовать отправку
     * без логирования уже нельзя, не трогая этот класс.
     */
    public function send(string $to, string $subject, string $body): void
    {
        $hash = md5($to . $subject . $body);

        if (isset($this->sent_hashes[$hash])) {
            $this->log[] = sprintf('duplicate skipped: %s', $to);
            $this->metrics['duplicates'] = ($this->metrics['duplicates'] ?? 0) + 1;

            return;
        }

        $started_at = microtime(true);

        $this->log[] = sprintf('sending to %s: %s', $to, $subject);

        // Здесь была бы реальная отправка через SMTP/API.

        $this->sent_hashes[$hash] = true;
        $this->metrics['sent'] = ($this->metrics['sent'] ?? 0) + 1;
        $this->metrics['send_time_ms'] = (int) (($this->metrics['send_time_ms'] ?? 0) + (microtime(true) - $started_at) * 1000);
        $this->log[] = sprintf('sent to %s', $to);
    }

    /**
     * @return list<string>
     */
    public function log(): array
    {
        return $this->log;
    }

    /**
     * @return array<string, int>
     */
    public function metrics(): array
    {
        return $this->metrics;
    }
}

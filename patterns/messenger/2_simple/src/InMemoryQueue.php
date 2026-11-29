<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Simple;

use ArchitectureLab\Modules\Notifications\NotificationLog;

/**
 * Простейшая очередь: задачи копятся в памяти и выполняются позже отдельным вызовом.
 * Checkout больше не ждет письма и счета — он только кладет задачи в очередь.
 */
final class InMemoryQueue
{
    private const MAX_ATTEMPTS = 2;

    /** @var list<QueueJob> */
    private array $jobs = [];

    public function push(QueueJob $job): void
    {
        $this->jobs[] = $job;
    }

    /**
     * Выполняет накопленные задачи. Упавшая задача получает еще одну попытку,
     * после чего ошибка фиксируется в логе, а очередь идет дальше.
     */
    public function runAll(NotificationLog $log): void
    {
        while ($this->jobs !== []) {
            $job = array_shift($this->jobs);
            $attempt = 0;

            while (true) {
                try {
                    $job->handle();

                    break;
                } catch (\Throwable $exception) {
                    ++$attempt;

                    if ($attempt >= self::MAX_ATTEMPTS) {
                        $log->add(sprintf('job %s failed after %d attempts: %s', $job::class, $attempt, $exception->getMessage()));

                        break;
                    }
                }
            }
        }
    }
}

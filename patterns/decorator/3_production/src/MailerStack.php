<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Production;

use ArchitectureLab\Modules\Notifications\NotificationLog;

final class MailerStack
{
    public function __construct(
        private readonly MailerInterface $transport,
        private readonly NotificationLog $log,
        private readonly MetricsRegistry $metrics,
    ) {
    }

    /**
     * Собирает цепочку декораторов из конфигурации.
     * Коды перечисляются от внешнего слоя к внутреннему:
     * ['logging', 'deduplication', 'metrics'] означает
     * LoggingMailer(DeduplicationMailer(MetricsMailer(transport))).
     *
     * @param list<string> $decorator_codes
     */
    public function build(array $decorator_codes): MailerInterface
    {
        $mailer = $this->transport;

        foreach (array_reverse($decorator_codes) as $decorator_code) {
            $mailer = match ($decorator_code) {
                'logging' => new LoggingMailer($mailer, $this->log),
                'metrics' => new MetricsMailer($mailer, $this->metrics),
                'deduplication' => new DeduplicationMailer($mailer),
                default => throw new \InvalidArgumentException(sprintf('Unknown mailer decorator "%s".', $decorator_code)),
            };
        }

        return $mailer;
    }
}

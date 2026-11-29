<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Production;

final class MetricsMailer implements MailerInterface
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly MetricsRegistry $metrics,
    ) {
    }

    public function send(EmailMessage $email): void
    {
        $started_at = microtime(true);
        $this->mailer->send($email);

        $this->metrics->increment('mailer.sent');
        $this->metrics->addTime('mailer.send_time_ms', (microtime(true) - $started_at) * 1000);
    }
}

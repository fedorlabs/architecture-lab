<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Simple;

use ArchitectureLab\Modules\Notifications\NotificationLog;

final class LoggingMailer implements MailerInterface
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly NotificationLog $log,
    ) {
    }

    public function send(string $to, string $subject, string $body): void
    {
        $this->log->add(sprintf('sending to %s: %s', $to, $subject));
        $this->mailer->send($to, $subject, $body);
        $this->log->add(sprintf('sent to %s', $to));
    }
}

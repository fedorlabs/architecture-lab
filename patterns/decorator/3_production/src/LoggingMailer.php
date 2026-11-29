<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Production;

use ArchitectureLab\Modules\Notifications\NotificationLog;

final class LoggingMailer implements MailerInterface
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly NotificationLog $log,
    ) {
    }

    public function send(EmailMessage $email): void
    {
        $this->log->add(sprintf('sending to %s: %s', $email->to, $email->subject));
        $this->mailer->send($email);
        $this->log->add(sprintf('sent to %s', $email->to));
    }
}

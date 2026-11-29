<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Production;

use ArchitectureLab\Modules\Notifications\NotificationLog;

final class SmtpMailer implements MailerInterface
{
    public function __construct(private readonly NotificationLog $transport_log)
    {
    }

    public function send(EmailMessage $email): void
    {
        // В песочнице транспорт заменен на in-memory лог вместо SMTP.
        $this->transport_log->add(sprintf('transport: %s -> %s', $email->subject, $email->to));
    }
}

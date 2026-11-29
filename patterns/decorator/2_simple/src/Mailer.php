<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Simple;

use ArchitectureLab\Modules\Notifications\NotificationLog;

final class Mailer implements MailerInterface
{
    public function __construct(private readonly NotificationLog $transport_log)
    {
    }

    public function send(string $to, string $subject, string $body): void
    {
        // В песочнице транспорт заменен на in-memory лог вместо SMTP.
        $this->transport_log->add(sprintf('transport: %s -> %s', $subject, $to));
    }
}

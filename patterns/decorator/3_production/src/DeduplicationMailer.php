<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Production;

final class DeduplicationMailer implements MailerInterface
{
    /** @var array<string, true> */
    private array $sent_hashes = [];

    public function __construct(private readonly MailerInterface $mailer)
    {
    }

    public function send(EmailMessage $email): void
    {
        $hash = $email->hash();

        if (isset($this->sent_hashes[$hash])) {
            return;
        }

        $this->sent_hashes[$hash] = true;
        $this->mailer->send($email);
    }
}

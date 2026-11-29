<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Simple;

interface MailerInterface
{
    public function send(string $to, string $subject, string $body): void;
}

<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Production;

interface MailerInterface
{
    public function send(EmailMessage $email): void;
}

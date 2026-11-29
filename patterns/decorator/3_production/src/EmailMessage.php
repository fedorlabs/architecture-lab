<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Decorator\Production;

final readonly class EmailMessage
{
    public function __construct(
        public string $to,
        public string $subject,
        public string $body,
    ) {
    }

    public function hash(): string
    {
        return md5($this->to . $this->subject . $this->body);
    }
}

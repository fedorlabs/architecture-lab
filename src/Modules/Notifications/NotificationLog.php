<?php

declare(strict_types=1);

namespace ArchitectureLab\Modules\Notifications;

final class NotificationLog
{
    /** @var list<string> */
    private array $messages = [];

    public function add(string $message): void
    {
        $this->messages[] = $message;
    }

    /**
     * @return list<string>
     */
    public function messages(): array
    {
        return $this->messages;
    }
}

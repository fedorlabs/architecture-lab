<?php

declare(strict_types=1);

namespace ArchitectureLab\Tests\Patterns;

use ArchitectureLab\Modules\Notifications\NotificationLog;
use ArchitectureLab\Patterns\Decorator\Production\DeduplicationMailer;
use ArchitectureLab\Patterns\Decorator\Production\EmailMessage;
use ArchitectureLab\Patterns\Decorator\Production\LoggingMailer;
use ArchitectureLab\Patterns\Decorator\Production\MailerStack;
use ArchitectureLab\Patterns\Decorator\Production\MetricsMailer;
use ArchitectureLab\Patterns\Decorator\Production\MetricsRegistry;
use ArchitectureLab\Patterns\Decorator\Production\SmtpMailer;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(MailerStack::class)]
#[CoversClass(SmtpMailer::class)]
#[CoversClass(LoggingMailer::class)]
#[CoversClass(DeduplicationMailer::class)]
#[CoversClass(MetricsMailer::class)]
#[CoversClass(MetricsRegistry::class)]
#[CoversClass(EmailMessage::class)]
final class DecoratorTest extends TestCase
{
    public function testDeduplicationSkipsRepeatedEmail(): void
    {
        $log = new NotificationLog();
        $metrics = new MetricsRegistry();
        $stack = new MailerStack(new SmtpMailer($log), $log, $metrics);
        $mailer = $stack->build(['logging', 'deduplication', 'metrics']);

        $email = new EmailMessage('customer@example.com', 'Order ord_1001 confirmed', 'Thanks for your order.');
        $mailer->send($email);
        $mailer->send($email);

        $this->assertSame(1, $metrics->counters()['mailer.sent'] ?? 0);
    }

    public function testDifferentEmailsAreBothDelivered(): void
    {
        $log = new NotificationLog();
        $metrics = new MetricsRegistry();
        $stack = new MailerStack(new SmtpMailer($log), $log, $metrics);
        $mailer = $stack->build(['deduplication', 'metrics']);

        $mailer->send(new EmailMessage('a@example.com', 'First', 'Body one.'));
        $mailer->send(new EmailMessage('b@example.com', 'Second', 'Body two.'));

        $this->assertSame(2, $metrics->counters()['mailer.sent'] ?? 0);
    }

    public function testUnknownDecoratorIsRejected(): void
    {
        $log = new NotificationLog();
        $stack = new MailerStack(new SmtpMailer($log), $log, new MetricsRegistry());

        $this->expectException(\InvalidArgumentException::class);

        $stack->build(['unknown']);
    }
}

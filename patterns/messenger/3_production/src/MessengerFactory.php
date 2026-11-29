<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Production;

use ArchitectureLab\Modules\Notifications\NotificationLog;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\Messenger\EventListener\SendFailedMessageForRetryListener;
use Symfony\Component\Messenger\Handler\HandlersLocator;
use Symfony\Component\Messenger\MessageBus;
use Symfony\Component\Messenger\Middleware\HandleMessageMiddleware;
use Symfony\Component\Messenger\Middleware\SendMessageMiddleware;
use Symfony\Component\Messenger\Retry\MultiplierRetryStrategy;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;
use Symfony\Component\Messenger\Transport\Sender\SendersLocator;
use Symfony\Component\Messenger\Worker;

/**
 * Ручная сборка того, что в Symfony-приложении делает framework-bundle
 * по messenger.yaml. Читать сверху вниз: каждый шаг прокомментирован.
 */
final class MessengerFactory
{
    public static function create(NotificationLog $log, ProcessedMessageRegistry $registry): MessengerSetup
    {
        // 1. Транспорт — место, где сообщения ждут обработки.
        //    В бою это RabbitMQ/Redis/Doctrine, здесь — массив в памяти.
        $transport = new InMemoryTransport();

        // 2. Обработчики: какой класс сообщения каким callable обрабатывается.
        $handlers_locator = new HandlersLocator([
            OrderConfirmationRequested::class => [new SendOrderConfirmationHandler($log, $registry)],
            InvoiceGenerationRequested::class => [new GenerateInvoiceHandler($log)],
        ]);

        // 3. Маршрутизация: '*' означает "все сообщения отправлять в транспорт async",
        //    то есть dispatch() ничего не выполняет синхронно.
        $senders_locator = new SendersLocator(
            ['*' => ['async']],
            new MapContainer(['async' => $transport]),
        );

        // 4. Шина — конвейер middleware. SendMessageMiddleware решает, уходит ли
        //    сообщение в транспорт; HandleMessageMiddleware вызывает обработчик.
        //    Когда воркер вернет сообщение из транспорта, на нем будет ReceivedStamp,
        //    и SendMessageMiddleware его пропустит мимо транспорта — в обработчик.
        $bus = new MessageBus([
            new SendMessageMiddleware($senders_locator),
            new HandleMessageMiddleware($handlers_locator),
        ]);

        // 5. Retry: при падении обработчика воркер бросает событие, а этот слушатель
        //    решает по стратегии, отправлять ли сообщение в транспорт заново.
        //    Здесь: до 2 повторных попыток, без задержки (в бою задержка растет).
        $event_dispatcher = new EventDispatcher();
        $event_dispatcher->addSubscriber(new SendFailedMessageForRetryListener(
            new MapContainer(['async' => $transport]),
            new MapContainer(['async' => new MultiplierRetryStrategy(
                maxRetries: 2,
                delayMilliseconds: 0,
                multiplier: 1,
                maxDelayMilliseconds: 0,
                jitter: 0,
            )]),
        ));

        // 6. Воркер — бесконечный цикл "взять сообщение из транспорта и отдать в шину".
        //    В бою его запускает `messenger:consume` под supervisor'ом.
        $worker = new Worker(['async' => $transport], $bus, $event_dispatcher);

        return new MessengerSetup($bus, $transport, $worker);
    }
}

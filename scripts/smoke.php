<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use ArchitectureLab\Modules\Notifications\NotificationLog;
use ArchitectureLab\Modules\Orders\Order;
use ArchitectureLab\Modules\Payments\PaymentCommand;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\CustomerIsAllowedRule;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\FailurePolicy;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\HasItemsRule;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\OrderValidationPipeline;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\PositiveTotalRule;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\RiskCustomerRule;
use ArchitectureLab\Patterns\Cqrs\Production\CancelOrderCommand;
use ArchitectureLab\Patterns\Cqrs\Production\CqrsFactory;
use ArchitectureLab\Patterns\Cqrs\Production\GetOrderListQuery;
use ArchitectureLab\Patterns\Cqrs\Production\Order as WriteOrder;
use ArchitectureLab\Patterns\Cqrs\Production\OrderListItem;
use ArchitectureLab\Patterns\Cqrs\Production\PlaceOrderCommand;
use ArchitectureLab\Patterns\Decorator\Production\EmailMessage;
use ArchitectureLab\Patterns\Decorator\Production\MailerStack;
use ArchitectureLab\Patterns\Decorator\Production\MetricsRegistry;
use ArchitectureLab\Patterns\Decorator\Production\SmtpMailer;
use ArchitectureLab\Patterns\Factory\Production\CardGateway;
use ArchitectureLab\Patterns\Factory\Production\CryptoGateway;
use ArchitectureLab\Patterns\Factory\Production\PaymentFactory;
use ArchitectureLab\Patterns\Factory\Production\PaymentGatewayRegistry;
use ArchitectureLab\Patterns\LegacyRefactoring\Patterns\CheckoutFlow;
use ArchitectureLab\Patterns\Messenger\Production\InvoiceGenerationRequested;
use ArchitectureLab\Patterns\Messenger\Production\MessengerFactory;
use ArchitectureLab\Patterns\Messenger\Production\OrderConfirmationRequested;
use ArchitectureLab\Patterns\Messenger\Production\ProcessedMessageRegistry;
use ArchitectureLab\Patterns\Observer\Production\AuditLogSubscriber;
use ArchitectureLab\Patterns\Observer\Production\EventBus;
use ArchitectureLab\Patterns\Observer\Production\OrderCreated;
use ArchitectureLab\Patterns\Observer\Symfony\AuditLogSubscriber as SymfonyAuditLogSubscriber;
use ArchitectureLab\Patterns\Observer\Symfony\OrderCreated as SymfonyOrderCreated;
use ArchitectureLab\Patterns\Strategy\Production\BlackFridayDiscount;
use ArchitectureLab\Patterns\Strategy\Production\ConfiguredDiscountCalculator;
use ArchitectureLab\Patterns\Strategy\Production\DiscountRegistry;
use ArchitectureLab\Patterns\Strategy\Production\VipDiscount;
use Symfony\Component\EventDispatcher\EventDispatcher;

$order = new Order('ord_1001', 10_000, 'vip', false);

$validation_pipeline = new OrderValidationPipeline(
    [
        new HasItemsRule(),
        new PositiveTotalRule(),
        new CustomerIsAllowedRule(),
        new RiskCustomerRule(),
    ],
    FailurePolicy::CollectAll,
);

$discount_registry = new DiscountRegistry([
    new VipDiscount(),
    new BlackFridayDiscount(),
]);

$discount_calculator = new ConfiguredDiscountCalculator(
    $discount_registry,
    ['vip', 'black_friday'],
);

$payment_registry = new PaymentGatewayRegistry([
    new CardGateway(),
    new CryptoGateway(),
]);

$payment_factory = new PaymentFactory($payment_registry);
$payment_processor = $payment_factory->create(new PaymentCommand('card', $order->total()));

$notification_log = new NotificationLog();
$event_bus = new EventBus([
    new AuditLogSubscriber($notification_log),
]);
$event_bus->dispatch(new OrderCreated($order->id()));

$symfony_log = new NotificationLog();
$symfony_dispatcher = new EventDispatcher();
$symfony_dispatcher->addSubscriber(new SymfonyAuditLogSubscriber($symfony_log));
$symfony_dispatcher->dispatch(new SymfonyOrderCreated($order->id()), SymfonyOrderCreated::NAME);

$metrics_registry = new MetricsRegistry();
$mailer_stack = new MailerStack(new SmtpMailer($notification_log), $notification_log, $metrics_registry);
$mailer = $mailer_stack->build(['logging', 'deduplication', 'metrics']);

$email = new EmailMessage('customer@example.com', 'Order ord_1001 confirmed', 'Thanks for your order.');
$mailer->send($email);
$mailer->send($email);

$messenger_log = new NotificationLog();
$messenger = MessengerFactory::create($messenger_log, new ProcessedMessageRegistry());

// dispatch() ничего не выполняет: сообщения уходят в транспорт.
// Дубликат отправляем сознательно — обработчик отсечет его по messageId.
$confirmation = new OrderConfirmationRequested('msg-1', $order->id(), 'customer@example.com');
$messenger->bus->dispatch($confirmation);
$messenger->bus->dispatch($confirmation);
$messenger->bus->dispatch(new InvoiceGenerationRequested('msg-2', $order->id()));

// В бою это отдельный процесс `messenger:consume`; здесь — секундный прогон.
$messenger->worker->run(['sleep' => 1_000, 'time_limit' => 1]);

$cqrs = CqrsFactory::create();
$cqrs->commandBus->dispatch(new PlaceOrderCommand('ord_2001', 'cust_1', 5_000));
$cqrs->commandBus->dispatch(new PlaceOrderCommand('ord_2002', 'cust_2', 7_000));
$cqrs->commandBus->dispatch(new CancelOrderCommand('ord_2002'));

/** @var list<OrderListItem> $board_items */
$board_items = $cqrs->queryBus->ask(new GetOrderListQuery());
$board_statuses = array_map(static fn (OrderListItem $item): string => $item->status, $board_items);

/** @var list<OrderListItem> $active_items */
$active_items = $cqrs->queryBus->ask(new GetOrderListQuery(WriteOrder::STATUS_PLACED));

// Финальная форма legacy-рефакторинга: тот же checkout поверх production-контрактов.
$checkout_flow = new CheckoutFlow($validation_pipeline, $discount_calculator, $payment_factory, $event_bus);
$checkout_result = $checkout_flow->checkout($order, new PaymentCommand('card', $order->total()));

echo 'discount=' . $discount_calculator->calculate($order) . PHP_EOL;
echo 'validation=' . ($validation_pipeline->validate($order)->isValid() ? 'valid' : 'invalid') . PHP_EOL;
echo 'payment=' . $payment_processor->process(new PaymentCommand('card', $order->total())) . PHP_EOL;
echo 'mail_sent=' . ($metrics_registry->counters()['mailer.sent'] ?? 0) . PHP_EOL;
echo 'events=' . implode(',', $notification_log->messages()) . PHP_EOL;
echo 'symfony_events=' . implode(',', $symfony_log->messages()) . PHP_EOL;
echo 'messenger=' . implode(',', $messenger_log->messages()) . PHP_EOL;
echo 'cqrs=' . implode(',', $board_statuses) . ',active=' . count($active_items) . PHP_EOL;
echo 'checkout=' . $checkout_result . PHP_EOL;

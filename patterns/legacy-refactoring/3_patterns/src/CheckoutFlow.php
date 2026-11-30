<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\LegacyRefactoring\Patterns;

use ArchitectureLab\Modules\Orders\Order;
use ArchitectureLab\Modules\Payments\PaymentCommand;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\OrderValidationPipeline;
use ArchitectureLab\Patterns\ChainOfResponsibility\Production\ValidationViolation;
use ArchitectureLab\Patterns\Factory\Production\PaymentFactory;
use ArchitectureLab\Patterns\Observer\Production\EventBus;
use ArchitectureLab\Patterns\Observer\Production\OrderCreated;
use ArchitectureLab\Patterns\Strategy\Production\ConfiguredDiscountCalculator;

/**
 * Шаг 3: каждый растущий участок сервиса заменен своим паттерном.
 * Класс ничего не реализует сам — он оркестрирует готовые production-контракты:
 *
 *  - валидация   -> Chain of Responsibility (patterns/chain-of-responsibility)
 *  - скидки      -> Strategy (patterns/strategy)
 *  - оплата      -> Factory (patterns/factory)
 *  - side effects -> Observer (patterns/observer)
 *
 * Новое правило, способ оплаты или реакция на заказ добавляются
 * своим классом, а этот файл остается без изменений.
 */
final class CheckoutFlow
{
    public function __construct(
        private readonly OrderValidationPipeline $validation_pipeline,
        private readonly ConfiguredDiscountCalculator $discount_calculator,
        private readonly PaymentFactory $payment_factory,
        private readonly EventBus $event_bus,
    ) {
    }

    public function checkout(Order $order, PaymentCommand $payment): string
    {
        $validation_result = $this->validation_pipeline->validate($order);

        if (!$validation_result->isValid()) {
            $messages = array_map(
                static fn (ValidationViolation $violation): string => $violation->message(),
                $validation_result->violations(),
            );

            throw new \DomainException('Order validation failed: ' . implode('; ', $messages));
        }

        $discounted_payment = new PaymentCommand(
            $payment->method(),
            $payment->amount() - $this->discount_calculator->calculate($order),
        );

        $charged = $this->payment_factory->create($discounted_payment)->process($discounted_payment);

        $this->event_bus->dispatch(new OrderCreated($order->id()));

        return $charged;
    }
}

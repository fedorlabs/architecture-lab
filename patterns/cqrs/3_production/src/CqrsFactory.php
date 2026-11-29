<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Cqrs\Production;

/**
 * Сборка CQRS-контура. Читать сверху вниз: каждый шаг прокомментирован.
 */
final class CqrsFactory
{
    public static function create(): CqrsSetup
    {
        // 1. Write-сторона: хранилище сущностей. Только get/save, никаких выборок.
        $order_store = new InMemoryOrderStore();

        // 2. Read-сторона: проекция — денормализованная модель под экран списка.
        //    Проектор обновляет ее из событий write-стороны.
        $projection = new OrderListProjection();
        $projector = new OrderProjector($projection);

        // 3. Шина команд знает только обработчики записи.
        //    Каждый обработчик: изменить write-модель -> сохранить -> спроецировать событие.
        //    Замыкания сужают тип object до конкретной команды с проверкой instanceof.
        $place_order_handler = new PlaceOrderHandler($order_store, $projector);
        $cancel_order_handler = new CancelOrderHandler($order_store, $projector);

        $command_bus = new SimpleCommandBus([
            PlaceOrderCommand::class => static function (object $command) use ($place_order_handler): void {
                \assert($command instanceof PlaceOrderCommand);
                $place_order_handler($command);
            },
            CancelOrderCommand::class => static function (object $command) use ($cancel_order_handler): void {
                \assert($command instanceof CancelOrderCommand);
                $cancel_order_handler($command);
            },
        ]);

        // 4. Шина запросов знает только проекцию. Доступа к write-стороне у нее нет.
        $get_order_list_handler = new GetOrderListHandler($projection);

        $query_bus = new SimpleQueryBus([
            GetOrderListQuery::class => static function (object $query) use ($get_order_list_handler): array {
                \assert($query instanceof GetOrderListQuery);

                return $get_order_list_handler($query);
            },
        ]);

        return new CqrsSetup($command_bus, $query_bus, $projection);
    }
}

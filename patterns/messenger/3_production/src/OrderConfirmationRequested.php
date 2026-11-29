<?php

declare(strict_types=1);

namespace ArchitectureLab\Patterns\Messenger\Production;

/**
 * Сообщение — это просто данные о том, что нужно сделать.
 * Никакой логики внутри: его можно сериализовать и положить в любой транспорт.
 *
 * messageId нужен для идемпотентности: транспорты доставляют сообщение
 * минимум один раз, поэтому дубликаты надо уметь отсекать.
 */
final readonly class OrderConfirmationRequested
{
    public function __construct(
        public string $messageId,
        public string $orderId,
        public string $customerEmail,
    ) {
    }
}

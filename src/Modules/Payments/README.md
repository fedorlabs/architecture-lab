# Payments

## Назначение

Модуль платежей показывает, как из входной команды выбрать конкретный платежный gateway и не размазывать создание объектов по контроллерам.

## Инварианты

- `PaymentCommand::amount()` строго больше нуля.
- `PaymentCommand::method()` должен соответствовать зарегистрированному gateway.
- `PaymentProcessor` не выбирает gateway сам; он только исполняет платеж через переданную зависимость.

## Связи

- `Factory` создает `PaymentProcessor` на основе `PaymentCommand`.
- В production-проекте registry обычно собирается через DI container/tagged services.

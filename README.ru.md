# architecture-lab

[![CI](https://github.com/fedorlabs/architecture-lab/actions/workflows/ci.yml/badge.svg)](https://github.com/fedorlabs/architecture-lab/actions/workflows/ci.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4.svg)](Dockerfile)

[English version](README.md)

Архитектурная песочница на PHP 8.3: реальные бизнес-сценарии, эволюция решений и trade-offs, а не каталог паттернов ради паттернов.

## Идея

Паттерн здесь появляется только после проблемы:

1. `1_bad` — код еще работает, но уже плохо масштабируется.
2. `2_simple` — минимальное исправление без лишней архитектуры.
3. `3_production` — вариант ближе к реальному проекту: DI, registry, конфигурация, явные контракты.

Так проще увидеть, почему решение возникло, где оно помогает и какую цену добавляет.

## Структура

```text
patterns/
  strategy/
  factory/
  observer/
  chain-of-responsibility/
  decorator/
  messenger/
  cqrs/
  legacy-refactoring/

sql/
scripts/sql/

src/Modules/
  Payments/
  Orders/
  Notifications/

docs/evolution/

Dockerfile
docker-compose.yml
Makefile

deploy/k8s/
.github/workflows/
```

## Правила примеров

- Бизнес-сценарий важнее названия паттерна.
- У каждого паттерна есть README: когда использовать, когда не использовать, плюсы, минусы, стоимость поддержки.
- Production-вариант не обязан быть “идеальным”; он показывает компромисс.
- Если `if` проще и понятнее, паттерн не нужен.
- DDD/CQRS/Messenger добавляются только там, где появилась реальная причина.

## Первый набор

| Паттерн | Сценарий | Главная проблема |
|---------|----------|------------------|
| Strategy | расчет скидок заказа | рост количества бизнес-правил |
| Factory | создание платежного метода | размазывание `new` и `match` по приложению |
| Observer | реакции на `OrderCreated` | независимые side effects после заказа |
| Chain of Responsibility | валидация заказа перед оплатой | рост независимых проверок и разные failure policies |
| Decorator | отправка писем с логированием, метриками и защитой от дублей | cross-cutting логика расползается по сервису |
| Messenger | асинхронные side effects после заказа | checkout ждет письма и счета, падает вместе с ними |
| CQRS | разделение записи и чтения заказов | отчеты конфликтуют с инвариантами write-модели |
| Legacy refactoring | путь от толстого контроллера к production-модулю | checkout разросся и не тестируется по частям |

## Запуск

Через Docker:

```bash
make build
make install
make check
```

Docker-контур использует PHP 8.3 CLI и является основным способом проверки проекта.

Локально:

```bash
composer dump-autoload
composer check
```

## Quality gates

- `composer lint` — syntax check всех PHP-файлов.
- `composer cs:check` — проверка форматирования PHP-CS-Fixer.
- `composer cs` — автоматическое форматирование.
- `composer analyse` — PHPStan на максимальном уровне.
- `composer smoke` — быстрый production-flow сценарий.

Через Docker доступны те же проверки:

- `make cs`
- `make cs-check`
- `make analyse`
- `make smoke`
- `make check`

## CI

CI описан через GitHub Actions:

```text
.github/workflows/ci.yml
```

Pipeline собирает Docker image на PHP 8.3 и запускает `composer check`.

## Kubernetes

Kubernetes-контур лежит в `deploy/k8s/` и намеренно оформлен как `Job`, а не `Deployment`: у проекта пока нет HTTP-сервиса.

```bash
make k8s-build
make k8s-check
```

Для `kind`/`minikube` локальный image нужно загрузить в cluster:

```bash
make k8s-load-kind
make k8s-load-minikube
```

## SQL-сценарии

Индексы, блокировки и конкурентные сценарии на настоящей PostgreSQL — см. `sql/README.md`.

```bash
make sql
```

# Contributing

## Как добавлять новый пример

1. Начинай с бизнес-проблемы, а не с названия паттерна.
2. Используй структуру `1_bad / 2_simple / 3_production`.
3. В `README.md` явно опиши:
   - когда использовать;
   - когда не использовать;
   - плюсы и минусы;
   - production trade-off;
   - стоимость поддержки.
4. Production-вариант должен показывать цену инфраструктуры: контракт, registry, pipeline, конфигурацию или failure policy.
5. Если простое решение лучше паттерна, покажи это в `2_simple`.

## Проверка

Перед завершением задачи:

```bash
make check
```

Если менялся PHP-код и `cs:check` показывает diff:

```bash
make cs
make check
```

Локальные Composer-команды допустимы, но Docker-контур считается основным: он фиксирует PHP 8.3 и убирает расхождения между машинами.

## Docker

Базовый цикл:

```bash
make build
make install
make check
```

Для ручной отладки внутри контейнера:

```bash
make shell
```

## CI и Kubernetes

CI запускает тот же quality gate через Docker image:

```bash
composer check
```

Kubernetes-контур нужен как учебный пример запуска одноразовой проверки:

```bash
make k8s-build
make k8s-check
```

Не добавляй `Deployment` без реального HTTP/worker runtime. Для текущего состояния проекта корректная Kubernetes-единица — `Job`.

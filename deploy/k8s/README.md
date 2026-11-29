# Kubernetes

Учебный Kubernetes-контур для `architecture-lab`.

Это не production deployment: в проекте пока нет HTTP-сервиса, ingress, БД, очередей или workers. Поэтому Kubernetes представлен как `Job`, который запускает quality gate `composer check` внутри image с PHP 8.3.

## Запуск

Нужен локальный Kubernetes-кластер: Docker Desktop Kubernetes, kind, minikube или аналог.

```bash
make k8s-build
make k8s-check
```

`make k8s-check` сначала проверяет активный кластер через `kubectl cluster-info`. Если кластера нет, команда завершится до применения manifest-ов.

Для Docker Desktop Kubernetes достаточно `make k8s-build`: локальный image доступен кластеру напрямую.

Для `kind` после сборки нужно загрузить image в cluster:

```bash
make k8s-build
make k8s-load-kind
make k8s-check
```

Для `minikube`:

```bash
make k8s-build
make k8s-load-minikube
make k8s-check
```

## Что проверяет Job

```bash
composer check
```

Внутри `composer check`:

- `composer validate --strict`
- syntax lint
- PHP-CS-Fixer dry-run
- PHPStan
- smoke-сценарий

## Почему не Deployment

Deployment сейчас был бы имитацией production: нечего слушать по HTTP, нечего масштабировать, нет readiness/liveness checks. Когда появится Symfony API, worker или queue-сценарий, Kubernetes-контур можно расширить до `Deployment`, `Service`, `ConfigMap`, `Secret` и отдельных worker `Job/CronJob`.

# architecture-lab

[![CI](https://github.com/fedorlabs/architecture-lab/actions/workflows/ci.yml/badge.svg)](https://github.com/fedorlabs/architecture-lab/actions/workflows/ci.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4.svg)](Dockerfile)

[Русская версия](README.ru.md)

An architecture sandbox on PHP 8.3: real business scenarios, solution evolution and trade-offs — not a pattern catalog for the sake of patterns.

## Idea

A pattern appears here only after a problem:

1. `1_bad` — the code still works, but no longer scales.
2. `2_simple` — the minimal fix without extra architecture.
3. `3_production` — closer to a real project: DI, registries, configuration, explicit contracts.

This makes it easier to see why the solution emerged, where it helps and what price it adds.

## Structure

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

## Example rules

- The business scenario matters more than the pattern name.
- Every pattern has a README: when to use, when NOT to use, pros, cons, maintenance cost.
- The production variant is not required to be "ideal"; it shows the compromise.
- If an `if` is simpler and clearer, no pattern is needed.
- DDD/CQRS/Messenger are added only where a real reason appeared.

Note: pattern READMEs and code comments are intentionally written in Russian —
the project is a learning sandbox for a Russian-speaking audience.

## Pattern catalog

| Pattern | Scenario | Core problem |
|---------|----------|--------------|
| Strategy | order discount calculation | growing number of business rules |
| Factory | payment method creation | `new` and `match` scattered across the app |
| Observer | reactions to `OrderCreated` | independent side effects after checkout |
| Chain of Responsibility | order validation before payment | growing independent checks with different failure policies |
| Decorator | mail sending with logging, metrics and deduplication | cross-cutting logic spread across the service |
| Messenger | async side effects after checkout | checkout waits for mail and invoices, fails with them |
| CQRS | separating order writes and reads | reports conflict with write-model invariants |
| Legacy refactoring | path from a fat controller to a production module | checkout grew untestable piece by piece |

## Running

Via Docker:

```bash
make build
make install
make check
```

The Docker setup uses PHP 8.3 CLI and is the primary way to verify the project.

Locally:

```bash
composer dump-autoload
composer check
```

## Quality gates

- `composer lint` — syntax check of all PHP files.
- `composer cs:check` — PHP-CS-Fixer formatting check.
- `composer cs` — automatic formatting.
- `composer analyse` — PHPStan at max level.
- `composer smoke` — a quick production-flow scenario.

The same checks are available via Docker:

- `make cs`
- `make cs-check`
- `make analyse`
- `make smoke`
- `make check`

## CI

CI is defined in GitHub Actions:

```text
.github/workflows/ci.yml
```

The pipeline builds a PHP 8.3 Docker image and runs `composer check`.

## Kubernetes

The Kubernetes setup lives in `deploy/k8s/` and is intentionally shaped as a `Job`, not a `Deployment`: the project has no HTTP service yet.

```bash
make k8s-build
make k8s-check
```

For `kind`/`minikube` the local image must be loaded into the cluster:

```bash
make k8s-load-kind
make k8s-load-minikube
```

## SQL scenarios

Indexes, locking and concurrency scenarios on real PostgreSQL — see `sql/README.md`.

```bash
make sql
```

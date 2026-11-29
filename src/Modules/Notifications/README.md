# Notifications

## Назначение

Модуль уведомлений пока минимальный: хранит side effects для Observer-примеров.

## Инварианты

- `NotificationLog` используется как in-memory test double, а не как production-хранилище.
- Реальные отправки email/push/analytics будут добавляться через отдельные subscribers/decorators.

## Связи

- `Observer` пишет аудит через `AuditLogSubscriber`.
- `Decorator` оборачивает mail-сервис логированием, метриками и защитой от дублей, транспорт пишет в тот же лог.

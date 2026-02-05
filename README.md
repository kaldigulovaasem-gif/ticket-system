# Ticket System (Laravel)


Простое веб-приложение для учёта заявок (ticket / request system),
реализованное в рамках тестового задания.

Пользователи могут создавать заявки, а менеджеры и администраторы —
просматривать и обрабатывать их, оставляя ответы.

---

## Стек технологий

- PHP 8.3
- Laravel 12
- Blade
- Tailwind CSS
- SQLite (для простоты локального запуска)
- Laravel Breeze (аутентификация)

---

## Установка и запуск проекта

```bash
git clone https://github.com/kaldigulovaasem-gif/ticket-system.git
cd ticket-system
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
После этого приложение будет доступно по адресу:
http://127.0.0.1:8000
Архитектура проекта

Приложение построено по архитектурному паттерну MVC.
Логика разделена на контроллеры, модели и представления (Blade).

Аутентификация реализована с помощью Laravel Breeze.
Доступ к заявкам ограничен middleware auth.
Для пользователей предусмотрены роли (admin, manager, user),
которые используются для разграничения доступа и бизнес-логики.

Заявки (tickets) и ответы (replies) связаны отношениями Eloquent ORM.
Возможные улучшения в продакшене

Использование Policies и Gates для более гибкого управления доступом

Уведомления (email / in-app notifications)

Расширенное логирование действий пользователей

Docker-конфигурация для деплоя

Покрытие бизнес-логики тестами
admin@test.com / 123456
manager@test.com / 123456
user@test.com / 123456

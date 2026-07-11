# Team Task Manager API

## Setup

Required runtime:

- PHP 8.3
- Composer
- MySQL 8

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Update `.env` if your MySQL credentials differ:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=team_task_manager
DB_USERNAME=root
DB_PASSWORD=

FRONTEND_URL=http://localhost:3000
```

## Test Accounts

The seeder creates:

- Admin: `admin@example.com` / `password`
- User: `user@example.com` / `password`

## Endpoints

- `GET /api/ping`
- `POST /api/login`
- `GET /api/me`
- `POST /api/logout`
- `GET /api/users`
- `GET /api/tasks?status=todo&assigned_to=1&search=Build&per_page=15`
- `GET /api/tasks/{task}`
- `POST /api/tasks`
- `PUT /api/tasks/{task}`
- `DELETE /api/tasks/{task}`

## Authorization Rules

- `admin` can list, create, update, and delete all tasks.
- `user` can list only tasks assigned to themselves.
- `user` can create, update, and delete only tasks assigned to themselves.
- Deletes are soft deletes.

## Notes

- `GET /api/tasks` uses pagination, eager loads the assignee, and supports prefix title search.
- `status` is constrained to `todo`, `in_progress`, or `done`.
- `assigned_to` is a foreign key to `users.id`.
- Tasks use soft deletes so accidental deletions can be recovered or reviewed later. A future scheduled command can permanently purge soft-deleted tasks after a retention period.
- API validation is handled by Form Requests in `app/Http/Requests`.
- Business and query logic is kept out of controllers and lives in `app/Services`.
- Services use a simple `Service::getInstance()` pattern and keep query/business logic out of controllers.
- Task responses intentionally include only `id`, `title`, `description`, `status`, `assigned_to`, compact `assignee`, and `due_date`.
- Task list responses use compact pagination: `current_page`, `per_page`, `total`, and `last_page`.
- Written answers in `ANSWERS.md`.

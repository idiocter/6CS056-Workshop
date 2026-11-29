# Workshop 3 · Laravel REST API

The Training Institute app serves the existing Blade pages and a JSON API for students and courses. Both use the same database and validation rules.

## Local setup

Use PHP 8.4.1 or newer within PHP 8, Composer, and MySQL. Create a MySQL database named `workshop3` and give the local `laravel` user access to it. From this folder, install dependencies and create the local configuration.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set `DB_PASSWORD` in `.env` to the password for your local MySQL user. In DBeaver, connect to `127.0.0.1:3306` using the same database and account.

```bash
php artisan migrate
php artisan serve
```

Open the [Blade app](http://127.0.0.1:8000). Its stylesheet is served from `public/css/app.css`.

## API

The same five routes are available under `/api/students` and `/api/courses`.

| Method | Path suffix | Response |
| --- | --- | --- |
| GET | collection | 200 with a JSON list |
| POST | collection | 201 with the created record |
| GET | `/{id}` | 200 with the requested record |
| PUT or PATCH | `/{id}` | 200 with the updated record |
| DELETE | `/{id}` | 204 with an empty body |

Send JSON for writes and include all required fields on updates, including PATCH. Validation errors return 422 and unknown records return 404. The API is for local coursework with sample records and uses unauthenticated routes.

```bash
php artisan route:list --path=api
php artisan test
```

See the [API test report](docs/api-test-report.md) for request payloads and captured responses.

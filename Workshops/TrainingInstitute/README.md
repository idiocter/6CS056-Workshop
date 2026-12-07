# Workshop 4 · Authentication and course ownership

The Training Institute app uses session authentication for Blade pages. Users manage their own courses. Admins can manage any course.

## Local setup

Use PHP 8.4.1 or newer within PHP 8, Composer, and MySQL. Create a MySQL database named `workshop4` and give the local `laravel` user access to it. From this folder, install dependencies and create the local configuration.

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

Open the [Blade app](http://127.0.0.1:8000/register) to create an account. Each account starts with the `user` role.

Set `WORKSHOP_ADMIN_PASSWORD` in your local `.env` and run `php artisan db:seed` after migrating. The seeder creates the administrator account at `admin@example.com`; the User model hashes the supplied password.

```bash
php artisan test
```

See the [Word test report](docs/workshop-4-test-report.docx) for screenshots and results.

# Workshop 5 · Dashboard search and pagination

The Training Institute app uses session authentication for Blade pages. Users manage their own courses. Admins can manage any course.

## Workshop branches

This branch continues the training institute application in `Workshops/TrainingInstitute`, the shared directory for Workshop 5 and future workshops. Start the next workshop from this branch and keep editing that directory.

```bash
git fetch origin
git switch -c Workshop6 origin/Workshop5
cd Workshops/TrainingInstitute
```

## Dashboard search

The Courses dashboard searches course names and applies the same visibility rules as the course list. The Students dashboard loads records with Fetch, searches student names, and shows 10 records per page. Both searches debounce input, cancel obsolete requests and display errors.

`GET /courses/search?search=laravel` and `GET /students/data?search=student&page=1` use the signed-in browser session. They return JSON records. JavaScript fills row templates and renders the results and pagination.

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

For the prior workshop, see the [Word test report](docs/workshop-4-test-report.docx) for screenshots and results.

See the [Workshop 5 browser test report](docs/workshop-5-test-report.pdf) for screenshots.

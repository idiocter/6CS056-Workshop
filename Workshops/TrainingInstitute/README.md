# Workshop 5 · Dashboard search and pagination

The Training Institute app uses session authentication for Blade pages and Sanctum tokens for the JSON API. Users manage their own courses. Admins can manage any course.

## Workshop branches

This branch continues the training institute application in `Workshops/TrainingInstitute`, the shared directory for Workshop 5 and future workshops. Start the next workshop from this branch and keep editing that directory.

```bash
git fetch origin
git switch -c Workshop6 origin/Workshop5
cd Workshops/TrainingInstitute
```

## Dashboard search

The Courses dashboard searches course names and applies the same visibility rules as the course list. The Students dashboard loads records with Fetch, searches names, email addresses and phone numbers, and shows 10 records per page. Both searches debounce input, cancel obsolete requests and display errors.

`GET /courses/search?search=laravel` and `GET /students/data?search=student&page=1` use the signed-in browser session. They return JSON records and render the table rows with Blade so that the initial list and asynchronous results share the same markup and actions.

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

To test admin access locally, register a separate test account, then set its role in DBeaver.

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.test';
```

Courses carried over from a database that predates ownership remain available to admins.

## API

In Postman, send `POST http://127.0.0.1:8000/api/tokens` with `Accept: application/json` and a JSON body containing the registered account's `email`, `password`, and a `device_name` such as `Postman`. The response returns HTTP 201 and a `token` field. Paste that value under **Authorization → Bearer Token** for requests to `/api/students` or `/api/courses`.

Try a `GET /api/courses` with the token for HTTP 200, then send the same request without it for HTTP 401.

The same five CRUD routes are available under both resources.

| Method | Path suffix | Response |
| --- | --- | --- |
| GET | collection | 200 with a JSON list |
| POST | collection | 201 with the created record |
| GET | `/{id}` | 200 with the requested record |
| PUT or PATCH | `/{id}` | 200 with the updated record |
| DELETE | `/{id}` | 204 with an empty body |

Send JSON for writes and include all required fields on updates, including PATCH. Validation errors return 422, requests to another user's course return 403, and unknown records return 404.

```bash
php artisan route:list --path=api
php artisan test
```

For the prior workshop, see the [Word test report](docs/workshop-4-test-report.docx) for screenshots and results.

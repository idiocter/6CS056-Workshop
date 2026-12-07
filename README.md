# Advanced Full Stack Development

The workshops develop one Laravel application in `Workshops/TrainingInstitute`. Each workshop has its own Git branch. The `main` branch includes the Workshop 5 version of the application and the tutorials.

```text
Adv_Fullstack/
├── Tutorials/
│   ├── Tutorial-1/
│   ├── Tutorial2/
│   └── Tutorial3-Starter/
└── Workshops/
    └── TrainingInstitute/
```

[Training Institute setup and documentation](Workshops/TrainingInstitute/README.md)

## Production deployments

- [Workshop 1](https://workshop-1-production.up.railway.app)
- [Workshop 2](https://workshop-2-production.up.railway.app)

Both applications run on Railway's Free plan. They use one MySQL service with isolated table prefixes: `w1_` for Workshop 1 and `w2_` for Workshop 2. Free services sleep when idle, so the first request can take a few seconds.

## Local setup

This Mac uses native PHP, Composer and MySQL. DBeaver is the database client. Confirm the commands are available before starting:

```bash
php --version
composer --version
brew services list
```

If MySQL is stopped, run:

```bash
brew services start mysql@8.4
```

## Create a project

Run the creator from the repository root. The project name determines its folder:

```bash
./laravel-create.sh Tutorial4 --blade
```

This command creates `Tutorials/Tutorial4`. For continuing the training institute application, use the workshop branch workflow below. The script also works when called from another directory because it resolves the repository root from its own location.

Available choices are `--blade`, `--vite`, `--react`, `--vue`, `--svelte` and `--livewire`. Leave the choice out to use the interactive menu.

Start a project with:

```bash
cd Workshops/TrainingInstitute
php artisan serve
```

For a project that uses frontend assets, run `npm install` once and use `npm run dev` in another terminal.

## MySQL and DBeaver

Use a separate database for each project. A typical Laravel `.env` configuration on this Mac is:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=workshop3
DB_USERNAME=laravel
DB_PASSWORD=laravel
```

Create the database before migrating, then run:

```bash
php artisan migrate
```

In DBeaver, create a MySQL connection using host `localhost`, port `3306`, username `laravel`, password `laravel`, and the database name from that project's `.env` file. `.env` files are local and must not be committed.

## Git workflow

All workshop branches use `Workshops/TrainingInstitute`. Workshop 2 continues Workshop 1, Workshop 3 adds the REST API to Workshop 2, and Workshop 4 follows the separate authentication track described in its brief. Workshop 5 continues Workshop 4. Start future enhancements from the latest completed workshop branch.

To start Workshop 6 after completing Workshop 5:

```bash
git fetch origin
git switch -c Workshop6 origin/Workshop5
cd Workshops/TrainingInstitute
# Make and test the Workshop 6 changes here.
git add -- .
git commit -m "Complete Workshop 6"
git push -u origin Workshop6
```

Push each workshop to its own branch. Continue subsequent workshops from the latest completed workshop branch.

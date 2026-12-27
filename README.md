# Workopia

Local Docker stack for Laravel: Nginx, PHP-FPM 8.5, PostgreSQL, Redis, and Adminer.

Application code lives in `app/`. Nginx serves the site from `app/public`.

## Ready services

- HTTP: [http://localhost](http://localhost)
- HTTPS: [https://localhost](https://localhost) (self-signed certificate; the browser will warn)
- Adminer: [http://localhost:88](http://localhost:88)
- PostgreSQL from the host: `localhost:5432`
- Redis from the host: `localhost:6379`
- Laravel mail is written to `mailtodisk/*.eml`

`app/` is empty until Laravel is installed, so the homepage will work only after the project is created.

## First start

1. Copy the env files. Adjust `UID` / `GID` if needed (`id -u`, `id -g`):

```bash
cp .env.example .env
cp local/.env.example local/.env
```

2. Build and start the containers:

```bash
docker compose up -d --build
```

`local/.env.example` leaves `APP_KEY` empty. Generate it after Laravel is installed, see below.

## Composer and a blank Laravel project

Composer is already installed in the `phpfpm` container.

### VS Code task

1. Copy the env files if you have not already:

```bash
cp .env.example .env
cp local/.env.example local/.env
```

2. In VS Code / Cursor run **Terminal → Run Task… → Laravel: create project**.

The task starts the stack, creates Laravel in `app/`, lets Laravel overwrite `local/.env`, generates `APP_KEY` when it is empty, and runs migrations. Server settings such as database and Redis stay in the root `.env` and override the Laravel file.

### Manual install

Run these commands from the repository root.

`/app` must be empty for `create-project`. `local/.env` is mounted as `/app/.env`, so comment that volume out first:

1. In `docker-compose.yml`, comment out:

```yaml
# - ./local/.env:/app/.env:cached
```

2. Recreate the PHP container:

```bash
docker compose up -d phpfpm
```

3. Create a blank Laravel project in `app/`:

```bash
docker compose exec phpfpm composer create-project laravel/laravel .
```

4. Restore the `local/.env` mount and recreate the stack:

```bash
docker compose up -d
```

5. Generate `APP_KEY`. This writes the key into `/app/.env`, which is `local/.env` on the host:

```bash
docker compose exec phpfpm php artisan key:generate
```

If Laravel is not installed yet, you can generate a key with PHP and paste it into `local/.env` as `APP_KEY=...`:

```bash
docker compose exec phpfpm php -r "echo 'base64:'.base64_encode(random_bytes(32)), PHP_EOL;"
```

6. Check the app and run migrations:

```bash
docker compose exec phpfpm php artisan --version
docker compose exec phpfpm php artisan migrate
```

Then open [http://localhost](http://localhost).

Use Composer later like this:

```bash
docker compose exec phpfpm composer install
docker compose exec phpfpm composer require vendor/package
docker compose exec phpfpm php artisan list
```

Laravel frontend assets need Node.js on the host or a separate container. The PHP image does not include Node.

```bash
cd app
npm install
npm run build
```

## Useful commands

```bash
docker compose ps
docker compose logs -f nginx phpfpm
docker compose exec phpfpm php -m
docker compose exec postgres psql -U beta -d beta
docker compose down
```

Stop the stack and delete database data:

```bash
docker compose down -v
```

## Env files

| File | Purpose |
| --- | --- |
| `.env` | Server values: Compose, UID/GID, database, Redis, mail transport, `APP_URL` |
| `local/.env` | Laravel application env. The create-project task overwrites this file |

Neither file is committed. The repository keeps only `.env.example` and `local/.env.example`.

Keep connection settings in the root `.env`: which database, host, credentials, Redis, and mail disk path. Compose uses them for Postgres and injects them into `phpfpm`. Laravel prefers those environment variables over `/app/.env`, so a fresh Laravel `.env` can overwrite `local/.env` without losing the Docker database or Redis location.

`local/.env` is mounted into the container as `/app/.env`.

## Mail

`MAIL_MAILER=sendmail` calls `/usr/local/bin/phpmailer`. The script stores messages in `/mails`, which is `mailtodisk/` on the host.

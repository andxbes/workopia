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

1. Copy the root env file. Adjust `UID` / `GID` if needed (`id -u`, `id -g`):

```bash
cp .env.example .env
touch local/.env
```

2. Generate local HTTPS certificates if they are missing, then start the containers:

```bash
bash local/generate-certs.sh
docker compose up -d --build
```

Nginx will not start without `nginx/certs/server.crt` and `nginx/certs/server.key`. These files are generated locally and are not committed.

`local/.env` stays empty until Laravel is installed. `APP_KEY` is generated into that file during install. Do not put `APP_KEY` in the root `.env`: Docker would inject it and Laravel would ignore the generated key.

## Composer and a blank Laravel project

Composer is already installed in the `phpfpm` container.

### VS Code task

1. Copy the root env file if you have not already:

```bash
cp .env.example .env
```

2. In VS Code / Cursor run **Terminal → Run Task… → Laravel: create project**.

The task generates local HTTPS certificates if needed, starts the stack, creates an empty `local/.env` if needed, installs Laravel in `app/`, copies `local/vite.config.js` over Laravel's default Vite config, lets Laravel write its `.env` over `local/.env`, generates `APP_KEY` when it is empty, and runs migrations. All other settings stay in the root `.env` and override the Laravel file.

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
cp local/vite.config.js app/vite.config.js
cp .nvmrc app/.nvmrc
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

Laravel frontend assets need Node.js 20.19+ or 22.12+ on the host. The PHP image does not include Node. The repo has `.nvmrc` for Node 24.

`local/vite.config.js` is the Docker-aware Vite config. The create-project script copies it to `app/vite.config.js`. It points Vite at the repo root `.env`, listens on `localhost:5173`, allows CORS from `http://localhost` and `https://localhost`, and refreshes the browser when Blade files change.

```bash
cd app
nvm use
npm install
npm run dev
```

Keep `npm run dev` running and open [http://localhost](http://localhost) or [https://localhost](https://localhost). Blade, CSS, and JS changes refresh in the browser while the Vite server is running. For a static production build:

```bash
cd app
nvm use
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
| `.env` | All shared settings: Compose, app defaults, database, Redis, mail |
| `local/.env` | Empty until install. Laravel writes `APP_KEY` and its own `.env` here |

Neither file is committed. The repository keeps `.env.example` and an empty `local/.env.example`.

`local/.env` must exist as a file before `docker compose up`, otherwise Docker may create a directory with that name. The create-project task runs `touch local/.env` automatically.

Compose injects the root `.env` into `phpfpm`. Laravel prefers those environment variables over `/app/.env`. Keep `APP_KEY` only in `local/.env`.

## Mail

`MAIL_MAILER=sendmail` calls `/usr/local/bin/phpmailer`. The script stores messages in `/mails`, which is `mailtodisk/` on the host.


## Add Controller 
```
php artisan make:controller JobController

php artisan make:controller JobController --resource
```

## Add Component 
```
php artisan make:component Header
```

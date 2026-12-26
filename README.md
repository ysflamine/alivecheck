# AliveCheck

[English](README.md) | [Español](README.es.md)

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4.1%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Tests](https://github.com/ysflamine/alivecheck/actions/workflows/tests.yml/badge.svg)](https://github.com/ysflamine/alivecheck/actions/workflows/tests.yml)
[![Live Demo](https://img.shields.io/badge/Live_Demo-Open-28a745?style=flat-square&logo=firefox)](https://alivecheck.duckdns.org/)

AliveCheck is a lightweight, self-hosted application for monitoring HTTP and HTTPS services. It records the latest status and response time, supports manual checks, and can run scheduled checks every minute.

> **Public demo:** The shared demo login is `admin` / `alivecheck`. This account is for demonstration only; its data is shared and may be reset. Do not reuse these credentials for your own installation.
>
> Checks are sent from the AliveCheck server, not from the visitor's browser. A local or private address can only be monitored when the server running AliveCheck can reach it. Do not use the public demo to check private network targets.

## Features

- Create, list, edit, and delete monitored services.
- Manually check a service from the dashboard.
- Schedule automatic checks every minute through Laravel's task scheduler.
- Display the latest status, last check time, and response latency.
- Color-code latency: green below 500 ms, yellow from 500 to 1,999 ms, and red at 2,000 ms or more. A failed connection is shown as no response.
- Refresh the dashboard every 60 seconds.
- Protect service management with an admin login, CSRF protection, server-side validation, and login rate limiting.

AliveCheck currently stores only each service's latest result; it does not provide historical uptime charts or notifications.

## Tech stack

| Technology | Version / notes |
|---|---|
| PHP | 8.4.1 or later |
| Laravel | 13.x |
| Database | SQLite by default; MySQL/MariaDB can be configured |
| Bootstrap | 5.3.3 |
| Bootstrap Icons | 1.11.3 |
| Web server | Nginx (deployment example) |

## Requirements

- PHP 8.4.1+
- Composer
- SQLite PDO extension for the default database and test configuration
- Node.js is not required for the current interface

## Local installation

1. Clone the repository and install PHP dependencies:

   ```bash
   git clone https://github.com/ysflamine/alivecheck.git
   cd alivecheck
   composer install
   ```

2. Create the environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Configure the admin account in `.env`:

   ```env
   ADMIN_USER=admin
   ADMIN_PASS='$2y$12$replace-this-with-your-bcrypt-hash'
   ```

   `ADMIN_PASS` must be a bcrypt hash, not a plain-text password. Generate one with:

   ```bash
   php artisan tinker
   ```

   Then, in Tinker:

   ```php
   Hash::make('your-strong-password');
   ```

   Copy the resulting hash into `ADMIN_PASS`.

4. Configure the database. The example environment uses SQLite by default. To use MySQL or MariaDB, set the corresponding `DB_*` values in `.env`.

5. Run migrations and optionally seed sample services:

   ```bash
   php artisan migrate --seed
   ```

   The seeder creates ten sample services.

6. Start the local server:

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000` and sign in with the admin credentials configured above.

## Scheduled monitoring

The scheduler checks all services every minute. For local development, run this in a separate terminal:

```bash
php artisan schedule:work
```

In production, configure the system cron to run Laravel's scheduler once per minute:

```cron
* * * * * cd /var/www/alivecheck && php artisan schedule:run >> /dev/null 2>&1
```

The dashboard refreshes every 60 seconds, but automatic checks only run while the scheduler is active.

## Tests

Run the test suite locally:

```bash
php artisan test --testdox
```

GitHub Actions runs the tests on pushes and pull requests to `main`.

## Production deployment notes

- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Configure a unique application key, admin credentials, and production database in `.env`. Never commit `.env`.
- Install production dependencies and run migrations:

  ```bash
  composer install --no-dev --optimize-autoloader
  php artisan migrate --force
  php artisan config:cache
  ```

- Configure Nginx's document root to point to the application's `public/` directory and connect it to PHP-FPM.
- Allow the web-server user to write to `storage/` and `bootstrap/cache/`; application source files should not need to be writable by the web server.
- Configure the system cron for the Laravel scheduler as shown above.
- Because checks originate from the server, deploy public instances with appropriate network isolation and avoid checking private network targets from a publicly accessible demo.

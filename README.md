# PszichologusV2

A Hungarian psychologist website and content-management application built with Laravel, Livewire, Filament, and Tailwind CSS.

## Features

- Public website with a configurable home page, static pages, navigation menus, theme switching, and SEO metadata.
- Published articles with images, links, and individual article pages.
- Programs with public details, authenticated subscription and unsubscription, calendar links, and notification emails.
- Contact form that stores enquiries and sends notifications to the visitor and administrators.
- Visitor reviews, including ratings and image attachments, with moderation and email notifications.
- User registration, login, password reset, email verification, profile management, and role/permission management.
- Filament admin panel at `/admin` for managing content, users, media, menus, programs, reviews, service costs, and SEO.
- User account area at `/home`.
- Laravel Pulse monitoring, sitemap generation, and database/file backup commands.
- Queued email notifications backed by the database queue driver.

## Requirements

- PHP 8.4 with the SQLite and ZIP extensions
- [Composer](https://getcomposer.org/)
- Node.js and npm

The default local configuration uses SQLite. MySQL or another Laravel-supported database can be used by updating the database variables in `.env`.

## Installation

1. Install PHP dependencies and frontend packages:

   ```bash
   composer install
   npm install
   ```

2. Create the local environment file and application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Create the SQLite database, then migrate and seed it:

   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

4. Create the public storage symlink and compile assets for a non-watch setup:

   ```bash
   php artisan storage:link
   npm run build
   ```

The default seeder creates `test@example.com`. Check the seeder or reset the account password before using it to access protected areas.

Configure the `MAIL_*` settings in `.env` when you want to deliver the application’s contact, review, registration, and program-subscription emails.

## Development server

Run all local development processes together:

```bash
composer run dev
```

This starts:

- the Laravel server at `http://localhost:8000`;
- a queue worker for the `default` queue; and
- Vite’s asset-development server with hot reloading.

Keep this command running while developing features that dispatch emails or other queued work. Use `Ctrl+C` to stop all three processes.

To run the processes separately instead:

```bash
php artisan serve
php artisan queue:work --queue=default --tries=1 --timeout=60 -v
npm run dev
```

## Octane with RoadRunner

Laravel Octane is installed and defaults to the RoadRunner server. The RoadRunner CLI is included as a Composer dependency, so `composer install` provides `vendor/bin/rr`.

Start the application with long-lived RoadRunner workers:

```bash
php artisan octane:start --server=roadrunner --host=127.0.0.1 --port=8000 --watch
```

Open `http://127.0.0.1:8000` in your browser. Run Vite separately during frontend development:

```bash
npm run dev
```

Useful Octane commands:

```bash
php artisan octane:status
php artisan octane:reload
php artisan octane:stop
```

The supplied `.rr.yaml` is empty; Octane uses its generated default RoadRunner configuration. Add RoadRunner-specific settings there only when custom worker or HTTP-server behaviour is needed, then pass it explicitly:

```bash
php artisan octane:start --server=roadrunner --rr-config=.rr.yaml
```

Because Octane workers stay in memory, reload them after changes that are not picked up by `--watch`, especially changes to configuration, service providers, or environment variables. Do not keep request-specific state in singleton services.

For the complete local stack with Octane, use separate terminals:

```bash
php artisan octane:start --server=roadrunner --watch
php artisan queue:work --queue=default --tries=1 --timeout=60 -v
npm run dev
```

## Useful commands

```bash
# Run the test suite
php artisan test --compact

# Format PHP code
vendor/bin/pint --format agent

# Generate the public sitemap
php artisan app:generate-sitemap

# Run backups
php artisan app:backup
php artisan app:backup-only-db
php artisan app:backup-only-files
php artisan app:backup-clean
```

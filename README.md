# JonGallery

A lightweight image & video gallery platform.

Quick local run (Windows, XAMPP)

1. Ensure XAMPP Apache & MySQL are installed and running.
2. Copy `.env.example` to `.env` and set DB credentials and `ADMIN_PASSWORD`.
3. From project root run the helper PowerShell script:

```powershell
.\scripts\start.ps1
```

This will run migrations, seed an admin user (if `scripts/seed.php` exists), and start the PHP built-in server at `http://localhost:8000`.

Build Tailwind CSS (optional)

If you want a full Tailwind build instead of the placeholder stylesheet, install Node and run:

```bash
npm install
npm run build:css
```

This produces a compiled `public/assets/css/tailwind.css` from `src/input.css`.

If you prefer serving via Apache, copy the project to `C:\xampp\htdocs\JonGallery` and open `http://localhost/JonGallery`.


Requirements:
- PHP 8.2+
- MySQL/MariaDB
- Composer

To run locally using PHP built-in server:

1. Copy `.env.example` to `.env` and set DB credentials.
2. Create the database named in `.env`.
3. Run SQL migrations in `database/migrations/`.
4. Run `composer dump-autoload`.
5. Start the server from the `public` folder:

```bash
php -S localhost:8000 -t public
```

Open `http://localhost:8000`.

Common commands:

- Run migrations:

```bash
php scripts/migrate.php
```

- Create admin (requires ADMIN_PASSWORD in `.env`):

```bash
php scripts/seed.php
```

- Seed sample data (categories, test user):

```bash
php scripts/seed_data.php
```

- Run basic smoke tests:

```bash
php scripts/tests.php
```

Automated tests (PHPUnit):

1. Install PHPUnit (via Composer or PHAR).
2. Run:

```bash
vendor/bin/phpunit --configuration phpunit.xml
```

Note: PHPUnit is not included in this repo by default; install via Composer locally.

Notes:
- For development you can use the included minimal autoloader in `vendor/autoload.php` if you don't run `composer install`.
- Storage directories are under `storage/` and are protected from script execution via `.htaccess`.

Final delivery summary

Implemented features (version 1):

- Guest: homepage, public gallery, media details, search, categories, download (when allowed), register/login.
- User: secure registration/login, dashboard, upload images & videos, manage uploads, set visibility, favorites, profile edit, change password.
- Admin: dashboard, user management (suspend/activate/delete), media moderation (approve/reject/hide/delete), categories and tags management, reports review.
- Media engine: secure uploads with MIME validation, randomized storage filenames, thumbnails generation (GD), storage in filesystem, secure download endpoint with logging.
- Security: CSRF tokens, prepared statements (PDO), XSS-safe output (htmlspecialchars), basic security headers, storage protection (.htaccess), session handling.
- UX: responsive gallery grid, accessible markup, basic dark/light theme toggling persisted in localStorage.
- Dev tools: migration runner, seeders, smoke test script, PHPUnit scaffolding.

Remaining / future improvements (not in v1):

- Background jobs for heavy video-processing (transcoding), async thumbnailing for very large files.
- CDN or cloud storage integration.
- Email-based password reset flow with secure tokens.
- More thorough automated tests covering controllers and integration flows.
- Production asset pipeline (Tailwind build, JS bundling) for optimized CSS/JS.

If you want, I can now:

- Run through adding the password-reset flow and email templates.
- Add PHPUnit integration tests for controllers (requires a configured test DB).
- Build a minimal front-end asset pipeline with npm and Tailwind.


Backup instructions

- Database backup (MySQL):

```bash
mysqldump -u root -p jongellery > jongellery-backup-$(date +%F).sql
```

- Media files backup:

```bash
tar -czvf jongellery-media-backup-$(date +%F).tar.gz storage/media storage/thumbnails
```

Store database dump and media archive together; verify restores on a test system.


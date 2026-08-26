# CableLink CI3 + Modern Prototype

This project is a working copy of the supplied legacy CodeIgniter 3 website with the supplied modern HTML prototype integrated as CI3 views.

## What was added

- `application/controllers/Modern.php`
- `application/views/modern/layouts/*`
- `application/views/modern/pages/*`
- `assets/modern/*`
- modern clean/prototype/legacy route aliases in `application/config/routes.php`
- `.htaccess` for Apache clean URLs
- `router.php` for PHP's built-in development server

The existing legacy controllers, models, database config, uploads, and `/cadmin` admin area were retained.

## Run in XAMPP / Apache

1. Copy the project into `htdocs`, for example `htdocs/cablelink_ci3_modern`.
2. Import/use the same database expected by the original project.
3. Update `application/config/database.php` for your local database.
4. Ensure Apache `mod_rewrite` and `AllowOverride All` are enabled.
5. Open `http://localhost/cablelink_ci3_modern/`.

## Run using PHP's built-in server

From the project folder:

```bash
php -S localhost:8000 router.php
```

The original project autoloads its database, so valid database settings are still required.

## Public routes

- `/` or `/home`
- `/services`
- `/internet-plans`
- `/plans`
- `/channels`
- `/promos`
- `/advisories`
- `/get-connected`
- `/payment-facilities`
- `/offices`
- `/contact`
- `/careers`
- `/support`
- `/troubleshooting`
- `/about`
- `/privacy`
- `/terms`

The original prototype filenames such as `/cablelink_services.html` also work.

## Important production notes

- The modern application, career, and Auto Debit experiences still reflect the supplied prototype's integration limitations unless connected to approved production endpoints.
- The contact form is pointed to the existing `Contactus/leave_message` backend. That legacy endpoint returns JSON and depends on the original database/email configuration.
- Existing credentials and secrets from the legacy project were preserved so the project remains compatible, but they should be moved to environment configuration and rotated before public deployment.
- The old CodeIgniter 3 core and PHPExcel dependency may require upgrading for PHP 8 compatibility.

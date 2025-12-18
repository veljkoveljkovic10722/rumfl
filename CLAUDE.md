# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel 9 PHP web application running on XAMPP. It's a frontend-focused website with pages for home, about (autor), contact, and products.

## Common Commands

```bash
# Run development server
php artisan serve

# Run tests
php artisan test
# or
./vendor/bin/phpunit

# Run a single test file
php artisan test --filter=ExampleTest

# Database migrations
php artisan migrate

# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Frontend assets (Laravel Mix)
npm run dev       # Development build
npm run watch     # Watch for changes
npm run prod      # Production build
```

## Architecture

### Routes
- **Web routes** (`routes/web.php`): Frontend pages served by `FrontendController`
  - `/` - Home page
  - `/about` - About/Author page
  - `/contact` - Contact page
  - `/products` - Products page
- **API routes** (`routes/api.php`): Protected with Sanctum authentication

### Controllers
- `FrontendController` (`app/Http/Controllers/FrontendController.php`): Handles all public-facing pages, returns Blade views from `resources/views/client/`

### Views Structure
- `resources/views/layout.blade.php` - Main layout template
- `resources/views/common/` - Shared partials (head, nav, footer)
- `resources/views/client/` - Page-specific views (home, contact, products, autor)

### Key Packages
- Laravel Sanctum for API authentication
- Guzzle for HTTP client
- Laravel Mix for asset compilation (Bootstrap 5 via CDN)
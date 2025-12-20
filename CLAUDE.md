# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

<<<<<<< HEAD
This is a Laravel 9 PHP web application running on XAMPP. It's a frontend-focused website with pages for home, about (autor), contact, and products.
=======
This is a Laravel 9 PHP web application running on XAMPP. It's an e-commerce platform with a public frontend for browsing products and an admin panel for content management.
>>>>>>> 4bf729b (Drugi commit)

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
<<<<<<< HEAD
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
=======

**Web Routes** (`routes/web.php`):

Public pages served by `FrontendController`:
- `/` - Home page
- `/about` - About/Author page
- `/error` - Error page
- `/login`, `/register` - Authentication pages

Protected routes (require `logging` middleware):
- `/contact` - Contact page
- `/products` - Products listing with filters (resource routes via `ProductsController`)

Admin routes (require `admin` middleware, prefix `/admin`):
- `/admin` - Dashboard (`AdminController`)
- `/admin/products-admin` - Product management (`AdminProductsController`)
- `/admin/brands` - Brand management (`AdminBrandsController`)
- `/admin/categories` - Category management (`AdminCategoriesController`)
- `/admin/users` - User management (`AdminUserController`)
- `/admin/specifications` - Specification management (`AdminSpecificationController`)

**API Routes** (`routes/api.php`): Protected with Sanctum authentication

### Controllers

- `FrontendController` (`app/Http/Controllers/FrontendController.php`): Public pages and authentication (login, register, logout)
- `ProductsController`: Product listing with filtering, sorting, and pagination
- `Admin*Controller` classes: CRUD operations for admin panel resources

### Models

Located in `app/Models/`. Use raw query builder (`DB::table()`) rather than Eloquent ORM:
- `ProductModel` - Products with filtering (categories, brands, keyword), sorting, and pagination
- `UserModel` - User operations
- `BrandModel`, `CategoriesModel`, `SpecModel` - Supporting entities

### Middleware

- `AdminMiddleware` (`app/Http/Middleware/AdminMiddleware.php`): Checks `isAdmin` session flag
- `LoggingMiddleware` (`app/Http/Middleware/LoggingMiddleware.php`): Requires user login

### Views Structure

- `resources/views/layout.blade.php` - Client main layout
- `resources/views/admin/layout.blade.php` - Admin panel layout
- `resources/views/common/` - Shared partials (head, nav, footer)
- `resources/views/client/` - Public page views
- `resources/views/admin/pages/` - Admin CRUD views
- `resources/views/admin/common/` - Admin partials (header, sidebar, footer)

### Database

Schema and data available in `rumfl.sql`. Uses MySQL with tables for products, brands, categories, users, and specifications.

### Key Packages

- Laravel Sanctum for API authentication
- Guzzle for HTTP client
- Laravel Mix for asset compilation
- Bootstrap 5.3.0 via CDN (not compiled locally)
>>>>>>> 4bf729b (Drugi commit)

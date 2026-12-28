# Grossy Food City POS

A role-based Point of Sale (POS) inventory and customer management web application built for **Grossy Food City** with **Laravel 12**, **MySQL**, **Tailwind CSS**, and **Alpine.js**.

---

## Overview

Grossy Food City POS streamlines daily retail store operations by separating master-data administration from day-to-day counter and inventory tasks. Administrators manage users, product categories, and security oversight, while staff members handle inventory tracking and customer records through a clean, responsive dashboard.

---

## Key Features

### Authentication & Role-Based Access Control (RBAC)
- Session-based authentication using Laravel Breeze with custom login UI.
- Role separation between **Admin** and **Staff**, enforced via route middleware (`auth`, `admin`) and role-aware sidebar navigation.
- Public email password resets are disabled; account recovery and login events are monitored via database audit logs.
- Admin dashboard displays real-time overview metrics (Total Users, Stock Items, Customers, Logins Today) and a Recent User Logins feed.

### User Management *(Admin Only)*
- Full staff and admin account management (`/admin/users`).
- Role-based filtering (`All Roles`) and admin-controlled password resets.

### Category Management *(Admin Only)*
- Normalized `categories` table replacing hardcoded category strings.
- Full CRUD with slug generation, active/inactive status toggle, and status filtering.
- Safe deletion rules: categories linked to existing stock items are protected from accidental deletion.

### Stock & Inventory Management *(Admin & Staff)*
- Dynamic category assignment via foreign key (`stocks.category_id`).
- Live summary counters: **Total Items**, **In Stock**, **Low Stock**, and **Out of Stock**.
- Search by product name or SKU, and filter by category or stock level.
- Tracks SKU, unit, cost price, selling price (`unit_price`), quantity, reorder level, expiry date, optional product image, description, and active status.

### Customer Management *(Admin & Staff)*
- Customer records with phone, optional email/address, loyalty points, and active/inactive status.
- Supports nullable contact fields and status filtering for day-to-day store lookup.

### UI / UX
- Custom Tailwind CSS dashboard layout (`resources/views/layouts/pos.blade.php`) with a collapsible mobile sidebar, live clock, user dropdown menu, and flash status notifications.
- Typography powered by **Plus Jakarta Sans** and interactive states powered by **Alpine.js**.

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | PHP 8.4, Laravel 12 |
| **Authentication** | Laravel Breeze (Session Auth + RBAC Middleware) |
| **Database** | MySQL |
| **Frontend** | Blade, Tailwind CSS v3 (`@tailwindcss/forms`), Alpine.js |
| **Build Tool** | Vite |
| **Architecture** | Repository Pattern, Form Request Validation, Resource Controllers |

---

## Architecture Highlights

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/AdminCategoryController.php   # Admin-only category CRUD
│   │   └── Auth/AuthenticatedSessionController.php
│   └── Requests/Stock/                         # Store & Update stock validation
├── Models/                                     # User, Category, Stock, Customer
└── Repositories/
    ├── Contracts/StockRepositoryInterface.php
    └── Eloquent/StockRepository.php

database/
└── seeders/
    ├── DatabaseSeeder.php                      # Orchestrates base + env-guarded demo seeders
    ├── CategorySeeder.php                      # 10 normalized store categories
    ├── StockSeeder.php                         # 17 demo stock items (local/testing)
    └── CustomerSeeder.php                      # 10 demo customers (local/testing)

resources/
├── css/app.css                                 # Tailwind directives & custom select padding fix
└── views/
    ├── layouts/pos.blade.php                   # Main POS sidebar & header layout
    ├── admin/categories/                       # Category CRUD views
    └── welcome.blade.php                       # Landing page with Staff System Login modal
```

---

## Database Schema Summary

| Table | Key Columns | Relationships / Notes |
| :--- | :--- | :--- |
| `users` | `id`, `name`, `email`, `password`, `role` | `admin` or `staff` access levels |
| `categories` | `id`, `name`, `slug`, `description`, `is_active`, `created_by`, timestamps | Referenced by `stocks.category_id` |
| `stocks` | `id`, `sku`, `name`, `category_id`, `unit`, `cost_price`, `quantity`, `unit_price`, `reorder_level`, `expiry_date`, `is_active`, `image`, `description`, `created_by`, timestamps | Belongs to `Category` (`category_id`) |
| `customers` | `id`, `name`, `phone`, `email`, `address`, `loyalty_points`, `is_active`, `created_by`, timestamps | Supports nullable `email` & `address` |

---

## Route Overview

| Prefix / Path | Route Name(s) | Access | Purpose |
| :--- | :--- | :--- | :--- |
| `/` | — | Guest / Auth | Welcome page with login modal |
| `/login` | `login` | Guest | Login view |
| `/logout` | `logout` (`POST`) | Auth | Sign out |
| `/dashboard` | `dashboard` | Admin & Staff | Role-specific overview dashboard |
| `/admin/users` | `admin.users.*` | Admin only | Manage users & roles |
| `/admin/categories` | `admin.categories.*` | Admin only | Category CRUD (except `show`) |
| `/stocks` | `stocks.*` | Admin & Staff | Inventory CRUD, search & filters |
| `/customers` | `customers.*` | Admin & Staff | Customer directory & loyalty points |

---

## Local Setup & Installation

### Prerequisites
- PHP >= 8.4
- Composer
- Node.js & npm
- MySQL (e.g., XAMPP / local MySQL server)

### Steps

1. **Clone the repository**
   ```bash
   git clone <your-repository-url>
   cd <your-project-folder>
   ```

2. **Install PHP and frontend dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment variables**
   ```bash
   cp .env.example .env
   ```
   *(On Windows PowerShell, use `copy .env.example .env`.)*

   Update your MySQL database configuration in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=grossy
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate the application key**
   ```bash
   php artisan key:generate
   ```

5. **Create the database and run migrations with seeders**
   Ensure an empty MySQL database named `grossy` exists, then run:
   ```bash
   php artisan migrate --seed
   ```

6. **Build frontend assets**
   ```bash
   npm run build
   ```
   *(Or run `npm run dev` in a separate terminal during active development.)*

7. **Start the local development server**
   ```bash
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

*(If you run into stale route/view caches after pulling changes, execute `php artisan optimize:clear`.)*

---

## Seeders & Demo Data

All seeders are idempotent (`updateOrCreate()`), so running them multiple times will not create duplicate records.

- **`CategorySeeder`** — Seeds 10 standard store categories (`Groceries`, `Beverages`, `Dairy & Eggs`, `Bakery`, `Snacks & Confectionery`, `Spices & Condiments`, `Fresh Produce`, `Frozen Foods`, `Personal Care`, `Household`).
- **`StockSeeder`** *(runs only in `local` and `testing` environments)* — Seeds 17 realistic Sri Lankan Food City items covering:
  - **11 In Stock**, **3 Low Stock**, and **3 Out of Stock** items
  - **Expiring Soon**, **Expired**, and **Inactive** edge cases
  - `Household` is intentionally left with **0 linked items** so admins can test safe category deletion
- **`CustomerSeeder`** *(runs only in `local` and `testing` environments)* — Seeds 10 demo customers (**8 Active**, **2 Inactive**), varying loyalty points (`0`–`2100`), and nullable `email`/`address` cases.

To run demo seeders individually:
```bash
php artisan db:seed --class=StockSeeder
php artisan db:seed --class=CustomerSeeder
```

### Demo Accounts *(Local Only)*

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@grossy.com` | *Check `DatabaseSeeder.php`* |
| **Staff** | `staff@grossy.com` | *Check `DatabaseSeeder.php`* |

> **Security note:** Change all seeded credentials immediately before deploying to any shared or production environment. Demo seeders are automatically skipped outside `local` and `testing`.

---

## Screenshots

<!-- Add your screenshots under docs/screenshots/ and update the paths below -->
- **Admin Dashboard** — `docs/screenshots/admin-dashboard.png`
- **Staff Dashboard** — `docs/screenshots/staff-dashboard.png`
- **Stock Management** — `docs/screenshots/stocks-index.png`

---

## Roadmap

- [ ] Automated Feature tests covering Authentication, RBAC (`403` enforcement for Staff on admin routes), Category delete protection, and Stock/Customer CRUD
- [ ] Unit tests for inventory level calculations and domain helpers
- [ ] GitHub Actions CI pipeline (Composer install, Vite build, Laravel Pint check, and `php artisan test`)
- [ ] Production deployment setup & CD workflow

---

## License

Specify your project license here (e.g., MIT). If adding the MIT license, include a `LICENSE` file in the repository root.

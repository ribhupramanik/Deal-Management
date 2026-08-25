# Deal Management System

A Laravel-based web application for managing financial deals, customer accounts, payments, completed deals, and blog content through separate customer-facing and administrative workflows.

## Overview

The application provides two main sides:

- **Customer-facing portal** — registration, OTP verification, login, profile management, deal browsing, deal booking/payment recording, payment history, investments, and blogs.
- **Admin portal** — deal management, customer management, payment tracking, completed-deal processing, exports, invoice generation, and blog management.

The project is built with **Laravel 12**, **PHP 8.2+**, MySQL, Blade templates, Bootstrap/Tailwind tooling, and Vite.

## Key Features

### Customer Portal

- Customer registration and login
- OTP-based account verification flow
- Forgot-password flow with OTP verification
- Customer profile and bank-detail management
- Browse available deals
- Book/invest in deals
- Payment history
- View personal investments/deals
- Customer-facing blog listing and blog details

### Admin Portal

- Admin authentication
- Dashboard
- Create, view, edit, and delete deals
- Deal filtering by bill number and bill amount
- Upload deal-related documents:
  - Bills
  - Cheques
  - Exporter profiles
  - QR codes
- Customer management
- Search and filter customers by keyword, status, and date range
- Block/unblock customer accounts
- Import customers from CSV/XLS/XLSX
- Export customer data to Excel
- View payment history
- Manage completed/matured deals
- Mark deal payments as completed
- Generate PDF deal invoices
- Create, view, activate/deactivate, and delete blog posts
- Export deal information to Excel

## Technology Stack

### Backend

- PHP 8.2+
- Laravel 12
- Laravel UI
- Laravel Authentication
- Laravel Eloquent ORM
- MySQL

### Frontend

- Blade
- HTML5
- CSS3
- Bootstrap 5
- Tailwind CSS
- JavaScript
- Vite
- Sass

### Packages / Integrations

- `maatwebsite/excel` — Excel import/export
- `barryvdh/laravel-dompdf` — PDF invoice generation
- `realrashid/sweet-alert` — UI notifications
- Laravel Tinker
- Pest / PHPUnit for testing

## Application Structure

```text
app/
├── Exports/                  # Excel exports
├── Http/
│   └── Controllers/
│       ├── Auth/             # Admin authentication
│       └── Front/            # Customer-facing controllers
├── Imports/                  # Customer import functionality
└── Models/                   # Eloquent models

database/
└── migrations/               # Database schema and schema changes

resources/
└── views/
    ├── jdmea-admin/          # Admin interface
    ├── layouts/
    └── safurns-html/         # Customer-facing interface

routes/
└── web.php                   # Web routes

public/
└── index.php

config/
└── *.php                     # Laravel configuration

package.json                  # Frontend dependencies/scripts
composer.json                 # PHP/Laravel dependencies
```

## Main Data Models

The application currently includes the following core models:

- **User** — administrative users
- **FrontUser** — customer accounts
- **Deal** — financial deal records
- **Payment** — deal booking/payment records
- **Blog** — blog content and status

The application uses Eloquent relationships to connect deals, payments, customers, and blog creators.

## Deal Lifecycle

A typical deal workflow is:

```text
Admin creates deal
       ↓
Customer views available deal
       ↓
Customer books/invests in deal
       ↓
Payment record created
       ↓
Deal status becomes "booked"
       ↓
Deal reaches maturity
       ↓
Admin reviews completed deals
       ↓
Payment is marked as received
       ↓
Deal status becomes "completed"
       ↓
PDF invoice can be generated
```

## Requirements

Before installing the project, make sure you have:

- PHP >= 8.2
- Composer
- Node.js and npm
- MySQL
- A web server or Laravel's built-in development server

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/ribhupramanik/Deal-Management.git
cd Deal-Management
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Create the environment file

```bash
cp .env.example .env
```

On Windows, you can also create `.env` by copying `.env.example` manually.

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

Update the database settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Create the database in MySQL before running the migrations.

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Create the storage link

The application stores uploaded deal and blog files on Laravel's public storage disk.

```bash
php artisan storage:link
```

### 9. Build frontend assets

For a production build:

```bash
npm run build
```

For local development:

```bash
npm run dev
```

### 10. Start the Laravel application

```bash
php artisan serve
```

The application will normally be available at:

```text
http://127.0.0.1:8000
```

## Development

For local development, Laravel's Composer script can run the application server, queue listener, and Vite together:

```bash
composer run dev
```

Alternatively, run the services separately:

```bash
php artisan serve
npm run dev
```

## Testing

The project is configured for Laravel testing with Pest/PHPUnit.

Run:

```bash
php artisan test
```

## Important Notes

### Environment variables

Do not commit your real `.env` file or credentials to GitHub. Use `.env.example` as the configuration template.

### Uploaded files

Deal documents and blog images are stored through Laravel's public filesystem. After installation, make sure the storage symlink exists:

```bash
php artisan storage:link
```

### Payment processing

The current implementation records payment/deal-booking information inside the application's database. The repository does **not** currently demonstrate a third-party payment gateway integration such as Stripe or Razorpay.

### OTP

The customer authentication flow contains OTP verification logic. Before deploying the application, the OTP generation and delivery mechanism should be configured appropriately for a production environment.

## Learning & Development Focus

This project demonstrates practical experience with:

- Laravel MVC architecture
- REST-style web routing
- Authentication and custom authentication guards
- Form validation
- Eloquent ORM and model relationships
- Database migrations
- File uploads and storage
- Customer/admin workflows
- Excel data import/export
- PDF generation
- Session-based authentication flows
- Blade templating
- Frontend asset management with Vite
- CRUD operations
- Filtering, pagination, and data management

## Future Improvements

Potential improvements for a production-ready version include:

- Integrating a production payment gateway
- Replacing the development OTP flow with a secure OTP service
- Adding role/permission management for different admin levels
- Expanding automated test coverage
- Adding API endpoints for mobile/frontend integrations
- Improving authorization policies and access control
- Adding stronger file validation and document access controls
- Adding audit logs for important financial operations

## License

This project uses the MIT license configuration provided by the Laravel application skeleton.

## Author

**Ribhu Pramanik**

- GitHub: https://github.com/ribhupramanik
- LinkedIn: https://www.linkedin.com/in/ribhu-pramanik/

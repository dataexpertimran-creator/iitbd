# Reseller Management System

A comprehensive Laravel-based Reseller Management System with Dashboard, Reseller Management, and Payment Processing.

## Features

- **Dashboard**: View reseller summary, statistics, and reports
- **Reseller Management**: Add, edit, and manage resellers
- **Top Up Payment**: Process and track reseller top-up payments
- **Commission Tracking**: Monitor commissions and earnings
- **User Authentication**: Admin and Reseller role-based access
- **Reports**: Generate detailed reseller reports

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Requirements

- PHP 8.0+
- Laravel 10+
- MySQL 5.7+
- Composer

## License

MIT
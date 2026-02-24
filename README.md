# Employee Management System - Laravel 10

A clean employee management system with CRUD operations, filtering, and modal-based UI.

## Features

- Employee CRUD operations via modal interface
- Advanced filtering (name, department, manager, date range)
- AJAX-based table updates
- Form validation
- Service layer for business logic
- Eloquent relationships
- Database seeders with sample data
- Responsive UI with Tailwind CSS

## Tech Stack

- Laravel 10
- PHP 8.1+
- MySQL/PostgreSQL/SQLite
- Tailwind CSS
- Vanilla JavaScript
- SweetAlert2
- Flatpickr

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure database in .env
php artisan migrate:fresh --seed
php artisan serve
```

Visit: `http://localhost:8000`

## Database Structure

- **users** - User accounts (name, email, password, role)
- **departments** - Department data
- **managers** - Manager details (linked to users)
- **employees** - Employee details (linked to users, departments, managers)

## Usage

- View all employees with filters
- Add/Edit employees via modal
- Delete employees with confirmation
- Filter by name, department, manager, or date range
- Pagination support

## Sample Data

Seeder creates:
- 6 Departments (Sales, HR, IT, Marketing, Finance, Operations)
- 8 Managers
- 8 Employees

## Code Structure

```
app/
├── Http/
│   ├── Controllers/EmployeeController.php
│   ├── Requests/
│   │   ├── StoreEmployeeRequest.php
│   │   └── UpdateEmployeeRequest.php
├── Models/ (User, Department, Manager, Employee)
└── Services/EmployeeService.php

public/js/employee-management.js
resources/views/employees/index.blade.php
```

## License

MIT License

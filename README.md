# Library Management System

A web-based system for managing books, students, and borrowing/returning operations, built with Laravel and MySQL.

## Features
- Add, edit, and delete books
- Manage students/members, with student self-registration
- Track borrowing and returning of books, including overdue books
- Admin dashboard with an overview of library activity and reports
- Student portal showing current loans, returned books, and due dates
- Reservation requests
- Arabic and English interface with dark mode

## Tech Stack
- Laravel (PHP)
- MySQL
- HTML, CSS, JavaScript

## Getting Started

1. Clone the repository
   ```bash
   git clone https://github.com/Ramadan206/library-management-system.git
   cd library-management-system
   ```
2. Install dependencies
   ```bash
   composer install
   npm install
   ```
3. Create the environment file and set your database credentials (`DB_DATABASE=library_db`)
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Create a database named `library_db` in MySQL (e.g. from phpMyAdmin), then run the migrations
   ```bash
   php artisan migrate --seed
   ```
5. Start the development server
   ```bash
   php artisan serve
   ```
   Then open http://127.0.0.1:8000

## Screenshots

### Login
![Login](screenshots/login.png)

### Admin Dashboard
![Admin Dashboard](screenshots/admin-dashboard.png)

### Student Dashboard
![Student Dashboard](screenshots/student-dashboard.png)

## Author

Ramadan Mostafa Ramadan - [GitHub](https://github.com/Ramadan206)
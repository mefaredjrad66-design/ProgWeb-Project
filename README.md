# BiblioUniv â€“ University Library Management System

## Project Overview

BiblioUniv is a web-based university library management system developed using PHP, MySQL, HTML, CSS, JavaScript and Bootstrap.

The application provides separate interfaces for students and administrators to manage books, reservations, loans and library messages.

## Main Features

### Public Area
- Browse the book catalogue.
- Search books by title, author or ISBN.
- Filter books by category and availability.
- View book details.
- Contact the library.

### Student Area
- Student registration and login.
- View the student dashboard.
- Browse and reserve books.
- View and manage reservations.
- Track current and previous loans.
- Update profile information and password.

### Admin Area
- Admin authentication and dashboard.
- Manage books and categories.
- Manage student accounts.
- Review and process reservations.
- Manage loans and returns.
- View and manage contact messages.

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- PDO
- Git and GitHub

## Installation and Setup

### Requirements

- XAMPP
- Apache
- MySQL
- PHP 8.2 or later
- A web browser

### 1. Clone or Copy the Project

Place the project folder inside the XAMPP `htdocs` directory.

### 2. Start XAMPP

Start the following services:
- Apache
- MySQL

### 3. Create the Database

1. Open `http://localhost/phpmyadmin`.
2. Select the Import tab.
3. Import the file `database/database.sql`.
4. The database `bibliouniv` and its tables will be created.

**Important:** The SQL file includes demonstration accounts and sample data. Review the supplied credentials with the project team before using the application.

### 4. Configure the Database Connection

Open:

`includes/db.php`

Default local XAMPP settings:

- Host: `localhost`
- Database: `bibliouniv`
- Username: `root`
- Password: empty

Change these settings if your local MySQL configuration is different.

### 5. Run the Application

Open the following URL:

`http://localhost/ProgWeb-Project/`

## Project Structure

- `admin/` â€“ Administrator pages.
- `ajax/` â€“ AJAX endpoints.
- `assets/` â€“ CSS, JavaScript and images.
- `auth/` â€“ Authentication pages.
- `database/` â€“ Database SQL file.
- `etudiant/` â€“ Student pages.
- `includes/` â€“ Shared PHP files and database connection.
- `scripts/` â€“ Maintenance scripts.
- `catalogue.php` â€“ Public book catalogue.
- `contact.php` â€“ Contact page.
- `index.php` â€“ Homepage.
- `livre.php` â€“ Book details.

## Maintenance

The script below updates overdue loans:

`scripts/update_overdue_loans.php`

It must be executed from the command line, not through a web browser:

```bash
C:\xampp3\php\php.exe scripts/update_overdue_loans.php
```

## Security

The project includes:
- Password hashing.
- Prepared SQL statements using PDO.
- Session-based authentication.
- CSRF protection.
- Input validation.
- Role-based access checks.
- Protection of the overdue-loan maintenance script from browser execution.

## Academic Project

Developed as a university web programming project.

**Project:** BiblioUniv
**Repository:** https://github.com/mefaredjrad66-design/ProgWeb-Project

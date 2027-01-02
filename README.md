# BiblioUniv – University Library Management System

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
- Student registration (with password confirmation and AJAX email/student ID availability check) and login.
- View the student dashboard (active loans, pending reservations, overdue books highlighted in red).
- Browse and reserve available books (from both the catalogue and the book details page).
- View and cancel pending reservations.
- Track current loans (overdue highlighted in red) and completed loan history.
- Update profile information and password.

### Admin Area
- Shared admin navigation bar across all administration pages.
- Admin authentication and dashboard with Chart.js statistics.
- Manage books (cover upload/fallback preview, copies count, AJAX deletion) and categories.
- Manage student accounts (search, activate/deactivate).
- Review and process reservations.
- Manage loans and returns (including overdue loans filter and highlighting).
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

**Important:** The SQL file includes demonstration accounts and sample data. Review and verify the demonstration passwords below before submission.

### Test Accounts (from `database/database.sql`)

| Role | Email | Student ID | Password | Seed Data Notes |
| :--- | :--- | :--- | :--- | :--- |
| Administrator | `admin@bibliouniv.dz` | `ADMIN001` | `Admin123!` | Full admin access |
| Student 1 | `student1@bibliouniv.dz` | `2026001` | `Student123!` | Overdue loan + pending reservation |
| Student 2 | `student2@bibliouniv.dz` | `2026002` | `Student123!` | Overdue loan + pending reservation |
| Student 3 | `student3@bibliouniv.dz` | `2026003` | `Student123!` | Active loan (can reserve books) |
| Student 4 | `student4@bibliouniv.dz` | `2026004` | `Student123!` | Active loan (can reserve books) |
| Student 5 | `student5@bibliouniv.dz` | `2026005` | `Student123!` | Returned loan (history example) |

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

- `admin/` – Administrator pages.
- `ajax/` – AJAX endpoints.
- `assets/` – CSS, JavaScript and images.
- `auth/` – Authentication pages.
- `database/` – Database SQL file.
- `etudiant/` – Student pages.
- `includes/` – Shared PHP files and database connection.
- `scripts/` – Maintenance scripts.
- `catalogue.php` – Public book catalogue.
- `contact.php` – Contact page.
- `index.php` – Homepage.
- `livre.php` – Book details.

## Maintenance

The script below updates overdue loans:

`scripts/update_overdue_loans.php`

It must be executed from the command line, not through a web browser:

```bash
C:\xampp\php\php.exe scripts/update_overdue_loans.php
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

## Team Members

| No. | Last Name | First Name | Group |
| :--- | :--- | :--- | :--- |
| 1 | Boumous | Sohaib | G5 |
| 2 | Mefaredj | Radhi | G5 |
| 3 | Metallaoui | Nazim | G5 |
| 4 | Djouada | Moncef | G5 |

## Demonstration Video

- **YouTube Demo Video (2–5 min):** `[TODO: paste YouTube link here]`

## Academic Project

Developed as a university web programming project.

**Project:** BiblioUniv
**Repository:** https://github.com/mefaredjrad66-design/ProgWeb-Project

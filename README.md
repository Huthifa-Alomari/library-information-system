# Library Information System

A full-stack PHP + MySQL web application for managing a small library — built from scratch, including server setup, database design, authentication, and deployment.

## Features

- **Authentication:** Login for two roles (Admin, Borrower) using email as username, with server-side validation (valid email format, alphanumeric password of fixed length). Borrower self-registration (Sign-Up) and Logout.
- **Book Management (Admin):** Add, Delete, Update, Search, and Display All books.
- **Borrower Management (Admin):** Add and Delete borrower accounts.
- **Sell a Book:** Records a sale and displays sale history via a SQL JOIN across Sell, Book, and Borrower tables (shows readable titles/names instead of raw foreign keys).
- **Loan a Book:** Records a loan (with due date) and displays loan history via a similar JOIN query.
- **Contact Page:** Visitors can send a message with a single file attachment (server-side file type/size validation, safe filename handling).

## Tech Stack

- PHP (mysqli, prepared statements for all database queries)
- MySQL / MariaDB
- HTML/CSS (no frameworks — hand-written, responsive layout)
- Apache

## Database Schema

Five tables: `Book`, `Borrower`, `Admin`, `Loan`, `Sell` — with foreign keys linking Loan/Sell to Book and Borrower, enforcing referential integrity.

## Setup

1. Import the SQL schema (see `/sql` or the `CREATE TABLE` statements in the project) into a MySQL/MariaDB database.
2. Copy `db_connect.php` and fill in your own database host, username, password, and database name.
3. Point your PHP-enabled web server's document root at this project folder.
4. Visit `index.php` in your browser.

## Security Notes

All database queries involving user input use prepared statements (`mysqli::prepare` / `bind_param`) to prevent SQL injection. User-facing error messages are escaped with `htmlspecialchars()` to prevent XSS. File uploads are restricted by extension allow-list and size limit.

## Author

Huthifa Alomari

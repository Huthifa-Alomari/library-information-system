# Library Information System

A full-stack web application for managing a small library, built with **PHP and MySQL** for a university web development course. Admins manage books and borrowers, record loans and sales, and see reports. Borrowers can sign up and log in.

**Tech:** PHP 8 (mysqli), MySQL / MariaDB, HTML, CSS, Apache

## Features

- **Two user roles:** Admin and Borrower, with login, borrower sign-up and logout. Admin pages are protected by a session check.
- **Book management (Admin):** add, update, delete, search and list all books.
- **Borrower management (Admin):** add, list and delete borrower accounts.
- **Loans:** record a loan with a due date and view the loan history.
- **Sales:** record a book sale and view the sales history.
- **Reports with SQL JOINs:** loan and sale history join `Loan` / `Sell` with `Book` and `Borrower`, so the pages show book titles and borrower names instead of raw IDs.
- **Contact page:** visitors can send a message with one file attachment.

## Security

- **SQL injection:** every query that uses user input is a prepared statement (`prepare` + `bind_param`).
- **Passwords:** stored as salted hashes with `password_hash()` and checked with `password_verify()`, never as plain text.
- **Sessions:** the session ID is regenerated after login, and admin pages check the user's role.
- **XSS:** user data shown on pages is escaped with `htmlspecialchars()`.
- **Uploads:** an extension allow-list, a size limit and safe file names.
- **Validation:** emails are checked on the server, and passwords must be 6 letters or numbers (a course requirement).

## Database

Five tables, linked with foreign keys:

| Table | Holds |
|---|---|
| `Admin` | admin accounts |
| `Borrower` | borrower accounts |
| `Book` | the library's books |
| `Loan` | which borrower has which book, and the due date |
| `Sell` | which borrower bought which book, and when |

The full schema is in [`sql/schema.sql`](sql/schema.sql).

## Project structure

```
library-information-system/
├── index.php, login.php, signup.php, logout.php, welcome.php, contact.php
├── db_connect.php          # database settings (fill in your own)
├── admin/                  # admin dashboard: books, borrowers, loans, sales
├── sql/schema.sql          # tables and a demo admin account
└── uploads/                # contact form attachments (ignored by Git)
```

## Setup

1. Create a MySQL / MariaDB database and import the schema:
   ```bash
   mysql -u USER -p DB_NAME < sql/schema.sql
   ```
2. Open `db_connect.php` and fill in your database host, username, password and database name.
3. Point a PHP-enabled web server (for example Apache) at this folder, or run `php -S localhost:8000` inside it.
4. Open `index.php` in your browser. Log in as an admin with **admin@library.com / admin1**. Use a different password for anything beyond a local demo.

## Author

**Huthifa Alomari** · [GitHub](https://github.com/Huthifa-Alomari) · [LinkedIn](https://www.linkedin.com/in/huthifa-alomari-088471330/)

# Banking System

A web-based banking system built with PHP, MySQL, and PDO — featuring separate Customer and Admin portals, secure authentication, and full banking operations.

## Features

**Customer Portal**
- Registration & login (account number-based)
- Live balance dashboard
- Deposit funds
- Withdraw funds (blocked if balance is insufficient)
- Transfer funds to another customer by account number
- Full transaction history

**Admin Portal**
- Secure admin login
- Dashboard with live system-wide statistics (total customers, total balance held, highest balance, new signups)
- Full CRUD on customer accounts (create, view, edit, delete)
- System-wide view of every transaction, across every customer

## Tech Stack

- **Backend:** PHP (PDO for database access)
- **Database:** MySQL
- **Frontend:** HTML5, custom CSS (no frameworks)
- **Environment:** XAMPP (Apache + MySQL + PHP)

## Database Design

Three tables: `admin`, `customers`, `transactions` — full schema in [`schema.sql`](schema.sql).

## Security

- Passwords hashed with `password_hash()` / `password_verify()` (bcrypt)
- All queries use PDO prepared statements (SQL injection protection)
- Session-based route guards for both roles
- Money operations (deposit/withdraw/transfer) wrapped in a PDO database transaction, so balance updates and transaction logs stay consistent
- All output escaped with `htmlspecialchars()`

## Setup

1. Clone this repo into your XAMPP `htdocs` folder
2. Start Apache and MySQL in XAMPP
3. Import [`schema.sql`](schema.sql) into phpMyAdmin (creates the `banking_system` database)
4. Visit `setup_first_admin.php` once in your browser to create the first admin account, then delete that file
5. Visit `index.php` to use the system

## Screenshots

_Add a few screenshots here — landing page, admin dashboard, customer dashboard, transfer page._

## Project Structure

```
banking_system/
├── config/db.php
├── includes/session.php
├── assets/css/style.css
├── admin/              (login, dashboard, customer CRUD, transaction view)
├── customer/           (signup, login, dashboard, deposit, withdraw, transfer, history)
├── index.php
└── schema.sql
```

# Deployment Guide

## Important: GitHub Pages Is Not Enough

This project uses PHP sessions and MySQL. GitHub Pages only serves static HTML/CSS/JavaScript, so it cannot run this project as a full live demo.

You can still use GitHub for the source code and portfolio README, but the live demo must be hosted on a platform that supports PHP and MySQL.

## Best Live Demo Options

### Option 1: PHP Hosting With MySQL

This is the simplest option for this project.

Use a PHP hosting provider that includes:

- PHP 8+
- MySQL or MariaDB
- phpMyAdmin or another SQL import tool

Steps:

1. Upload this project to the hosting file manager or via FTP.
2. Create a MySQL database.
3. Import `database.sql`.
4. Copy `config.example.php` to `config.php`.
5. Update `config.php` with the hosting database credentials.
6. Visit the hosting URL.

### Option 2: Render or Railway With Docker

Use this option if you want a more developer-style deployment.

This repository includes a `Dockerfile` for the PHP app. You still need a MySQL database from the platform or from an external provider.

Environment variables:

```text
DB_HOST=your-mysql-host
DB_PORT=3306
DB_USER=your-mysql-user
DB_PASSWORD=your-mysql-password
DB_NAME=your-database-name
```

Then import `database.sql` into that database.

### Option 3: Static GitHub Pages Preview

You can create a static preview on GitHub Pages, but it will not support:

- registration
- login
- logout
- database product loading
- PHP sessions

For this reason, the best portfolio setup is:

- GitHub repository for code and README
- external PHP/MySQL live demo link in the README

## Suggested GitHub Repository Settings

Repository name:

```text
wku-campus-marketplace
```

Short description:

```text
A PHP and MySQL campus marketplace with login, registration, dynamic products, and a polished marketplace UI.
```

Topics:

```text
php mysql marketplace campus-project web-application authentication portfolio
```

Pinned repository summary:

```text
PHP/MySQL campus marketplace featuring user registration, login sessions, database-driven product listings, product details, search, and a polished responsive UI.
```

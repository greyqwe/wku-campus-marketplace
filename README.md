# WKU Campus Marketplace

![Logged-in product dashboard screenshot](assets/homepage.png)

A full-stack PHP and MySQL web application for campus second-hand trading, featuring authentication, dynamic product management, search, and database-driven rendering.

## Screenshots

### Product Listing

![Product listing screenshot](assets/product-list.png)

### Product Detail

![Product detail screenshot](assets/product-detail.png)

### Authentication

![Login screenshot](assets/login.png)

![Register screenshot](assets/register.png)

## Project Highlights

- Authentication
- Product Search
- Dynamic Product Detail
- Session Management
- MySQL Product Database
- Docker Deployment

## Live Demo

Coming Soon

The full demo requires PHP and MySQL, so it cannot run directly on GitHub Pages. InfinityFree is the recommended free hosting option because it supports both PHP and MySQL. After deployment, replace this section with the live URL.

## Features

- User registration with password hashing
- User login with PHP sessions
- Logout flow that clears the active session
- Protected product pages for logged-in users
- Dynamic product listing from MySQL
- Dynamic product detail page using `product_detail.php?id=...`
- Search/filter on the product listing page
- Responsive marketplace-inspired UI
- SQL setup script included for quick database import

## Tech Stack

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Docker
- XAMPP

Note: Bootstrap is not listed because this version uses custom CSS instead of Bootstrap.

## Demo Account (Local Development)

```text
Username: test
Password: 123456
```

You can also create a new account through the registration page.

## Project Structure

```text
.
|-- index.php              # Dynamic landing page
|-- login.php              # Login page
|-- login_process.php      # Login validation
|-- register.php           # Registration page
|-- register_process.php   # Registration handler
|-- logout.php             # Logout handler
|-- product.php            # Dynamic product listing
|-- product_detail.php     # Dynamic product detail page
|-- db.php                 # Database connection and product seeding
|-- database.sql           # Database schema and seed data
|-- config.example.php     # Example database config
|-- style.css              # Site styling
|-- Dockerfile             # Optional container deployment
|-- assets/                # README screenshots
`-- img/                   # Product and brand images
```

## Local Setup

1. Install XAMPP or another PHP + MySQL environment.
2. Start Apache/PHP and MySQL.
3. Create the database by importing `database.sql` into MySQL.
4. Copy `config.example.php` to `config.php` and update the values if needed.
5. Open the site through a PHP server.

For XAMPP-style local development:

```bash
php -S 127.0.0.1:8766
```

Then open:

```text
http://127.0.0.1:8766/index.php
```

## Deployment Notes

For shared PHP hosting:

1. Upload all project files except local-only files ignored by `.gitignore`.
2. Create a MySQL database in the hosting dashboard.
3. Import `database.sql`.
4. Copy `config.example.php` to `config.php`.
5. Fill in the hosting database credentials.
6. Open the deployed domain.

For Docker-based hosting:

1. Create a web service from this repository.
2. Use the included `Dockerfile`.
3. Create an external MySQL database.
4. Set environment variables:

```text
DB_HOST
DB_PORT
DB_USER
DB_PASSWORD
DB_NAME
```

5. Import `database.sql` into the external database.

## Portfolio Summary

This project demonstrates:

- Full-stack PHP development
- MySQL schema design and database-driven rendering
- Authentication and session management
- Form validation and registration flow
- Dynamic product pages
- Frontend UI improvement for a real marketplace experience

## GitHub Topics

```text
php
mysql
marketplace
web-development
docker
authentication
```

## Resume Highlights

- Built a full-stack campus marketplace using PHP and MySQL.
- Designed relational database schema for products and users.
- Implemented session-based authentication and product search.
- Refactored static product pages into dynamic database-driven PHP pages.
- Containerized the application using Docker.

## Future Improvements

- Admin dashboard for product and user moderation
- Role-based access control
- Wishlist and saved products
- Real-time buyer-seller chat
- Product recommendation system
- Product availability and reservation workflow

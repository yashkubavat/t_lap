# Laptop & Accessories E-commerce Website

## Setup Instructions

1.  **Environment**: Ensure XAMPP or WAMP is installed.
2.  **Database**:
    *   Open phpMyAdmin (`http://localhost/phpmyadmin`).
    *   Create a database named `ecommerce_laptop`.
    *   Import the `database.sql` file located in the root directory of this project.
3.  **Configuration**:
    *   Open `config/db.php` and verify the database credentials (default: root, no password).
4.  **Run**:
    *   Move the project folder to `htdocs`.
    *   Visit `http://localhost/t_lap/index.php` in your browser.

## Features

*   **User Panel**:
    *   Register/Login.
    *   Browse Products by Category.
    *   Search Products.
    *   Add to Cart (Session based).
    *   Checkout (COD).
    *   User Profile & Order History.
*   **Admin Panel**:
    *   Login (`admin@example.com` / `password123`).
    *   Dashboard Stats.
    *   Add Products with Images.
    *   View/Delete Products.

## Admin Credentials

*   **Email**: `admin@example.com`
*   **Password**: `password123`

## Tech Stack

*   PHP (Core)
*   MySQL
*   Bootstrap 5

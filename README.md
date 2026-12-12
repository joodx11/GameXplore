# GameXplore 🎮

An e-commerce website for video games, consoles and toys, with a customer storefront and an admin dashboard.

## Features

**Customers**
- Sign up and log in (passwords are hashed with `password_hash` / `password_verify`)
- Browse products by category and view product details
- Shopping cart: add and remove items
- Checkout with delivery information
- Contact-us form

**Admin dashboard**
- Add, edit and delete products (with images stored in the database)
- Manage customer accounts
- Read and delete contact messages

## Tech stack

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP (mysqli with prepared statements)
- **Database:** MySQL / MariaDB

## Running locally

1. Install [XAMPP](https://www.apachefriends.org/) (Apache + MySQL).
2. Copy the project folder into `htdocs/`.
3. Open phpMyAdmin, create a database named `gamexplore`, and import `gamexplore.sql`.
   The dump has the full schema and the product catalogue; personal sample data (customers, orders, payments) was removed.
4. If needed, update the credentials in `php/db_connect.php`.
5. Open `http://localhost/GameXplore/`.

## Project structure

```
├── index.php, shop_*.php, Cart.php, Checkout.html …   # Storefront pages
├── *_admin.html                                         # Admin dashboard pages
├── php/                                                 # Server-side logic (auth, cart, checkout, CRUD)
├── css/, js/, Images/, Assests/                         # Styles, scripts and media
└── gamexplore.sql                                       # Database schema and products
```

## Context

Built as a university web development project (2024).

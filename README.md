# ShopEasy – E-Commerce Web Application

A full-stack online store built with **PHP** and **MySQL** as part of my Thiranex internship project.
Customers can browse products, add them to a cart and place orders, while admins manage the catalog and order status.

## Features
- Product catalog with search
- Shopping cart (add, increase, decrease, remove)
- Secure checkout with stock validation (database transactions)
- User registration and login with hashed passwords
- Role-based access control (Admin / User)
- Admin panel: add, update and delete products; view all orders and update their status
- REST-style JSON APIs for products and orders
- Responsive design for desktop and mobile

## Tech Stack
HTML, CSS, PHP (PDO), MySQL

## Setup
1. Install PHP and MySQL (or XAMPP).
2. Import `database.sql` to create the `ecommerce` database, tables and sample data.
3. Update the database credentials in `config.php`.
4. From the project folder, run `php -S localhost:8000` and open http://localhost:8000.

**Admin login:** `admin@shop.com` / `admin123`

## API Endpoints
| Method | Endpoint | Access |
|---|---|---|
| GET | /api_products.php[?id=] | Public |
| POST / PUT / DELETE | /api_products.php[?id=] | Admin |
| GET | /api_orders.php | Logged-in users (admin sees all) |
| PUT | /api_orders.php?id= | Admin |

## Files
`index.php` catalog · `cart.php` · `checkout.php` · `login.php` / `register.php` / `logout.php` · `orders.php` · `admin.php` (products) · `admin_orders.php` · `api_products.php` · `api_orders.php` · `config.php` · `database.sql`

## Live Demo
[Add your deployed link here]

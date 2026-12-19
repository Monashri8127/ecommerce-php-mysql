# ShopEasy – E-Commerce Web Application (PHP + MySQL)

Features: product catalog with search, session cart, checkout (transactional, stock-checked), user registration/login
(password_hash), role-based access (User / Admin), admin product & order management, JSON REST APIs, responsive UI.

## Run locally (XAMPP / WAMP)
1. Start Apache and MySQL.
2. Import `database.sql` in phpMyAdmin (creates the `ecommerce` database, tables, sample products, admin user).
3. Edit DB credentials in `includes/config.php` if needed.
4. Serve the folder from its own web root, e.g.  `php -S localhost:8000`  inside this folder
   (links use absolute paths like /login.php, so run it at the site root, not in a subfolder).
5. Open http://localhost:8000 — Admin login: admin@shop.com / admin123

## API
| Method | Endpoint | Access |
|---|---|---|
| GET | /api/products.php[?id=] | Public |
| POST / PUT / DELETE | /api/products.php[?id=] | Admin |
| GET | /api/orders.php | Logged-in (own orders; admin sees all) |
| PUT | /api/orders.php?id= {"status":"Shipped"} | Admin |

## Structure
`index.php` catalog · `cart.php` · `checkout.php` · `login/register/logout.php` · `orders.php` · `admin/` · `api/` · `includes/` · `database.sql`

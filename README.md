# AP Store — Laravel E-Commerce 🛍️

Real **Laravel 13** e-commerce website by Amit Pratap Singh. Blade views, Eloquent models, migrations, seeders, SQLite database, session cart, wishlist, orders and a redesigned admin dashboard.

## Features
- Shop home with hero, categories, featured + latest products
- Product listing with search, category filter, sort (price/rating), pagination
- Product detail with discount, rating, stock, related products
- Cart (add/update/remove), checkout, COD + UPI **demo** (labelled, no real payment taken)
- Orders with order number, stock decrement, my-orders page
- Wishlist, register/login/logout (Laravel Auth)
- **Admin dashboard (changed design):** revenue/orders/products/users stats, monthly revenue chart, top products, low-stock alerts, product CRUD, order status management
- Responsive premium UI, Laravel red accent, product visuals are CSS/emoji tiles (no external images)

## Run in VS Code (Windows)
Requirements: PHP 8.2+ (with `pdo_sqlite`, `mbstring`, `fileinfo` extensions on in php.ini) and Composer (https://getcomposer.org).

```powershell
git clone https://github.com/amitpratap112802-code/laravel-ecommerce.git
cd laravel-ecommerce
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --port=8000
```
Open http://localhost:8000 — or press **Ctrl+Shift+B** in VS Code (task included) after setup.

## Demo logins (seeded)
- Admin: `admin@apstore.test` / `admin12345`
- Customer: `customer@apstore.test` / `customer12345`

Change these passwords before any real deployment.

## Limitations
- UPI is a labelled demo option; no payment gateway is integrated and no real payment is taken.
- Product images are emoji/CSS tiles, not uploaded photos (admin can change emoji + tile colour).
- Email verification / password reset mail not configured.

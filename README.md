# The Brand's Store — Clothing E-Commerce Platform

A full-stack, production-structured clothing e-commerce platform built with **CodeIgniter 4 (PHP 8.0+)**, **MySQL / MariaDB**, **Bootstrap 5**, **jQuery/AJAX**, **Chart.js**, and **XML** data exchange feeds.

---

## Key Features

### Customer Storefront
- **Editorial Brand Identity**: Custom SVG monogram & wordmark logo (`public/assets/images/logo.svg`), configurable brand palette, currency, and shipping rules in `app/Config/Brand.php` and `.env`.
- **Homepage**: Admin-managed Hero Banner, `"SUMMER CLEARANCE SALE – UP TO 50% OFF"` promotional banner, Featured Categories, Featured Products, New Arrivals, Best Sellers, Discounted Products, Verified Customer Reviews, and AJAX Newsletter Subscription.
- **Catalog & Filtering (`/shop`)**: Live AJAX search, category, price range, size, sale/new filters, and sorting (`newest`, `popularity`, `price_asc`, `price_desc`).
- **Product Details (`/product/{slug}`)**: Multi-image gallery, interactive size & color variant selection with live stock check, quantity selector, **Add to Cart** (AJAX), **Buy Now**, Verified Purchase Reviews, and Related Products.
- **Shopping Bag & Checkout (`/cart`, `/checkout`)**: AJAX quantity adjustments, coupon code validation (`SUMMER20`, `WELCOME15`), complimentary shipping calculation, Cash on Delivery (COD) checkout (with modular `PaymentGatewayInterface` for future online gateways), atomic row-locked stock deduction, idempotency protection against duplicate submissions, and printable order confirmation.
- **Customer Account (`/account`)**: Registration, login, profile updates, password change, saved delivery addresses, order history, and visual order tracking (`Pending` → `Confirmed` → `Processing` → `Shipped` → `Delivered` / `Cancelled`).
- **Support & XML Feeds**: Contact Us (`/contact`), FAQ (`/faq`), Complaints & Ticket Tracking (`/complaints`), SEO Sitemap (`/sitemap.xml`), and Catalog Product Feed (`/feeds/products.xml`).

### Secure Admin Dashboard (`/admin`)
- **Isolated RBAC Authentication**: Separate admin session (`AdminAuthFilter`) inaccessible to customer accounts.
- **Executive Overview & Charts**: Live KPIs (Total Revenue, Sales Units, Orders, Customers, Products, Pending, Delivered, Low-Stock), Weekly / Monthly / Yearly progress cards, and interactive Chart.js visualizations powered by live MySQL queries.
- **Full CRUD Management**: Products (with multi-image upload validation & dynamic size/color/stock variants), Categories, Orders (status updates with automatic stock restoration on cancellation, printable invoices, single-order XML export), Customers, Inventory (`stock_movements` audit log), Promotional Banners & Coupons, Verified Review Moderation, and Customer Complaint Ticketing.
- **Sales & Revenue Reports (`/admin/reports`)**: Period & custom date-range filters, Best-Selling Products, Category Performance, Customer Purchases, plus **CSV** and **XML** exports.

---

## Local Development Setup (XAMPP on Windows)

### 1. Prerequisites
- **XAMPP** (Apache + MySQL/MariaDB + PHP 8.0 or higher).
- Optional: Enable `extension=intl` and `extension=curl` in `C:\xampp\php\php.ini` (remove the leading `;`) for full PHP intl/Composer speed. Note: a safe `Locale` fallback is included in `app/Common.php` so the storefront still runs if `intl` is disabled in Apache.

### 2. Start Apache & MySQL
1. Open **XAMPP Control Panel**.
2. Click **Start** for **Apache** and **MySQL**.

### 3. Create & Import Database via phpMyAdmin
1. Open `http://localhost/phpmyadmin` in your browser.
2. **Option A (One-Click Full Import with Sample Catalog & Admin)**:
   - Click **Import**, select `database/the_brands_store_full.sql`, and click **Import** (this creates `the_brands_store`, all 19 tables, and initial seed data).
3. **Option B (Schema Only + CodeIgniter Migrations/Seeds)**:
   - Import `database/schema.sql`, or create an empty database named `the_brands_store` (`utf8mb4_unicode_ci`) and run:
     ```powershell
     C:\xampp\php\php.exe spark migrate --all
     C:\xampp\php\php.exe spark db:seed InitialSeeder
     ```

### 4. Configure `.env`
Copy `.env.example` to `.env` (already pre-configured for local XAMPP in this workspace):
```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = the_brands_store
database.default.username = root
database.default.password =
```
> **Note**: In `development` mode on `localhost`/`127.0.0.1`, `app/Config/App.php` automatically adapts `baseURL` to match either `php spark serve` or an Apache `htdocs` subfolder URL.

### 5. Run the Website Locally
- **Via XAMPP Apache**:
  - Place/link the project folder inside `C:\xampp\htdocs\the-brands-store\` (or configure an Apache VirtualHost pointing `DocumentRoot` to the `public/` folder).
  - Visit `http://localhost/the-brands-store/public/` (or `http://localhost/the-brands-store/` via the included root `.htaccess`).
- **Or via PHP Built-in Server (Fastest for Dev)**:
  ```powershell
  C:\xampp\php\php.exe spark serve
  ```
  Then open `http://localhost:8080/`.

### 6. Default Accounts (Change Passwords Immediately)
- **Admin Console** (`/admin/login`):
  - Email: `admin@thebrandsstore.com`
  - Password: `Admin@123456`
- **Sample Customer** (`/login`):
  - Email: `claire.bennett@example.com`
  - Password: `Customer@123`

To create an additional administrator via MySQL or Tinker/CLI, hash the password with PHP `password_hash($pw, PASSWORD_BCRYPT)` and insert into the `admins` table.

---

## Production & GitHub Hosting Deployment

1. **Repository Setup**:
   - Ensure `.env` and `vendor/` remain excluded in `.gitignore`.
   - Push the repository to GitHub.
2. **Server Requirements**:
   - PHP `>= 8.0` (`8.1+` recommended) with `mysqli`, `mbstring`, `intl`, `xml`, `fileinfo`, `json` extensions.
   - MySQL `8.0+` or MariaDB `10.4+` with `mod_rewrite` enabled.
3. **Hosting Configuration**:
   - Point your web server's **Document Root** directly to the `public/` directory (recommended for security so `app/`, `writable/`, and `.env` are outside web root).
   - Run `composer install --no-dev --optimize-autoloader` on the host.
   - Copy `.env.example` to `.env` and update:
     - `CI_ENVIRONMENT = production`
     - `app.baseURL = 'https://yourdomain.com/'`
     - `app.forceGlobalSecureRequests = true`
     - Production database credentials (`database.default.*`)
     - Generate a fresh encryption key: `php spark key:generate`
   - Ensure `writable/` and `public/uploads/` are writable (`chmod -R 775 writable public/uploads`).
   - Run `php spark migrate --all` (and `php spark db:seed InitialSeeder` for initial setup, or import your exported SQL).
   - Change the default admin password immediately after first login.

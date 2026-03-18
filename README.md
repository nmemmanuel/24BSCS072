# Kasozi Home Furniture — XAMPP Setup Guide

## Quick Setup (5 Steps)

### Step 1 — Copy files to XAMPP
Copy the `furniture_site/` folder into `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (macOS).

### Step 2 — Import the Database
1. Start Apache + MySQL in XAMPP Control Panel
2. Go to http://localhost/phpmyadmin
3. Create database: `kasozi_furniture`
4. Import tab → choose `database.sql` → Go

### Step 3 — Configure config/db.php
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'kasozi_furniture');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_URL', 'http://localhost/furniture_site');
```

### Step 4 — Create uploads folder
Create `furniture_site/uploads/products/` and make it writable.

### Step 5 — Visit the site
Open: http://localhost/furniture_site/

---

## Login Credentials

**Admin:** admin@kasozifurniture.ug / password
**Customer:** john@example.com / password

> Change passwords in phpMyAdmin after setup using password_hash()

---

## Flutterwave Setup
1. Register at dashboard.flutterwave.com
2. Get API keys from Settings → API Keys
3. Update FLW_PUBLIC_KEY, FLW_SECRET_KEY in config/db.php

---

## File Structure
```
furniture_site/
├── index.php              Homepage
├── shop.php               Product listing + filters
├── product.php            Product detail + reviews + custom order
├── cart.php               Shopping cart (AJAX)
├── checkout.php           Checkout + delivery calculator
├── payment_callback.php   Flutterwave callback
├── order_success.php      Post-payment confirmation
├── dashboard.php          Customer account + orders
├── login.php / register.php / logout.php
├── forgot_password.php / reset_password.php
├── wishlist.php
├── about.php / contact.php / blog.php / 404.php
├── config/db.php          DB + all app constants
├── includes/functions.php All helpers
├── views/partials/        header.php + footer.php
├── assets/css/style.css   All custom CSS
├── assets/js/main.js      All JS (cart, slider, visualizer...)
├── api/cart.php           AJAX cart API
├── api/delivery.php       Delivery fee API
├── api/wishlist.php       Wishlist toggle API
├── admin/                 Full admin panel
├── uploads/products/      Product image uploads
└── database.sql           Full schema + sample data
```

---

## Features
- Product catalogue, search, filters, pagination
- Product variants with price adjustments
- AJAX cart + wishlist
- Customer reviews with admin moderation
- Custom order requests
- Ugandan delivery zones with fee calculator
- Flutterwave payments (MTN MoMo, Airtel, Visa, Mastercard)
- Email confirmations
- Order tracking with progress bar
- Full admin panel
- WhatsApp button on every page
- Room Visualizer (upload room, drag furniture)
- Blog with admin editor
- CSRF protection, bcrypt passwords, prepared statements
- Mobile-first responsive (Tailwind CSS)

---

## Going Live (Hostinger)
1. Upload files via FTP
2. Create MySQL DB in cPanel and import database.sql
3. Update config/db.php with live DB credentials and domain
4. Enable free SSL in cPanel
5. Switch Flutterwave to Live keys

# Aurea — fine jewellery storefront

A complete PHP 8 + MySQL storefront for a small fine-jewellery house. The front end is a hand-built design system in warm gold, ivory and black; the back end keeps the catalogue, accounts, bag, wishlist, checkout, order tracking and an administration desk.

## Stack

- PHP 8.x with PDO (MySQL driver)
- MySQL 8 / MariaDB
- Plain CSS and vanilla JavaScript (no build step)
- Apache with `mod_rewrite` (optional, `.htaccess` included)

## Structure

```
jewellery-shop/
├── index.php                     # front controller / router
├── .htaccess                     # pretty URLs + private folders
├── config/
│   └── database.php              # PDO credentials (env-overridable)
├── includes/
│   ├── header.php                # document head, theme boot, skip link
│   ├── navbar.php                # utility bar, primary nav, drawer, search
│   ├── footer.php                # commerce footer, scripts
│   ├── functions.php             # data helpers, URLs, money, CSRF, flash
│   ├── auth.php                  # current_user / require_login / require_admin
│   ├── sections.php              # shared editorial section components
│   ├── sections-plus.php         # extended section components
│   ├── page-extras.php           # home-only sections
│   ├── five-sections.php         # shop / login / register section sets
│   ├── page-sections.php         # five unique sections for the remaining pages
│   └── product-card.php          # reusable catalogue card
├── pages/
│   ├── home.php
│   ├── shop.php
│   ├── product-details.php
│   ├── categories.php
│   ├── wishlist.php
│   ├── cart.php
│   ├── checkout.php
│   ├── login.php
│   ├── register.php
│   ├── my-account.php
│   ├── order-tracking.php
│   └── admin/
│       ├── dashboard.php
│       ├── header.php
│       ├── sidebar.php
│       └── footer.php
├── actions/
│   ├── auth-actions.php          # login, register, logout, profile, newsletter
│   ├── product-actions.php
│   ├── cart-actions.php
│   ├── wishlist-actions.php
│   ├── checkout-actions.php
│   ├── order-actions.php
│   └── admin-actions.php         # catalogue, coupons, orders, users, reviews
├── assets/
│   ├── css/
│   │   ├── style.css             # design tokens, layout, components, sections
│   │   ├── responsive.css        # 1024 / 768 / 425 / 375 refinements
│   │   └── admin.css             # administration console layer
│   ├── js/
│   │   ├── main.js               # shell, theme, slider, reveal, validation
│   │   ├── cart.js
│   │   ├── wishlist.js
│   │   ├── checkout.js
│   │   └── admin.js
│   └── images/
│       ├── products/
│       ├── banners/
│       ├── categories/
│       └── logo/
├── database/
│   └── jewellery_shop.sql        # schema + catalogue, collections, coupons, notes

```

## Design system

- Colours: warm gold (`#7a5a1f`), ivory/paper (`#f7f4ee`, `#fffdf8`) and near-black (`#141210`), with soft neutral lines.
- Type: Bodoni Moda for headings and sub-headings (35px / 18px, line-height 1.2), Inter for text (15px, line-height 1.8).
- Sections use 6em vertical and 3em horizontal padding (scaled down at 1024 / 768 / 425 / 375).
- Every button shares one height (48px), radius and motion curve.
- Dark and light themes are stored in `localStorage` under `aurea:theme`.
- Reveal-on-scroll is progressive enhancement: content is visible when JavaScript is unavailable.

## Pages

| Route | Page |
| --- | --- |
| `index.php?page=home` | Home |
| `index.php?page=shop` | Shop (filters, sort, category) |
| `index.php?page=product&sku=<sku>` | Product details |
| `index.php?page=categories` | Categories |
| `index.php?page=wishlist` | Wishlist |
| `index.php?page=cart` | Bag |
| `index.php?page=checkout` | Checkout (sign-in required) |
| `index.php?page=login` | Sign in |
| `index.php?page=register` | Create account |
| `index.php?page=account` | My account (sign-in required) |
| `index.php?page=tracking` | Order tracking |
| `index.php?page=admin` | Admin dashboard (admin role required) |

Aliases `product-details`, `my-account`, `orders` and `order-tracking` resolve to the canonical routes.

## Local setup (XAMPP on Windows)

1. Copy the folder to `C:\xampp\htdocs\jewellery-shop`.
2. Start Apache and MySQL from the XAMPP control panel.
3. Import the schema:

   ```bash
   C:\xampp\mysql\bin\mysql.exe -u root < database/jewellery_shop.sql
   ```

4. Optional environment overrides (set before starting Apache, or in the shell):

   ```
   AUREA_DB_HOST=127.0.0.1
   AUREA_DB_PORT=3306
   AUREA_DB_NAME=jewellery_shop
   AUREA_DB_USER=root
   AUREA_DB_PASSWORD=
   ```

5. Open `http://localhost/jewellery-shop/`.

Without Apache, the bundled PHP server works too:

```bash
C:\xampp\php\php.exe -S 127.0.0.1:8111 -t .
```

## Accounts

The database seeds two demo records (one client, one administrator) with emails `client@aurea.test` and `admin@aurea.test`. Passwords are stored only as bcrypt hashes. To sign in, either register a fresh account through the registration page, or set a password you choose:

```bash
C:\xampp\php\php.exe -r "echo password_hash('your-new-password', PASSWORD_DEFAULT), PHP_EOL;"
```

Store the printed hash in `users.password_hash` (phpMyAdmin or a SQL client). To promote a client to administrator:

```sql
UPDATE users SET role = 'admin' WHERE email = 'you@example.com';
```

## Notes

- All POST forms use a session CSRF token.
- Checkout locks stock inside a transaction and recalculates prices server-side.
- `.htaccess` denies direct access to `config/`, `includes/`, `actions/`, `pages/` and `database/`, and routes clean URLs through `index.php`.
- Product, banner, category and collection images are served from `assets/images/`; `image_url()` resolves a stored filename to whichever folder actually holds it.

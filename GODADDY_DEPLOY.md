# GoDaddy Shared Hosting Deployment Guide

Follow these steps to deploy directly from GitHub onto GoDaddy cPanel hosting (PHP 8.3+ and MySQL required).

## 1. Clone / Pull from GitHub
In **cPanel -> Git™ Version Control** (or SSH Terminal in `public_html` or your addon domain root):
```bash
git clone https://github.com/anish0011-crypto/vishwa-banking.git .
```
*(The root `.htaccess` automatically routes requests to `public/` and blocks direct web access to `.env`, `.git`, `storage/`, `vendor/`, and app source folders.)*

## 2. Install PHP Dependencies
Run in cPanel Terminal / SSH:
```bash
composer install --no-dev --optimize-autoloader
```

## 3. Configure `.env`
Create `.env` from `.env.example` and fill your live GoDaddy MySQL, SMTP, and Admin credentials:
```bash
cp .env.example .env
php artisan key:generate
```
Update these values in `.env`:
- `APP_URL=https://yourdomain.com`
- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (from cPanel -> MySQL Databases)
- `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_ADMIN_ADDRESS`
- `ADMIN_EMAIL`, `ADMIN_PASSWORD`
- Set `SESSION_SECURE_COOKIE=true` when HTTPS SSL is active (set `false` only while testing on plain HTTP).

## 4. Run Database Migrations & Seed Initial Content
```bash
php artisan migrate --force
php artisan db:seed --force
```

## 5. Cache Config & Verify Permissions
Ensure `storage/` and `bootstrap/cache/` are writable (`755` or `775`), then optimize:
```bash
php artisan optimize
```

## 6. PHP Upload Limit (for 10 MB Resumes)
In **cPanel -> Select PHP Version -> Options**, verify:
- `upload_max_filesize = 12M` (or higher)
- `post_max_size = 16M` (or higher)

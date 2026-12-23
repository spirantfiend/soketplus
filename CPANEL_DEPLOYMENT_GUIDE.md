# Soket Plus (soketplus.com) — Shared Hosting & cPanel Deployment Guide

This guide walks you through deploying **Soket Plus** to any shared hosting server powered by **cPanel** (e.g. Namecheap, Bluehost, Hostinger cPanel, local Bangladeshi shared hosting providers).

---

## Prerequisites Checked & Prepared

All production assets are pre-compiled and included in the codebase.
- **PHP Version**: 8.2 or 8.3
- **PHP Extensions Required**: `pdo_mysql`, `curl`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo` (enabled by default on modern cPanel hosts).
- **Node.js**: **NOT REQUIRED on the shared hosting server**. All Tailwind CSS and Alpine.js assets are already pre-built in `public/build/`.

---

## Deployment Steps

### Step 1: Create Database in cPanel
1. Log into your **cPanel** account.
2. Navigate to **MySQL® Databases** (or **MySQL® Database Wizard**).
3. Create a new database: e.g. `cpaneluser_soketplus`.
4. Create a new database user: e.g. `cpaneluser_dbuser` and generate a strong password.
5. Add the user to the database with **ALL PRIVILEGES**.

### Step 2: Import Database Schema via phpMyAdmin
1. In cPanel, click on **phpMyAdmin**.
2. Select your newly created database (`cpaneluser_soketplus`) from the left sidebar.
3. Click the **Import** tab on the top menu.
4. Choose the provided **`soketplus_database.sql`** file from the root of this project.
5. Click **Import** at the bottom. All 14 tables and initial catalog seeders will populate immediately.

---

### Step 3: Upload Files to Shared Hosting

#### Method A: Recommended Secure Structure (Laravel outside `public_html`)
1. Open **cPanel File Manager**.
2. Go to your home directory (one level above `public_html`): `/home/username/`.
3. Create a new folder named `soketplus_app`.
4. Upload all project files and folders **EXCEPT** the contents of the `public/` directory into `/home/username/soketplus_app/`.
5. Upload the contents of the `public/` folder directly into your `/home/username/public_html/` folder.
6. Edit `/home/username/public_html/index.php`:
   ```php
   // Update the paths to point to your soketplus_app directory:
   require __DIR__.'/../soketplus_app/vendor/autoload.php';
   $app = require_once __DIR__.'/../soketplus_app/bootstrap/app.php';
   ```

#### Method B: Single Directory Structure (All inside `public_html`)
If your cPanel host does not allow access above `public_html`:
1. Upload the entire project into `/home/username/public_html/`.
2. The root `.htaccess` file provided in this repository will automatically redirect all inbound traffic safely into the `/public/` directory.

---

### Step 4: Configure Production Environment (`.env`)
In your uploaded project root (e.g. `/home/username/soketplus_app/.env`), update the following keys:

```ini
APP_NAME="Soket Plus"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://soketplus.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=cpaneluser_soketplus
DB_USERNAME=cpaneluser_dbuser
DB_PASSWORD=your_secure_cpanel_db_password

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

---

### Step 5: Setup Background Cron Job (cPanel Cron Jobs)
To handle order notifications, queue processing, and cache cleanup:
1. In cPanel, navigate to **Cron Jobs**.
2. Under *Common Settings*, select **Once Per Minute (* * * * *)**.
3. In the *Command* field, enter:
   ```bash
   /usr/local/bin/php /home/username/soketplus_app/artisan schedule:run >> /dev/null 2>&1
   ```
   *(Replace `/home/username/soketplus_app` with your actual file path shown in cPanel).*
4. Click **Add New Cron Job**.

---

## Default Administrative Credentials

| Portal | URL | Email | Password |
| :--- | :--- | :--- | :--- |
| **Backoffice Admin** | `https://soketplus.com/admin/login` | `admin@soketplus.com` | `admin12345` |
| **Customer Demo** | `https://soketplus.com/login` | `customer@soketplus.com` | `customer123` |

---

## Post-Deployment Checklist
- [ ] Test customer flow: add to basket &rarr; mini-cart slide-over drawer &rarr; checkout &rarr; confirmation.
- [ ] Test admin panel: verify sales graphs, order status updater, and product specifications editor.
- [ ] Confirm SSL certificate (HTTPS) is active via cPanel AutoSSL / Let's Encrypt.

# Soket Plus — Electrical & Automation E-Commerce Platform

Soket Plus is an enterprise-grade electrical components, switchgear, automation, and B2B contractor platform built with **Laravel 11**, **Tailwind CSS v4**, and **Alpine.js**.

---

## Prerequisites

Before running the application, make sure the following are installed and running on your system:

1. **PHP 8.2 or higher** (Available in XAMPP at `C:\xampp\php`)
2. **Composer** (PHP dependency manager)
3. **Node.js (v18+) & npm** (For asset compilation)
4. **MySQL Database Server** (Start via XAMPP Control Panel)

---

## Manual Setup & Run Instructions

Follow these step-by-step instructions in PowerShell or Terminal:

### Step 1: Open Terminal in the Project Directory
```powershell
cd "d:\Website Development\SoketPlus"
```

### Step 2: Ensure PHP is in your Environment PATH (if using XAMPP)
If PHP is not in your global system PATH, run this in your terminal session:
```powershell
$env:Path = "C:\xampp\php;" + $env:Path
```
*(Verify by running `php -v`)*

### Step 3: Start MySQL Database
- Open **XAMPP Control Panel** and click **Start** next to **MySQL** (port `3306`).
- Ensure the database `soketplus_db` exists in phpMyAdmin (`http://localhost/phpmyadmin`) or create it:
```sql
CREATE DATABASE IF NOT EXISTS soketplus_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 4: Install Dependencies (If First Time)
```powershell
# Install PHP vendor packages
composer install

# Install Frontend dependencies
npm install
```

### Step 5: Configure Environment & Database Migrations (If Needed)
If setting up a fresh installation:
```powershell
# Generate application key (if not already present in .env)
php artisan key:generate

# Run migrations and seed sample electrical catalogue data
php artisan migrate --seed

# Create storage symlink for uploaded media
php artisan storage:link
```

### Step 6: Build or Watch Frontend Assets
For development (with hot reload):
```powershell
npm run dev
```
Or build minified production bundles:
```powershell
npm run build
```

### Step 7: Launch Laravel Development Server
Open a terminal and run:
```powershell
$env:Path = "C:\xampp\php;" + $env:Path
php artisan serve --port=8000
```

---

## Access URLs & Credentials

Once the server is running on `http://127.0.0.1:8000`:

| Portal | URL | Credentials |
| :--- | :--- | :--- |
| **Storefront** | `http://127.0.0.1:8000` | Public access |
| **Customer Account** | `http://127.0.0.1:8000/account` | Customer registration or login |
| **Admin Login** | `http://127.0.0.1:8000/admin/login` | Super Admin / Sub Admin credentials below |
| **Super Admin Access** | Full System & Roles Access | `admin@soketplus.com` / `admin12345` |
| **Sub-Admin Access** | Operations & Catalogue (System Tools shielded) | `subadmin@soketplus.com` / `subadmin123` |

---

## Helpful Maintenance Commands

- **Clear all application caches:**
  ```powershell
  php artisan optimize:clear
  ```
- **Clear view templates:**
  ```powershell
  php artisan view:clear
  ```
- **Stop server:**
  Press `Ctrl + C` in the terminal running `php artisan serve`.

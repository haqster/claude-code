# Lane Guide

A subscription-based lender/banking directory service built in PHP.

## Phase 1 Setup (Auth System)

### 1. Create the database

In phpMyAdmin or via terminal:
```bash
mysql -u root -p < database/migrations/001_create_users_table.sql
```

### 2. Configure environment

```bash
cp .env.example .env
```

Edit `.env` with your database credentials and settings.

### 3. Install dependencies (requires Composer)

```bash
composer install
```

> **On cPanel:** If Composer is available via SSH, run the above. Otherwise run it locally and upload the `vendor/` folder.

### 4. Point web root to `public/`

In cPanel, set your domain's **Document Root** to the `public/` folder.

### 5. Start development server (local only)

```bash
php -S localhost:8000 -t public
```

Then visit `http://localhost:8000`.

## Project Structure

```
laneguide/
├── public/            ← Web root (point your domain here)
│   ├── index.php      ← Front controller
│   ├── .htaccess
│   └── assets/css/
├── app/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│   └── Middleware/
├── config/
├── database/migrations/
├── storage/logs/
├── composer.json
├── .env.example
└── .env               ← Created by you (not committed)
```

## Pages (Phase 1)

| URL | Description |
|-----|-------------|
| `/` | Homepage |
| `/login` | Login |
| `/register` | Registration |
| `/forgot-password` | Password reset |
| `/logout` | Logout |

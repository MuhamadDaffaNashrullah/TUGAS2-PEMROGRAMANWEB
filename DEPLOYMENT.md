# 🚀 Deployment Guide - Vercel

## ⚠️ Important Note

**Vercel tidak support MySQL database secara native.** Project ini menggunakan MySQL yang memerlukan database server. Untuk deployment production, ada 2 opsi:

---

## Option 1: Deploy ke Hosting PHP Tradisional (RECOMMENDED)

### Hosting yang Support PHP + MySQL:
1. **Hostinger** - Murah, support PHP & MySQL
2. **Niagahoster** - Indonesia, support cPanel
3. **000webhost** - Free tier available
4. **InfinityFree** - Free PHP & MySQL hosting

### Steps:
1. Upload files via FTP/cPanel File Manager
2. Import `database/schema.sql` ke MySQL via phpMyAdmin
3. Update `config/database.php` dengan credentials hosting
4. Setup `.htaccess` untuk URL rewriting
5. Test di `yourdomain.com`

---

## Option 2: Vercel + External MySQL (Serverless)

### Required Services:
- **Vercel** (hosting frontend + PHP serverless)
- **PlanetScale** atau **Railway** (MySQL database hosting)

### Steps:

### 1. Setup Database di PlanetScale

```bash
# Install PlanetScale CLI
scoop install planetscale

# Login
pscale auth login

# Create database
pscale database create cv-multiuser --region ap-southeast

# Get connection string
pscale connect cv-multiuser main
```

### 2. Update config/database.php

```php
<?php
// Use environment variables for production
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'cv_multiuser');

// SSL for PlanetScale
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (strpos(DB_HOST, 'planetscale') !== false) {
    $conn->ssl_set(NULL, NULL, NULL, NULL, NULL);
}
?>
```

### 3. Deploy ke Vercel

```bash
# Install Vercel CLI
npm i -g vercel

# Login
vercel login

# Deploy
cd "c:\Users\X395\KULIAH SEM 6\PEMROGRAMAN WEB\TUGAS\TUGAS 1"
vercel
```

### 4. Set Environment Variables di Vercel

Go to: **Vercel Dashboard → Project → Settings → Environment Variables**

Add:
```
DB_HOST=your-planetscale-host.psdb.cloud
DB_USER=your-username
DB_PASS=your-password
DB_NAME=cv-multiuser
```

### 5. Import Database Schema

```bash
# Connect to PlanetScale
pscale shell cv-multiuser main

# Import schema
SOURCE database/schema.sql;
```

---

## Option 3: Static Demo (GitHub Pages)

Untuk demo tanpa backend:

1. **Gunakan `index.html`** sebagai static CV
2. Deploy ke GitHub Pages
3. Tidak ada login/dashboard (pure static)

```bash
# Enable GitHub Pages
GitHub Repo → Settings → Pages → Source: main branch
```

**URL:** `https://username.github.io/TUGAS-1-PEMROGRAMAN-INTERNET/`

---

## 📝 Recommendation

**Untuk Assignment/Submission:**
- ✅ **Option 1** (PHP Hosting) - Full features, easiest
- ✅ **Local** (XAMPP) - Demo via video/screenshots
- ⚠️ **Option 2** (Vercel + PlanetScale) - Complex setup, serverless

**Untuk Production:**
- ✅ PHP Hosting dengan cPanel
- ✅ VPS (Digital Ocean, Linode) dengan LAMP stack

---

## 🔧 Troubleshooting

### Vercel Deployment Issues

**"Module not found"**
- Ensure all PHP files use relative paths
- Check `vercel.json` configuration

**"Database connection failed"**
- Verify environment variables
- Test database connection separately
- Check if MySQL host allows remote connections

**"404 on dynamic routes"**
- Verify `.htaccess` works
- Check `vercel.json` routes configuration

---

## 📚 Useful Links

- [Vercel PHP Documentation](https://vercel.com/docs/runtimes/php)
- [PlanetScale Documentation](https://planetscale.com/docs)
- [Railway MySQL Setup](https://railway.app/)

---

**💡 Tip:** Untuk demo assignment, gunakan local XAMPP dan record video demo atau screenshot setiap fitur!

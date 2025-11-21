# 🚀 Quick Start Guide

## ✅ What I Fixed:

1. **SQL Syntax Error** - Fixed missing `INDEX` keyword in create_database.sql
2. **JavaScript Fetch Path** - Changed from `/pwebKuliner/src/php/...` to `src/php/...` (relative path)
3. **CORS Headers** - Updated to allow all localhost origins
4. **Database Configuration** - Created separate config file for easy management
5. **Image Paths** - Fixed all image paths to use relative URLs

## 🔧 Setup Steps:

### 1️⃣ Start XAMPP
- Open XAMPP Control Panel
- Start **Apache** (for PHP)
- Start **MySQL** (for Database)

### 2️⃣ Configure Database Password
Open: `src/php/db_config.php`

Change this line if you have a MySQL password:
```php
define('DB_PASS', ''); // Default XAMPP is empty, or put your password here
```

### 3️⃣ Create Database
**Option A - phpMyAdmin (Recommended):**
1. Go to: http://localhost/phpmyadmin
2. Click "SQL" tab
3. Copy all content from `db/create_database.sql`
4. Paste and click "Go"

**Option B - Command Line:**
```bash
mysql -u root -p < db/create_database.sql
```

### 4️⃣ Test Connection
Open in browser: **http://localhost/pwebKuliner/src/php/test_connection.php**

This will show you:
- ✓ If PHP is working
- ✓ If MySQL connection works
- ✓ If database exists
- ✓ If table structure is correct
- ✓ Current bookings in database

### 5️⃣ Run Your Website

**Option A - Through XAMPP:**
1. Copy `pwebKuliner` folder to `C:\xampp\htdocs\`
2. Open: http://localhost/pwebKuliner/index.html

**Option B - VS Code Live Server:**
1. Right-click `index.html`
2. Click "Open with Live Server"
3. Website opens automatically

### 6️⃣ Test Booking Form
1. Scroll to "Book A Table" section
2. Fill out the form
3. Click "Booking Sekarang"
4. You should see "Booking berhasil! Terima kasih."
5. Check phpMyAdmin to verify the data was saved

## 🐛 Troubleshooting:

### Problem: "Connection failed"
**Solution:** 
- Open XAMPP, make sure MySQL is running (green)
- Check password in `src/php/db_config.php`
- Default XAMPP password is empty string `''`

### Problem: "Database not found"
**Solution:** 
- Run the SQL from `db/create_database.sql` in phpMyAdmin
- Or use the test connection page to diagnose

### Problem: Form doesn't submit
**Solution:** 
- Open Browser Console (F12)
- Look for errors
- Make sure Apache is running in XAMPP
- Verify you're accessing via http://localhost (not file://)

### Problem: CORS Error
**Solution:**
- Make sure you're using http://localhost, not opening file directly
- Apache must be running in XAMPP

## 📁 File Structure:
```
pwebKuliner/
├── index.html                          ← Main website
├── DATABASE_SETUP.md                   ← Detailed setup guide
├── QUICK_START.md                      ← This file
├── db/
│   └── create_database.sql            ← Database creation script
├── src/
│   ├── php/
│   │   ├── db_config.php              ← Database configuration
│   │   ├── process_booking.php        ← Form handler
│   │   └── test_connection.php        ← Connection test page
│   ├── js/
│   │   └── booking.js                 ← Form submission JS
│   └── css/
│       └── style.css                  ← Styles
└── assets/
    └── images/                         ← All images
```

## 🎯 Important URLs:

- **Website**: http://localhost/pwebKuliner/index.html
- **Test Connection**: http://localhost/pwebKuliner/src/php/test_connection.php
- **phpMyAdmin**: http://localhost/phpmyadmin
- **XAMPP Control**: C:\xampp\xampp-control.exe

## 💡 Tips:

1. Always start XAMPP before testing
2. Use the test_connection.php page to diagnose issues
3. Check browser console (F12) for JavaScript errors
4. Check phpMyAdmin to see if data is being saved
5. Default XAMPP MySQL password is empty (no password)

## ✨ Next Steps:

Once everything works:
1. Customize the form validation
2. Add email notifications for bookings
3. Create an admin panel to manage bookings
4. Add booking confirmation page

---
**Need more help?** Check `DATABASE_SETUP.md` for detailed information.

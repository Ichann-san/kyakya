# Database Setup Guide for Kya-Kya Pecinan Website

## Prerequisites
- XAMPP installed and running
- MySQL/MariaDB service running in XAMPP Control Panel
- Apache service running in XAMPP Control Panel

## Setup Steps

### 1. Configure Database Password
Open `src/php/db_config.php` and set your MySQL password:
- Default XAMPP: Leave it as empty string `''`
- If you set a password: Change `DB_PASS` to your password

### 2. Create Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click on "SQL" tab
3. Copy and paste the contents of `db/create_database.sql`
4. Click "Go" to execute

**OR** use command line:
```bash
mysql -u root -p < db/create_database.sql
```

### 3. Verify Database
In phpMyAdmin, check that:
- Database `kya_kya` exists
- Table `bookings` exists with these columns:
  - id, name, email, phone, people, reservation_date, reservation_time, message, created_at

### 4. Configure Live Server
1. Make sure your project folder is in XAMPP's htdocs directory
   - Example: `C:\xampp\htdocs\pwebKuliner`
   
2. Access via: `http://localhost/pwebKuliner/index.html`

**OR** use VS Code Live Server:
- Just open index.html and click "Go Live"
- The PHP backend will still connect through localhost

### 5. Test the Connection
1. Open the website in your browser
2. Scroll to the booking form
3. Fill out the form and submit
4. Check for success/error messages
5. Verify in phpMyAdmin that the booking was added to the database

## Troubleshooting

### "Connection failed" error
- Check XAMPP Control Panel - MySQL must be running (green)
- Verify password in `src/php/db_config.php` matches your MySQL password
- Default XAMPP password is empty string `''`

### "Database not found" error
- Run the SQL script from `db/create_database.sql` in phpMyAdmin
- Make sure database name is exactly `kya_kya`

### CORS errors in browser console
- Make sure Apache is running in XAMPP
- Access PHP files through http://localhost (not file://)

### Form submission doesn't work
- Check browser console (F12) for JavaScript errors
- Verify the fetch URL points to the correct PHP file
- Make sure PHP file path is: `src/php/process_booking.php`

## Default Configuration
- **Database Host**: localhost
- **Database Name**: kya_kya
- **Database User**: root
- **Database Password**: '' (empty for default XAMPP)
- **PHP Backend**: src/php/process_booking.php

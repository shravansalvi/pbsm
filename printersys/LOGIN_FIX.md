# Login Issue - Quick Fix Guide

## Problem
The login is not accepting username "admin" and password "admin123"

## Cause
The sample data file had incorrect password hashes that don't match "admin123"

## Solution

### Option 1: Run the Password Fix SQL (Quickest)
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select database: `printer_management_system`
3. Click "SQL" tab
4. Copy and paste this SQL:
   ```sql
   UPDATE users SET password = '$2y$10$cIb9x.7dkyJ5lQj9SLcePutBQNJSbWDDq7fKRXGDS8Xa1UEHHUuCu' 
   WHERE username IN ('admin', 'staff1', 'staff2');
   ```
5. Click "Go"
6. Try logging in again with: **admin** / **admin123**

### Option 2: Import the Fix File
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Select database: `printer_management_system`
3. Click "Import" tab
4. Choose file: `database/fix_passwords.sql`
5. Click "Go"
6. Try logging in again

### Option 3: Re-import Sample Data (Clean Install)
1. Open phpMyAdmin
2. Select database: `printer_management_system`
3. Click "SQL" tab
4. Run: `TRUNCATE TABLE users;`
5. Click "Import" tab
6. Import the updated `database/sample_data.sql` file
7. Try logging in

## Verify Fix
After running any of the above solutions:
- Go to: `http://localhost/printersys/`
- Username: **admin**
- Password: **admin123**
- Should successfully login to dashboard

## Default Credentials (All Updated)
| Username | Password | Role  |
|----------|----------|-------|
| admin    | admin123 | Admin |
| staff1   | admin123 | Staff |
| staff2   | admin123 | Staff |

## Still Having Issues?

### Check Database Connection
1. Verify MySQL is running in XAMPP
2. Check database name is: `printer_management_system`
3. Verify config in `config/config.php`

### Check Database Exists
1. Open phpMyAdmin
2. Look for `printer_management_system` in left sidebar
3. Click on it and verify `users` table exists
4. Click on `users` table and verify there are 3 rows

### Enable Error Display
If you see a blank page, check for PHP errors:
1. Open `config/config.php`
2. Lines 35-36 should have:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```

---

**The issue has been fixed!** The sample_data.sql file has been updated with the correct password hashes.

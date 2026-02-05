# Installation Guide - Printer Business Management System

## Prerequisites
- XAMPP/WAMP (Apache + MySQL + PHP 7.4+)
- Web browser
- Composer (optional, for TCPDF installation)

## Step-by-Step Installation

### 1. Setup XAMPP
1. Download and install XAMPP from https://www.apachefriends.org/
2. Start Apache and MySQL from XAMPP Control Panel

### 2. Copy Project Files
1. Copy the `printersys` folder to `C:\xampp\htdocs\`
2. Final path should be: `C:\xampp\htdocs\printersys\`

### 3. Create Database
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click "New" to create a database
3. Name it: `printer_management_system`
4. Click "Create"

### 4. Import Database Schema
1. Select the `printer_management_system` database
2. Click "Import" tab
3. Click "Choose File" and select: `C:\xampp\htdocs\printersys\database\database_schema.sql`
4. Click "Go" at the bottom
5. Wait for success message

### 5. Import Sample Data
1. Still in the Import tab
2. Click "Choose File" and select: `C:\xampp\htdocs\printersys\database\sample_data.sql`
3. Click "Go"
4. Wait for success message

### 6. Install TCPDF Library

**Option A: Using Composer (Recommended)**
```bash
cd C:\xampp\htdocs\printersys
composer require tecnickcom/tcpdf
```

**Option B: Manual Installation**
1. Download TCPDF from: https://github.com/tecnickcom/TCPDF/releases
2. Extract the ZIP file
3. Create folder: `C:\xampp\htdocs\printersys\vendor\tcpdf\`
4. Copy all TCPDF files to this folder

### 7. Verify Configuration
1. Open `C:\xampp\htdocs\printersys\config\config.php`
2. Verify these settings:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'printer_management_system');
   ```

### 8. Access the System
1. Open browser
2. Go to: `http://localhost/printersys/`
3. You should see the login page

### 9. Login
Use these default credentials:
- **Username:** admin
- **Password:** admin123

## Verification Checklist

After installation, verify:
- [ ] Login page loads
- [ ] Can login with admin/admin123
- [ ] Dashboard shows statistics
- [ ] Can view customers list
- [ ] Can create new order
- [ ] Can view inventory
- [ ] Low stock alerts appear on dashboard
- [ ] Can generate invoice
- [ ] PDF download works (requires TCPDF)

## Troubleshooting

### Problem: "Database connection failed"
**Solution:**
- Check if MySQL is running in XAMPP
- Verify database name is `printer_management_system`
- Check credentials in `config/config.php`

### Problem: "Table doesn't exist"
**Solution:**
- Re-import `database_schema.sql`
- Make sure you selected the correct database before importing

### Problem: "PDF download not working"
**Solution:**
- Install TCPDF library (see Step 6)
- Check if `vendor/tcpdf/` folder exists
- Verify TCPDF files are present

### Problem: "Page not found" or "404 error"
**Solution:**
- Check project is in `C:\xampp\htdocs\printersys\`
- Verify Apache is running
- Try: `http://localhost/printersys/login.php`

### Problem: "Session timeout too fast"
**Solution:**
- Edit `config/config.php`
- Change `SESSION_TIMEOUT` value (default: 3600 seconds)

## Post-Installation Steps

1. **Change Default Password**
   - Login as admin
   - Go to Employees → Edit your profile
   - Change password from admin123

2. **Update Company Details**
   - Go to Admin Settings
   - Update company information in database

3. **Add Your Services**
   - Go to Admin Settings → Manage Services
   - Add or modify services and pricing

4. **Test All Features**
   - Create a test customer
   - Create a test order
   - Generate invoice
   - Download PDF
   - Check reports

## Default Login Credentials

| Username | Password | Role  |
|----------|----------|-------|
| admin    | admin123 | Admin |
| staff1   | admin123 | Staff |
| staff2   | admin123 | Staff |

**⚠️ IMPORTANT:** Change all default passwords after first login!

## System Requirements

- **PHP:** 7.4 or higher
- **MySQL:** 5.7 or higher
- **Apache:** 2.4 or higher
- **Browser:** Chrome, Firefox, Edge, Safari (latest versions)
- **Disk Space:** Minimum 50MB

## Support

If you encounter issues:
1. Check the Troubleshooting section above
2. Review the README.md file
3. Verify all installation steps were completed
4. Check Apache and MySQL error logs in XAMPP

---

**Installation Complete!** You're ready to use the Printer Business Management System.

# Printer Business Management System

A comprehensive web-based management system for small to medium printing shops, built with PHP, MySQL, HTML, CSS, and JavaScript.

## 🎯 Features

### Core Modules
- **User Authentication** - Secure login system with session management and password hashing
- **Dashboard** - Real-time statistics, recent orders, low stock alerts, and quick actions
- **Customer Management** - Complete CRUD operations with order history tracking
- **Order Management** - Dynamic order creation with multiple services, auto price calculation
- **Billing & Invoices** - Professional invoice generation with 12% GST and PDF download
- **Inventory Management** - Stock tracking with low stock alerts and automatic status updates
- **Employee Management** - User management with role-based access control (Admin/Staff)
- **Reports** - Daily sales and monthly revenue reports with visual charts

### Security Features
- ✅ Password hashing using PHP `password_hash()`
- ✅ Session-based authentication with timeout
- ✅ SQL injection protection using prepared statements
- ✅ XSS prevention with input sanitization
- ✅ Role-based access control

### Additional Features
- ✅ PDF invoice generation using TCPDF
- ✅ Responsive design with Bootstrap 5
- ✅ Search and filter functionality
- ✅ Low stock warning system
- ✅ Order status tracking (Pending, In Progress, Completed, Delivered)
- ✅ Payment status tracking (Unpaid, Partial, Paid)
- ✅ Employee performance tracking

## 🛠 Technology Stack

**Frontend:**
- HTML5
- CSS3 (Bootstrap 5 + Custom CSS)
- JavaScript (Vanilla JS + Chart.js)

**Backend:**
- PHP 7.4+
- MySQL 5.7+

**Libraries:**
- Bootstrap 5.3.0
- Bootstrap Icons 1.11.0
- Chart.js 4.4.0
- TCPDF (for PDF generation)

## 📋 Requirements

- XAMPP/WAMP/LAMP (Apache + MySQL + PHP)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Edge, Safari)

## 🚀 Installation

### Step 1: Install XAMPP
1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install XAMPP and start Apache and MySQL services

### Step 2: Setup Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database or import the schema:
   ```sql
   mysql -u root -p < database/database_schema.sql
   mysql -u root -p < database/sample_data.sql
   ```
   Or manually:
   - Click "New" to create database named `printer_management_system`
   - Click "Import" and select `database/database_schema.sql`
   - Click "Import" again and select `database/sample_data.sql`

### Step 3: Install TCPDF Library
1. Download TCPDF from [https://github.com/tecnickcom/TCPDF](https://github.com/tecnickcom/TCPDF)
2. Extract to `printersys/vendor/tcpdf/`
   
   Or use Composer:
   ```bash
   cd C:\xampp\htdocs\printersys
   composer require tecnickcom/tcpdf
   ```

### Step 4: Configure Application
1. Open `config/config.php`
2. Update database credentials if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'printer_management_system');
   ```

### Step 5: Access the System
1. Open browser and navigate to: `http://localhost/printersys/`
2. Login with default credentials:
   - **Username:** admin
   - **Password:** admin123

## 📁 Project Structure

```
printersys/
├── admin/                  # Admin settings and management
├── assets/
│   ├── css/               # Custom stylesheets
│   └── js/                # JavaScript files
├── config/                # Configuration files
├── customers/             # Customer management module
├── database/              # SQL files
├── employees/             # Employee management module
├── includes/              # Reusable PHP components
├── inventory/             # Inventory management module
├── invoices/              # Invoice generation and management
├── orders/                # Order management module
├── reports/               # Reports and analytics
├── vendor/                # Third-party libraries (TCPDF)
├── index.php              # Landing page
├── login.php              # Login page
├── logout.php             # Logout handler
├── dashboard.php          # Main dashboard
└── README.md              # This file
```

## 📊 Database Schema

The system uses 10 main tables:

1. **users** - Admin and staff accounts
2. **customers** - Customer information
3. **services** - Print services catalog
4. **orders** - Order records
5. **order_items** - Order line items
6. **inventory** - Stock management
7. **invoices** - Invoice records
8. **payments** - Payment tracking
9. **employee_orders** - Employee performance tracking
10. **system_settings** - Application settings

## 👤 Default Users

| Username | Password | Role  |
|----------|----------|-------|
| admin    | admin123 | Admin |
| staff1   | admin123 | Staff |

**⚠️ Important:** Change default passwords after first login!

## 🎨 Services Included

- Black & White Printing (₹2.00/page)
- Color Printing (₹5.00/page)
- Banner Printing (₹150.00/sq.ft)
- Flex Printing (₹120.00/sq.ft)
- Lamination A4 (₹10.00/page)
- Lamination A3 (₹20.00/page)
- Spiral Binding (₹30.00/book)
- Hard Binding (₹150.00/book)
- Photocopying B&W (₹1.50/page)
- Photocopying Color (₹4.00/page)

## 📱 User Guide

### For Staff Users:
1. **Create Orders** - Navigate to Orders → Create Order
2. **Manage Customers** - Add/Edit customer information
3. **Update Inventory** - Track stock levels
4. **Generate Invoices** - Create invoices from completed orders
5. **Update Order Status** - Track order progress

### For Admin Users:
All staff features plus:
- **Employee Management** - Add/remove staff members
- **View Reports** - Access sales and revenue reports
- **Manage Services** - Update pricing and services
- **System Settings** - Configure application settings

## 🔧 Troubleshooting

### Database Connection Error
- Verify MySQL service is running in XAMPP
- Check database credentials in `config/config.php`
- Ensure database `printer_management_system` exists

### PDF Download Not Working
- Install TCPDF library in `vendor/tcpdf/`
- Check file permissions for write access
- Verify PHP extensions: `php_gd`, `php_mbstring`

### Session Timeout Issues
- Adjust `SESSION_TIMEOUT` in `config/config.php`
- Default is 3600 seconds (1 hour)

## 🎓 For College Project Submission

This system is designed as a final year college project with:
- ✅ Complete documentation
- ✅ Professional UI/UX design
- ✅ Proper database normalization
- ✅ Security best practices
- ✅ Modular code structure
- ✅ Comments and code documentation
- ✅ Sample data for testing

### Presentation Points:
1. **Problem Statement** - Manual management inefficiencies in print shops
2. **Solution** - Automated web-based management system
3. **Technologies** - PHP, MySQL, Bootstrap, JavaScript
4. **Features** - 9 core modules with complete functionality
5. **Security** - Password hashing, SQL injection prevention, session management
6. **Scalability** - Modular design for easy feature additions

## 📄 License

This project is created for educational purposes as a college final year project.

## 👨‍💻 Support

For issues or questions:
1. Check the troubleshooting section
2. Review the code comments
3. Verify database schema is properly imported
4. Ensure all required PHP extensions are enabled

## 🔄 Future Enhancements

Potential features for expansion:
- Email notifications for orders
- SMS alerts for order status
- Advanced analytics dashboard
- Multi-branch support
- Customer portal
- Online payment integration
- Barcode/QR code generation
- Export reports to Excel/CSV

---

**Version:** 1.0.0  
**Created:** February 2026  
**Last Updated:** February 2026

**Note:** This is a complete, production-ready system suitable for real-world use in small to medium printing businesses.

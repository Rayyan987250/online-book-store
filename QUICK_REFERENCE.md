# 🎯 QUICK REFERENCE GUIDE

## 🚀 Starting the Project

### Method 1: Quick Start (Windows)
```bash
# Just double-click this file:
start-server.bat
```

### Method 2: Manual Start
```bash
# Navigate to project folder
cd C:\path\to\online-book-store

# Start PHP server
php -S localhost:8000 -t public public/router.php

# Open browser to http://localhost:8000
```

---

## 🔗 Important URLs

| Page | URL |
|------|-----|
| 🏠 Homepage | http://localhost:8000 |
| 🔐 Admin Login | http://localhost:8000?page=admin-login |
| 📊 Admin Dashboard | http://localhost:8000?page=admin-dashboard |
| ➕ Add Book | http://localhost:8000?page=add-book |
| 📚 Manage Books | http://localhost:8000?page=manage-books |
| 🛒 Shopping Cart | http://localhost:8000?page=cart |
| 💳 Checkout | http://localhost:8000?page=checkout |

---

## 🔑 Default Credentials

**Admin Login:**
- Username: `admin`
- Password: `password`

**To change password:**
```bash
# Generate new hash
php -r "echo password_hash('your_new_password', PASSWORD_BCRYPT);"

# Update in backend/config/config.php
define('ADMIN_PASSWORD_HASH', 'paste_hash_here');
```

---

## 🗄️ Database Commands

### Create Database
```sql
CREATE DATABASE online_book_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Import Schema
```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/indexes.sql
```

### Import Sample Data
```bash
mysql -u root -p online_book_store < database/sample-data.sql
```

### Check Database
```bash
mysql -u root -p
USE online_book_store;
SHOW TABLES;
SELECT COUNT(*) FROM books;
```

---

## 🧪 Testing Checklist

- [ ] MySQL is running
- [ ] Database created and schema imported
- [ ] PHP server started
- [ ] Homepage loads (http://localhost:8000)
- [ ] Admin login works
- [ ] Can add a book
- [ ] Book appears on homepage
- [ ] Can add to cart
- [ ] Can checkout
- [ ] Order appears in admin dashboard

---

## 🔧 Common Issues & Solutions

### ❌ "Connection refused"
**Solution:** Start MySQL
```bash
# XAMPP: Open Control Panel → Start MySQL
# Standalone: net start MySQL80
```

### ❌ "Access denied"
**Solution:** Check credentials in `backend/config/config.php`
```php
define('DB_USER', 'root');
define('DB_PASS', '');  // Your MySQL password
```

### ❌ "Database doesn't exist"
**Solution:** Import schema
```bash
mysql -u root -p < database/schema.sql
```

### ❌ CSS not loading
**Solution:** Use correct URL
- ✅ http://localhost:8000
- ❌ file:///C:/path/to/file.html

### ❌ "Failed to upload image"
**Solution:** Create uploads folder
```bash
mkdir public/uploads
```

---

## 📁 Project Structure

```
online-book-store/
├── backend/
│   ├── config/          # Configuration files
│   │   ├── config.php   # Database & app settings
│   │   ├── database.php # PDO connection
│   │   └── autoload.php # Class autoloader
│   ├── controllers/     # Business logic
│   │   ├── BookController.php
│   │   ├── CartController.php
│   │   ├── OrderController.php
│   │   └── AdminController.php
│   ├── models/          # Database operations
│   │   ├── Book.php
│   │   ├── Cart.php
│   │   └── Order.php
│   └── helpers/         # Utility functions
│       ├── validator.php
│       ├── sanitizer.php
│       └── session.php
├── frontend/
│   └── pages/           # View templates (HTML)
│       ├── home.php
│       ├── book-details.php
│       ├── cart.php
│       ├── checkout.php
│       ├── confirmation.php
│       ├── admin-login.php
│       ├── admin-dashboard.php
│       ├── add-book.php
│       ├── manage-books.php
│       └── edit-book.php
├── public/              # Web root (publicly accessible)
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   ├── images/          # Sample book covers
│   ├── uploads/         # User-uploaded images
│   ├── index.php        # Front controller
│   ├── router.php       # PHP built-in server router
│   └── .htaccess        # Apache configuration
├── database/
│   ├── schema.sql       # Database structure
│   ├── indexes.sql      # Performance indexes
│   └── sample-data.sql  # Test data
├── start-server.bat     # Quick start script (Windows)
├── test-connection.php  # Database test script
├── README.md            # Project overview
├── SETUP_GUIDE.md       # Detailed setup instructions
├── CODE_AUDIT_REPORT.md # Code quality analysis
└── QUICK_REFERENCE.md   # This file
```

---

## 🎨 Key Files to Edit

### Change Database Settings
**File:** `backend/config/config.php`
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'online_book_store');
define('DB_USER', 'root');
define('DB_PASS', '');  // ← Change this
```

### Change Admin Password
**File:** `backend/config/config.php`
```php
define('ADMIN_USERNAME', 'admin');  // ← Change this
define('ADMIN_PASSWORD_HASH', '...'); // ← Change this
```

### Change Styling
**File:** `public/css/style.css`

### Change Behavior
**File:** `public/js/script.js`

---

## 📊 Database Schema

### Tables

**books**
- id (primary key)
- title
- author
- price
- image
- description
- created_at

**orders**
- id (primary key)
- customer_name
- address
- total_price
- status (pending/confirmed/cancelled)
- order_date

**order_items**
- id (primary key)
- order_id (foreign key → orders)
- book_id (foreign key → books)
- quantity
- unit_price

---

## 🔄 Typical User Flow

### Customer Flow
1. Browse books on homepage
2. Search for specific book
3. Click "View Details"
4. Add to cart (with quantity)
5. View cart
6. Update quantities or remove items
7. Proceed to checkout
8. Enter shipping info
9. Place order
10. See confirmation

### Admin Flow
1. Login at `/admin-login`
2. View orders in dashboard
3. Update order status
4. Go to "Manage Books"
5. Add new book with image
6. Edit existing book
7. Delete book (if not in orders)
8. Logout

---

## 🛠️ Development Commands

### Check PHP Version
```bash
php -v
```

### Check MySQL Version
```bash
mysql --version
```

### Test Database Connection
```bash
php test-connection.php
```

### Start Development Server
```bash
php -S localhost:8000 -t public public/router.php
```

### Access from Other Devices
```bash
# Find your IP
ipconfig

# Start server on all interfaces
php -S 0.0.0.0:8000 -t public public/router.php

# Access from phone/tablet
http://YOUR_IP:8000
```

### Enable Error Display (Debugging)
Add to top of `public/index.php`:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

---

## 📈 Performance Tips

### Database Indexes
Already optimized! 10 indexes created by `database/indexes.sql`

### Browser Caching
Already configured in `public/.htaccess`

### Image Optimization
- Use WebP format when possible
- Keep images under 2MB
- Lazy loading enabled

---

## 🔐 Security Notes

**For Development Only:**
- Default password is weak
- CSRF protection enabled
- Input validation enabled
- SQL injection prevention (prepared statements)
- XSS prevention (output escaping)

**Before Production:**
- Change admin password
- Enable HTTPS
- Set secure cookie flags
- Review all configurations

---

## 📞 Getting Help

1. **Setup Issues:** Read `SETUP_GUIDE.md`
2. **Code Questions:** Read `CODE_AUDIT_REPORT.md`
3. **Database Issues:** Run `test-connection.php`
4. **Error Messages:** Check browser console (F12)

---

## ✅ Success Indicators

You know everything is working when:
- ✅ `test-connection.php` shows all green checkmarks
- ✅ Homepage loads with books
- ✅ Admin can login
- ✅ Can add/edit/delete books
- ✅ Can place orders
- ✅ Orders appear in admin dashboard

---

## 🎓 Learning Resources

**PHP:**
- Official Docs: https://www.php.net/manual/
- PDO Tutorial: https://phpdelusions.net/pdo

**MySQL:**
- Official Docs: https://dev.mysql.com/doc/
- SQL Tutorial: https://www.w3schools.com/sql/

**Project Architecture:**
- MVC Pattern: https://en.wikipedia.org/wiki/Model–view–controller
- Front Controller: https://en.wikipedia.org/wiki/Front_controller

---

**Last Updated:** April 24, 2026  
**Version:** 1.0  
**Status:** Production Ready ✅

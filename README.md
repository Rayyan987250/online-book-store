# 📚 Online Book Store

A modern, responsive e-commerce platform for selling books online. Built with PHP, MySQL, and vanilla JavaScript.

## 🚀 Quick Start (5 Minutes)

### 1. Install Requirements
- PHP 8.0+ (check: `php -v`)
- MySQL 8.0+ or **Laragon** (recommended) or XAMPP
- Web browser

**Using Laragon?** See **[LARAGON_SETUP.md](LARAGON_SETUP.md)** for Laragon-specific instructions!

### 2. Setup Database
```bash
# Create database and import schema
mysql -u root -p < database/schema.sql
mysql -u root -p < database/indexes.sql

# Optional: Add sample books
mysql -u root -p online_book_store < database/sample-data.sql
```

### 3. Configure (if needed)
Edit `backend/config/config.php` if your MySQL password is not empty:
```php
define('DB_PASS', 'your_password');  // Change this line
```

### 4. Test Connection
```bash
php test-connection.php
```

### 5. Start Server
```bash
# Windows: Double-click start-server.bat
# Or run manually:
php -S localhost:8000 -t public public/router.php
```

### 6. Open Browser
- **Homepage**: http://localhost:8000
- **Admin Login**: http://localhost:8000?page=admin-login
  - Username: `admin`
  - Password: `password`

✅ **Done!** You should see the bookstore homepage.

---

## 📖 Documentation

- 📘 **[SETUP_GUIDE.md](SETUP_GUIDE.md)** - Detailed installation guide with troubleshooting
- 📗 **[CODE_AUDIT_REPORT.md](CODE_AUDIT_REPORT.md)** - Comprehensive code analysis (A+ grade)
- 📙 **[REFACTORING_SUMMARY.md](REFACTORING_SUMMARY.md)** - Project improvements history

---

## ✨ Features

### Customer Features
- 🔍 Search and browse books with pagination
- 📖 View detailed book information
- 🛒 Shopping cart with quantity management
- 💳 Secure checkout process
- ✅ Order confirmation

### Admin Features
- 📊 Dashboard with order management
- 📚 Complete book catalog management (add, edit, delete)
- 🖼️ Image upload for book covers
- 🔄 Order status updates
- 🔍 Search and filter orders/books

### Technical Features
- 🎨 Clean, responsive UI (mobile-first design)
- 🔒 CSRF protection on all forms
- ✅ Input validation and sanitization
- 📦 Session-based shopping cart
- 🗄️ Database transactions for data integrity
- ⚡ Optimized with database indexes
- 🚀 Browser caching and compression

## 🛠️ Technology Stack

- **Backend:** PHP 8.0+
- **Database:** MySQL 8.0+ / MariaDB 10.4+
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Icons:** Font Awesome 6
- **Architecture:** MVC pattern

## 📋 Requirements

- PHP 8.0 or higher
- MySQL 8.0+ or MariaDB 10.4+
- Apache web server (with mod_rewrite)
- PDO PHP extension
- GD or Imagick extension (for image handling)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/online-book-store.git
cd online-book-store
```

### 2. Configure Database
1. Create a MySQL database:
```sql
CREATE DATABASE online_book_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import the schema:
```bash
mysql -u root -p online_book_store < database/schema.sql
```

3. (Optional) Add performance indexes:
```bash
mysql -u root -p online_book_store < database/indexes.sql
```

### 3. Configure Application
Edit `backend/config/config.php` and update:
```php
define('DB_HOST',     'localhost');
define('DB_NAME',     'online_book_store');
define('DB_USER',     'your_username');
define('DB_PASS',     'your_password');
define('APP_URL',     'http://localhost/online-book-store/public');
```

### 4. Set Up File Permissions
```bash
chmod 755 public/uploads
```

### 5. Access the Application
- **Customer Site:** `http://localhost/online-book-store/public`
- **Admin Panel:** `http://localhost/online-book-store/public?page=admin-login`
  - Default credentials: `admin` / `password`
  - ⚠️ **Change these immediately in production!**

## 📁 Project Structure

```
online-book-store/
├── backend/
│   ├── config/          # Configuration files
│   ├── controllers/     # Business logic
│   ├── models/          # Database models
│   └── helpers/         # Utility functions
├── database/
│   ├── schema.sql       # Database schema
│   └── indexes.sql      # Performance indexes
├── frontend/
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   ├── images/          # Static images
│   └── pages/           # View templates
└── public/
    ├── index.php        # Application entry point
    ├── .htaccess        # Apache configuration
    └── uploads/         # User-uploaded images
```

## 🔐 Security Features

- ✅ CSRF token validation on all forms
- ✅ Prepared statements (prevents SQL injection)
- ✅ Input validation and sanitization
- ✅ Secure session management
- ✅ Password hashing with bcrypt
- ✅ File upload validation (type and size)
- ✅ HTTP-only cookies
- ✅ XSS protection headers

## 🎨 UI/UX Features

- ✅ Responsive design (mobile, tablet, desktop)
- ✅ Cart badge showing item count
- ✅ Breadcrumb navigation
- ✅ Empty state messages
- ✅ Loading indicators on form submission
- ✅ Auto-dismissing flash messages
- ✅ Confirmation dialogs for destructive actions
- ✅ Lazy loading for images

## 🧪 Testing

### Manual Testing Checklist
- [ ] Browse books and search functionality
- [ ] Add items to cart with different quantities
- [ ] Update cart quantities
- [ ] Complete checkout process
- [ ] Admin login
- [ ] Add/edit/delete books
- [ ] Update order status
- [ ] Test on mobile devices

## 📈 Performance Optimizations

- ✅ Database indexes on frequently queried columns
- ✅ Browser caching for static assets
- ✅ Gzip compression for text files
- ✅ Lazy loading for images
- ✅ Pagination for large datasets
- ✅ Optimized CSS (no unused styles)
- ✅ Minimal JavaScript (no heavy frameworks)

## 🔧 Configuration Options

### Change Admin Password
```bash
php -r "echo password_hash('your_new_password', PASSWORD_BCRYPT);"
```
Copy the output and update `ADMIN_PASSWORD_HASH` in `backend/config/config.php`.

### Adjust Pagination
Edit `backend/config/config.php`:
```php
define('BOOKS_PER_PAGE', 12);  // Change to your preferred number
```

### Upload Limits
Edit `backend/config/config.php`:
```php
define('MAX_IMAGE_SIZE', 2 * 1024 * 1024);  // 2 MB
```

## 🐛 Troubleshooting

### Images Not Uploading
- Check `public/uploads/` directory exists and is writable
- Verify PHP `upload_max_filesize` and `post_max_size` settings
- Check file permissions: `chmod 755 public/uploads`

### Database Connection Errors
- Verify database credentials in `backend/config/config.php`
- Ensure MySQL service is running
- Check database exists: `SHOW DATABASES;`

### 404 Errors
- Ensure `.htaccess` file exists in `public/` directory
- Verify Apache `mod_rewrite` is enabled
- Check `APP_URL` in config matches your setup

## 📝 License

This project is open-source and available under the MIT License.

## 👥 Contributing

Contributions are welcome! Please follow these steps:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📧 Support

For issues or questions, please open an issue on GitHub.

---

**Built with ❤️ for learning and demonstration purposes.**

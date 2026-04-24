# 🚀 Quick Start Guide

Get the Online Book Store running in 5 minutes!

## Prerequisites

- PHP 8.0+ installed
- MySQL 8.0+ or MariaDB 10.4+ installed
- Apache web server with mod_rewrite enabled
- Terminal/Command Prompt access

## Step-by-Step Setup

### 1. Database Setup (2 minutes)

```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE online_book_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# Import schema
mysql -u root -p online_book_store < database/schema.sql

# (Optional) Add performance indexes
mysql -u root -p online_book_store < database/indexes.sql
```

### 2. Configure Application (1 minute)

Edit `backend/config/config.php`:

```php
// Update these lines:
define('DB_USER',     'root');           // Your MySQL username
define('DB_PASS',     'your_password');  // Your MySQL password
define('APP_URL',     'http://localhost/online-book-store/public');
```

### 3. Set Permissions (30 seconds)

```bash
# Make uploads directory writable
chmod 755 public/uploads
```

### 4. Start the Server

#### Option A — PHP Built-in Server (no Apache needed)

```bash
# From the project root:
php -S localhost:8000 -t public public/router.php
```

Then open: `http://localhost:8000`

#### Option B — Apache / XAMPP

Place (or symlink) the project inside your Apache `htdocs` folder so it is
accessible at `http://localhost/online-book-store/`, then make sure:
- `mod_rewrite` is enabled
- `AllowOverride All` is set for the project directory

Open: `http://localhost/online-book-store/public`

> **Note:** `APP_URL` is now auto-detected from the request, so no manual
> editing of `config.php` is needed for the URL — only the database credentials
> need to be updated.

---

#### Customer Site
Open the base URL shown above.

- Browse books
- Add to cart
- Checkout

#### Admin Panel
Append `?page=admin-login` to the base URL.

**Default Login:**
- Username: `admin`
- Password: `password`

⚠️ **IMPORTANT:** Change the admin password immediately!

## Quick Tasks

### Change Admin Password

```bash
# Generate new password hash
php -r "echo password_hash('your_new_password', PASSWORD_BCRYPT);"

# Copy the output and update backend/config/config.php:
define('ADMIN_PASSWORD_HASH', 'paste_hash_here');
```

### Add Your First Book

1. Login to admin panel
2. Click "Books" → "Add Book"
3. Fill in details:
   - Title: "The Great Gatsby"
   - Author: "F. Scott Fitzgerald"
   - Price: 12.99
   - Description: "A classic American novel..."
   - Upload cover image (optional)
4. Click "Add Book"

### Test Customer Flow

1. Go to homepage
2. Click "View Details" on a book
3. Select quantity and click "Add to Cart"
4. Click cart icon (should show badge with count)
5. Click "Proceed to Checkout"
6. Fill in shipping info
7. Click "Place Order"
8. See confirmation page

## Troubleshooting

### "Database connection failed"
- Check MySQL is running: `mysql -u root -p`
- Verify credentials in `backend/config/config.php`
- Ensure database exists: `SHOW DATABASES;`

### "404 Not Found"
- Check `.htaccess` exists in `public/` directory
- Verify Apache mod_rewrite is enabled
- Update `APP_URL` in config to match your setup

### "Permission denied" on image upload
- Run: `chmod 755 public/uploads`
- Check PHP `upload_max_filesize` setting
- Verify `public/uploads/` directory exists

### Images not displaying
- Check `UPLOAD_URL` in `backend/config/config.php`
- Verify images are in `public/uploads/` directory
- Check file permissions: `ls -la public/uploads/`

## Next Steps

1. ✅ Change admin password
2. ✅ Add some books to your catalog
3. ✅ Test the complete customer flow
4. ✅ Customize the site (colors, logo, etc.)
5. ✅ Read `README.md` for full documentation

## Common Customizations

### Change Site Name
Edit `backend/config/config.php`:
```php
define('APP_NAME', 'Your Store Name');
```

### Change Books Per Page
Edit `backend/config/config.php`:
```php
define('BOOKS_PER_PAGE', 20);  // Default is 12
```

### Change Upload Limit
Edit `backend/config/config.php`:
```php
define('MAX_IMAGE_SIZE', 5 * 1024 * 1024);  // 5 MB
```

## Development Tips

### Enable Error Display (Development Only!)
Add to `public/index.php` (top of file):
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

⚠️ **Remove this in production!**

### Check Database Queries
Use MySQL's EXPLAIN to see if indexes are being used:
```sql
EXPLAIN SELECT * FROM books WHERE title LIKE '%search%' ORDER BY created_at DESC;
```

### Monitor Performance
Check Apache access logs:
```bash
tail -f /var/log/apache2/access.log
```

## Support

- 📖 Full documentation: `README.md`
- 🔧 Refactoring details: `REFACTORING_SUMMARY.md`
- 🐛 Issues: Open an issue on GitHub

---

**You're all set! Happy selling! 📚**

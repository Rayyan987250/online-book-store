# 🚀 LOCAL SETUP GUIDE - Online Book Store

This guide will help you set up and run the project on your local machine.

---

## 📋 PREREQUISITES

You need the following installed on your computer:

1. ✅ **PHP 8.0 or higher** (you already have this)
2. ✅ **MySQL 8.0 or MariaDB 10.4+** (database server)
3. ✅ **Web browser** (Chrome, Firefox, Edge, etc.)

---

## 🗄️ STEP 1: INSTALL & START MYSQL

### Option A: Install XAMPP (Easiest - Recommended)

**XAMPP includes PHP + MySQL + Apache in one package**

1. **Download XAMPP:**
   - Go to: https://www.apachefriends.org/
   - Download for Windows
   - Install it (default location: `C:\xampp`)

2. **Start MySQL:**
   - Open XAMPP Control Panel
   - Click "Start" next to MySQL
   - MySQL will run on port 3306

3. **Access phpMyAdmin:**
   - Open browser: http://localhost/phpmyadmin
   - This is your database management interface

---

### Option B: Install MySQL Standalone

1. **Download MySQL:**
   - Go to: https://dev.mysql.com/downloads/installer/
   - Download MySQL Installer for Windows
   - Choose "MySQL Server" during installation

2. **During Installation:**
   - Set root password (or leave blank for development)
   - Remember your password!
   - Use default port 3306

3. **Start MySQL Service:**
   ```bash
   # Open Command Prompt as Administrator
   net start MySQL80
   ```

---

## 🗄️ STEP 2: CREATE THE DATABASE

### Method 1: Using phpMyAdmin (XAMPP users)

1. **Open phpMyAdmin:**
   - Go to: http://localhost/phpmyadmin

2. **Create Database:**
   - Click "New" in the left sidebar
   - Database name: `online_book_store`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

3. **Import Schema:**
   - Click on `online_book_store` database
   - Click "Import" tab
   - Click "Choose File"
   - Select: `database/schema.sql` from your project
   - Click "Go" at the bottom
   - ✅ You should see "Import has been successfully finished"

4. **Import Indexes:**
   - Stay in "Import" tab
   - Click "Choose File"
   - Select: `database/indexes.sql` from your project
   - Click "Go"
   - ✅ Success message should appear

---

### Method 2: Using MySQL Command Line

1. **Open Command Prompt** in your project folder

2. **Login to MySQL:**
   ```bash
   mysql -u root -p
   ```
   - Enter your password (or press Enter if no password)

3. **Run Schema:**
   ```bash
   source database/schema.sql
   ```

4. **Run Indexes:**
   ```bash
   source database/indexes.sql
   ```

5. **Verify Database:**
   ```sql
   USE online_book_store;
   SHOW TABLES;
   ```
   - You should see: `books`, `orders`, `order_items`

6. **Exit MySQL:**
   ```sql
   exit;
   ```

---

## ⚙️ STEP 3: CONFIGURE DATABASE CONNECTION

1. **Open:** `backend/config/config.php`

2. **Update these lines** (around line 10-14):

```php
// ─── Database ────────────────────────────────────────────────────────────────
define('DB_HOST', 'localhost');        // ✅ Usually 'localhost'
define('DB_NAME', 'online_book_store'); // ✅ Database name
define('DB_USER', 'root');              // ✅ Your MySQL username
define('DB_PASS', '');                  // ⚠️ Your MySQL password (empty if no password)
define('DB_CHARSET', 'utf8mb4');
```

**Common Configurations:**

| Setup | DB_USER | DB_PASS |
|-------|---------|---------|
| XAMPP (default) | `root` | `` (empty) |
| MySQL with password | `root` | `your_password` |
| Custom user | `your_username` | `your_password` |

3. **Save the file**

---

## 🚀 STEP 4: START THE PHP SERVER

### Option A: Using PHP Built-in Server (Recommended)

1. **Open Command Prompt** in your project folder

2. **Navigate to project root:**
   ```bash
   cd C:\path\to\your\online-book-store
   ```

3. **Start the server:**
   ```bash
   php -S localhost:8000 -t public public/router.php
   ```

4. **You should see:**
   ```
   [Fri Apr 24 10:30:00 2026] PHP 8.2.0 Development Server (http://localhost:8000) started
   ```

5. **Open browser:**
   - Go to: http://localhost:8000
   - ✅ You should see the Online Book Store homepage!

---

### Option B: Using XAMPP Apache

1. **Move project to htdocs:**
   - Copy your project folder to: `C:\xampp\htdocs\`
   - Example: `C:\xampp\htdocs\online-book-store\`

2. **Start Apache:**
   - Open XAMPP Control Panel
   - Click "Start" next to Apache

3. **Open browser:**
   - Go to: http://localhost/online-book-store/public/
   - ✅ You should see the homepage!

---

## 🧪 STEP 5: TEST THE APPLICATION

### 1. Test Homepage
- Go to: http://localhost:8000
- You should see "Online Book Store" header
- Empty state: "The catalog is currently empty"

### 2. Test Admin Login
- Go to: http://localhost:8000?page=admin-login
- **Default credentials:**
  - Username: `admin`
  - Password: `password`
- Click "Login"
- ✅ You should be redirected to Admin Dashboard

### 3. Add a Test Book
- In Admin Dashboard, click "Add Book"
- Fill in:
  - Title: `The Great Gatsby`
  - Author: `F. Scott Fitzgerald`
  - Price: `12.99`
  - Description: `A classic American novel`
  - Image: (optional - upload a book cover)
- Click "Add Book"
- ✅ Success message should appear

### 4. Test Customer Flow
- Go to: http://localhost:8000
- You should see your book in the catalog
- Click "View Details"
- Click "Add to Cart"
- Click "Cart" in navigation
- Click "Proceed to Checkout"
- Fill in:
  - Full Name: `John Doe`
  - Address: `123 Main St, City, State 12345`
- Click "Place Order"
- ✅ You should see order confirmation!

---

## 📁 STEP 6: ADD SAMPLE DATA (OPTIONAL)

To quickly populate your database with test books:

1. **Create file:** `database/sample-data.sql`

2. **Add this content:**
```sql
USE online_book_store;

INSERT INTO books (title, author, price, description, created_at) VALUES
('The Great Gatsby', 'F. Scott Fitzgerald', 12.99, 'A classic American novel set in the Jazz Age, exploring themes of wealth, love, and the American Dream.', NOW()),
('To Kill a Mockingbird', 'Harper Lee', 14.99, 'A gripping tale of racial injustice and childhood innocence in the American South.', NOW()),
('1984', 'George Orwell', 13.99, 'A dystopian social science fiction novel and cautionary tale about totalitarianism.', NOW()),
('Pride and Prejudice', 'Jane Austen', 11.99, 'A romantic novel of manners that critiques the British landed gentry at the end of the 18th century.', NOW()),
('The Catcher in the Rye', 'J.D. Salinger', 10.99, 'A story about teenage rebellion and alienation narrated by Holden Caulfield.', NOW()),
('Harry Potter and the Sorcerer''s Stone', 'J.K. Rowling', 15.99, 'The first novel in the Harry Potter series, following a young wizard''s journey.', NOW()),
('The Hobbit', 'J.R.R. Tolkien', 14.99, 'A fantasy novel about the quest of home-loving Bilbo Baggins.', NOW()),
('Fahrenheit 451', 'Ray Bradbury', 12.99, 'A dystopian novel about a future American society where books are outlawed.', NOW());
```

3. **Import via phpMyAdmin:**
   - Open phpMyAdmin
   - Select `online_book_store` database
   - Click "Import"
   - Choose `sample-data.sql`
   - Click "Go"

4. **Or via command line:**
   ```bash
   mysql -u root -p online_book_store < database/sample-data.sql
   ```

5. **Refresh homepage** - you should see 8 books!

---

## 🖼️ STEP 7: ADD BOOK IMAGES (OPTIONAL)

The project includes some sample images in `public/images/`. To use them:

1. **In Admin Panel:**
   - Go to "Books" → Click "Edit" on any book
   - Upload an image from `public/images/`
   - Click "Update Book"

2. **Or copy existing images:**
   - The folder `public/images/` already has sample book covers
   - You can reference them in the database

---

## 🔧 TROUBLESHOOTING

### ❌ Problem: "Connection refused" or "Can't connect to MySQL"

**Solution:**
1. Check if MySQL is running:
   ```bash
   # Windows
   net start | findstr MySQL
   ```
2. Verify credentials in `backend/config/config.php`
3. Try connecting via command line:
   ```bash
   mysql -u root -p
   ```

---

### ❌ Problem: "Access denied for user 'root'@'localhost'"

**Solution:**
1. Check your MySQL password
2. Update `DB_PASS` in `backend/config/config.php`
3. Or reset MySQL root password:
   ```bash
   # In MySQL command line
   ALTER USER 'root'@'localhost' IDENTIFIED BY 'new_password';
   FLUSH PRIVILEGES;
   ```

---

### ❌ Problem: "Database 'online_book_store' doesn't exist"

**Solution:**
1. Create database manually:
   ```sql
   CREATE DATABASE online_book_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Then import `database/schema.sql`

---

### ❌ Problem: CSS not loading / page looks broken

**Solution:**
1. Make sure you're accessing via the correct URL:
   - ✅ http://localhost:8000 (PHP built-in server)
   - ✅ http://localhost/online-book-store/public/ (XAMPP)
   - ❌ Opening HTML files directly (won't work)

2. Check browser console (F12) for errors

3. Verify `APP_URL` is auto-detected correctly:
   - Add this to `public/index.php` temporarily:
   ```php
   echo "APP_URL: " . APP_URL . "<br>";
   ```

---

### ❌ Problem: "Failed to upload image"

**Solution:**
1. Check folder permissions:
   ```bash
   # Make uploads folder writable
   chmod 755 public/uploads/
   ```

2. Verify `upload_max_filesize` in PHP:
   ```bash
   php -i | findstr upload_max_filesize
   ```

3. Create uploads folder if missing:
   ```bash
   mkdir public/uploads
   ```

---

### ❌ Problem: "CSRF token mismatch"

**Solution:**
1. Clear browser cookies
2. Restart PHP server
3. Try in incognito/private mode

---

## 📱 ACCESSING FROM OTHER DEVICES

To test on your phone or another computer on the same network:

1. **Find your computer's IP address:**
   ```bash
   ipconfig
   ```
   - Look for "IPv4 Address" (e.g., `192.168.1.100`)

2. **Start server with your IP:**
   ```bash
   php -S 0.0.0.0:8000 -t public public/router.php
   ```

3. **On other device, open:**
   ```
   http://192.168.1.100:8000
   ```

---

## 🔐 CHANGE ADMIN PASSWORD

The default password is `password`. To change it:

1. **Generate new password hash:**
   ```bash
   php -r "echo password_hash('your_new_password', PASSWORD_BCRYPT);"
   ```

2. **Copy the output** (starts with `$2y$10$...`)

3. **Update** `backend/config/config.php`:
   ```php
   define('ADMIN_PASSWORD_HASH', '$2y$10$your_new_hash_here');
   ```

4. **Save and restart server**

---

## 📊 VERIFY EVERYTHING IS WORKING

Run this checklist:

- [ ] MySQL is running
- [ ] Database `online_book_store` exists
- [ ] Tables created (books, orders, order_items)
- [ ] Indexes created (10 indexes)
- [ ] PHP server is running
- [ ] Homepage loads (http://localhost:8000)
- [ ] Admin login works (admin / password)
- [ ] Can add a book
- [ ] Book appears on homepage
- [ ] Can add book to cart
- [ ] Can checkout and place order
- [ ] Order appears in admin dashboard

---

## 🎯 QUICK START COMMANDS

**For daily development:**

```bash
# 1. Start MySQL (if using standalone MySQL)
net start MySQL80

# 2. Navigate to project
cd C:\path\to\online-book-store

# 3. Start PHP server
php -S localhost:8000 -t public public/router.php

# 4. Open browser
start http://localhost:8000
```

---

## 📚 USEFUL URLS

| Page | URL |
|------|-----|
| Homepage | http://localhost:8000 |
| Admin Login | http://localhost:8000?page=admin-login |
| Admin Dashboard | http://localhost:8000?page=admin-dashboard |
| Add Book | http://localhost:8000?page=add-book |
| Manage Books | http://localhost:8000?page=manage-books |
| Cart | http://localhost:8000?page=cart |
| Checkout | http://localhost:8000?page=checkout |

---

## 🆘 STILL HAVING ISSUES?

1. **Check PHP version:**
   ```bash
   php -v
   ```
   - Must be 8.0 or higher

2. **Check MySQL version:**
   ```bash
   mysql --version
   ```
   - Must be 8.0+ or MariaDB 10.4+

3. **Check if port 8000 is available:**
   ```bash
   netstat -ano | findstr :8000
   ```
   - If occupied, use different port: `php -S localhost:8001 ...`

4. **Enable error display** (for debugging):
   - Add to top of `public/index.php`:
   ```php
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```

---

## ✅ SUCCESS!

If you can:
- ✅ See the homepage
- ✅ Login as admin
- ✅ Add a book
- ✅ Place an order

**Your setup is complete!** 🎉

---

## 📝 NOTES

- **Development Mode:** This setup is for local testing only
- **Default Credentials:** admin / password (change before deployment)
- **Database:** All data is stored in MySQL
- **Uploads:** Book images are stored in `public/uploads/`
- **Sessions:** Stored in PHP's default session directory

---

**Need help?** Check the `CODE_AUDIT_REPORT.md` for detailed code documentation.

**Happy Testing!** 🚀

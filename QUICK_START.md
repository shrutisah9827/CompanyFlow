# 🚀 CompanyFlow - Quick Start Guide

## ⚡ Step 1: Verify Database Setup (IMPORTANT)

Before anything else, test if your database is properly connected:

**Open your browser and go to:**
```
http://localhost/companyflow/test_db.php
```

This will show you:
- ✓ If MySQL is running
- ✓ If database exists
- ✓ If all tables are created
- ✓ If sample data is loaded

---

## 🗄️ Step 2: Create & Import Database (If needed)

If the test shows database doesn't exist:

### Option A: Using phpMyAdmin (GUI - Easiest)

1. **Open phpMyAdmin:**
   ```
   http://localhost/phpmyadmin
   ```

2. **Create Database:**
   - Click "New" button on left sidebar
   - Database name: `companyflow`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

3. **Import SQL:**
   - Select `companyflow` database
   - Click "Import" tab at top
   - Click "Choose File" button
   - Select: `C:\xampp\htdocs\CompanyFlow\database\companyflow.sql`
   - Click "Import" button

4. **Verify:**
   - You should see 4 tables: companies, employees, requests, notifications
   - Should have sample data

### Option B: Using MySQL Command Line

```bash
# Open MySQL
mysql -u root -p

# Inside MySQL:
CREATE DATABASE companyflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE companyflow;
SOURCE C:\xampp\htdocs\CompanyFlow\database\companyflow.sql;
SHOW TABLES;
```

---

## 🔐 Step 3: Access Login Page

After database is set up, go to:

```
http://localhost/companyflow/login.php
```

---

## 👤 Step 4: Login with Demo Credentials

### Admin Account:
```
Email:    admin@techcorp.com
Password: admin123
```

### Employee Accounts:
```
Email:    alice@techcorp.com
Password: alice123

Email:    bob@techcorp.com
Password: bob123

Email:    carol@techcorp.com
Password: carol123
```

---

## ✅ After Login

### If you logged in as Admin:
- You'll see **Admin Dashboard** at `http://localhost/companyflow/admin_dashboard.php`
- Features:
  - View all employee requests
  - Approve/Reject requests
  - View analytics
  - Export to CSV
  - Manage notifications

### If you logged in as Employee:
- You'll see **Employee Dashboard** at `http://localhost/companyflow/employee_dashboard.php`
- Features:
  - Submit new requests (9 types)
  - View your requests
  - Track status
  - View notifications

---

## 🐛 Troubleshooting

### Problem: "Login page not found" or "404 Error"

**Solution:**
- Make sure Apache is running (check XAMPP Control Panel)
- Make sure the URL is exactly: `http://localhost/companyflow/login.php`
- Don't use `http://localhost/CompanyFlow/` (capital C) - use lowercase!

### Problem: "Cannot connect to database"

**Solution:**
1. Make sure MySQL is running in XAMPP Control Panel
2. Check if database `companyflow` exists by running test_db.php
3. If missing, follow Step 2 above to import database

### Problem: "Invalid email or password"

**Solution:**
- Make sure you're using the exact credentials from Step 4
- Check the password carefully (case-sensitive!)
- Try: `admin@techcorp.com` / `admin123`
- Make sure database was properly imported with sample data

### Problem: After login, nothing happens (stays on login page)

**Solution:**
1. Run `test_db.php` to verify database connection
2. Check browser console (F12 > Console tab) for any JavaScript errors
3. Check browser cache - clear it (Ctrl+Shift+Del)
4. Try a different browser

---

## 📊 Application Features

### 9 Request Types:
1. 🌴 Leave Request
2. 💰 Expense Reimbursement
3. 💻 Equipment Request
4. 📚 Training Request
5. 🏡 Remote Work Request
6. 💵 Advance Payment
7. 💡 Sharing Ideas
8. 📈 Promotion Request
9. 🚨 Sudden Leave (with subtypes: Sick, Emergency, Project, Vacation)

### Beautiful UI:
- ✨ Modern gradient colors
- 🌙 Dark mode support
- 📱 Responsive design
- ⚡ Smooth animations
- 🎯 Intuitive navigation

---

## 🔍 Quick Links

| Link | Purpose |
|------|---------|
| `http://localhost/companyflow/test_db.php` | Test database connection |
| `http://localhost/companyflow/login.php` | Login page |
| `http://localhost/phpmyadmin` | Manage database |
| `C:\xampp\htdocs\CompanyFlow\config.php` | Database config file |
| `C:\xampp\htdocs\CompanyFlow\database\companyflow.sql` | Database backup |

---

## ⚙️ Config File Location

If you need to change database settings:

📁 **File:** `C:\xampp\htdocs\CompanyFlow\config.php`

```php
define('DB_HOST', 'localhost');  // MySQL server
define('DB_USER', 'root');       // MySQL username
define('DB_PASS', '');           // MySQL password (empty by default in XAMPP)
define('DB_NAME', 'companyflow'); // Database name
```

---

## 📝 Default Passwords (Change in Production!)

**⚠️ IMPORTANT:** Change these passwords before going live!

The default passwords in the database are:
- `admin123` for admin account
- `alice123`, `bob123`, etc. for employee accounts

To change them, edit the SQL file or use phpMyAdmin to update the passwords.

---

## 🎉 You're Ready!

Everything is set up. You can now:

1. ✅ Login with admin or employee accounts
2. ✅ Submit requests
3. ✅ Approve/Reject requests
4. ✅ View dashboards
5. ✅ Export data

Enjoy using CompanyFlow! 🚀

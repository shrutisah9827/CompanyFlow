# CompanyFlow - PHP/SQL Deployment Package

## 📦 Complete File Structure

```
companyflow/
├── config.php                  # Database configuration
├── login.php                   # Login page
├── logout.php                  # Logout handler
├── employee_dashboard.php      # Employee dashboard
├── admin_dashboard.php         # Admin dashboard
├── submit_request.php          # Submit new request form
├── my_requests.php            # Employee requests list
├── manage_requests.php        # Admin request management
├── update_request.php         # Request status update handler
├── notifications.php          # Notifications page
├── export_csv.php             # CSV export functionality
├── system_info.php            # System information viewer
│
├── partials/
│   ├── sidebar.php            # Sidebar navigation
│   └── topbar.php             # Top navigation bar
│
├── assets/
│   ├── css/
│   │   ├── style.css          # Main application styles
│   │   └── system-info.css    # System info page styles
│   └── js/
│       └── app.js             # JavaScript utilities
│
└── database/
    └── companyflow.sql        # Database schema

```

## 🚀 Deployment Instructions

### Step 1: Setup Local Server

1. Install **XAMPP** (Windows) or **MAMP** (Mac) or **LAMP** (Linux)
2. Start Apache and MySQL services

### Step 2: Deploy Files

1. Copy entire `companyflow` folder to:
   - **Windows XAMPP**: `C:\xampp\htdocs\companyflow\`
   - **Mac MAMP**: `/Applications/MAMP/htdocs/companyflow/`
   - **Linux LAMP**: `/var/www/html/companyflow/`

### Step 3: Create Database

1. Open **phpMyAdmin**: `http://localhost/phpmyadmin`
2. Create new database: `companyflow_db`
3. Import SQL file: `database/companyflow.sql`

### Step 4: Configure Database Connection

Edit `config.php` and update:

```php
$host = 'localhost';
$username = 'root';          // Your MySQL username
$password = '';              // Your MySQL password
$database = 'companyflow_db';
```

### Step 5: Access Application

Open browser and navigate to:

- **Login**: `http://localhost/companyflow/login.php`

## 👥 Default Login Credentials

### Admin Account

- **Email**: `admin@techcorp.com`
- **Password**: `password`
- **Access**: Full system management

### Employee Account

- **Email**: `alice@techcorp.com`
- **Password**: `password`
- **Access**: Submit and track personal requests

## 📋 File Descriptions

### Core PHP Files

| File                     | Description                              |
| ------------------------ | ---------------------------------------- |
| `config.php`             | Database connection & session management |
| `login.php`              | Authentication page                      |
| `logout.php`             | Session termination handler              |
| `employee_dashboard.php` | Employee personal overview               |
| `admin_dashboard.php`    | Admin analytics dashboard                |
| `submit_request.php`     | Request submission form                  |
| `my_requests.php`        | Employee request history                 |
| `manage_requests.php`    | Admin request management                 |
| `update_request.php`     | Approve/Reject request handler           |
| `notifications.php`      | Notification center                      |
| `export_csv.php`         | Export data to CSV                       |
| `system_info.php`        | System specifications viewer             |

### Partial Components

| File                   | Description                     |
| ---------------------- | ------------------------------- |
| `partials/sidebar.php` | Navigation sidebar (role-based) |
| `partials/topbar.php`  | Top navigation bar              |

### Assets

| File                         | Description                      |
| ---------------------------- | -------------------------------- |
| `assets/css/style.css`       | Main UI styles + dark mode       |
| `assets/css/system-info.css` | Windows 11 system info styles    |
| `assets/js/app.js`           | Dark mode, AJAX, form validation |

### Database

| File                       | Description                               |
| -------------------------- | ----------------------------------------- |
| `database/companyflow.sql` | Complete database schema with sample data |

## 🎯 Features Implemented

### Employee Portal

- ✅ Submit requests (Leave, Expense, Equipment, Training, Remote Work, Advance Payment, Sharing Ideas, Promotion, Sudden Leave)
- ✅ Track request status
- ✅ View personal dashboard
- ✅ Receive notifications
- ✅ Dark mode support

### Admin Panel

- ✅ View all company requests
- ✅ Approve/Reject requests
- ✅ Analytics dashboard with charts
- ✅ Export data to CSV
- ✅ Notification management
- ✅ Filter by status, type, date range

### Security

- ✅ Session-based authentication
- ✅ Role-based access control
- ✅ SQL injection protection (prepared statements)
- ✅ XSS protection (htmlspecialchars)
- ✅ CSRF protection ready

### UI/UX

- ✅ Responsive design
- ✅ Dark mode toggle
- ✅ Modern Windows 11 inspired design
- ✅ Toast notifications
- ✅ Loading spinners
- ✅ Form validation

## 🔧 System Requirements

- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher
- **Apache**: 2.4 or higher
- **Browser**: Chrome, Firefox, Safari, Edge (latest versions)

## 📊 Database Schema

### Tables:

1. **companies** - Company information
2. **employees** - Employee accounts
3. **requests** - All employee requests
4. **notifications** - System notifications

### Sample Data Included:

- 1 Admin account
- 5 Employee accounts
- 15 Sample requests (various types and statuses)
- Notification records

## 🐛 Troubleshooting

### Issue: "Cannot connect to database"

**Solution**:

- Check MySQL is running
- Verify credentials in `config.php`
- Ensure database `companyflow_db` exists

### Issue: "Session errors"

**Solution**:

- Ensure `session_start()` is at top of files
- Check PHP session directory permissions

### Issue: "CSS not loading"

**Solution**:

- Verify file paths in HTML
- Clear browser cache
- Check Apache is serving static files

### Issue: "SQL Import fails"

**Solution**:

- Use phpMyAdmin import
- Ensure database is empty before import
- Check SQL file encoding (UTF-8)

## 📁 Deployment Checklist

- [ ] XAMPP/MAMP/LAMP installed
- [ ] Apache & MySQL running
- [ ] Files copied to htdocs/www
- [ ] Database created (`companyflow_db`)
- [ ] SQL file imported successfully
- [ ] `config.php` updated with credentials
- [ ] Login page accessible
- [ ] Can login as admin
- [ ] Can login as employee
- [ ] All features working

## 🔐 Security Recommendations for Production

1. **Change default passwords** immediately
2. **Use strong database password**
3. **Enable HTTPS** (SSL certificate)
4. **Set secure session settings** in `config.php`
5. **Limit file upload sizes**
6. **Regular database backups**
7. **Update PHP to latest version**
8. **Add CSRF tokens** to forms
9. **Implement rate limiting** for login
10. **Use environment variables** for sensitive data

## 📞 Support

For issues or questions:

1. Check troubleshooting section
2. Review PHP error logs
3. Verify file permissions
4. Check MySQL error logs

## 📝 License

This is a demonstration project for educational purposes.

---

**Last Updated**: April 3, 2026  
**Version**: 1.0.0  
**PHP Version**: 7.4+  
**Database**: MySQL 5.7+

#!/bin/bash

# ============================================
# CompanyFlow - Deployment Package Creator
# Creates a clean ZIP file for deployment
# ============================================

echo "🚀 CompanyFlow Deployment Package Creator"
echo "=========================================="
echo ""

# Package name with timestamp
PACKAGE_NAME="companyflow_deployment_$(date +%Y%m%d_%H%M%S)"
SOURCE_DIR="."
TEMP_DIR="/tmp/${PACKAGE_NAME}"

# Create temporary directory
echo "📁 Creating temporary directory..."
mkdir -p "${TEMP_DIR}"

# Copy PHP files
echo "📄 Copying PHP files..."
cp *.php "${TEMP_DIR}/"

# Copy config
echo "⚙️  Copying configuration..."
cp config.php "${TEMP_DIR}/"

# Copy partials
echo "📦 Copying partials..."
mkdir -p "${TEMP_DIR}/partials"
cp -r partials/*.php "${TEMP_DIR}/partials/"

# Copy assets
echo "🎨 Copying assets..."
mkdir -p "${TEMP_DIR}/assets/css"
mkdir -p "${TEMP_DIR}/assets/js"
cp assets/css/*.css "${TEMP_DIR}/assets/css/"
cp assets/js/*.js "${TEMP_DIR}/assets/js/"

# Copy database
echo "💾 Copying database schema..."
mkdir -p "${TEMP_DIR}/database"
cp database/*.sql "${TEMP_DIR}/database/"

# Copy README
echo "📖 Copying documentation..."
cp README.md "${TEMP_DIR}/"

# Create deployment instructions file
echo "📝 Creating installation guide..."
cat > "${TEMP_DIR}/INSTALL.txt" << 'EOF'
CompanyFlow - Quick Installation Guide
======================================

STEP 1: SETUP SERVER
--------------------
1. Install XAMPP (Windows) or MAMP (Mac)
2. Start Apache and MySQL

STEP 2: DEPLOY FILES
-------------------
1. Copy this entire folder to:
   - Windows: C:\xampp\htdocs\companyflow\
   - Mac: /Applications/MAMP/htdocs/companyflow/

STEP 3: CREATE DATABASE
-----------------------
1. Open: http://localhost/phpmyadmin
2. Create database: companyflow_db
3. Import file: database/companyflow.sql

STEP 4: CONFIGURE
-----------------
1. Edit config.php
2. Update database credentials:
   $host = 'localhost';
   $username = 'root';
   $password = '';
   $database = 'companyflow_db';

STEP 5: ACCESS
--------------
Open: http://localhost/companyflow/login.php

DEFAULT LOGINS:
---------------
Admin:    admin@techcorp.com / password
Employee: alice@techcorp.com / password

REQUIREMENTS:
-------------
- PHP 7.4+
- MySQL 5.7+
- Apache 2.4+

SUPPORT:
--------
See README.md for detailed documentation

EOF

# Create file list
echo "📋 Creating file list..."
cat > "${TEMP_DIR}/FILES.txt" << 'EOF'
CompanyFlow - File List
======================

CORE FILES:
-----------
config.php                  - Database configuration
login.php                   - Login page
logout.php                  - Logout handler
employee_dashboard.php      - Employee dashboard
admin_dashboard.php         - Admin dashboard
submit_request.php          - Request submission form
my_requests.php            - Employee requests
manage_requests.php        - Admin request management
update_request.php         - Request update handler
notifications.php          - Notifications
export_csv.php             - CSV export
system_info.php            - System information

PARTIALS:
---------
partials/sidebar.php       - Navigation sidebar
partials/topbar.php        - Top bar

ASSETS:
-------
assets/css/style.css       - Main styles
assets/css/system-info.css - System info styles
assets/js/app.js           - JavaScript utilities

DATABASE:
---------
database/companyflow.sql   - Database schema

DOCUMENTATION:
--------------
README.md                  - Full documentation
INSTALL.txt               - Quick installation guide
FILES.txt                 - This file list

EOF

# Create ZIP archive
echo "📦 Creating ZIP archive..."
cd /tmp
zip -r "${PACKAGE_NAME}.zip" "${PACKAGE_NAME}" > /dev/null 2>&1

# Move to current directory
mv "${PACKAGE_NAME}.zip" "${SOURCE_DIR}/../"

# Cleanup
echo "🧹 Cleaning up..."
rm -rf "${TEMP_DIR}"

echo ""
echo "✅ Deployment package created successfully!"
echo "📦 Package: ${PACKAGE_NAME}.zip"
echo "📍 Location: $(cd ${SOURCE_DIR}/..; pwd)/${PACKAGE_NAME}.zip"
echo ""
echo "🎯 Next steps:"
echo "   1. Extract ZIP file on your server"
echo "   2. Follow INSTALL.txt instructions"
echo "   3. Access via browser"
echo ""
echo "Done! 🚀"

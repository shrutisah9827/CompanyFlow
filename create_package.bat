@echo off
REM ============================================
REM CompanyFlow - Windows Deployment Package
REM Creates deployment folder for XAMPP
REM ============================================

echo ========================================
echo CompanyFlow Deployment Package Creator
echo ========================================
echo.

REM Set variables
set PACKAGE_NAME=companyflow_deployment
set SOURCE_DIR=%CD%
set DEST_DIR=%CD%\%PACKAGE_NAME%

REM Create deployment directory
echo Creating deployment directory...
if exist "%DEST_DIR%" rmdir /s /q "%DEST_DIR%"
mkdir "%DEST_DIR%"

REM Copy PHP files
echo Copying PHP files...
copy *.php "%DEST_DIR%\" > nul

REM Copy partials
echo Copying partials...
mkdir "%DEST_DIR%\partials"
copy partials\*.php "%DEST_DIR%\partials\" > nul

REM Copy assets
echo Copying assets...
mkdir "%DEST_DIR%\assets\css"
mkdir "%DEST_DIR%\assets\js"
copy assets\css\*.css "%DEST_DIR%\assets\css\" > nul
copy assets\js\*.js "%DEST_DIR%\assets\js\" > nul

REM Copy database
echo Copying database...
mkdir "%DEST_DIR%\database"
copy database\*.sql "%DEST_DIR%\database\" > nul

REM Copy documentation
echo Copying documentation...
copy README.md "%DEST_DIR%\" > nul

REM Create installation guide
echo Creating installation guide...
(
echo CompanyFlow - Windows XAMPP Installation
echo =========================================
echo.
echo STEP 1: Install XAMPP
echo ---------------------
echo 1. Download XAMPP from https://www.apachefriends.org/
echo 2. Install XAMPP to C:\xampp\
echo 3. Start Apache and MySQL from XAMPP Control Panel
echo.
echo STEP 2: Deploy Files
echo --------------------
echo 1. Copy the entire 'companyflow_deployment' folder to:
echo    C:\xampp\htdocs\
echo.
echo 2. Rename to 'companyflow' or keep current name
echo.
echo STEP 3: Create Database
echo -----------------------
echo 1. Open browser: http://localhost/phpmyadmin
echo 2. Click "New" to create database
echo 3. Name: companyflow_db
echo 4. Click "Import" tab
echo 5. Choose file: database/companyflow.sql
echo 6. Click "Go"
echo.
echo STEP 4: Configure Database
echo --------------------------
echo 1. Open config.php in Notepad
echo 2. Update these lines:
echo    $host = 'localhost';
echo    $username = 'root';
echo    $password = '';        ^(usually empty for XAMPP^)
echo    $database = 'companyflow_db';
echo.
echo STEP 5: Access Application
echo --------------------------
echo Open browser and go to:
echo http://localhost/companyflow/login.php
echo.
echo DEFAULT LOGIN CREDENTIALS:
echo --------------------------
echo Admin Account:
echo   Email: admin@techcorp.com
echo   Password: password
echo.
echo Employee Account:
echo   Email: alice@techcorp.com
echo   Password: password
echo.
echo TROUBLESHOOTING:
echo ----------------
echo - If CSS not loading: Clear browser cache
echo - If database error: Check config.php credentials
echo - If page not found: Check folder is in htdocs
echo - If 404 error: Ensure Apache is running in XAMPP
echo.
echo SYSTEM REQUIREMENTS:
echo --------------------
echo - Windows 10/11
echo - XAMPP 8.0+ ^(includes PHP 7.4+, MySQL 5.7+^)
echo - Modern web browser
echo - 2GB free disk space
echo.
echo SUPPORT:
echo --------
echo See README.md for detailed documentation
echo.
) > "%DEST_DIR%\INSTALL_WINDOWS.txt"

REM Create quick start batch file
echo Creating quick start script...
(
echo @echo off
echo echo Starting XAMPP services...
echo echo.
echo echo Please make sure:
echo echo 1. XAMPP is installed at C:\xampp\
echo echo 2. Database has been imported
echo echo 3. config.php has been configured
echo echo.
echo start "" "C:\xampp\xampp-control.exe"
echo timeout /t 3
echo start "" "http://localhost/companyflow/login.php"
echo.
echo echo CompanyFlow should open in your browser...
echo pause
) > "%DEST_DIR%\START_COMPANYFLOW.bat"

REM Create file list
echo Creating file list...
(
echo CompanyFlow - Complete File List
echo =================================
echo.
echo CORE PHP FILES:
echo ---------------
echo config.php                  - Database configuration
echo login.php                   - Login page
echo logout.php                  - Logout handler
echo employee_dashboard.php      - Employee dashboard
echo admin_dashboard.php         - Admin dashboard
echo submit_request.php          - Submit request form
echo my_requests.php             - View employee requests
echo manage_requests.php         - Admin request management
echo update_request.php          - Request update handler
echo notifications.php           - Notification center
echo export_csv.php              - CSV export functionality
echo system_info.php             - System information viewer
echo.
echo PARTIAL COMPONENTS:
echo -------------------
echo partials/sidebar.php        - Navigation sidebar
echo partials/topbar.php         - Top navigation bar
echo.
echo ASSETS:
echo -------
echo assets/css/style.css        - Main application styles
echo assets/css/system-info.css  - System info page styles
echo assets/js/app.js            - JavaScript utilities
echo.
echo DATABASE:
echo ---------
echo database/companyflow.sql    - Database schema with sample data
echo.
echo DOCUMENTATION:
echo --------------
echo README.md                   - Full documentation
echo INSTALL_WINDOWS.txt         - Windows installation guide
echo START_COMPANYFLOW.bat       - Quick start script
echo FILES.txt                   - This file list
echo.
echo TOTAL FILES: 20+ files
echo TOTAL SIZE: ~500 KB
echo.
) > "%DEST_DIR%\FILES.txt"

echo.
echo ========================================
echo Deployment package created successfully!
echo ========================================
echo.
echo Package location:
echo %DEST_DIR%
echo.
echo Next steps:
echo 1. Copy '%PACKAGE_NAME%' folder to C:\xampp\htdocs\
echo 2. Rename to 'companyflow' if desired
echo 3. Follow INSTALL_WINDOWS.txt instructions
echo 4. Run START_COMPANYFLOW.bat to launch
echo.
echo Press any key to open deployment folder...
pause > nul
explorer "%DEST_DIR%"

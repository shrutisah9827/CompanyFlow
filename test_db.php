<?php

/**
 * Database Connection Test
 * Check if CompanyFlow database is properly set up
 */

echo "<!DOCTYPE html>
<html>
<head>
    <title>CompanyFlow - Database Test</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        .container { max-width: 600px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .test { margin: 15px 0; padding: 15px; border-left: 4px solid #ddd; }
        .pass { border-left-color: #10b981; background: #f0fdf4; }
        .fail { border-left-color: #ef4444; background: #fef2f2; }
        h1 { color: #333; }
        .status { font-weight: bold; margin-bottom: 5px; }
        .pass .status { color: #10b981; }
        .fail .status { color: #ef4444; }
        .details { color: #666; font-size: 0.9em; }
        code { background: #f3f3f3; padding: 2px 6px; border-radius: 3px; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔧 CompanyFlow - Database Diagnostic Test</h1>";

// Test 1: PHP Version
echo "<div class='test pass'>";
echo "<div class='status'>✓ PHP Version</div>";
echo "<div class='details'>PHP " . phpversion() . " (Required: 7.4+)</div>";
echo "</div>";

// Test 2: MySQLi Extension
$mysqli_test = extension_loaded('mysqli') ? 'pass' : 'fail';
echo "<div class='test $mysqli_test'>";
echo "<div class='status'>" . ($mysqli_test === 'pass' ? '✓' : '✗') . " MySQLi Extension</div>";
echo "<div class='details'>" . ($mysqli_test === 'pass' ? 'MySQLi is installed' : 'MySQLi extension is NOT installed') . "</div>";
echo "</div>";

// Test 3: Database Connection
$dbhost = 'localhost';
$dbuser = 'root';
$dbpass = '';

$conn = new mysqli($dbhost, $dbuser, $dbpass);
if ($conn->connect_error) {
    echo "<div class='test fail'>";
    echo "<div class='status'>✗ MySQL Server Connection</div>";
    echo "<div class='details'>Error: " . htmlspecialchars($conn->connect_error) . "</div>";
    echo "<div class='details' style='margin-top:10px;'><strong>Troubleshooting:</strong><br>1. Make sure MySQL/MariaDB is running (check XAMPP Control Panel)<br>2. Verify username: <code>root</code><br>3. Verify password: <code>(empty)</code></div>";
    echo "</div>";
    echo "</div></body></html>";
    exit;
} else {
    echo "<div class='test pass'>";
    echo "<div class='status'>✓ MySQL Server Connection</div>";
    echo "<div class='details'>Connected to MySQL Server on $dbhost</div>";
    echo "</div>";
}

// Test 4: Database Exists
$db_result = $conn->query("SHOW DATABASES LIKE 'companyflow'");
$db_exists = $db_result && $db_result->num_rows > 0;

if ($db_exists) {
    echo "<div class='test pass'>";
    echo "<div class='status'>✓ CompanyFlow Database</div>";
    echo "<div class='details'>Database 'companyflow' exists</div>";
    echo "</div>";

    // Select database
    $conn->select_db('companyflow');

    // Test 5: Required Tables
    $tables = ['companies', 'employees', 'requests', 'notifications'];
    $tables_status = 'pass';
    $missing_tables = [];

    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if (!$result || $result->num_rows == 0) {
            $tables_status = 'fail';
            $missing_tables[] = $table;
        }
    }

    if ($tables_status === 'pass') {
        echo "<div class='test pass'>";
        echo "<div class='status'>✓ Required Tables</div>";
        echo "<div class='details'>All tables exist: " . implode(', ', $tables) . "</div>";
        echo "</div>";

        // Test 6: Sample Data
        $admin_result = $conn->query("SELECT COUNT(*) as count FROM employees WHERE role = 'admin'");
        $admin_row = $admin_result->fetch_assoc();
        $admin_count = $admin_row['count'];

        if ($admin_count > 0) {
            echo "<div class='test pass'>";
            echo "<div class='status'>✓ Sample Data</div>";
            echo "<div class='details'>Database contains sample data with " . $admin_count . " admin account(s)</div>";
            echo "</div>";

            // Test 7: Test Login
            $test_result = $conn->query("SELECT id, name, email, role FROM employees WHERE email = 'admin@techcorp.com' LIMIT 1");
            if ($test_result && $test_result->num_rows > 0) {
                $user = $test_result->fetch_assoc();
                echo "<div class='test pass'>";
                echo "<div class='status'>✓ Admin Account Ready</div>";
                echo "<div class='details'>";
                echo "<strong>Login Email:</strong> admin@techcorp.com<br>";
                echo "<strong>Login Password:</strong> admin123<br>";
                echo "<strong>Account Name:</strong> " . htmlspecialchars($user['name']) . "<br>";
                echo "</div>";
                echo "</div>";

                echo "<div style='margin-top: 20px; padding: 15px; background: #f0fdf4; border-radius: 8px; border-left: 4px solid #10b981;'>";
                echo "<strong style='color: #10b981;'>✓ All tests passed!</strong><br><br>";
                echo "You can now access: <code>http://localhost/companyflow/login.php</code><br><br>";
                echo "<strong>Login with:</strong><br>";
                echo "Email: <code>admin@techcorp.com</code><br>";
                echo "Password: <code>admin123</code>";
                echo "</div>";
            } else {
                echo "<div class='test fail'>";
                echo "<div class='status'>✗ Admin Account</div>";
                echo "<div class='details'>Admin account not found. Database might need to be reimported.</div>";
                echo "</div>";
            }
        } else {
            echo "<div class='test fail'>";
            echo "<div class='status'>✗ Sample Data</div>";
            echo "<div class='details'>No admin accounts found. Please import the database file:<br><code>database/companyflow.sql</code></div>";
            echo "</div>";
        }
    } else {
        echo "<div class='test fail'>";
        echo "<div class='status'>✗ Required Tables</div>";
        echo "<div class='details'>Missing tables: " . implode(', ', $missing_tables) . "<br>Please import the database file: <code>database/companyflow.sql</code></div>";
        echo "</div>";
    }
} else {
    echo "<div class='test fail'>";
    echo "<div class='status'>✗ CompanyFlow Database</div>";
    echo "<div class='details'>Database 'companyflow' does not exist<br><br><strong>How to create:</strong><br>1. Open phpMyAdmin: <code>http://localhost/phpmyadmin</code><br>2. Click 'New' to create database<br>3. Name it: <code>companyflow</code><br>4. Go to Import tab<br>5. Select file: <code>database/companyflow.sql</code><br>6. Click Import</div>";
    echo "</div>";
}

$conn->close();

echo "</div></body></html>";
//http://localhost/CompanyFlow/login.php
//http://localhost/CompanyFlow/test_db.php

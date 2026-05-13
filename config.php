<?php
// ============================================
// CompanyFlow - Database Configuration
// ============================================

define('DB_HOST', 'localhost');    // MySQL Server Host
define('DB_USER', 'root');          // MySQL Username (XAMPP default)
define('DB_PASS', '');              // MySQL Password (XAMPP default is empty)
define('DB_NAME', 'companyflow');   // Database Name
// define('DB_HOST', 'sql312.infinityfree.com');
// define('DB_USER', 'if0_41798413');
// define('DB_PASS', 'riyanshi9827');
// define('DB_NAME', 'if0_41798413_companyflow');

/**
 * Returns a secured MySQLi connection
 */
function getDBConnection(): mysqli
{
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        http_response_code(500);
        die(json_encode([
            'success' => false,
            'message' => 'Database connection failed.'
        ]));
    }

    $conn->set_charset('utf8mb4');
    return $conn;
}

// ============================================
// Session Security Configuration
// ============================================
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 on HTTPS
ini_set('session.gc_maxlifetime', 3600); // 1 hour session

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

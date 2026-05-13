<?php

/**
 * CompanyFlow - Simple Standalone Login
 * This is a backup login page that works without complex CSS
 */

require_once 'config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    $redirect = $_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'employee_dashboard.php';
    header("Location: $redirect");
    exit;
}

$error = '';
$success = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        try {
            $conn = getDBConnection();

            // Prepare and execute query
            $stmt = $conn->prepare("SELECT id, company_id, name, email, role, department FROM employees WHERE email = ?");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($user = $result->fetch_assoc()) {
                // Verify password
                if (password_verify($password, $user['password'])) {
                    // Set session variables
                    $_SESSION['user_id'] = $_SESSION['employee_id'] = $user['id'];
                    $_SESSION['company_id'] = $user['company_id'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = strtolower($user['role']); // Store as lowercase
                    $_SESSION['department'] = $user['department'];

                    // Redirect based on role
                    $redirect = $user['role'] === 'admin' ? 'admin_dashboard.php' : 'employee_dashboard.php';
                    header("Location: $redirect");
                    exit;
                } else {
                    $error = 'Invalid password for this email.';
                }
            } else {
                $error = 'Email not found.';
            }

            $stmt->close();
            $conn->close();
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            $error = 'An error occurred. Please try again. Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CompanyFlow - Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 450px;
        }

        .login-box {
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .login-title {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .login-subtitle {
            font-size: 14px;
            color: #6b7280;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border-left: 4px solid #ef4444;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border-left: 4px solid #10b981;
        }

        .credentials-box {
            background: #f0f4ff;
            border: 1px solid #c7d2fe;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 13px;
        }

        .credentials-box h4 {
            color: #1f2937;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .credential-item {
            color: #4b5563;
            margin-bottom: 6px;
            font-family: 'Courier New', monospace;
        }

        .credential-item strong {
            color: #1f2937;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #1f2937;
            margin-bottom: 8px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.2s;
            font-family: inherit;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .login-button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #9ca3af;
        }

        .debug-info {
            background: #f3f4f6;
            padding: 12px;
            border-radius: 6px;
            margin-top: 15px;
            font-size: 11px;
            color: #4b5563;
            font-family: 'Courier New', monospace;
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <div class="login-box">
            <!-- Header -->
            <div class="login-header">
                <div class="logo">🏢</div>
                <h1 class="login-title">CompanyFlow</h1>
                <p class="login-subtitle">Enterprise Request Management System</p>
            </div>

            <!-- Error/Success Messages -->
            <?php if ($error): ?>
                <div class="alert alert-error">
                    ⚠️ <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✓ <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <!-- Demo Credentials -->
            <div class="credentials-box">
                <h4>🔐 Demo Login Credentials:</h4>
                <div class="credential-item"><strong>Admin:</strong> admin@techcorp.com / admin123</div>
                <div class="credential-item"><strong>Employee:</strong> alice@techcorp.com / alice123</div>
                <div class="credential-item"><strong>Employee:</strong> bob@techcorp.com / bob123</div>
            </div>

            <!-- Login Form -->
            <form method="POST" action="" autocomplete="off">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="admin@techcorp.com"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                        autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="admin123"
                        required>
                </div>

                <button type="submit" class="login-button">🔓 Login to Dashboard</button>
            </form>

            <!-- Footer -->
            <div class="footer">
                <p>CompanyFlow v2.0 | Secure Enterprise Portal</p>
                <p style="margin-top: 8px;">© 2026 All rights reserved</p>
            </div>

            <!-- Debug Info -->
            <div class="debug-info">
                ℹ️ Session Status: <?= session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive' ?><br>
                Database: <?php
                            try {
                                $test_conn = new mysqli('localhost', 'root', '', 'companyflow');
                                echo $test_conn->connect_error ? 'Not Connected' : 'Connected ✓';
                                $test_conn->close();
                            } catch (Exception $e) {
                                echo 'Error';
                            }
                            ?>
            </div>
        </div>
    </div>
</body>

</html>
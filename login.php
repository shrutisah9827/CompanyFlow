<?php
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    $redirect = $_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'employee_dashboard.php';
    header("Location: $redirect");
    exit;
}

$error = '';
$demoEmail = '';
$demoPassword = '';
$activeDemo = 'employee';

if (isset($_GET['demo'])) {
    $demo = strtolower(trim($_GET['demo']));
    if ($demo === 'admin') {
        $demoEmail = 'admin@techcorp.com';
        $demoPassword = 'admin123';
        $activeDemo = 'admin';
    } else {
        $demoEmail = 'alice@techcorp.com';
        $demoPassword = 'alice123';
        $activeDemo = 'employee';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        try {
            $conn = getDBConnection();
            $stmt = $conn->prepare("SELECT id, company_id, name, email, role, department, password FROM employees WHERE email = ?");
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($user = $result->fetch_assoc()) {
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $_SESSION['employee_id'] = $user['id'];
                    $_SESSION['company_id'] = $user['company_id'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = strtolower($user['role']);
                    $_SESSION['department'] = $user['department'];

                    $redirect = strtolower($user['role']) === 'admin' ? 'admin_dashboard.php' : 'employee_dashboard.php';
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
            $error = 'An error occurred. Please try again.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login -CompanyFlow</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-page">
    <div class="login-wrapper">
        <section class="login-hero">
            <div>
                <div class="hero-label" style="color: rgba(255,255,255,0.82); font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 1rem; font-size: 0.85rem;">🏢CompanyFlow
                    <!-- <h2 className="text-white text-2xl font-bold leading-tight">
                        Streamline Your
                        <br />
                        Internal Workflows
                    </h2> -->
                </div>
                <h1 class="hero-title">🚀Streamline Your Internal Workflows</h1>
                <p class="hero-subtitle">Submit, track, and manage employee requests with enterprise-grade security, seamless analytics, and a polished admin and employee portal experience.</p>
            </div>

            <div class="hero-stats">
                <div class="hero-card">
                    <strong>📋</strong>
                    <strong>8+</strong>
                    <span>Total Requests</span>
                </div>
                <div class="hero-card">
                    <strong>👥</strong>
                    <strong>5</strong>
                    <span>Active Employees</span>
                </div>
                <div class="hero-card">
                    <strong>✅</strong>
                    <strong>75%</strong>
                    <span>Approval Rate</span>
                </div>
                <div class="hero-card">
                    <strong>⚡</strong>
                    <strong>24h</strong>
                    <span>Avg Response</span>
                </div>
            </div>

            <div class="hero-cta">
                <p>Access the admin or employee portal using demo credentials below. Toggle between roles to preview the exact dashboard experience.</p>
            </div>
        </section>

        <section class="login-form-card">
            <div class="auth-card-header">
                <div>
                    <h1 class="auth-title">🙏Welcome back</h1>
                    <p class="auth-subtitle">Sign in to your account to continue</p>
                </div>
            </div>

            <div class="auth-tabs">
                <button type="button" class="demo-tab<?= $activeDemo === 'admin' ? ' active' : '' ?>" data-demo-email="admin@techcorp.com" data-demo-password="admin123">👨‍💼Admin Login</button>
                <button type="button" class="demo-tab<?= $activeDemo === 'employee' ? ' active' : '' ?>" data-demo-email="alice@techcorp.com" data-demo-password="alice123">👥Employee Login</button>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <span>⚠</span>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input id="email" name="email" type="email" class="form-control" placeholder="you@company.com" value="<?= htmlspecialchars($_POST['email'] ?? $demoEmail) ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" name="password" type="password" class="form-control" placeholder="Enter your password" value="<?= htmlspecialchars($_POST['password'] ?? $demoPassword) ?>" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <span>🔓</span>
                    <span>Sign In</span>
                </button>
            </form>
            <br>
            <div class="demo-credentials">
                <h4>Demo Credentials:</h4>
                <div class="demo-item"><strong>Admin:</strong> admin@techcorp.com / admin123</div>
                <div class="demo-item"><strong>Employee:</strong> alice@techcorp.com / alice123</div>
            </div>
        </section>
    </div>

    <script src="assets/js/app.js"></script>
</body>

</html>
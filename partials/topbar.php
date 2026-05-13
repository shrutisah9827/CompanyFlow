<?php
/* ============================================
   CompanyFlow - Top Navigation Bar
   Page title, notifications, actions
   ============================================ */

// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$isAdmin = $_SESSION['role'] === 'admin';
$userName = $_SESSION['name'] ?? 'User';
$firstName = explode(' ', $userName)[0];
$userId = $_SESSION['user_id'];

// Get page title based on current page
$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = 'Dashboard';

switch ($currentPage) {
    case 'admin_dashboard.php':
        $pageTitle = 'Admin Dashboard';
        break;
    case 'employee_dashboard.php':
        $pageTitle = 'My Dashboard';
        break;
    case 'submit_request.php':
        $pageTitle = 'Submit New Request';
        break;
    case 'my_requests.php':
        $pageTitle = 'My Requests';
        break;
    case 'manage_requests.php':
        $pageTitle = 'Manage Requests';
        break;
    case 'notifications.php':
        $pageTitle = 'Notifications';
        break;
}

// Get unread notification count
$unreadCount = 0;
if (isset($userId) && isset($_SESSION['company_id'])) {
    $conn = getDBConnection();
    $userType = $isAdmin ? 'admin' : 'employee';
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND user_type = ? AND company_id = ? AND is_read = 0");
    $stmt->bind_param('isi', $userId, $userType, $_SESSION['company_id']);
    $stmt->execute();
    $unreadCount = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();
    $conn->close();
}
?>

<header class="topbar">
    <div>
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">
            Welcome back, <?= htmlspecialchars($firstName) ?>! 👋
        </p>
    </div>

    <div class="topbar-right">
        <!-- Notifications Bell -->
        <a href="notifications.php" class="notif-bell" title="Notifications">
            🔔
            <?php if ($unreadCount > 0): ?>
                <span class="badge"><?= $unreadCount ?></span>
            <?php endif; ?>
        </a>

        <!-- Dark Mode Toggle -->
        <button onclick="toggleDarkMode()" class="btn-icon" title="Toggle Dark Mode">
            🌙
        </button>

        <!-- Admin-only: Export CSV -->
        <?php if ($isAdmin): ?>
            <a href="export_csv.php" class="btn btn-success btn-sm" title="Export All Requests to CSV">
                📤 Export
            </a>
        <?php endif; ?>

        <!-- Quick Action Button -->
        <?php if ($isAdmin): ?>
            <a href="manage_requests.php" class="btn btn-primary btn-sm">
                📋 Requests
            </a>
        <?php else: ?>
            <a href="submit_request.php" class="btn btn-primary btn-sm">
                ➕ New Request
            </a>
        <?php endif; ?>

        <!-- Logout Button -->
        <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirmAction('Are you sure you want to logout?')">
            🚪 Logout
        </a>
    </div>
</header>

<style>
    /* Additional topbar responsive styles */
    @media (max-width: 768px) {
        .topbar {
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .topbar h1 {
            font-size: 1.125rem;
        }

        .topbar-right {
            width: 100%;
            justify-content: flex-end;
        }

        .topbar-right .btn {
            padding: 0.5rem 0.75rem;
            font-size: 0.75rem;
        }

        .topbar-right .btn span {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .topbar-right {
            gap: 0.5rem;
        }

        .btn-sm {
            padding: 0.375rem 0.625rem;
        }
    }
</style>
<?php
/* ============================================
   CompanyFlow - Navigation Sidebar
   Role-based menu with user info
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
$userDept = $_SESSION['department'] ?? 'N/A';
$userAvatar = isset($userName) ? strtoupper(substr($userName, 0, 1) . substr(strstr($userName, ' '), 1, 1)) : 'NA';
$userId = $_SESSION['user_id'];

// Get current page for active menu highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">
    <!-- Sidebar Header / Logo -->
    <div class="sidebar-header">
        <div class="logo">
            <div class="logo-icon">🏢</div>
            <div>
                <h1>CompanyFlow</h1>
                <p><?= $isAdmin ? 'Admin Panel' : 'Employee Portal' ?></p>
            </div>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="user-info">
        <div class="user-details">
            <div class="user-avatar"><?= htmlspecialchars($userAvatar) ?></div>
            <div style="flex: 1;">
                <h3><?= htmlspecialchars($userName) ?></h3>
                <p><?= htmlspecialchars($userDept) ?></p>
            </div>
            <span class="user-badge <?= $isAdmin ? 'admin' : 'employee' ?>">
                <?= $isAdmin ? 'Admin' : 'Staff' ?>
            </span>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="nav-menu">
        <?php if ($isAdmin): ?>
            <!-- Admin Navigation -->
            <a href="admin_dashboard.php" class="nav-item <?= $currentPage === 'admin_dashboard.php' ? 'active' : '' ?>">
                <span class="icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="manage_requests.php" class="nav-item <?= $currentPage === 'manage_requests.php' ? 'active' : '' ?>">
                <span class="icon">📋</span>
                <span>Manage Requests</span>
            </a>
            <a href="notifications.php" class="nav-item <?= $currentPage === 'notifications.php' ? 'active' : '' ?>">
                <span class="icon">🔔</span>
                <span>Notifications</span>
                <?php
                // Get unread notification count for admin
                if (isset($userId) && isset($_SESSION['company_id'])) {
                    $conn = getDBConnection();
                    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND user_type = 'admin' AND company_id = ? AND is_read = 0");
                    $stmt->bind_param('ii', $userId, $_SESSION['company_id']);
                    $stmt->execute();
                    $unreadCount = $stmt->get_result()->fetch_assoc()['count'];
                    $stmt->close();
                    $conn->close();

                    if ($unreadCount > 0): ?>
                        <span class="badge" style="background: #ef4444; color: white; padding: 0.125rem 0.375rem; border-radius: 9999px; font-size: 0.625rem; font-weight: 700; margin-left: auto;">
                            <?= $unreadCount ?>
                        </span>
                <?php endif;
                }
                ?>
            </a>
        <?php else: ?>
            <!-- Employee Navigation -->
            <a href="employee_dashboard.php" class="nav-item <?= $currentPage === 'employee_dashboard.php' ? 'active' : '' ?>">
                <span class="icon">🏠</span>
                <span>Dashboard</span>
            </a>
            <a href="submit_request.php" class="nav-item <?= $currentPage === 'submit_request.php' ? 'active' : '' ?>">
                <span class="icon">➕</span>
                <span>Submit Request</span>
            </a>
            <a href="my_requests.php" class="nav-item <?= $currentPage === 'my_requests.php' ? 'active' : '' ?>">
                <span class="icon">📄</span>
                <span>My Requests</span>
            </a>
            <a href="notifications.php" class="nav-item <?= $currentPage === 'notifications.php' ? 'active' : '' ?>">
                <span class="icon">🔔</span>
                <span>Notifications</span>
                <?php
                // Get unread notification count for employee
                if (isset($userId) && isset($_SESSION['company_id'])) {
                    $conn = getDBConnection();
                    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND user_type = 'employee' AND company_id = ? AND is_read = 0");
                    $stmt->bind_param('ii', $userId, $_SESSION['company_id']);
                    $stmt->execute();
                    $unreadCount = $stmt->get_result()->fetch_assoc()['count'];
                    $stmt->close();
                    $conn->close();

                    if ($unreadCount > 0): ?>
                        <span class="badge" style="background: #ef4444; color: white; padding: 0.125rem 0.375rem; border-radius: 9999px; font-size: 0.625rem; font-weight: 700; margin-left: auto;">
                            <?= $unreadCount ?>
                        </span>
                <?php endif;
                }
                ?>
            </a>
        <?php endif; ?>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <?php if ($isAdmin): ?>
            <a href="export_csv.php" class="nav-item">
                <span class="icon">📤</span>
                <span>Export CSV</span>
            </a>
        <?php endif; ?>

        <button onclick="toggleDarkMode()" class="nav-item" style="width: 100%; border: none; background: transparent; font-family: inherit; cursor: pointer;">
            <span class="icon">🌙</span>
            <span>Dark Mode</span>
        </button>

        <a href="logout.php" class="nav-item" style="color: #ef4444;">
            <span class="icon">🚪</span>
            <span>Sign Out</span>
        </a>
    </div>
</aside>

<!-- Mobile Sidebar Toggle Button -->
<button class="sidebar-toggle" onclick="toggleSidebar()" style="
    display: none;
    position: fixed;
    top: 1rem;
    left: 1rem;
    z-index: 101;
    background: var(--bg-secondary);
    border: 1px solid var(--border-color);
    padding: 0.5rem;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.25rem;
">
    ☰
</button>

<style>
    @media (max-width: 768px) {
        .sidebar-toggle {
            display: block !important;
        }
    }
</style>
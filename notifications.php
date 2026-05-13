<?php
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];
$user_type = strtolower($_SESSION['role']);
$company_id = $_SESSION['company_id'];

// Handle mark as read
if (isset($_POST['mark_read'])) {
    $notification_id = $_POST['notification_id'] ?? 0;
    if ($notification_id) {
        try {
            $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ? AND user_type = ?");
            $stmt->bind_param('iis', $notification_id, $user_id, $user_type);
            $stmt->execute();
            $stmt->close();
        } catch (Exception $e) {
            error_log("Mark read error: " . $e->getMessage());
        }
    }
}

// Handle mark all as read
if (isset($_POST['mark_all_read'])) {
    try {
        $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND user_type = ? AND company_id = ?");
        $stmt->bind_param('isi', $user_id, $user_type, $company_id);
        $stmt->execute();
        $stmt->close();
    } catch (Exception $e) {
        error_log("Mark all read error: " . $e->getMessage());
    }
}

// Fetch notifications
$notifications = [];
try {
    $stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? AND user_type = ? ORDER BY created_at DESC");
    $stmt->bind_param('is', $user_id, $user_type);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
    $stmt->close();
} catch (Exception $e) {
    error_log("Fetch notifications error: " . $e->getMessage());
}

// Count unread
$unread_count = count(array_filter($notifications, fn($n) => !$n['is_read']));

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - CompanyFlow</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="app-container">
        <?php include 'partials/sidebar.php'; ?>

        <div class="main-content">
            <?php include 'partials/topbar.php'; ?>

            <div class="content-wrapper">
                <!-- Header Card -->
                <div class="card" style="background: linear-gradient(135deg, #2563eb 0%, #6366f1 100%); color: white; border: none;">
                    <div class="card-header" style="align-items: flex-start; gap: 1rem;">
                        <div>
                            <h2 class="card-title" style="color: white;">🔔 Notifications</h2>
                            <?php if ($unread_count > 0): ?>
                                <p class="card-subtitle" style="color: rgba(255,255,255,0.92);">You have <strong><?= $unread_count ?></strong> unread notification<?= $unread_count !== 1 ? 's' : '' ?></p>
                            <?php else: ?>
                                <p class="card-subtitle" style="color: rgba(255,255,255,0.92);">All caught up!</p>
                            <?php endif; ?>
                        </div>
                        <?php if ($unread_count > 0): ?>
                            <form method="POST" action="" style="display: inline;">
                                <button type="submit" name="mark_all_read" class="btn btn-secondary btn-sm" style="background: rgba(255,255,255,0.18); color: white; border-color: rgba(255,255,255,0.3);">
                                    <span>✓ Mark All Read</span>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Notifications List -->
                <div class="card">
                    <?php if (empty($notifications)): ?>
                        <div class="empty-state">
                            <p style="font-size: 3.5rem; margin-bottom: 1rem;">📬</p>
                            <h3 style="margin-bottom: 0.5rem; font-size: 1.25rem;">No notifications yet</h3>
                            <p style="color: var(--text-secondary);">You''ll receive notifications here when there are updates to your requests</p>
                        </div>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                            <?php foreach ($notifications as $notif): ?>
                                <div class="notification-item <?= !$notif['is_read'] ? 'unread' : '' ?>">
                                    <div class="notif-icon">
                                        <?= !$notif['is_read'] ? '🔔' : '📬' ?>
                                    </div>
                                    <div class="notification-content">
                                        <div style="font-weight: 700; font-size: 0.95rem; color: var(--text-primary);">
                                            <?= htmlspecialchars($notif['message']) ?>
                                        </div>
                                        <div style="font-size: 0.82rem; color: var(--text-secondary); margin-top: 0.4rem;">
                                            <?php
                                            $time = strtotime($notif['created_at']);
                                            $diff = time() - $time;

                                            if ($diff < 60) {
                                                echo '🕐 Just now';
                                            } elseif ($diff < 3600) {
                                                echo '🕐 ' . floor($diff / 60) . ' minutes ago';
                                            } elseif ($diff < 86400) {
                                                echo '🕐 ' . floor($diff / 3600) . ' hours ago';
                                            } elseif ($diff < 604800) {
                                                echo '🕐 ' . floor($diff / 86400) . ' days ago';
                                            } else {
                                                echo '🕐 ' . date('M d, Y', $time);
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <?php if (!$notif['is_read']): ?>
                                        <form method="POST" action="" style="margin-left: auto; white-space: nowrap;">
                                            <input type="hidden" name="notification_id" value="<?= $notif['id'] ?>">
                                            <button type="submit" name="mark_read" class="btn btn-secondary btn-sm">
                                                Mark Read
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Info Card -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">📋 About Notifications</h3>
                    </div>
                    <div style="padding: 0 1.5rem 1.5rem;">
                        <p style="color: var(--text-secondary); margin-bottom: 1rem;">You''ll receive notifications for the following events:</p>
                        <ul style="margin-left: 1.5rem; color: var(--text-secondary); line-height: 1.8;">
                            <?php if ($user_type === 'admin'): ?>
                                <li>When employees submit new requests</li>
                                <li>When requests are updated or modified</li>
                                <li>System updates and announcements</li>
                            <?php else: ?>
                                <li>When your request is approved or rejected</li>
                                <li>When admin adds notes to your request</li>
                                <li>Important company announcements</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        // Auto-refresh notifications every 30 seconds
        setInterval(function() {
            if (document.visibilityState === 'visible') {
                location.reload();
            }
        }, 30000);
    </script>
</body>

</html>

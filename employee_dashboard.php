<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();
$employee_id = $_SESSION['user_id'];
$company_id = $_SESSION['company_id'];

$stats = [
    'total_requests' => 0,
    'pending' => 0,
    'approved' => 0,
    'rejected' => 0,
];

try {
    $result = $conn->query("SELECT COUNT(*) as count FROM requests WHERE employee_id = $employee_id");
    $stats['total_requests'] = (int) $result->fetch_assoc()['count'];

    $result = $conn->query("SELECT COUNT(*) as count FROM requests WHERE employee_id = $employee_id AND status = 'Pending'");
    $stats['pending'] = (int) $result->fetch_assoc()['count'];

    $result = $conn->query("SELECT COUNT(*) as count FROM requests WHERE employee_id = $employee_id AND status = 'Approved'");
    $stats['approved'] = (int) $result->fetch_assoc()['count'];

    $result = $conn->query("SELECT COUNT(*) as count FROM requests WHERE employee_id = $employee_id AND status = 'Rejected'");
    $stats['rejected'] = (int) $result->fetch_assoc()['count'];
} catch (Exception $e) {
    error_log("Employee stats error: " . $e->getMessage());
}

$request_types = [
    'Leave' => 0,
    'Expense' => 0,
    'Equipment' => 0,
    'Training' => 0,
    'Remote Work' => 0,
];

try {
    $query = "SELECT type, COUNT(*) as count FROM requests WHERE employee_id = $employee_id GROUP BY type";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        if (isset($request_types[$row['type']])) {
            $request_types[$row['type']] = (int) $row['count'];
        }
    }
} catch (Exception $e) {
    error_log("Employee request types error: " . $e->getMessage());
}

$recent_requests = [];
try {
    $query = "SELECT * FROM requests WHERE employee_id = $employee_id ORDER BY created_at DESC LIMIT 5";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        $recent_requests[] = $row;
    }
} catch (Exception $e) {
    error_log("Recent requests error: " . $e->getMessage());
}

$approvalRate = $stats['total_requests'] > 0 ? round(($stats['approved'] / $stats['total_requests']) * 100) : 0;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - CompanyFlow</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="app-container">
        <?php include 'partials/sidebar.php'; ?>

        <div class="main-content">
            <?php include 'partials/topbar.php'; ?>

            <div class="content-wrapper">
                <div class="card" style="background: linear-gradient(135deg, #2563eb 0%, #6366f1 100%); color: white; border: none;">
                    <div class="card-header" style="align-items: flex-start; gap: 1rem;">
                        <div>
                            <h2 class="card-title" style="color: white;">Welcome, <?= htmlspecialchars($_SESSION['name']) ?>! 👋</h2>
                            <p class="card-subtitle" style="color: rgba(255,255,255,0.92);">Track your request status and activity.</p>
                        </div>
                        <a href="submit_request.php" class="btn btn-secondary btn-sm" style="background: rgba(255,255,255,0.18); color: white; border-color: rgba(255,255,255,0.3);">New Request</a>
                    </div>

                    <div class="stats-grid" style="margin-top: 1.5rem;">
                        <div class="stat-card" style="background: rgba(255,255,255,0.12);">
                            <div class="stat-inner">
                                <div class="stat-label">Total Requests</div>
                                <div class="stat-value"><?= $stats['total_requests'] ?></div>
                            </div>
                            <div class="stat-icon">📋</div>
                        </div>
                        <div class="stat-card" style="background: rgba(255,255,255,0.12);">
                            <div class="stat-inner">
                                <div class="stat-label">Pending</div>
                                <div class="stat-value"><?= $stats['pending'] ?></div>
                            </div>
                            <div class="stat-icon">⏳</div>
                        </div>
                        <div class="stat-card" style="background: rgba(255,255,255,0.12);">
                            <div class="stat-inner">
                                <div class="stat-label">Approved</div>
                                <div class="stat-value"><?= $stats['approved'] ?></div>
                            </div>
                            <div class="stat-icon">✅</div>
                        </div>
                        <div class="stat-card" style="background: rgba(255,255,255,0.12);">
                            <div class="stat-inner">
                                <div class="stat-label">Rejected</div>
                                <div class="stat-value"><?= $stats['rejected'] ?></div>
                            </div>
                            <div class="stat-icon">❌</div>
                        </div>
                    </div>
                </div>

                <div class="analytics-grid">
                    <div class="chart-card donut-card">
                        <div class="card-header">
                            <h3 class="card-title">Request Analytics</h3>
                            <span class="card-subtitle">Pending vs Approved</span>
                        </div>
                        <div class="donut-chart" data-pending="<?= $stats['pending'] ?>" data-approved="<?= $stats['approved'] ?>" data-rejected="<?= $stats['rejected'] ?>"></div>
                        <div class="donut-legend">
                            <div class="donut-legend-item"><span><span class="dot pending"></span>Pending</span><strong><?= $stats['pending'] ?></strong></div>
                            <div class="donut-legend-item"><span><span class="dot approved"></span>Approved</span><strong><?= $stats['approved'] ?></strong></div>
                            <div class="donut-legend-item"><span><span class="dot rejected"></span>Rejected</span><strong><?= $stats['rejected'] ?></strong></div>
                        </div>
                    </div>

                    <div class="chart-card bar-card">
                        <div class="card-header">
                            <h3 class="card-title">Requests by Type</h3>
                            <span class="card-subtitle">Your recent request types</span>
                        </div>
                        <div class="bar-chart">
                            <?php foreach ($request_types as $type => $count): ?>
                                <?php $percent = $stats['total_requests'] > 0 ? round(($count / $stats['total_requests']) * 100) : 0; ?>
                                <div class="bar-row">
                                    <div class="bar-label"><?= htmlspecialchars($type) ?></div>
                                    <div class="bar-track">
                                        <div class="bar-fill" data-progress="<?= $percent ?>"></div>
                                    </div>
                                    <div class="bar-value"><?= $count ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="card recent-card">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Recent Requests</h3>
                            <p class="card-subtitle">Track your latest submissions</p>
                        </div>
                        <a href="my_requests.php" class="btn btn-primary btn-sm">View All</a>
                    </div>

                    <?php if (empty($recent_requests)): ?>
                        <div class="empty-state">
                            <p style="font-size: 3rem; margin-bottom: 1rem;">📋</p>
                            <h3 style="margin-bottom: 0.75rem;">No requests yet</h3>
                            <p>Submit your first request to begin tracking approvals and status updates.</p>
                            <a href="submit_request.php" class="btn btn-primary" style="margin-top: 1.25rem;">New Request</a>
                        </div>
                    <?php else: ?>
                        <div style="display: grid; gap: 1rem;">
                            <?php foreach ($recent_requests as $request): ?>
                                <div class="notification-item <?= $request['status'] === 'Pending' ? 'unread' : '' ?>">
                                    <div class="notif-icon"><?php
                                                            $icons = ['Leave' => '🌴', 'Expense' => '💰', 'Equipment' => '💻', 'Training' => '📚', 'Remote Work' => '🏡'];
                                                            echo $icons[$request['type']] ?? '📋';
                                                            ?></div>
                                    <div class="notification-content">
                                        <div style="font-weight: 700; font-size: 1rem;"><?= htmlspecialchars($request['subject']) ?> <span class="badge-type <?= strtolower(str_replace(' ', '-', $request['type'])) ?>" style="font-size: 0.75rem; margin-left: 0.5rem;"><?= htmlspecialchars($request['type']) ?></span></div>
                                        <div style="color: var(--text-secondary); font-size: 0.92rem;"><?= htmlspecialchars(substr($request['details'], 0, 100)) ?><?= strlen($request['details']) > 100 ? '...' : '' ?></div>
                                        <div style="display: flex; gap: 1rem; color: var(--text-secondary); font-size: 0.85rem; margin-top: 0.6rem;"><span>📅 <?= date('M d, Y', strtotime($request['from_date'])) ?> → <?= date('M d, Y', strtotime($request['to_date'])) ?></span><span>💰 <?= $request['amount'] ? '$' . number_format($request['amount'], 2) : '—' ?></span><span>🕒 <?= date('M d, Y', strtotime($request['created_at'])) ?></span></div>
                                    </div>
                                    <div style="text-align: right;">
                                        <span class="status-badge <?= strtolower($request['status']) ?>"><?= htmlspecialchars($request['status']) ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>

</html>
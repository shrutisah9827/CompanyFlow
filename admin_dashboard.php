<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();
$company_id = $_SESSION['company_id'];

$stats = [
    'total_requests' => 0,
    'pending' => 0,
    'approved' => 0,
    'rejected' => 0,
    'total_employees' => 0,
];

try {
    $result = $conn->query("SELECT COUNT(*) as count FROM requests WHERE company_id = $company_id");
    $stats['total_requests'] = (int) $result->fetch_assoc()['count'];

    $result = $conn->query("SELECT COUNT(*) as count FROM requests WHERE company_id = $company_id AND status = 'Pending'");
    $stats['pending'] = (int) $result->fetch_assoc()['count'];

    $result = $conn->query("SELECT COUNT(*) as count FROM requests WHERE company_id = $company_id AND status = 'Approved'");
    $stats['approved'] = (int) $result->fetch_assoc()['count'];

    $result = $conn->query("SELECT COUNT(*) as count FROM requests WHERE company_id = $company_id AND status = 'Rejected'");
    $stats['rejected'] = (int) $result->fetch_assoc()['count'];

    $result = $conn->query("SELECT COUNT(*) as count FROM employees WHERE company_id = $company_id AND LOWER(role) = 'employee'");
    $stats['total_employees'] = (int) $result->fetch_assoc()['count'];
} catch (Exception $e) {
    error_log("Dashboard stats error: " . $e->getMessage());
}

$request_types = [
    'Leave' => 0,
    'Expense' => 0,
    'Equipment' => 0,
    'Training' => 0,
    'Remote Work' => 0,
    'Advance Payment' => 0,
    'Sharing Ideas' => 0,
    'Promotion' => 0,
    'Sudden Leave' => 0,
];

try {
    $query = "SELECT type, COUNT(*) as count FROM requests WHERE company_id = $company_id GROUP BY type";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        if (isset($request_types[$row['type']])) {
            $request_types[$row['type']] = (int) $row['count'];
        }
    }
} catch (Exception $e) {
    error_log("Request type breakdown error: " . $e->getMessage());
}

$recent_requests = [];
try {
    $query = "SELECT r.*, e.name as employee_name, e.department FROM requests r JOIN employees e ON r.employee_id = e.id WHERE r.company_id = $company_id ORDER BY r.created_at DESC LIMIT 6";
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
    <title>Admin Dashboard - CompanyFlow</title>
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
                            <h2 class="card-title" style="color: white;">Welcome, Admin! 👋</h2>
                            <p class="card-subtitle" style="color: rgba(255,255,255,0.92);">Overview of all employee requests at TechCorp Solutions</p>
                        </div>
                        <a href="manage_requests.php" class="btn btn-secondary btn-sm" style="background: rgba(255,255,255,0.18); color: white; border-color: rgba(255,255,255,0.3);">Manage Requests</a>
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
                                <div class="stat-label">Pending Review</div>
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
                        <div class="stat-card" style="background: rgba(255,255,255,0.12);">
                            <div class="stat-inner">
                                <div class="stat-label">Employees</div>
                                <div class="stat-value"><?= $stats['total_employees'] ?></div>
                            </div>
                            <div class="stat-icon">👥</div>
                        </div>
                        <div class="stat-card" style="background: rgba(255,255,255,0.12);">
                            <div class="stat-inner">
                                <div class="stat-label">Approval Rate</div>
                                <div class="stat-value"><?= $approvalRate ?>%</div>
                            </div>
                            <div class="stat-icon">📈</div>
                        </div>
                    </div>
                </div>

                <div class="analytics-grid">
                    <div class="chart-card donut-card">
                        <div class="card-header">
                            <h3 class="card-title">Request Status Distribution</h3>
                            <span class="card-subtitle">Current status spread</span>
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
                            <span class="card-subtitle">Type counts across the company</span>
                        </div>
                        <div class="bar-chart">
                            <?php foreach ($request_types as $type => $count): ?>
                                <?php $percent = $stats['total_requests'] > 0 ? round(($count / $stats['total_requests']) * 100) : 0; ?>
                                <div class="bar-row">
                                    <div class="bar-label"><?= htmlspecialchars($type) ?></div>
                                    <div class="bar-track"><div class="bar-fill" data-progress="<?= $percent ?>"></div></div>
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
                            <p class="card-subtitle">Latest activity from employees</p>
                        </div>
                        <a href="manage_requests.php" class="btn btn-primary btn-sm">Manage all</a>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Employee</th>
                                    <th>Type</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recent_requests)): ?>
                                    <tr><td colspan="6" class="text-center">No recent requests available.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($recent_requests as $request): ?>
                                        <tr>
                                            <td>#<?= $request['id'] ?></td>
                                            <td>
                                                <div style="font-weight: 700;"><?= htmlspecialchars($request['employee_name']) ?></div>
                                                <div style="font-size: 0.82rem; color: var(--text-secondary);"><?= htmlspecialchars($request['department']) ?></div>
                                            </td>
                                            <td><?= htmlspecialchars($request['type']) ?></td>
                                            <td><?= htmlspecialchars($request['subject']) ?></td>
                                            <td><?= date('M d, Y', strtotime($request['created_at'])) ?></td>
                                            <td><span class="status-badge <?= strtolower($request['status']) ?>"><?= htmlspecialchars($request['status']) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>

</html>

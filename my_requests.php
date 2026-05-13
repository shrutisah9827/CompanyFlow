<?php
require_once 'config.php';

// Auth check - Employee only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'admin') {
    header('Location: login.php');
    exit;
}

$employee_id = (int) $_SESSION['user_id'];
$company_id  = (int) $_SESSION['company_id'];
$conn        = getDBConnection();

// Filter by status
$status_filter = $_GET['status'] ?? 'All';
$where = "WHERE employee_id = ? AND company_id = ?";
$params = [$employee_id, $company_id];
$types = 'ii';

if ($status_filter !== 'All') {
    $where .= " AND status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

// Get all employee requests with filters
$sql = "SELECT id, type, subtype, subject, details, amount, from_date, to_date, status, created_at, updated_at
        FROM requests
        {$where}
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$requests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get summary stats
$stats = ['Pending' => 0, 'Approved' => 0, 'Rejected' => 0];
foreach ($requests as $req) {
    if (isset($stats[$req['status']])) {
        $stats[$req['status']]++;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Requests - CompanyFlow</title>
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
                            <h2 class="card-title" style="color: white;">My Requests</h2>
                            <p class="card-subtitle" style="color: rgba(255,255,255,0.92);">Track and manage all your submitted requests</p>
                        </div>
                        <a href="submit_request.php" class="btn btn-secondary btn-sm" style="background: rgba(255,255,255,0.18); color: white; border-color: rgba(255,255,255,0.3);">➕ New Request</a>
                    </div>
                </div>

                <!-- Status Cards -->
                <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
                    <div class="stat-card" style="background: rgba(245, 158, 11, 0.12); border: 1px solid rgba(245, 158, 11, 0.2);">
                        <div class="stat-inner">
                            <div class="stat-label">Pending</div>
                            <div class="stat-value"><?= $stats['Pending'] ?></div>
                        </div>
                        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #f59e0b;">⏳</div>
                    </div>
                    <div class="stat-card" style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.2);">
                        <div class="stat-inner">
                            <div class="stat-label">Approved</div>
                            <div class="stat-value"><?= $stats['Approved'] ?></div>
                        </div>
                        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: #10b981;">✅</div>
                    </div>
                    <div class="stat-card" style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.2);">
                        <div class="stat-inner">
                            <div class="stat-label">Rejected</div>
                            <div class="stat-value"><?= $stats['Rejected'] ?></div>
                        </div>
                        <div class="stat-icon" style="background: rgba(239, 68, 68, 0.15); color: #ef4444;">❌</div>
                    </div>
                </div>

                <!-- Filter & Search -->
                <div class="card">
                    <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end;">
                        <div style="flex: 1; min-width: 220px;">
                            <label class="form-label" style="font-size: 0.9rem; margin-bottom: 0.5rem; display: block;">Filter by Status</label>
                            <select name="status" class="form-control" style="width: 100%;">
                                <?php foreach (['All', 'Pending', 'Approved', 'Rejected'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $status_filter === $s ? 'selected' : '' ?>>
                                        <?= $s ?> Requests
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">🔍 Filter</button>
                        <?php if ($status_filter !== 'All'): ?>
                            <a href="my_requests.php" class="btn btn-secondary">Clear Filters</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Requests List or Empty State -->
                <?php if (empty($requests)): ?>
                    <div class="card">
                        <div class="empty-state">
                            <p style="font-size: 3.5rem; margin-bottom: 1rem;">📭</p>
                            <h3 style="margin-bottom: 0.5rem; font-size: 1.25rem;">No Requests Found</h3>
                            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">You haven't submitted any requests yet.</p>
                            <a href="submit_request.php" class="btn btn-primary">
                                ➕ Submit Your First Request
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Requests (<?= count($requests) ?>)</h3>
                        </div>

                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Type</th>
                                        <th>Subject</th>
                                        <th>Details</th>
                                        <th>Amount</th>
                                        <th>Period</th>
                                        <th>Status</th>
                                        <th>Submitted</th>
                                        <th>Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($requests as $req): ?>
                                        <tr>
                                            <td><strong>#<?= $req['id'] ?></strong></td>
                                            <td>
                                                <span class="badge-type <?= strtolower(str_replace([' ', '-'], '-', $req['type'])) ?>" style="font-size: 0.75rem;">
                                                    <?php
                                                    $icons = ['Leave' => '🌴', 'Expense' => '💰', 'Equipment' => '💻', 'Training' => '📚', 'Remote Work' => '🏡', 'Advance Payment' => '💵', 'Sharing Ideas' => '💡', 'Promotion' => '📈', 'Sudden Leave' => '🚨'];
                                                    echo ($icons[$req['type']] ?? '📋') . ' ' . htmlspecialchars($req['type']);
                                                    ?>
                                                </span>
                                            </td>
                                            <td><strong><?= htmlspecialchars($req['subject']) ?></strong></td>
                                            <td style="max-width: 250px; font-size: 0.85rem; color: var(--text-secondary);">
                                                <?= htmlspecialchars(substr($req['details'], 0, 80)) ?><?= strlen($req['details']) > 80 ? '...' : '' ?>
                                            </td>
                                            <td><?= $req['amount'] ? '$' . number_format($req['amount'], 2) : '—' ?></td>
                                            <td style="font-size: 0.85rem;">
                                                <?= date('M d', strtotime($req['from_date'])) ?> - <?= date('M d', strtotime($req['to_date'])) ?>
                                            </td>
                                            <td>
                                                <span class="status-badge <?= strtolower($req['status']) ?>">
                                                    <?= htmlspecialchars($req['status']) ?>
                                                </span>
                                            </td>
                                            <td style="font-size: 0.82rem; color: var(--text-secondary);">
                                                <?= date('M d, Y', strtotime($req['created_at'])) ?>
                                            </td>
                                            <td style="font-size: 0.82rem; color: var(--text-secondary);">
                                                <?= date('M d, Y', strtotime($req['updated_at'])) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
</body>

</html>

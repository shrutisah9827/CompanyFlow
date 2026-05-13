<?php

/**
 * CompanyFlow - Manage Requests (Admin)
 * Admin interface to review and manage all employee requests
 */

require_once 'config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();
$company_id = $_SESSION['company_id'];
$success = '';
$error = '';

// Handle request status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'] ?? 0;
    $new_status = $_POST['status'] ?? '';
    $admin_notes = trim($_POST['admin_notes'] ?? '');

    if ($request_id && in_array($new_status, ['Approved', 'Rejected'])) {
        try {
            // Update request status
            $stmt = $conn->prepare("UPDATE requests SET status = ? WHERE id = ? AND company_id = ?");
            $stmt->bind_param('sii', $new_status, $request_id, $company_id);
            $stmt->execute();
            $stmt->close();

            // Get request and employee details for notification
            $result = $conn->query("SELECT r.*, e.name, e.id as emp_id FROM requests r JOIN employees e ON r.employee_id = e.id WHERE r.id = $request_id");
            $request = $result->fetch_assoc();

            // Create notification for employee
            $message = "Your {$request['type']} request \"{$request['subject']}\" has been {$new_status}.";
            if ($admin_notes) {
                $message .= " Admin notes: {$admin_notes}";
            }
            $stmt = $conn->prepare("INSERT INTO notifications (company_id, user_type, user_id, message) VALUES (?, 'employee', ?, ?)");
            $stmt->bind_param('iis', $company_id, $request['emp_id'], $message);
            $stmt->execute();
            $stmt->close();

            $success = "Request #{$request_id} has been {$new_status}.";
        } catch (Exception $e) {
            error_log("Update request error: " . $e->getMessage());
            $error = "Failed to update request.";
        }
    }
}

// Filter options
$filter_status = $_GET['status'] ?? 'all';
$filter_type = $_GET['type'] ?? 'all';

// Build query with prepared statements
$query = "SELECT r.*, e.name as employee_name, e.email as employee_email, e.department 
          FROM requests r 
          JOIN employees e ON r.employee_id = e.id 
          WHERE r.company_id = ?";
$params = [$company_id];
$types = 'i';

if ($filter_status !== 'all') {
    $query .= " AND r.status = ?";
    $params[] = $filter_status;
    $types .= 's';
}
if ($filter_type !== 'all') {
    $query .= " AND r.type = ?";
    $params[] = $filter_type;
    $types .= 's';
}
$query .= " ORDER BY r.created_at DESC";

// Fetch requests
$requests = [];
try {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $requests[] = $row;
    }
} catch (Exception $e) {
    error_log("Fetch requests error: " . $e->getMessage());
}

$pdo = $conn;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Requests - CompanyFlow</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="app-container">
        <?php include 'partials/sidebar.php'; ?>

        <div class="main-content">
            <?php include 'partials/topbar.php'; ?>

            <div class="content-wrapper">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title">Manage All Requests</h2>
                        <a href="export_csv.php" class="btn btn-success btn-sm">
                            <span>💾</span>
                            <span>Export CSV</span>
                        </a>
                    </div>

                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <span>✓</span>
                            <span><?= htmlspecialchars($success) ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <span>⚠</span>
                            <span><?= htmlspecialchars($error) ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Filters -->
                    <div style="padding: 0 1.5rem 1.5rem; border-bottom: 1px solid var(--border-color);">
                        <form method="GET" action="" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 200px;">
                                <select name="status" class="form-control" onchange="this.form.submit()">
                                    <option value="all" <?= $filter_status === 'all' ? 'selected' : '' ?>>All Status</option>
                                    <option value="Pending" <?= $filter_status === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="Approved" <?= $filter_status === 'Approved' ? 'selected' : '' ?>>Approved</option>
                                    <option value="Rejected" <?= $filter_status === 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                                </select>
                            </div>
                            <div style="flex: 1; min-width: 200px;">
                                <select name="type" class="form-control" onchange="this.form.submit()">
                                    <option value="all" <?= $filter_type === 'all' ? 'selected' : '' ?>>All Types</option>
                                    <option value="Leave" <?= $filter_type === 'Leave' ? 'selected' : '' ?>>Leave</option>
                                    <option value="Expense" <?= $filter_type === 'Expense' ? 'selected' : '' ?>>Expense</option>
                                    <option value="Equipment" <?= $filter_type === 'Equipment' ? 'selected' : '' ?>>Equipment</option>
                                    <option value="Training" <?= $filter_type === 'Training' ? 'selected' : '' ?>>Training</option>
                                    <option value="Remote Work" <?= $filter_type === 'Remote Work' ? 'selected' : '' ?>>Remote Work</option>
                                    <option value="Advance Payment" <?= $filter_type === 'Advance Payment' ? 'selected' : '' ?>>Advance Payment</option>
                                    <option value="Sharing Ideas" <?= $filter_type === 'Sharing Ideas' ? 'selected' : '' ?>>Sharing Ideas</option>
                                    <option value="Promotion" <?= $filter_type === 'Promotion' ? 'selected' : '' ?>>Promotion</option>
                                    <option value="Sudden Leave" <?= $filter_type === 'Sudden Leave' ? 'selected' : '' ?>>Sudden Leave</option>
                                </select>
                            </div>
                            <?php if ($filter_status !== 'all' || $filter_type !== 'all'): ?>
                                <a href="manage_requests.php" class="btn btn-secondary">Clear Filters</a>
                            <?php endif; ?>
                        </form>
                    </div>

                    <!-- Requests Table -->
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Employee</th>
                                    <th>Type</th>
                                    <th>Subject</th>
                                    <th>Period</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($requests)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            <div style="padding: 3rem;">
                                                <div style="font-size: 3rem; margin-bottom: 1rem;">📋</div>
                                                <div style="font-weight: 600; margin-bottom: 0.5rem;">No requests found</div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($requests as $request): ?>
                                        <tr>
                                            <td><strong>#<?= $request['id'] ?></strong></td>
                                            <td>
                                                <div style="font-weight: 600;"><?= htmlspecialchars($request['employee_name']) ?></div>
                                                <div style="font-size: 0.75rem; color: var(--text-tertiary);">
                                                    <?= htmlspecialchars($request['department']) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php
                                                $icons = [
                                                    'Leave' => '🌴',
                                                    'Expense' => '💰',
                                                    'Equipment' => '💻',
                                                    'Training' => '📚',
                                                    'Remote Work' => '🏡',
                                                    'Advance Payment' => '💵',
                                                    'Sharing Ideas' => '💡',
                                                    'Promotion' => '📈',
                                                    'Sudden Leave' => '🚨'
                                                ];
                                                echo ($icons[$request['type']] ?? '📋') . ' ';
                                                echo htmlspecialchars($request['type']);
                                                if ($request['type'] === 'Sudden Leave' && $request['subtype'] !== 'None') {
                                                    echo '<br><small style="color: var(--text-tertiary);">(' . htmlspecialchars($request['subtype']) . ')</small>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <div style="font-weight: 600; margin-bottom: 0.25rem;">
                                                    <?= htmlspecialchars($request['subject']) ?>
                                                </div>
                                                <div style="font-size: 0.813rem; color: var(--text-secondary); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                    <?= htmlspecialchars($request['details']) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div><?= date('M d', strtotime($request['from_date'])) ?> - <?= date('M d, Y', strtotime($request['to_date'])) ?></div>
                                            </td>
                                            <td>
                                                <?= $request['amount'] ? '<strong>$' . number_format($request['amount'], 2) . '</strong>' : '-' ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?= strtolower($request['status']) ?>">
                                                    <?= htmlspecialchars($request['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?= date('M d, Y', strtotime($request['created_at'])) ?>
                                            </td>
                                            <td>
                                                <?php if ($request['status'] === 'Pending'): ?>
                                                    <button
                                                        onclick="showReviewModal(<?= $request['id'] ?>, '<?= htmlspecialchars(addslashes($request['subject'])) ?>')"
                                                        class="btn btn-primary btn-sm">
                                                        Review
                                                    </button>
                                                <?php else: ?>
                                                    <button
                                                        onclick="viewDetails(<?= htmlspecialchars(json_encode($request)) ?>)"
                                                        class="btn btn-secondary btn-sm">
                                                        View
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!empty($requests)): ?>
                        <div style="padding: 1.5rem; border-top: 1px solid var(--border-color); color: var(--text-secondary); text-align: center;">
                            Showing <?= count($requests) ?> request(s)
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Review Modal -->
    <div id="reviewModal" class="modal-overlay" style="display: none;" onclick="if(event.target === this) hideReviewModal()">
        <div class="modal" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3 class="modal-title">Review Request</h3>
                <button class="modal-close" onclick="hideReviewModal()">×</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="update_status" value="1">
                <input type="hidden" name="request_id" id="modal_request_id">

                <div class="form-group">
                    <label class="form-label">Request:</label>
                    <div id="modal_request_subject" style="font-weight: 600;"></div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="admin_notes">Admin Notes (Optional)</label>
                    <textarea
                        id="admin_notes"
                        name="admin_notes"
                        class="form-control"
                        placeholder="Add any comments or notes for the employee..."></textarea>
                </div>

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" name="status" value="Approved" class="btn btn-success" style="flex: 1;">
                        <span>✓</span>
                        <span>Approve</span>
                    </button>
                    <button type="submit" name="status" value="Rejected" class="btn btn-danger" style="flex: 1;">
                        <span>✕</span>
                        <span>Reject</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        function showReviewModal(requestId, subject) {
            document.getElementById('modal_request_id').value = requestId;
            document.getElementById('modal_request_subject').textContent = `#${requestId} - ${subject}`;
            document.getElementById('reviewModal').style.display = 'flex';
        }

        function hideReviewModal() {
            document.getElementById('reviewModal').style.display = 'none';
            document.getElementById('admin_notes').value = '';
        }

        function viewDetails(request) {
            alert(`Request Details:\n\nID: #${request.id}\nEmployee: ${request.employee_name}\nType: ${request.type}\nSubject: ${request.subject}\nDetails: ${request.details}\nPeriod: ${request.from_date} to ${request.to_date}\nAmount: ${request.amount ? '$' + request.amount : 'N/A'}\nStatus: ${request.status}\nSubmitted: ${request.created_at}`);
        }
    </script>
</body>

</html>
<?php $conn->close(); ?>
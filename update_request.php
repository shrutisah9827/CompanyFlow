<?php
require_once 'config.php';

// Admin only access
if (!isset($_SESSION['employee_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$admin_id   = (int) $_SESSION['employee_id'];
$company_id = (int) $_SESSION['company_id'];

$request_id = (int) ($_GET['id'] ?? 0);
$action     = $_GET['action'] ?? '';

$valid_actions = ['Approved', 'Rejected'];

if ($request_id <= 0 || !in_array($action, $valid_actions)) {
    header('Location: admin_dashboard.php?error=invalid_action');
    exit;
}

$conn = getDBConnection();

// Verify request belongs to same company AND is still Pending
$check = $conn->prepare("
    SELECT r.id, r.employee_id, r.type, r.subject
    FROM requests r
    WHERE r.id = ? AND r.company_id = ? AND r.status = 'Pending'
");
$check->bind_param('ii', $request_id, $company_id);
$check->execute();
$req_result = $check->get_result();

if ($req_result->num_rows === 0) {
    $conn->close();
    header('Location: admin_dashboard.php?error=not_found_or_already_processed');
    exit;
}

$request = $req_result->fetch_assoc();

// Update the request status + timestamp
$update = $conn->prepare("
    UPDATE requests
    SET status = ?, updated_at = NOW()
    WHERE id = ? AND company_id = ?
");
$update->bind_param('sii', $action, $request_id, $company_id);

if ($update->execute()) {
    // Create employee notification
    $msg = "Your {$request['type']} request \"{$request['subject']}\" has been {$action}.";
    $notif = $conn->prepare("
        INSERT INTO notifications (company_id, user_type, user_id, message, is_read)
        VALUES (?, 'employee', ?, ?, 0)
    ");
    $notif->bind_param('iis', $company_id, $request['employee_id'], $msg);
    $notif->execute();

    $conn->close();
    header('Location: admin_dashboard.php?success=' . strtolower($action) . '&id=' . $request_id);
} else {
    $conn->close();
    header('Location: admin_dashboard.php?error=update_failed');
}
exit;

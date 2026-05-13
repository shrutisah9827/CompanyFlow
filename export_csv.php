<?php
require_once 'config.php';

// Admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$company_id    = (int) $_SESSION['company_id'];
$status_filter = $_GET['status'] ?? 'All';
$conn          = getDBConnection();

$where  = "WHERE r.company_id = ?";
$params = [$company_id];
$types  = 'i';

if ($status_filter !== 'All' && in_array($status_filter, ['Pending', 'Approved', 'Rejected'])) {
    $where   .= " AND r.status = ?";
    $params[] = $status_filter;
    $types   .= 's';
}

$stmt = $conn->prepare("
    SELECT
        r.id,
        e.name       AS employee_name,
        e.department,
        r.type,
        r.subject,
        r.details,
        r.amount,
        r.from_date,
        r.to_date,
        r.status,
        r.created_at,
        r.updated_at
    FROM requests r
    JOIN employees e ON r.employee_id = e.id
    {$where}
    ORDER BY r.created_at DESC
");
$stmt->bind_param($types, ...$params);
$stmt->execute();
$requests = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$conn->close();

// CSV download headers
$filename = 'companyflow_requests_' . date('Y-m-d_H-i-s') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Expires: 0');

$output = fopen('php://output', 'w');

// UTF-8 BOM for Excel compatibility
fwrite($output, "\xEF\xBB\xBF");

// Header row
fputcsv($output, [
    'ID',
    'Employee Name',
    'Department',
    'Request Type',
    'Subject',
    'Details',
    'Amount (USD)',
    'From Date',
    'To Date',
    'Status',
    'Submitted At',
    'Last Updated'
]);

// Data rows
foreach ($requests as $row) {
    fputcsv($output, [
        $row['id'],
        $row['employee_name'],
        $row['department'],
        $row['type'],
        $row['subject'],
        $row['details'],
        $row['amount'] !== null ? number_format((float)$row['amount'], 2) : '',
        $row['from_date'],
        $row['to_date'],
        $row['status'],
        $row['created_at'],
        $row['updated_at'],
    ]);
}

fclose($output);
exit;

<?php
require_once 'config.php';

$conn = getDBConnection();

$email = 'admin@techcorp.com';
$stmt = $conn->prepare("SELECT password FROM employees WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo "Current hash in DB: " . $row['password'] . "\n";
    echo "Is it bcrypt? " . (password_get_info($row['password'])['algoName'] ?? 'unknown') . "\n";
} else {
    echo "User not found\n";
}

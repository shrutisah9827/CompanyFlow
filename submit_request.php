<?php

/**
 * CompanyFlow - Submit New Request
 * Employee request submission form
 */

require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] === 'admin') {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'login.php'));
    exit;
}

$success = '';
$error = '';
$request_type = $_GET['type'] ?? 'leave';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $subtype = $_POST['subtype'] ?? 'None';
    $subject = trim($_POST['subject'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $from_date = $_POST['from_date'] ?? '';
    $to_date = $_POST['to_date'] ?? '';
    $amount = $_POST['amount'] ?? null;

    if (empty($type) || empty($subject) || empty($details) || empty($from_date) || empty($to_date)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            $conn = getDBConnection();
            $employee_id = $_SESSION['user_id'];
            $company_id = $_SESSION['company_id'];

            // Prepare statement
            $stmt = $conn->prepare("INSERT INTO requests (company_id, employee_id, type, subtype, subject, details, amount, from_date, to_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->bind_param('iisssdsss', $company_id, $employee_id, $type, $subtype, $subject, $details, $amount, $from_date, $to_date);

            if ($stmt->execute()) {
                $request_id = $stmt->insert_id;

                // Create notification for admin
                $message = "New {$type} request submitted by {$_SESSION['name']}: \"{$subject}\".";
                $notif_stmt = $conn->prepare("INSERT INTO notifications (company_id, user_type, user_id, message) SELECT ?, 'admin', id, ? FROM employees WHERE company_id = ? AND role = 'admin'");
                $notif_stmt->bind_param('isi', $company_id, $message, $company_id);
                $notif_stmt->execute();
                $notif_stmt->close();

                $success = 'Request submitted successfully! You will be notified once it is reviewed.';

                // Clear form
                $request_type = 'leave';
            } else {
                $error = 'Failed to submit request. Please try again.';
            }

            $stmt->close();
            $conn->close();
        } catch (Exception $e) {
            error_log("Submit request error: " . $e->getMessage());
            $error = 'An error occurred. Please try again.';
        }
    }
}

$conn = getDBConnection();
$pdo = $conn;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Request - CompanyFlow</title>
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
                        <h2 class="card-title">Submit New Request</h2>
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

                    <form method="POST" action="">
                        <div class="form-group">
                            <label class="form-label" for="type">Request Type *</label>
                            <select id="type" name="type" class="form-control" required onchange="updateFormFields()">
                                <option value="">Select request type...</option>
                                <option value="Leave" <?= $request_type === 'leave' ? 'selected' : '' ?>>🌴 Leave Request</option>
                                <option value="Expense" <?= $request_type === 'expense' ? 'selected' : '' ?>>💰 Expense Reimbursement</option>
                                <option value="Equipment" <?= $request_type === 'equipment' ? 'selected' : '' ?>>💻 Equipment Request</option>
                                <option value="Training" <?= $request_type === 'training' ? 'selected' : '' ?>>📚 Training Request</option>
                                <option value="Remote Work" <?= $request_type === 'remote_work' ? 'selected' : '' ?>>🏡 Remote Work Request</option>
                                <option value="Advance Payment" <?= $request_type === 'advance_payment' ? 'selected' : '' ?>>💵 Advance Payment</option>
                                <option value="Sharing Ideas" <?= $request_type === 'sharing_ideas' ? 'selected' : '' ?>>💡 Sharing Ideas</option>
                                <option value="Promotion" <?= $request_type === 'promotion' ? 'selected' : '' ?>>📈 Promotion Request</option>
                                <option value="Sudden Leave" <?= $request_type === 'sudden_leave' ? 'selected' : '' ?>>🚨 Sudden Leave</option>
                            </select>
                        </div>

                        <div class="form-group" id="subtype-field" style="display: none;">
                            <label class="form-label" for="subtype">Leave Reason *</label>
                            <select id="subtype" name="subtype" class="form-control">
                                <option value="None">Select reason...</option>
                                <option value="Sick">🤒 Sick Leave</option>
                                <option value="Emergency">🚨 Emergency</option>
                                <option value="Project Purpose">📋 Project Purpose</option>
                                <option value="Vacation">🏖️ Vacation</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="subject">Subject *</label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                class="form-control"
                                placeholder="Brief description of your request"
                                value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="details">Details *</label>
                            <textarea
                                id="details"
                                name="details"
                                class="form-control"
                                placeholder="Provide detailed information about your request"
                                required><?= htmlspecialchars($_POST['details'] ?? '') ?></textarea>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                            <div class="form-group">
                                <label class="form-label" for="from_date">From Date *</label>
                                <input
                                    type="date"
                                    id="from_date"
                                    name="from_date"
                                    class="form-control"
                                    value="<?= htmlspecialchars($_POST['from_date'] ?? '') ?>"
                                    required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="to_date">To Date *</label>
                                <input
                                    type="date"
                                    id="to_date"
                                    name="to_date"
                                    class="form-control"
                                    value="<?= htmlspecialchars($_POST['to_date'] ?? '') ?>"
                                    required>
                            </div>
                        </div>

                        <div class="form-group" id="amount-field" style="display: none;">
                            <label class="form-label" for="amount">Amount (USD)</label>
                            <input
                                type="number"
                                id="amount"
                                name="amount"
                                class="form-control"
                                step="0.01"
                                min="0"
                                placeholder="0.00"
                                value="<?= htmlspecialchars($_POST['amount'] ?? '') ?>">
                        </div>

                        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                            <button type="submit" class="btn btn-primary">
                                <span>✓</span>
                                <span>Submit Request</span>
                            </button>
                            <a href="employee_dashboard.php" class="btn btn-secondary">
                                <span>✕</span>
                                <span>Cancel</span>
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Request Guidelines -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">📝 Request Guidelines</h3>
                    </div>
                    <div class="card-body">
                        <ul style="color: var(--text-secondary); line-height: 1.8;">
                            <li>Provide clear and detailed information about your request</li>
                            <li>Ensure dates are accurate and do not conflict with existing requests</li>
                            <li>For expense claims, include receipts or documentation if available</li>
                            <li>For equipment requests, specify exact models or requirements</li>
                            <li>Allow 2-3 business days for request processing</li>
                            <li>You will receive notifications when your request status changes</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/app.js"></script>
    <script>
        function updateFormFields() {
            const type = document.getElementById('type').value;
            const amountField = document.getElementById('amount-field');
            const subtypeField = document.getElementById('subtype-field');
            const subtypeSelect = document.getElementById('subtype');
            const amountInput = document.getElementById('amount');

            // Show amount field for Expense, Equipment, Training, and Advance Payment
            if (type === 'Expense' || type === 'Equipment' || type === 'Training' || type === 'Advance Payment') {
                amountField.style.display = 'block';
                amountInput.required = true;
            } else {
                amountField.style.display = 'none';
                amountInput.required = false;
                amountInput.value = '';
            }

            // Show subtype field for Sudden Leave
            if (type === 'Sudden Leave') {
                subtypeField.style.display = 'block';
                subtypeSelect.required = true;
            } else {
                subtypeField.style.display = 'none';
                subtypeSelect.required = false;
                subtypeSelect.value = 'None';
            }

            // Update placeholder text based on type
            const placeholders = {
                'Leave': 'Explain the reason for your leave request and any important details...',
                'Expense': 'Provide details about the expense, including purpose and itemized breakdown...',
                'Equipment': 'Specify the equipment needed, including model/specifications and justification...',
                'Training': 'Describe the training program, its benefits, and how it relates to your role...',
                'Remote Work': 'Explain why you need to work remotely and your remote work setup...',
                'Advance Payment': 'Specify the amount needed, purpose, and repayment timeline...',
                'Sharing Ideas': 'Describe your idea, its benefits, and how it can be implemented...',
                'Promotion': 'Explain why you deserve a promotion and your achievements...',
                'Sudden Leave': 'Provide urgent reason for sudden leave and expected duration...'
            };

            const detailsField = document.getElementById('details');
            if (placeholders[type]) {
                detailsField.placeholder = placeholders[type];
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateFormFields();

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('from_date').setAttribute('min', today);
            document.getElementById('to_date').setAttribute('min', today);

            // Update to_date minimum when from_date changes
            document.getElementById('from_date').addEventListener('change', function() {
                document.getElementById('to_date').setAttribute('min', this.value);
            });
        });
    </script>
</body>

</html>
<?php $conn->close(); ?>
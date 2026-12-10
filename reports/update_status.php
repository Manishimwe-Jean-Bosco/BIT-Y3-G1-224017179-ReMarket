<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();
require_role(['admin']);

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request method.");
}

// Verify CSRF token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit("Invalid security token.");
}

// Get submitted information
$report_id = (int)($_POST['report_id'] ?? 0);
$status = $_POST['status'] ?? '';

// Allowed report statuses
$allowed_statuses = ['pending', 'reviewed', 'resolved'];

// Validate information
if ($report_id <= 0 || !in_array($status, $allowed_statuses, true)) {
    exit("Invalid report information.");
}

try {

    // Check whether the report exists
    $check = $pdo->prepare(
        "SELECT report_id FROM reports WHERE report_id = ?"
    );

    $check->execute([$report_id]);

    if (!$check->fetch()) {
        exit("Report not found.");
    }

    // Update report status
    $stmt = $pdo->prepare(
        "UPDATE reports SET status = ? WHERE report_id = ?"
    );

    $stmt->execute([$status, $report_id]);

    header("Location: read.php?success=status_updated");
    exit;

} catch (PDOException $e) {

    error_log("Report status update error: " . $e->getMessage());

    exit("Unable to update report status. Please try again.");
}
<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();
require_role(['admin']);

// Allow POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request method.");
}

// Verify CSRF token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit("Invalid security token.");
}

// Validate report ID
$report_id = (int)($_POST['report_id'] ?? 0);

if ($report_id <= 0) {
    exit("Invalid report ID.");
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

    // Delete the report
    $stmt = $pdo->prepare(
        "DELETE FROM reports WHERE report_id = ?"
    );

    $stmt->execute([$report_id]);

    header("Location: read.php?success=deleted");
    exit;

} catch (PDOException $e) {

    error_log("Report deletion error: " . $e->getMessage());

    exit("Unable to delete the report. Please try again.");
}
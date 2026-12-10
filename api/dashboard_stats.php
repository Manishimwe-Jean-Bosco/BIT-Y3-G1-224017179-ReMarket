<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";

header("Content-Type: application/json; charset=UTF-8");

require_login();
require_role(['admin']);

try {

    $stats = [];

    $stats['totalUsers'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM users"
    )->fetchColumn();

    $stats['totalBuyers'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM users WHERE role = 'buyer'"
    )->fetchColumn();

    $stats['totalSellers'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM users WHERE role = 'seller'"
    )->fetchColumn();

    $stats['totalListings'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM listings"
    )->fetchColumn();

    $stats['availableListings'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM listings WHERE status = 'available'"
    )->fetchColumn();

    $stats['totalMessages'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM messages"
    )->fetchColumn();

    $stats['totalReports'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM reports"
    )->fetchColumn();

    $stats['pendingReports'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM reports WHERE status = 'pending'"
    )->fetchColumn();

    echo json_encode([
        'success' => true,
        'data' => $stats
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to load dashboard statistics.'
    ]);

}

?>
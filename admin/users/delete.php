<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";

require_login();
require_role(['admin']);

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Verify CSRF token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit("Invalid security token.");
}

// Validate user ID
$id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid user ID.");
}

// Prevent deleting your own account
if ($id === (int)$_SESSION['user_id']) {
    exit("You cannot delete your own administrator account.");
}

try {

    // Find the selected user
    $stmt = $pdo->prepare(
        "SELECT user_id, role
         FROM users
         WHERE user_id = ?"
    );

    $stmt->execute([$id]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        exit("User account not found.");
    }

    // Prevent deleting the last administrator
    if ($user['role'] === 'admin') {

        $stmt = $pdo->query(
            "SELECT COUNT(*) FROM users WHERE role = 'admin'"
        );

        if ((int)$stmt->fetchColumn() <= 1) {
            exit("You cannot delete the last administrator.");
        }
    }

    // Get the user's listings and images
    $stmt = $pdo->prepare(
        "SELECT listing_id, image
         FROM listings
         WHERE seller_id = ?"
    );

    $stmt->execute([$id]);

    $listings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Start database transaction
    $pdo->beginTransaction();

    // Delete reports submitted by this user
    $stmt = $pdo->prepare(
        "DELETE FROM reports WHERE reported_by = ?"
    );

    $stmt->execute([$id]);

    // Delete messages sent or received by this user
    $stmt = $pdo->prepare(
        "DELETE FROM messages
         WHERE sender_id = ? OR receiver_id = ?"
    );

    $stmt->execute([$id, $id]);

    // Delete reports concerning this user's listings
    $stmt = $pdo->prepare(
        "DELETE FROM reports
         WHERE listing_id IN (
             SELECT listing_id
             FROM listings
             WHERE seller_id = ?
         )"
    );

    $stmt->execute([$id]);

    // Delete messages concerning this user's listings
    $stmt = $pdo->prepare(
        "DELETE FROM messages
         WHERE listing_id IN (
             SELECT listing_id
             FROM listings
             WHERE seller_id = ?
         )"
    );

    $stmt->execute([$id]);

    // Delete the user's listings
    $stmt = $pdo->prepare(
        "DELETE FROM listings WHERE seller_id = ?"
    );

    $stmt->execute([$id]);

    // Delete the user account
    $stmt = $pdo->prepare(
        "DELETE FROM users WHERE user_id = ?"
    );

    $stmt->execute([$id]);

    // Commit transaction
    $pdo->commit();

    // Remove uploaded product images
    foreach ($listings as $listing) {

        if (!empty($listing['image'])) {

            $imagePath = __DIR__ . "/../../" . $listing['image'];

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }
    }

    // Return to Manage Users
    header("Location: read.php?success=deleted");
    exit;

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);
    exit("Unable to delete user account. Please try again.");

}

?>
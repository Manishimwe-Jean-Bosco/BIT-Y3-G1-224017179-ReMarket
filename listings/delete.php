<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Verify CSRF token
if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit("Invalid CSRF token.");
}

// Validate listing ID
$id = filter_input(INPUT_POST, 'listing_id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid listing ID.");
}

$user_id = (int) $_SESSION['user_id'];

try {

    // Get the current user's role
    $stmt = $pdo->prepare(
        "SELECT role FROM users WHERE user_id = ?"
    );

    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        exit("User account not found.");
    }

    $user_role = $user['role'];

    // Only admins and sellers can delete listings
    if (!in_array($user_role, ['admin', 'seller'], true)) {
        http_response_code(403);
        exit("You are not allowed to delete listings.");
    }

    // Find the listing
    $stmt = $pdo->prepare(
        "SELECT listing_id, seller_id, image
         FROM listings
         WHERE listing_id = ?"
    );

    $stmt->execute([$id]);

    $listing = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$listing) {
        exit("Listing not found.");
    }

    // Sellers can delete only their own listings.
    // Admins can delete listings belonging to any seller.
    if (
        $user_role === 'seller' &&
        (int)$listing['seller_id'] !== $user_id
    ) {
        http_response_code(403);
        exit("You can only delete your own listings.");
    }

    // Delete the listing from the database
    $stmt = $pdo->prepare(
        "DELETE FROM listings WHERE listing_id = ?"
    );

    $stmt->execute([$id]);

    // Delete uploaded image if it exists
    if (!empty($listing['image'])) {

        $imagePath = __DIR__ . "/../" . $listing['image'];

        if (is_file($imagePath)) {
            unlink($imagePath);
        }
    }

    header("Location: read.php?success=deleted");
    exit;

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);
    exit("Unable to delete listing. Please try again.");

}

?>
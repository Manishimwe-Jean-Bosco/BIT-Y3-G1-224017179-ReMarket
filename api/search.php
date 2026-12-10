<?php

require_once __DIR__ . "/../config/database.php";

header("Content-Type: application/json");

try {

    // Get search keyword
    $search = trim($_GET['search'] ?? '');

    // Get selected category
    $category = trim($_GET['category'] ?? '');

    // Base SQL query
    $sql = "SELECT
            listings.listing_id,
            listings.seller_id,
            listings.title,
            listings.price,
            listings.category,
            listings.status,
            listings.image,
            users.username
        FROM listings
        INNER JOIN users
            ON listings.seller_id = users.user_id
        WHERE listings.status = 'available'";

    $params = [];

    // Search by title or category
    if ($search !== '') {

        $sql .= " AND (
                    listings.title LIKE ?
                    OR listings.category LIKE ?
                  )";

        $keyword = "%" . $search . "%";

        $params[] = $keyword;
        $params[] = $keyword;
    }

    // Filter by selected category
    if ($category !== '') {

        $sql .= " AND listings.category = ?";

        $params[] = $category;
    }

    $sql .= " ORDER BY listings.listing_id DESC";

    // Execute query
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $listings = $stmt->fetchAll();

    // Return JSON
    echo json_encode([
        "success" => true,
        "data" => $listings
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to search listings."
    ]);
}
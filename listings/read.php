<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();

// Get logged-in user information
$user_id = (int) $_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? '';

// Fetch all listings and seller information
$sql = "SELECT
            listings.*,
            users.username
        FROM listings
        INNER JOIN users
            ON listings.seller_id = users.user_id
        ORDER BY listings.listing_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$listings = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Available Listings - ReMarket</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #17365d;
        }

        .top-actions {
            max-width: 1200px;
            margin: 20px auto;
        }

        .add-listing {
            display: inline-block;
            background: #16a085;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .add-listing:hover {
            background: #117864;
        }

        .listing-container {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .listing-card {
            background: white;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .listing-card h2 {
            color: #17365d;
            margin-top: 0;
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .no-image {
            background: #eee;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            border-radius: 8px;
        }

        .listing-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .edit-btn {
            background: #16a085;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .edit-btn:hover {
            background: #117864;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: #b02a37;
        }

        .contact-seller-btn {
            display: inline-block;
            background: #17365d;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 12px;
        }

        .contact-seller-btn:hover {
            background: #2874a6;
        }

        .report-product-btn {
            display: inline-block;
            background: #dc3545;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 12px;
        }

        .report-product-btn:hover {
            background: #b02a37;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            max-width: 1200px;
            margin: 15px auto;
        }

        .no-listings {
            text-align: center;
            color: #666;
            margin-top: 40px;
        }

        .back-home {
            display: block;
            text-align: center;
            margin: 30px;
            color: #17365d;
            text-decoration: none;
        }

    </style>

</head>

<body>

    <h1>Available Listings</h1>

    <div class="top-actions">

        <?php if ($user_role === 'seller' || $user_role === 'admin'): ?>

            <a href="create.php" class="add-listing">
                + Add New Listing
            </a>

        <?php endif; ?>

    </div>

    <?php if (isset($_GET['success'])): ?>

        <p class="success">
            Listing operation completed successfully.
        </p>

    <?php endif; ?>

    <?php if (count($listings) > 0): ?>

        <div class="listing-container">

            <?php foreach ($listings as $listing): ?>

                <div class="listing-card">

                    <h2>
                        <?= htmlspecialchars($listing['title'], ENT_QUOTES, 'UTF-8') ?>
                    </h2>

                    <?php if (!empty($listing['image'])): ?>

                        <img
                            src="../<?= htmlspecialchars($listing['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($listing['title'], ENT_QUOTES, 'UTF-8') ?>"
                            class="product-image"
                        >

                    <?php else: ?>

                        <div class="no-image">
                            No image available
                        </div>

                    <?php endif; ?>

                    <p>
                        <strong>Price:</strong>
                        <?= htmlspecialchars($listing['price'], ENT_QUOTES, 'UTF-8') ?>
                        RWF
                    </p>

                    <p>
                        <strong>Category:</strong>
                        <?= htmlspecialchars($listing['category'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <?= htmlspecialchars($listing['status'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p>
                        <strong>Seller:</strong>
                        <?= htmlspecialchars($listing['username'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <!-- Admin can manage every listing.
                         Sellers can manage only their own listings. -->

                    <?php if (
                        $user_role === 'admin'
                        || (int)$listing['seller_id'] === $user_id
                    ): ?>

                        <div class="listing-actions">

                            <a
                                class="edit-btn"
                                href="update.php?id=<?= (int)$listing['listing_id'] ?>"
                            >
                                ✏️ Edit
                            </a>

                            <form
                                method="POST"
                                action="delete.php"
                                onsubmit="return confirm('Are you sure you want to delete this listing?');"
                            >

                                <input
                                    type="hidden"
                                    name="listing_id"
                                    value="<?= (int)$listing['listing_id'] ?>"
                                >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars(generate_csrf_token(), ENT_QUOTES, 'UTF-8') ?>"
                                >

                                <button type="submit" class="delete-btn">
                                    🗑️ Delete
                                </button>

                            </form>

                        </div>

                    <?php endif; ?>

                    <!-- Contact Seller Button -->

                    <?php if (
                        (int)$listing['seller_id'] !== $user_id
                        && $listing['status'] === 'available'
                    ): ?>

                        <a
                            href="../messages/create.php?listing_id=<?= (int)$listing['listing_id'] ?>"
                            class="contact-seller-btn"
                        >
                            Contact Seller
                        </a>

                    <?php endif; ?>

                    <!-- Report Product Button for Buyers -->

                    <?php if (
                        $user_role === 'buyer'
                        && (int)$listing['seller_id'] !== $user_id
                    ): ?>

                        <a
                            href="../reports/create.php?listing_id=<?= (int)$listing['listing_id'] ?>"
                            class="report-product-btn"
                        >
                            🚩 Report Product
                        </a>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p class="no-listings">
            No listings are available yet.
        </p>

    <?php endif; ?>

    <a href="../index.php" class="back-home">
        ← Back to Home
    </a>

</body>

</html>
<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();

// Get logged-in user's information
$user_id = (int) $_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? 'buyer';

// Only Admin and Sellers can edit listings
if (!in_array($user_role, ['admin', 'seller'], true)) {
    die("Access denied. You are not allowed to edit listings.");
}

// Get listing ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid listing ID.");
}

// Fetch listing
if ($user_role === 'admin') {

    // Admin can access any listing
    $stmt = $pdo->prepare(
        "SELECT * FROM listings WHERE listing_id = ?"
    );

    $stmt->execute([$id]);

} else {

    // Seller can access only their own listing
    $stmt = $pdo->prepare(
        "SELECT * FROM listings
         WHERE listing_id = ? AND seller_id = ?"
    );

    $stmt->execute([$id, $user_id]);
}

$listing = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$listing) {
    die("Listing not found or access denied.");
}

$error = "";
$success = "";

// Existing listing information
$title = $listing['title'];
$price = $listing['price'];
$category = $listing['category'];
$status = $listing['status'];
$imagePath = $listing['image'] ?? "";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("Invalid security token.");
    }

    // Get submitted information
    $title = trim($_POST['title'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $status = trim($_POST['status'] ?? '');

    // Validate title
    if ($title === "") {
        $error = "Product title is required.";
    }

    // Validate price
    elseif (!is_numeric($price) || $price <= 0) {
        $error = "Enter a valid product price.";
    }

    // Validate category
    elseif ($category === "") {
        $error = "Please select a category.";
    }

    // Validate status
    elseif (!in_array($status, ['available', 'sold'], true)) {
        $error = "Invalid product status.";
    }

    // Process image upload if a new image was selected
    if ($error === "" && isset($_FILES['image']) &&
        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $error = "There was a problem uploading the image.";
        } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            $error = "Image must not exceed 2MB.";
        } else {

            // Check actual image type
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES['image']['tmp_name']);

            if (!isset($allowedTypes[$mimeType])) {
                $error = "Only JPG, PNG and WEBP images are allowed.";
            } else {

                // Create uploads folder if it does not exist
                $uploadDirectory = __DIR__ . "/../uploads/";

                if (!is_dir($uploadDirectory)) {
                    mkdir($uploadDirectory, 0755, true);
                }

                // Generate a unique filename
                $newFileName = bin2hex(random_bytes(16))
                    . "." . $allowedTypes[$mimeType];

                $destination = $uploadDirectory . $newFileName;

                if (move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    $destination
                )) {
                    $imagePath = "uploads/" . $newFileName;
                } else {
                    $error = "Unable to save the uploaded image.";
                }
            }
        }
    }

    // Update database
    if ($error === "") {

        try {

            if ($user_role === 'admin') {

                // Admin can update any seller's listing
                $stmt = $pdo->prepare(
                    "UPDATE listings
                     SET title = ?,
                         price = ?,
                         category = ?,
                         status = ?,
                         image = ?
                     WHERE listing_id = ?"
                );

                $stmt->execute([
                    $title,
                    $price,
                    $category,
                    $status,
                    $imagePath,
                    $id
                ]);

            } else {

                // Seller can update only their own listing
                $stmt = $pdo->prepare(
                    "UPDATE listings
                     SET title = ?,
                         price = ?,
                         category = ?,
                         status = ?,
                         image = ?
                     WHERE listing_id = ?
                     AND seller_id = ?"
                );

                $stmt->execute([
                    $title,
                    $price,
                    $category,
                    $status,
                    $imagePath,
                    $id,
                    $user_id
                ]);
            }

            // Delete old image if a new image was uploaded
            if (
                isset($destination) &&
                file_exists($destination) &&
                !empty($listing['image'])
            ) {

                $oldImage = __DIR__ . "/../" . $listing['image'];

                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            // Redirect after successful update
            header("Location: read.php?updated=success");
            exit;

        } catch (PDOException $e) {

            $error = "Unable to update listing. Please try again.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product - ReMarket</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 550px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #172554;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .back {
            display: block;
            margin-top: 18px;
            text-align: center;
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .current-image {
            width: 150px;
            height: 120px;
            object-fit: cover;
            margin-top: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Product</h2>

    <?php if ($error !== ""): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(generate_csrf_token()) ?>"
        >

        <label>Product Title</label>

        <input
            type="text"
            name="title"
            value="<?= htmlspecialchars($title) ?>"
            required
        >

        <label>Price (RWF)</label>

        <input
            type="number"
            name="price"
            min="1"
            step="0.01"
            value="<?= htmlspecialchars((string)$price) ?>"
            required
        >

        <label>Category</label>

        <select name="category" required>

            <?php
            $categories = [
                'Electronics',
                'Furniture',
                'Clothing',
                'Books',
                'Other'
            ];
            ?>

            <?php foreach ($categories as $cat): ?>

                <option
                    value="<?= htmlspecialchars($cat) ?>"
                    <?= $category === $cat ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($cat) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Product Status</label>

        <select name="status" required>

            <option value="available"
                <?= $status === 'available' ? 'selected' : '' ?>>
                Available
            </option>

            <option value="sold"
                <?= $status === 'sold' ? 'selected' : '' ?>>
                Sold
            </option>

        </select>

        <label>Current Product Image</label>

        <?php if (!empty($listing['image'])): ?>

            <img
                class="current-image"
                src="../<?= htmlspecialchars($listing['image']) ?>"
                alt="Current product image"
            >

        <?php else: ?>

            <p>No image uploaded.</p>

        <?php endif; ?>

        <label>Upload New Image (Optional)</label>

        <input
            type="file"
            name="image"
            accept="image/jpeg,image/png,image/webp"
        >

        <button type="submit">Update Product</button>

    </form>

    <a href="read.php" class="back">Back to Listings</a>

</div>

</body>
</html>
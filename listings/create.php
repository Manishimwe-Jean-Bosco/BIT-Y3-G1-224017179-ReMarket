<?php

// ========================================
// REQUIRED FILES
// ========================================

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();
require_role(["seller", "admin"]);

$errors = [];

$title = "";
$price = "";
$category = "";

$allowedCategories = [
    "Electronics",
    "Furniture",
    "Clothing",
    "Books",
    "Other"
];


// ========================================
// PROCESS FORM
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

        $errors[] = "Invalid form submission. Please try again.";

    }

    // Get form values safely
    $title = is_string($_POST['title'] ?? null)
        ? trim($_POST['title'])
        : '';

    $price = is_string($_POST['price'] ?? null)
        ? trim($_POST['price'])
        : '';

    $category = is_string($_POST['category'] ?? null)
        ? trim($_POST['category'])
        : '';


    // ========================================
    // VALIDATE PRODUCT TITLE
    // ========================================

    if ($title === '') {

        $errors[] = "Product title is required.";

    } elseif (mb_strlen($title, 'UTF-8') < 3) {

        $errors[] = "Product title must contain at least 3 characters.";

    } elseif (mb_strlen($title, 'UTF-8') > 150) {

        $errors[] = "Product title cannot exceed 150 characters.";

    }


    // ========================================
    // VALIDATE PRICE
    // ========================================

    if (
        $price === '' ||
        !is_numeric($price) ||
        !is_finite((float)$price) ||
        (float)$price <= 0 ||
        (float)$price > 999999999
    ) {

        $errors[] = "Enter a valid product price.";

    }


    // ========================================
    // VALIDATE CATEGORY
    // ========================================

    if (!in_array($category, $allowedCategories, true)) {

        $errors[] = "Please select a valid product category.";

    }


    // ========================================
    // IMAGE UPLOAD
    // ========================================

    $imagePath = null;

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {

            $errors[] = "There was a problem uploading the image.";

        } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {

            $errors[] = "Image must not exceed 2MB.";

        } else {

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            // Verify actual MIME type
            $fileInfo = finfo_open(FILEINFO_MIME_TYPE);

            if ($fileInfo === false) {

                $errors[] = "Unable to verify image type.";

            } else {

                $mimeType = finfo_file(
                    $fileInfo,
                    $_FILES['image']['tmp_name']
                );

                finfo_close($fileInfo);


                // Check allowed image type
                if (!isset($allowedTypes[$mimeType])) {

                    $errors[] = "Only JPG, PNG and WEBP images are allowed.";

                } else {

                    // Verify actual image content and dimensions
                    $imageInfo = @getimagesize(
                        $_FILES['image']['tmp_name']
                    );

                    if ($imageInfo === false) {

                        $errors[] = "The uploaded file is not a valid image.";

                    } elseif (
                        $imageInfo[0] > 6000 ||
                        $imageInfo[1] > 6000
                    ) {

                        $errors[] = "Image dimensions must not exceed 6000 x 6000 pixels.";

                    } else {

                        // Create uploads directory
                        $uploadDir = __DIR__ . "/../uploads/";

                        if (
                            !is_dir($uploadDir) &&
                            !mkdir($uploadDir, 0755, true) &&
                            !is_dir($uploadDir)
                        ) {

                            $errors[] = "Unable to create upload directory.";

                        } elseif (!is_writable($uploadDir)) {

                            $errors[] = "Upload directory is not writable.";

                        } else {

                            // Generate secure random filename
                            $fileName = bin2hex(random_bytes(16))
                                . "." . $allowedTypes[$mimeType];

                            $destination = $uploadDir . $fileName;


                            // Save uploaded image
                            if (
                                move_uploaded_file(
                                    $_FILES['image']['tmp_name'],
                                    $destination
                                )
                            ) {

                                $imagePath = "uploads/" . $fileName;

                            } else {

                                $errors[] = "Unable to save the uploaded image.";

                            }

                        }

                    }

                }

            }

        }

    }


    // ========================================
    // SAVE LISTING
    // ========================================

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO listings
                (seller_id, title, price, category, image)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->execute([

                (int)$_SESSION['user_id'],

                $title,

                $price,

                $category,

                $imagePath

            ]);


            // Redirect after successful creation
            header("Location: read.php?success=created");
            exit;


        } catch (PDOException $e) {

            // Log technical error privately
            error_log(
                "Listing creation error: " . $e->getMessage()
            );

            // Remove uploaded image if database insertion fails
            if (
                $imagePath !== null &&
                file_exists(__DIR__ . "/../" . $imagePath)
            ) {

                unlink(__DIR__ . "/../" . $imagePath);

            }

            $errors[] = "Unable to create the listing. Please try again.";

        }

    }

}


// ========================================
// GENERATE CSRF TOKEN
// ========================================

$csrfToken = generate_csrf_token();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Listing - ReMarket</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        .form-container {
            max-width: 500px;
            margin: 40px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .form-container input,
        .form-container select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        .form-container button {
            background: #16a085;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .form-container button:hover {
            background: #138d75;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            overflow-wrap: anywhere;
        }

        .form-container small {
            color: #666;
        }

    </style>

</head>

<body>

<div class="form-container">

    <h2>Post a Second-Hand Product</h2>


    <!-- DISPLAY ERRORS -->

    <?php foreach ($errors as $error): ?>

        <p class="error">

            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>

        </p>

    <?php endforeach; ?>


    <!-- PRODUCT FORM -->

    <form method="POST" enctype="multipart/form-data">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >


        <label for="title">Product Name</label>

        <input
            type="text"
            id="title"
            name="title"
            value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
            minlength="3"
            maxlength="150"
            placeholder="Enter product name"
            required
        >


        <label for="price">Price (RWF)</label>

        <input
            type="number"
            id="price"
            name="price"
            value="<?= htmlspecialchars($price, ENT_QUOTES, 'UTF-8') ?>"
            min="1"
            max="999999999"
            step="0.01"
            placeholder="Enter product price"
            required
        >


        <label for="category">Category</label>

        <select id="category" name="category" required>

            <option value="">Select Category</option>

            <?php foreach ($allowedCategories as $cat): ?>

                <option
                    value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"
                    <?= $category === $cat ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                </option>

            <?php endforeach; ?>

        </select>


        <label for="image">Product Image</label>

        <input
            type="file"
            id="image"
            name="image"
            accept="image/jpeg,image/png,image/webp"
        >

        <small>
            Allowed formats: JPG, PNG, WEBP.
            Maximum size: 2MB.
        </small>

        <br><br>


        <button type="submit">
            Publish Listing
        </button>

    </form>


    <p>
        <a href="read.php">View Listings</a>
    </p>

</div>

</body>

</html>
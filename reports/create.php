<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();

$error = "";

$user_id = (int)$_SESSION['user_id'];
$user_role = $_SESSION['role'] ?? '';

$selected_listing = (int)($_GET['listing_id'] ?? $_POST['listing_id'] ?? 0);

$reason = trim($_POST['reason'] ?? '');


// ========================================
// ONLY BUYERS CAN REPORT PRODUCTS
// ========================================

if ($user_role !== 'buyer') {
    http_response_code(403);
    exit("Only buyer accounts can report products.");
}


// ========================================
// PROCESS REPORT
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

        $error = "Invalid security token. Please refresh the page.";

    } else {

        $listing_id = filter_input(
            INPUT_POST,
            'listing_id',
            FILTER_VALIDATE_INT
        );

        $reason = trim($_POST['reason'] ?? '');

        if (!$listing_id || $listing_id <= 0 || $reason === '') {

            $error = "Please select a product and explain the reason.";

        } elseif (strlen($reason) > 2000) {

            $error = "Your report reason cannot exceed 2,000 characters.";

        } else {

            // Check product
            $stmt = $pdo->prepare(
                "SELECT listing_id, seller_id
                 FROM listings
                 WHERE listing_id = ?
                 AND status = 'available'"
            );

            $stmt->execute([$listing_id]);

            $listing = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$listing) {

                $error = "The selected product does not exist or is unavailable.";

            } elseif ((int)$listing['seller_id'] === $user_id) {

                $error = "You cannot report your own product.";

            } else {

                try {

                    $stmt = $pdo->prepare(
                        "INSERT INTO reports
                        (listing_id, reported_by, reason)
                        VALUES (?, ?, ?)"
                    );

                    $stmt->execute([
                        $listing_id,
                        $user_id,
                        $reason
                    ]);

                    header("Location: read.php?success=reported");
                    exit;

                } catch (PDOException $e) {

                    error_log($e->getMessage());

                    $error = "Unable to submit your report. Please try again.";

                }

            }

        }

        $selected_listing = (int)($listing_id ?? 0);

    }

}


// ========================================
// GET AVAILABLE PRODUCTS
// ========================================

$stmt = $pdo->prepare(
    "SELECT listing_id, title
     FROM listings
     WHERE status = 'available'
     AND seller_id != ?
     ORDER BY listing_id DESC"
);

$stmt->execute([$user_id]);

$listings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$csrfToken = generate_csrf_token();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Report a Product - ReMarket</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<h1>Report a Suspicious Product</h1>

<p>
    Explain why you believe this product should be reviewed by the administrator.
</p>


<?php if ($error !== ''): ?>

    <p style="color:red;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </p>

<?php endif; ?>


<form method="POST">

    <label for="listing_id">Select Product:</label>

    <select name="listing_id" id="listing_id" required>

        <option value="">-- Select a product --</option>

        <?php foreach ($listings as $item): ?>

            <option
                value="<?= (int)$item['listing_id'] ?>"
                <?= $selected_listing === (int)$item['listing_id'] ? 'selected' : '' ?>
            >
                <?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>
            </option>

        <?php endforeach; ?>

    </select>

    <br><br>


    <label for="reason">Reason for Reporting:</label>

    <textarea
        name="reason"
        id="reason"
        rows="5"
        maxlength="2000"
        required
        placeholder="Explain why you are reporting this product."
    ><?= htmlspecialchars($reason, ENT_QUOTES, 'UTF-8') ?></textarea>

    <br><br>


    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
    >


    <button type="submit">
        Submit Report
    </button>

</form>


<p>
    <a href="read.php">View My Reports</a>
</p>

<p>
    <a href="../listings/read.php">Back to Products</a>
</p>

</body>
</html>
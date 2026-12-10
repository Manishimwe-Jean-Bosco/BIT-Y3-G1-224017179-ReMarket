<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();

$user_id = (int)$_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'buyer';

// Only buyers and admins can access reports
if (!in_array($role, ['buyer', 'admin'], true)) {
    http_response_code(403);
    exit("Access denied.");
}


// ========================================
// GET REPORTS
// ========================================

if ($role === 'admin') {

    $stmt = $pdo->query(
        "SELECT reports.*,
                listings.title,
                listings.seller_id,
                users.username,
                users.user_id AS buyer_id
         FROM reports
         INNER JOIN listings
            ON reports.listing_id = listings.listing_id
         INNER JOIN users
            ON reports.reported_by = users.user_id
         ORDER BY reports.report_id DESC"
    );

} else {

    $stmt = $pdo->prepare(
        "SELECT reports.*,
                listings.title,
                users.username
         FROM reports
         INNER JOIN listings
            ON reports.listing_id = listings.listing_id
         INNER JOIN users
            ON reports.reported_by = users.user_id
         WHERE reports.reported_by = ?
         ORDER BY reports.report_id DESC"
    );

    $stmt->execute([$user_id]);
}

$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

$csrfToken = generate_csrf_token();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports Management - ReMarket</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        .report-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .reply-btn {
            background: #087f5b;
            color: white;
            padding: 9px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 9px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .status-form {
            margin-top: 15px;
        }

        .status-form select {
            padding: 8px;
            margin-right: 8px;
        }

    </style>

</head>

<body>

<h1>
    <?= $role === 'admin' ? 'Reports Management' : 'My Reports' ?>
</h1>


<?php if (isset($_GET['success']) && $_GET['success'] === 'reported'): ?>

    <p style="color:green;">
        Report submitted successfully!
    </p>

<?php endif; ?>


<?php if ($role === 'buyer'): ?>

    <p>
        <a href="create.php">Report a Product</a>
    </p>

<?php endif; ?>


<?php if (count($reports) > 0): ?>

    <?php foreach ($reports as $report): ?>

        <div class="listing-card">

            <h3>
                Product:
                <?= htmlspecialchars($report['title'], ENT_QUOTES, 'UTF-8') ?>
            </h3>


            <p>
                Reported by:
                <?= htmlspecialchars($report['username'], ENT_QUOTES, 'UTF-8') ?>
            </p>


            <p>
                Reason:
                <?= nl2br(htmlspecialchars($report['reason'], ENT_QUOTES, 'UTF-8')) ?>
            </p>


            <p>
                Status:
                <?= htmlspecialchars($report['status'] ?? 'Pending', ENT_QUOTES, 'UTF-8') ?>
            </p>


            <?php if ($role === 'admin'): ?>

                <div class="report-actions">

                    <!-- REPLY TO BUYER -->

                    <a
                        class="reply-btn"
                        href="../messages/create.php?listing_id=<?= (int)$report['listing_id'] ?>&receiver_id=<?= (int)$report['buyer_id'] ?>"
                    >
                        💬 Reply to Buyer
                    </a>


                    <!-- DELETE REPORT -->

                    <form
                        method="POST"
                        action="delete.php"
                        onsubmit="return confirm('Are you sure you want to delete this report?');"
                    >

                        <input
                            type="hidden"
                            name="report_id"
                            value="<?= (int)$report['report_id'] ?>"
                        >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <button type="submit" class="delete-btn">
                            🗑 Delete Report
                        </button>

                    </form>

                </div>


                <!-- UPDATE REPORT STATUS -->

                <form
                    method="POST"
                    action="update_status.php"
                    class="status-form"
                >

                    <input
                        type="hidden"
                        name="report_id"
                        value="<?= (int)$report['report_id'] ?>"
                    >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <select name="status" required>

                        <option
                            value="pending"
                            <?= strtolower($report['status'] ?? '') === 'pending' ? 'selected' : '' ?>
                        >
                            Pending
                        </option>

                        <option
                            value="reviewed"
                            <?= strtolower($report['status'] ?? '') === 'reviewed' ? 'selected' : '' ?>
                        >
                            Reviewed
                        </option>

                        <option
                            value="resolved"
                            <?= strtolower($report['status'] ?? '') === 'resolved' ? 'selected' : '' ?>
                        >
                            Resolved
                        </option>

                    </select>

                    <button type="submit">
                        Update Status
                    </button>

                </form>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>No reports have been submitted yet.</p>

<?php endif; ?>


<p>
    <a href="../dashboard.php">Back to Dashboard</a>
</p>

</body>
</html>
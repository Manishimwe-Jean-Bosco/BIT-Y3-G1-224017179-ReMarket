<?php

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/csrf.php";

require_login();

$user_id = (int) $_SESSION['user_id'];

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Invalid form submission. Please try again.";
    }

    // Get password
    $password = $_POST['password'] ?? '';

    // Check confirmation
    if (empty($_POST['confirm_delete'])) {
        $error = "Please confirm that you want to delete your account.";
    }

    if (empty($error)) {

        // Get user's password and listings
        $stmt = $pdo->prepare(
            "SELECT password_hash FROM users WHERE user_id = ?"
        );

        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {

            $error = "Incorrect password. Your account was not deleted.";

        } else {

            try {

                $pdo->beginTransaction();

                // Get images belonging to the user's listings
                $stmt = $pdo->prepare(
                    "SELECT image FROM listings WHERE seller_id = ?"
                );

                $stmt->execute([$user_id]);
                $images = $stmt->fetchAll(PDO::FETCH_COLUMN);

                // Delete reports connected to the user's listings
                // or submitted by the user
                $stmt = $pdo->prepare(
                    "DELETE FROM reports
                     WHERE reported_by = ?
                     OR listing_id IN (
                         SELECT listing_id
                         FROM listings
                         WHERE seller_id = ?
                     )"
                );

                $stmt->execute([$user_id, $user_id]);

                // Delete messages sent or received by the user
                // or connected to the user's listings
                $stmt = $pdo->prepare(
                    "DELETE FROM messages
                     WHERE sender_id = ?
                     OR receiver_id = ?
                     OR listing_id IN (
                         SELECT listing_id
                         FROM listings
                         WHERE seller_id = ?
                     )"
                );

                $stmt->execute([$user_id, $user_id, $user_id]);

                // Delete the user's listings
                $stmt = $pdo->prepare(
                    "DELETE FROM listings WHERE seller_id = ?"
                );

                $stmt->execute([$user_id]);

                // Delete the user account
                $stmt = $pdo->prepare(
                    "DELETE FROM users WHERE user_id = ?"
                );

                $stmt->execute([$user_id]);

                $pdo->commit();

                // Delete uploaded images after successful database deletion
                foreach ($images as $image) {

                    if (!empty($image)) {

                        $imagePath = __DIR__ . "/" . $image;

                        if (is_file($imagePath)) {
                            unlink($imagePath);
                        }
                    }
                }

                // Log out the deleted user
                $_SESSION = [];

                session_destroy();

                header("Location: index.php?account_deleted=1");
                exit;

            } catch (PDOException $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($e->getMessage());

                $error = "Unable to delete your account. Please try again.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Account - ReMarket</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        .delete-container {
            max-width: 550px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h1 {
            color: #dc3545;
            text-align: center;
        }

        .warning {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .confirm {
            margin-top: 20px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 20px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #b02a37;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #17365d;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
        }

    </style>

</head>

<body>

<div class="delete-container">

    <h1>Delete My Account</h1>

    <div class="warning">

        <strong>Warning!</strong>

        <p>
            Deleting your account is permanent.
            Your listings, messages and reports will also be deleted.
            This action cannot be undone.
        </p>

    </div>

    <?php if (!empty($error)): ?>

        <div class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(generate_csrf_token(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <label>Enter Your Current Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <div class="confirm">

            <label>
                <input
                    type="checkbox"
                    name="confirm_delete"
                    value="yes"
                    required
                >

                I understand that deleting my account is permanent.
            </label>

        </div>

        <button type="submit">
            Permanently Delete My Account
        </button>

    </form>

    <a href="profile.php" class="back">
        Cancel and Return to My Profile
    </a>

</div>

</body>
</html>
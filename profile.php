<?php

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/auth.php";

require_login();

$user_id = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare(
    "SELECT user_id, username, email, role, created_at
     FROM users
     WHERE user_id = ?"
);

$stmt->execute([$user_id]);

$user = $stmt->fetch();

if (!$user) {
    exit("Account not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile - ReMarket</title>

    <link rel="stylesheet" href="css/style.css">

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #17365d;
        }

        .profile-info {
            margin: 20px 0;
            padding: 12px;
            background: #f5f7fa;
            border-radius: 6px;
        }

        .profile-info strong {
            color: #17365d;
        }

        .profile-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .profile-actions a {
            display: inline-block;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 5px;
            color: white;
            background: #17365d;
            text-align: center;
        }

        .profile-actions a:hover {
            background: #2874a6;
        }

        .back {
            background: #666 !important;
        }

        @media (max-width: 600px) {
            .profile-container {
                margin: 20px;
                padding: 20px;
            }

            .profile-actions a {
                width: 100%;
                box-sizing: border-box;
            }
        }

    </style>

</head>

<body>

<div class="profile-container">

    <h1>My Profile</h1>

    <div class="profile-info">
        <strong>User ID:</strong>
        <?= (int) $user['user_id'] ?>
    </div>

    <div class="profile-info">
        <strong>Username:</strong>
        <?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>
    </div>

    <div class="profile-info">
        <strong>Email:</strong>
        <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
    </div>

    <div class="profile-info">
        <strong>Account Type:</strong>
        <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>
    </div>

    <div class="profile-info">
        <strong>Registered:</strong>
        <?= htmlspecialchars($user['created_at'], ENT_QUOTES, 'UTF-8') ?>
    </div>

    <div class="profile-actions">

    <a href="edit.php">
        Edit Account
    </a>

    <a href="account_delete.php" class="delete-button">
        Delete Account
    </a>

    <a href="dashboard.php" class="back">
        Back to Dashboard
    </a>

</div>

</div>

</body>

</html>
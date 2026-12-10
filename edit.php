<?php

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/csrf.php";

require_login();

$user_id = (int) $_SESSION['user_id'];

$errors = [];
$success = "";

$stmt = $pdo->prepare(
    "SELECT username, email, password_hash
     FROM users
     WHERE user_id = ?"
);

$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    exit("Account not found.");
}

$username = $user['username'];
$email = $user['email'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = "Invalid form submission. Please try again.";
    }

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');

    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($username) < 3) {
        $errors[] = "Username must contain at least 3 characters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (!password_verify($currentPassword, $user['password_hash'])) {
        $errors[] = "Your current password is incorrect.";
    }

    if ($newPassword !== '') {

        if (strlen($newPassword) < 8) {
            $errors[] = "New password must contain at least 8 characters.";
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = "New passwords do not match.";
        }
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare(
            "SELECT user_id FROM users
             WHERE (username = ? OR email = ?)
             AND user_id != ?"
        );

        $stmt->execute([$username, $email, $user_id]);

        if ($stmt->fetch()) {
            $errors[] = "Username or email is already being used.";
        }
    }

    if (empty($errors)) {

        if ($newPassword !== '') {

            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "UPDATE users
                 SET username = ?, email = ?, password_hash = ?
                 WHERE user_id = ?"
            );

            $stmt->execute([
                $username,
                $email,
                $newHash,
                $user_id
            ]);

        } else {

            $stmt = $pdo->prepare(
                "UPDATE users
                 SET username = ?, email = ?
                 WHERE user_id = ?"
            );

            $stmt->execute([
                $username,
                $email,
                $user_id
            ]);
        }

        $_SESSION['username'] = $username;

        $success = "Your account has been updated successfully.";

        $user['password_hash'] = $newPassword !== ''
            ? $newHash
            : $user['password_hash'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Account - ReMarket</title>

    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        .edit-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #17365d;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #17365d;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #2874a6;
        }

        .message {
            padding: 12px;
            margin: 15px 0;
            border-radius: 5px;
        }

        .success {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #17365d;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="edit-container">

    <h1>Edit My Account</h1>

    <?php if ($success): ?>
        <div class="message success">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="message error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(generate_csrf_token(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <label>Username</label>

        <input
            type="text"
            name="username"
            value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <h3>Change Password (Optional)</h3>

        <label>Current Password</label>

        <input
            type="password"
            name="current_password"
            required
        >

        <label>New Password</label>

        <input
            type="password"
            name="new_password"
            placeholder="Leave blank to keep current password"
        >

        <label>Confirm New Password</label>

        <input
            type="password"
            name="confirm_password"
            placeholder="Repeat new password"
        >

        <button type="submit">Save Changes</button>

    </form>

    <a href="profile.php" class="back-link">
        Back to My Profile
    </a>

</div>

</body>
</html>
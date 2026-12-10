<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";

require_login();
require_role(['admin']);

$error = "";
$success = "";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid user ID.");
}

// Get the selected user
$stmt = $pdo->prepare(
    "SELECT user_id, username, email, role
     FROM users
     WHERE user_id = ?"
);

$stmt->execute([$id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    exit("User account not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit("Invalid security token.");
    }

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? '';

    // Validate username
    if (strlen($username) < 3) {
        $error = "Username must contain at least 3 characters.";
    }

    // Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }

    // Validate role
    elseif (!in_array($role, ['buyer', 'seller', 'admin'], true)) {
        $error = "Invalid account role.";
    }

    // Prevent changing your own role
    elseif (
        $id === (int)$_SESSION['user_id']
        && $role !== $user['role']
    ) {
        $error = "You cannot change your own administrator role.";
    }

    else {

        // Check whether username or email is already used
        $stmt = $pdo->prepare(
            "SELECT user_id FROM users
             WHERE (username = ? OR email = ?)
             AND user_id != ?"
        );

        $stmt->execute([$username, $email, $id]);

        if ($stmt->fetch()) {

            $error = "Username or email already exists.";

        } else {

            // Prevent removing the last administrator
            if ($user['role'] === 'admin' && $role !== 'admin') {

                $stmt = $pdo->query(
                    "SELECT COUNT(*) FROM users WHERE role = 'admin'"
                );

                $adminCount = (int)$stmt->fetchColumn();

                if ($adminCount <= 1) {
                    $error = "You cannot remove the last administrator.";
                }
            }

            if ($error === "") {

                try {

                    $stmt = $pdo->prepare(
                        "UPDATE users
                         SET username = ?, email = ?, role = ?
                         WHERE user_id = ?"
                    );

                    $stmt->execute([
                        $username,
                        $email,
                        $role,
                        $id
                    ]);

                    // Update session username if editing own account
                    if ($id === (int)$_SESSION['user_id']) {
                        $_SESSION['username'] = $username;
                        $_SESSION['role'] = $role;
                    }

                    header("Location: read.php?success=updated");
                    exit;

                } catch (PDOException $e) {

                    error_log($e->getMessage());
                    $error = "Unable to update account. Please try again.";

                }
            }
        }
    }

    // Keep entered values if validation fails
    $user['username'] = $username;
    $user['email'] = $email;
    $user['role'] = $role;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit User - ReMarket</title>

    <link rel="stylesheet" href="../../css/style.css">

    <style>

        .edit-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        .edit-container h2 {
            color: #17365d;
        }

        .edit-container label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        .edit-container input,
        .edit-container select {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .edit-container button {
            margin-top: 25px;
            padding: 12px 20px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            color: #17365d;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            border-radius: 5px;
        }

    </style>

</head>

<body>

<div class="edit-container">

    <h2>Edit User Account</h2>

    <?php if ($error !== ""): ?>

        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>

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
            value="<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>"
            required
            minlength="3"
        >

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label>Account Type</label>

        <select name="role" required>

            <option value="buyer"
                <?= $user['role'] === 'buyer' ? 'selected' : '' ?>>
                Buyer
            </option>

            <option value="seller"
                <?= $user['role'] === 'seller' ? 'selected' : '' ?>>
                Seller
            </option>

            <option value="admin"
                <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                Admin
            </option>

        </select>

        <button type="submit">Update Account</button>

    </form>

    <a href="read.php" class="back-btn">
        Back to Manage Users
    </a>

</div>

</body>

</html>
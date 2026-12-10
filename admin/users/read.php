<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";

require_login();
require_role(['admin']);

// Get all registered users
$stmt = $pdo->prepare(
    "SELECT user_id, username, email, role, created_at
     FROM users
     ORDER BY user_id DESC"
);

$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users - ReMarket</title>

    <link rel="stylesheet" href="../../css/style.css">

    <style>

        .users-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }

        .users-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #17365d;
            color: white;
        }

        tr:hover {
            background: #f5f5f5;
        }

        .edit-btn,
        .delete-btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .edit-btn {
            background: #198754;
        }

        .edit-btn:hover {
            background: #146c43;
        }

        .delete-btn {
            background: #dc3545;
        }

        .delete-btn:hover {
            background: #b02a37;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background: #17365d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .role {
            text-transform: capitalize;
            font-weight: bold;
        }

        .success-message {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .empty-message {
            text-align: center;
            padding: 20px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

    </style>

</head>

<body>

<header>

    <div class="container navbar">

        <h1>ReMarket - Admin</h1>

        <nav>

            <a href="../../index.php">Home</a>

            <a href="../../dashboard.php">Dashboard</a>

            <a href="../../reports/read.php">Manage Reports</a>

            <a href="../../listings/read.php">Listings</a>

        </nav>

    </div>

</header>


<main class="users-container">

    <a href="../../dashboard.php" class="back-btn">
        Back to Dashboard
    </a>

    <div class="users-card">

        <h2>Manage Users</h2>

        <p>
            View, edit and delete registered marketplace accounts.
        </p>

        <?php if (isset($_GET['success'])): ?>

            <div class="success-message">

                <?php if ($_GET['success'] === 'updated'): ?>

                    User account updated successfully.

                <?php elseif ($_GET['success'] === 'deleted'): ?>

                    User account deleted successfully.

                <?php endif; ?>

            </div>

        <?php endif; ?>


        <table>

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Username</th>

                    <th>Email</th>

                    <th>Role</th>

                    <th>Registered</th>

                    <th>Actions</th>

                </tr>

            </thead>


            <tbody>

                <?php if (count($users) > 0): ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td>
                                <?= (int)$user['user_id'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $user['username'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $user['email'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td class="role">

                                <?= htmlspecialchars(
                                    $user['role'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $user['created_at'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>

                                <div class="actions">

                                    <!-- Edit User -->

                                    <a
                                        href="edit.php?id=<?= (int)$user['user_id'] ?>"
                                        class="edit-btn"
                                    >
                                        Edit
                                    </a>


                                    <!-- Delete User -->

                                    <?php if (
                                        (int)$user['user_id']
                                        !== (int)$_SESSION['user_id']
                                    ): ?>

                                        <form
                                            method="POST"
                                            action="delete.php"
                                            onsubmit="return confirm('Are you sure you want to delete this user account? This action cannot be undone.');"
                                            style="display:inline;"
                                        >

                                            <input
                                                type="hidden"
                                                name="user_id"
                                                value="<?= (int)$user['user_id'] ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= htmlspecialchars(
                                                    generate_csrf_token(),
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="delete-btn"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <span>Your Account</span>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="6" class="empty-message">
                            No users found.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

</body>

</html>
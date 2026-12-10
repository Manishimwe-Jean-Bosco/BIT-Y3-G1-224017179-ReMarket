<?php

// ========================================
// REQUIRED FILES
// ========================================

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/csrf.php";

$error = "";


// ========================================
// LOGIN PROCESSING
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

        $error = "Invalid form submission. Please try again.";

    } else {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate input
        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !is_string($password) ||
            $password === ''
        ) {

            $error = "Enter a valid email and password.";

        } else {

            try {

                // Find user by email using prepared statement
                $stmt = $pdo->prepare(
                    "SELECT user_id, username, email, password_hash, role
                     FROM users
                     WHERE email = ?
                     LIMIT 1"
                );

                $stmt->execute([$email]);

                $user = $stmt->fetch();


                // Verify account role and password
                if (
                    $user &&
                    in_array(
                        $user['role'],
                        ['buyer', 'seller', 'admin'],
                        true
                    ) &&
                    password_verify(
                        $password,
                        $user['password_hash']
                    )
                ) {

                    // Regenerate session ID for security
                    regenerate_user_session();

                    // Store authenticated user information
                    $_SESSION['user_id'] = (int)$user['user_id'];

                    $_SESSION['username'] = $user['username'];

                    $_SESSION['role'] = $user['role'];

                    // Generate a new CSRF token for authenticated session
                    unset($_SESSION['csrf_token']);

                    // Redirect to dashboard
                    header("Location: dashboard.php");
                    exit;

                } else {

                    $error = "Incorrect email or password.";

                }

            } catch (PDOException $e) {

                // Record technical error privately
                error_log("Login database error: " . $e->getMessage());

                $error = "Unable to login at the moment. Please try again.";

            }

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

    <title>Login - ReMarket</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Login to ReMarket</h2>


    <?php if (isset($_GET['registered'])): ?>

        <p class="success">
            Registration successful! Please login.
        </p>

    <?php endif; ?>


    <?php if ($error !== ''): ?>

        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php endif; ?>


    <form method="POST" action="login.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >


        <label for="email">Email</label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your email"
            autocomplete="email"
            required
        >


        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            required
        >


        <button type="submit">
            Login
        </button>

    </form>


    <p>
        Don't have an account?

        <a href="register.php">
            Register here
        </a>
    </p>

</div>

</body>

</html>
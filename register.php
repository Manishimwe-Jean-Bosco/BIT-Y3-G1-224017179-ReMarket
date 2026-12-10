<?php

// ========================================
// REQUIRED FILES
// ========================================

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/csrf.php";

$errors = [];

// Preserve entered values
$username = "";
$email = "";
$role = "buyer";


// ========================================
// REGISTRATION PROCESSING
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

        $errors[] = "Invalid form submission. Please try again.";

    } else {

        // Collect submitted data
        $username = is_string($_POST['username'] ?? null)
            ? trim($_POST['username'])
            : '';

        $email = is_string($_POST['email'] ?? null)
            ? trim($_POST['email'])
            : '';

        $password = $_POST['password'] ?? '';

        $role = is_string($_POST['role'] ?? null)
            ? $_POST['role']
            : 'buyer';


        // ========================================
        // USERNAME VALIDATION
        // ========================================

        if ($username === '') {

            $errors[] = "Username is required.";

        } elseif (mb_strlen($username, 'UTF-8') < 3) {

            $errors[] = "Username must contain at least 3 characters.";

        } elseif (mb_strlen($username, 'UTF-8') > 30) {

            $errors[] = "Username cannot exceed 30 characters.";

        }


        // ========================================
        // EMAIL VALIDATION
        // ========================================

        if (
            $email === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 254
        ) {

            $errors[] = "Enter a valid email address.";

        }


        // ========================================
        // PASSWORD VALIDATION
        // ========================================

        if (!is_string($password)) {

            $errors[] = "Invalid password.";

        } elseif (strlen($password) < 8) {

            $errors[] = "Password must contain at least 8 characters.";

        } elseif (strlen($password) > 4096) {

            $errors[] = "Password is too long.";

        } elseif (!preg_match('/[A-Z]/', $password)) {

            $errors[] = "Password must contain at least one uppercase letter.";

        } elseif (!preg_match('/[a-z]/', $password)) {

            $errors[] = "Password must contain at least one lowercase letter.";

        } elseif (!preg_match('/[0-9]/', $password)) {

            $errors[] = "Password must contain at least one number.";

        }


        // ========================================
        // ROLE VALIDATION
        // ========================================

        // Public registration cannot create Admin accounts.

        if (!in_array($role, ['buyer', 'seller'], true)) {

            $errors[] = "Invalid account role.";

        }


        // ========================================
        // CHECK DUPLICATE USERNAME AND EMAIL
        // ========================================

        if (empty($errors)) {

            try {

                $check = $pdo->prepare(
                    "SELECT user_id
                     FROM users
                     WHERE email = ? OR username = ?
                     LIMIT 1"
                );

                $check->execute([$email, $username]);

                if ($check->fetch()) {

                    $errors[] = "Username or email already exists.";

                } else {

                    // ========================================
                    // HASH PASSWORD
                    // ========================================

                    $hashedPassword = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    if ($hashedPassword === false) {
                        throw new RuntimeException(
                            "Password hashing failed."
                        );
                    }


                    // ========================================
                    // INSERT NEW USER
                    // ========================================

                    $stmt = $pdo->prepare(
                        "INSERT INTO users
                        (username, email, password_hash, role)
                        VALUES (?, ?, ?, ?)"
                    );

                    $stmt->execute([
                        $username,
                        $email,
                        $hashedPassword,
                        $role
                    ]);


                    // Regenerate CSRF token after registration
                    unset($_SESSION['csrf_token']);

                    // Redirect after successful registration
                    header("Location: login.php?registered=1");
                    exit;

                }

            } catch (PDOException $e) {

                error_log(
                    "Registration database error: " . $e->getMessage()
                );

                $errors[] = "Registration failed. Please try again.";

            } catch (RuntimeException $e) {

                error_log(
                    "Registration error: " . $e->getMessage()
                );

                $errors[] = "Registration failed. Please try again.";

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

    <title>Register - ReMarket</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Create Your Account</h2>


    <!-- DISPLAY VALIDATION ERRORS -->

    <?php foreach ($errors as $error): ?>

        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php endforeach; ?>


    <!-- REGISTRATION FORM -->

    <form method="POST" action="register.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >


        <label for="username">Username</label>

        <input
            type="text"
            id="username"
            name="username"
            value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
            minlength="3"
            maxlength="30"
            autocomplete="username"
            required
        >


        <label for="email">Email</label>

        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
            autocomplete="email"
            required
        >


        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            minlength="8"
            autocomplete="new-password"
            required
        >

        <small>
            Password must have at least 8 characters,
            one uppercase letter, one lowercase letter
            and one number.
        </small>


        <label for="role">Account Type</label>

        <select id="role" name="role" required>

            <option value="buyer"
                <?= $role === 'buyer' ? 'selected' : '' ?>>
                Buyer
            </option>

            <option value="seller"
                <?= $role === 'seller' ? 'selected' : '' ?>>
                Seller
            </option>

        </select>


        <button type="submit">
            Register
        </button>

    </form>


    <p>
        Already registered?

        <a href="login.php">
            Login here
        </a>
    </p>

</div>

</body>

</html>
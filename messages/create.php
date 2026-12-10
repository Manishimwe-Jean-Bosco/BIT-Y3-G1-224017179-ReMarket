<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();

$user_id = (int)$_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'buyer';

$error = "";
$body = "";

$reply_to = (int)($_GET['reply_to'] ?? $_POST['reply_to'] ?? 0);

$listing = null;
$receiver = null;


// ========================================
// REPLY TO AN EXISTING MESSAGE
// ========================================

if ($reply_to > 0) {

    $stmt = $pdo->prepare(
        "SELECT message_id, listing_id, sender_id, receiver_id
         FROM messages
         WHERE message_id = ?
         AND receiver_id = ?"
    );

    $stmt->execute([$reply_to, $user_id]);

    $originalMessage = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$originalMessage) {
        http_response_code(403);
        exit("You cannot reply to this message.");
    }

    $listing_id = (int)$originalMessage['listing_id'];
    $receiver_id = (int)$originalMessage['sender_id'];

    $stmt = $pdo->prepare(
        "SELECT listing_id, title
         FROM listings
         WHERE listing_id = ?"
    );

    $stmt->execute([$listing_id]);

    $listing = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare(
        "SELECT user_id, username
         FROM users
         WHERE user_id = ?"
    );

    $stmt->execute([$receiver_id]);

    $receiver = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$listing || !$receiver) {
        exit("Product or message recipient not found.");
    }

} else {

    // ========================================
    // NORMAL MESSAGE OR ADMIN REPORT REPLY
    // ========================================

    $listing_id = (int)($_GET['listing_id'] ?? $_POST['listing_id'] ?? 0);

    $receiver_id = (int)($_GET['receiver_id'] ?? $_POST['receiver_id'] ?? 0);

    $admin_reply = ($role === 'admin' && $receiver_id > 0);

    $stmt = $pdo->prepare(
        "SELECT listing_id, title, seller_id
         FROM listings
         WHERE listing_id = ?"
    );

    $stmt->execute([$listing_id]);

    $listing = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$listing) {
        exit("Listing not found.");
    }

    if ($admin_reply) {

        $stmt = $pdo->prepare(
            "SELECT user_id, username
             FROM users
             WHERE user_id = ?"
        );

        $stmt->execute([$receiver_id]);

        $receiver = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$receiver || $receiver_id === $user_id) {
            exit("Invalid message recipient.");
        }

    } else {

        $receiver_id = (int)$listing['seller_id'];

        if ($receiver_id === $user_id) {
            exit("You cannot send a message to yourself.");
        }

        $receiver = null;
    }

}


// ========================================
// PROCESS FORM
// ========================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

        $error = "Invalid security token. Please try again.";

    } else {

        $body = trim($_POST['body'] ?? '');

        if ($body === '') {

            $error = "Please enter your message.";

        } elseif (strlen($body) > 5000) {

            $error = "Message cannot exceed 5,000 characters.";

        } else {

            try {

                $stmt = $pdo->prepare(
                    "INSERT INTO messages
                    (listing_id, sender_id, receiver_id, body)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                    $listing_id,
                    $user_id,
                    $receiver_id,
                    $body
                ]);

                header("Location: read.php?success=sent");
                exit;

            } catch (PDOException $e) {

                error_log($e->getMessage());

                $error = "Unable to send message. Please try again.";

            }

        }

    }

}

$csrfToken = generate_csrf_token();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Send Message - ReMarket</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<h1>Send Message</h1>

<p>
    Product:
    <?= htmlspecialchars($listing['title'], ENT_QUOTES, 'UTF-8') ?>
</p>

<?php if ($receiver): ?>

    <p>
        Sending to:
        <?= htmlspecialchars($receiver['username'], ENT_QUOTES, 'UTF-8') ?>
    </p>

<?php endif; ?>


<?php if ($error !== ''): ?>

    <p style="color:red;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </p>

<?php endif; ?>


<form method="POST">

    <input
        type="hidden"
        name="listing_id"
        value="<?= $listing_id ?>"
    >

    <?php if ($reply_to > 0): ?>

        <input
            type="hidden"
            name="reply_to"
            value="<?= $reply_to ?>"
        >

    <?php elseif ($role === 'admin' && $receiver): ?>

        <input
            type="hidden"
            name="receiver_id"
            value="<?= $receiver_id ?>"
        >

    <?php endif; ?>


    <label for="body">Your Message:</label>

    <textarea
        id="body"
        name="body"
        rows="5"
        maxlength="5000"
        required
        placeholder="Write your message here..."
    ><?= htmlspecialchars($body, ENT_QUOTES, 'UTF-8') ?></textarea>

    <br><br>

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
    >

    <button type="submit">Send Message</button>

</form>

<p>
    <a href="read.php">Back to My Messages</a>
</p>

</body>
</html>
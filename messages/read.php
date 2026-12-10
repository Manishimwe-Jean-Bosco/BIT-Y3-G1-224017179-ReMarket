<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();

$user_id = (int)$_SESSION['user_id'];

$sql = "SELECT messages.*,
               listings.title,
               sender.username AS sender_name,
               receiver.username AS receiver_name
        FROM messages
        INNER JOIN listings
            ON messages.listing_id = listings.listing_id
        INNER JOIN users AS sender
            ON messages.sender_id = sender.user_id
        INNER JOIN users AS receiver
            ON messages.receiver_id = receiver.user_id
        WHERE messages.sender_id = ?
           OR messages.receiver_id = ?
        ORDER BY messages.sent_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id, $user_id]);

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Messages - ReMarket</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        .message-actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .reply-button {
            background: #16a085;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
        }

        .reply-button:hover {
            background: #138d75;
        }

    </style>

</head>

<body>

<h1>My Messages</h1>


<?php if (isset($_GET['success'])): ?>

    <p style="color:green;">
        Message sent successfully!
    </p>

<?php endif; ?>


<p>
    <a href="create.php">Send a New Message</a>
</p>


<?php if (count($messages) > 0): ?>

    <?php foreach ($messages as $message): ?>

        <div class="listing-card">

            <h3>
                Product:
                <?= htmlspecialchars($message['title'], ENT_QUOTES, 'UTF-8') ?>
            </h3>


            <p>
                From:
                <?= htmlspecialchars($message['sender_name'], ENT_QUOTES, 'UTF-8') ?>
            </p>


            <p>
                To:
                <?= htmlspecialchars($message['receiver_name'], ENT_QUOTES, 'UTF-8') ?>
            </p>


            <p>
                Message:
                <?= nl2br(htmlspecialchars($message['body'], ENT_QUOTES, 'UTF-8')) ?>
            </p>


            <p>
                Sent:
                <?= htmlspecialchars($message['sent_at'], ENT_QUOTES, 'UTF-8') ?>
            </p>


            <div class="message-actions">

                <!-- REPLY BUTTON -->

                <?php if ((int)$message['receiver_id'] === $user_id): ?>

                    <a
                        class="reply-button"
                        href="create.php?reply_to=<?= (int)$message['message_id'] ?>"
                    >
                        Reply
                    </a>

                <?php endif; ?>


                <!-- DELETE BUTTON -->

                <?php if ((int)$message['sender_id'] === $user_id): ?>

                    <form
                        method="POST"
                        action="delete.php"
                        onsubmit="return confirm('Delete this message?');"
                    >

                        <input
                            type="hidden"
                            name="message_id"
                            value="<?= (int)$message['message_id'] ?>"
                        >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(generate_csrf_token(), ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <button type="submit">
                            Delete Message
                        </button>

                    </form>

                <?php endif; ?>

            </div>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>You do not have any messages yet.</p>

<?php endif; ?>


<p>
    <a href="../dashboard.php">Back to Dashboard</a>
</p>

</body>
</html>
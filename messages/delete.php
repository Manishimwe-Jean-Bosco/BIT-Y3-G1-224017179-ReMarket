<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/csrf.php";

require_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: read.php");
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    die("Invalid security token.");
}

$message_id = (int)($_POST['message_id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare(
    "DELETE FROM messages
     WHERE message_id = ?
     AND sender_id = ?"
);

$stmt->execute([$message_id, $user_id]);

header("Location: read.php");
exit;
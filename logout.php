<?php

require_once __DIR__ . "/includes/csrf.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Verify CSRF token
$token = $_POST["csrf_token"] ?? "";

if (!verify_csrf_token($token)) {
    http_response_code(403);
    exit("Invalid security token.");
}

// Clear session data
$_SESSION = [];

// Delete session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Redirect to login
header("Location: login.php");
exit;

?>
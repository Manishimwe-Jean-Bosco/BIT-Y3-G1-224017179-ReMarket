<?php

require_once __DIR__ . "/auth.php";

/**
 * Generate or retrieve the CSRF token.
 */
function generate_csrf_token()
{
    if (
        !isset($_SESSION['csrf_token']) ||
        !is_string($_SESSION['csrf_token']) ||
        strlen($_SESSION['csrf_token']) !== 64
    ) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Verify the submitted CSRF token.
 */
function verify_csrf_token($token)
{
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }

    if (!is_string($token)) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

// Generate token automatically
generate_csrf_token();

?>
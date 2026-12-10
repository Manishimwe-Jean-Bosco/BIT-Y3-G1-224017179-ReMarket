```php
<?php

// ========================================
// SESSION SECURITY CONFIGURATION
// ========================================

if (session_status() === PHP_SESSION_NONE) {

    // Prevent session fixation attacks
    ini_set("session.use_strict_mode", "1");

    // Use cookies only for session management
    ini_set("session.use_only_cookies", "1");

    // Configure session cookie security
    session_set_cookie_params([

        "lifetime" => 0,

        "path" => "/online_secondhand_marketplace/",

        "secure" => false, // Change to true when using HTTPS

        "httponly" => true,

        "samesite" => "Lax"

    ]);

    // Start session
    session_start();

}


// ========================================
// CHECK WHETHER USER IS LOGGED IN
// ========================================

function require_login() {

    if (!isset($_SESSION["user_id"])) {

        header("Location: /online_secondhand_marketplace/login.php");

        exit;

    }

}


// ========================================
// REGENERATE SESSION ID AFTER LOGIN
// ========================================

function regenerate_user_session() {

    if (session_status() === PHP_SESSION_ACTIVE) {

        session_regenerate_id(true);

    }

}


// ========================================
// CHECK USER ROLE PERMISSIONS
// ========================================

function require_role($allowed_roles) {

    // Ensure user is logged in
    require_login();

    // Accept a single role or multiple roles
    if (!is_array($allowed_roles)) {

        $allowed_roles = [$allowed_roles];

    }

    // Get current user's role
    $current_role = $_SESSION["role"] ?? "";

    // Check permission
    if (!in_array($current_role, $allowed_roles, true)) {

        http_response_code(403);

        exit("Access denied. You do not have permission to access this page.");

    }

}


// ========================================
// CHECK WHETHER CURRENT USER IS ADMIN
// ========================================

function is_admin() {

    return isset($_SESSION["role"]) &&
           $_SESSION["role"] === "admin";

}


// ========================================
// CHECK WHETHER CURRENT USER IS SELLER
// ========================================

function is_seller() {

    return isset($_SESSION["role"]) &&
           $_SESSION["role"] === "seller";

}


// ========================================
// CHECK WHETHER CURRENT USER IS BUYER
// ========================================

function is_buyer() {

    return isset($_SESSION["role"]) &&
           $_SESSION["role"] === "buyer";

}

?>
```
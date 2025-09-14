
<?php
// includes/auth.php
// Helper functions for authentication & role checks.

require_once __DIR__ . '/session.php';

function is_logged_in() {
    return isset($_SESSION['user']);
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: /covid_booking_system/auth/login.php');
        exit;
    }
}

function require_role($role) {
    require_login();
    $u = current_user();
    if (!$u || $u['role'] !== $role) {
        http_response_code(403);
        echo 'Forbidden: Insufficient permissions.';
        exit;
    }
}


function login_user($user) {
    $_SESSION['user'] = $user;
}

function logout_user() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
?>

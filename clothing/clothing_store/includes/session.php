<?php
require_once 'config.php';

// Проверка срока жизни сессии
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
    session_unset();
    session_destroy();
}

$_SESSION['last_activity'] = time();

// CSRF защита
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_token() {
    return $_SESSION['csrf_token'];
}

function verify_csrf($token) {
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Flash сообщения
function set_flash_message($key, $message) {
    $_SESSION['flash'][$key] = $message;
}

function get_flash_message($key) {
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}
// После установки сессии добавьте проверку прав
if (isset($_SESSION['user_id'])) {
    $user = db()->fetchOne("SELECT role FROM users WHERE id = ?", [$_SESSION['user_id']]);
    if ($user) {
        $_SESSION['user_role'] = $user['role'];
    }
}
?>
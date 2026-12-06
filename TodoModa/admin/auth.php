<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
    ]);
    session_start();
}

function exigir_admin(): void {
    if (empty($_SESSION['todomoda_admin'])) {
        header('Location: login.php');
        exit;
    }
}

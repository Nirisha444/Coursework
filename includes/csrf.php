<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Generate CSRF token */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/* Get token */
function csrf_token() {
    return $_SESSION['csrf_token'];
}

/* Verify token */
function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (
            !isset($_POST['csrf_token']) ||
            !isset($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            die("Invalid CSRF token");
        }
    }
}

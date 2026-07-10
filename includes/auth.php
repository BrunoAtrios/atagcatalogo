<?php
define('APP_URL', 'https://atagcatalogo.nextw.com.br');
define('APP_NAME', 'Atag Catalogo');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_PDF_SIZE', 50 * 1024 * 1024); // 50MB

session_start();

require_once __DIR__ . '/config.php';

function estaLogado() {
    return isset($_SESSION['admin_id']);
}

function requerLogin() {
    if (!estaLogado()) {
        header('Location: login.php');
        exit;
    }
}

function login($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT id, password_hash FROM admin_users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_user'] = $username;
        return true;
    }
    return false;
}

function logout() {
    session_destroy();
}

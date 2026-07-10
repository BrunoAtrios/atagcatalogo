<?php
define('BASE_URL', 'https://atagcatalogo.nextw.com.br');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_PDF_SIZE', 50 * 1024 * 1024); // 50MB

$db_host = 'localhost';
$db_name = 'brun6929_atagcatalogo';
$db_user = 'brun6929_admin';
$db_pass = 'Atri24o*';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('Erro de conexao com o banco de dados.');
}

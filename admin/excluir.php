<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funcoes.php';
requerLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    excluirLivro((int)$_POST['id']);
}

header('Location: index.php?excluido=1');
exit;

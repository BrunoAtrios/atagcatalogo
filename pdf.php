<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/funcoes.php';

$slug = $_GET['slug'] ?? '';
$livro = buscarLivroPorSlug($slug);

if (!$livro) {
    http_response_code(404);
    exit;
}

$filepath = UPLOAD_DIR . $livro['pdf_arquivo'];

if (!file_exists($filepath)) {
    http_response_code(404);
    exit;
}

header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($filepath));
header('Content-Disposition: inline; filename="' . $livro['slug'] . '.pdf"');
header('Cache-Control: public, max-age=86400');
header('Accept-Ranges: bytes');

readfile($filepath);

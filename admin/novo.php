<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funcoes.php';
requerLogin();

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $status = $_POST['status'] ?? 'rascunho';

    if (empty($titulo)) {
        $erro = 'O título é obrigatório.';
    } elseif (empty($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
        $erro = 'Selecione um arquivo PDF válido.';
    } elseif ($_FILES['pdf']['type'] !== 'application/pdf') {
        $erro = 'O arquivo deve ser um PDF.';
    } elseif ($_FILES['pdf']['size'] > MAX_PDF_SIZE) {
        $erro = 'O PDF excede o tamanho máximo de 50 MB.';
    } else {
        $ext = '.pdf';
        $filename = 'livro_' . time() . '_' . bin2hex(random_bytes(4)) . $ext;
        $filepath = UPLOAD_DIR . $filename;

        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }

        if (move_uploaded_file($_FILES['pdf']['tmp_name'], $filepath)) {
            $slug = gerarSlug($titulo);
            $id = criarLivro([
                'titulo' => $titulo,
                'autor' => $autor,
                'descricao' => $descricao,
                'pdf_arquivo' => $filename,
                'slug' => $slug,
                'status' => $status,
            ]);
            header('Location: index.php?criado=1');
            exit;
        } else {
            $erro = 'Erro ao salvar o arquivo. Verifique as permissões da pasta uploads/.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Livro — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-page">
    <nav class="admin-nav">
        <div class="nav-brand"><?= APP_NAME ?></div>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="novo.php" class="active">Novo Livro</a>
            <a href="logout.php" class="nav-logout">Sair</a>
        </div>
    </nav>

    <main class="admin-main">
        <div class="admin-header">
            <h2>Novo Livro</h2>
            <a href="index.php" class="btn btn-outline">← Voltar</a>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <div class="form-card">
            <form method="post" enctype="multipart/form-data" class="admin-form">
                <div class="form-group">
                    <label for="titulo">Título do Livro *</label>
                    <input type="text" id="titulo" name="titulo" required 
                           value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>"
                           placeholder="Ex: Catálogo de Produtos 2026">
                </div>

                <div class="form-group">
                    <label for="autor">Autor</label>
                    <input type="text" id="autor" name="autor"
                           value="<?= htmlspecialchars($_POST['autor'] ?? '') ?>"
                           placeholder="Ex: Bruno Atrios">
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao" rows="4"
                              placeholder="Breve descrição do conteúdo do livro..."><?= htmlspecialchars($_POST['descricao'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="pdf">Arquivo PDF * (máximo 50 MB)</label>
                    <div class="file-upload">
                        <input type="file" id="pdf" name="pdf" accept=".pdf,application/pdf" required>
                        <div class="file-upload-label" id="file-label">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            <span>Clique para selecionar um PDF</span>
                        </div>
                        <span class="file-name" id="file-name"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="rascunho">Rascunho</option>
                        <option value="publicado">Publicado</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Criar Livro</button>
            </form>
        </div>
    </main>

    <script>
    document.getElementById('pdf').addEventListener('change', function(e) {
        var file = e.target.files[0];
        var label = document.getElementById('file-label');
        var name = document.getElementById('file-name');
        if (file) {
            label.querySelector('span').textContent = file.name;
            name.textContent = (file.size / 1024 / 1024).toFixed(1) + ' MB';
        }
    });
    </script>
</body>
</html>

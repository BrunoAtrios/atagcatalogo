<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funcoes.php';
requerLogin();

$id = $_GET['id'] ?? 0;
$livro = buscarLivro($id);

if (!$livro) {
    header('Location: index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $status = $_POST['status'] ?? 'rascunho';

    if (empty($titulo)) {
        $erro = 'O título é obrigatório.';
    } else {
        $dados = [
            'titulo' => $titulo,
            'autor' => $autor,
            'descricao' => $descricao,
            'status' => $status,
        ];

        if (!empty($_FILES['pdf']) && $_FILES['pdf']['error'] === UPLOAD_ERR_OK) {
            if ($_FILES['pdf']['type'] !== 'application/pdf') {
                $erro = 'O arquivo deve ser um PDF.';
            } elseif ($_FILES['pdf']['size'] > MAX_PDF_SIZE) {
                $erro = 'O PDF excede o tamanho máximo de 50 MB.';
            } else {
                $filename = 'livro_' . time() . '_' . bin2hex(random_bytes(4)) . '.pdf';
                $filepath = UPLOAD_DIR . $filename;

                if (move_uploaded_file($_FILES['pdf']['tmp_name'], $filepath)) {
                    if (!empty($livro['pdf_arquivo'])) {
                        $oldFile = UPLOAD_DIR . $livro['pdf_arquivo'];
                        if (file_exists($oldFile)) unlink($oldFile);
                    }
                    $dados['pdf_arquivo'] = $filename;
                } else {
                    $erro = 'Erro ao salvar o arquivo.';
                }
            }
        }

        if (!$erro) {
            atualizarLivro($id, $dados);
            $livro = buscarLivro($id);
            $erro = ''; // clear for success
            $sucesso = 'Livro atualizado com sucesso!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Livro — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-page">
    <nav class="admin-nav">
        <div class="nav-brand"><?= APP_NAME ?></div>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="novo.php">Novo Livro</a>
            <a href="<?= APP_URL ?>/view.php?slug=<?= $livro['slug'] ?>" target="_blank">Ver Livro</a>
            <a href="logout.php" class="nav-logout">Sair</a>
        </div>
    </nav>

    <main class="admin-main">
        <div class="admin-header">
            <h2>Editar: <?= htmlspecialchars($livro['titulo']) ?></h2>
            <a href="index.php" class="btn btn-outline">← Voltar</a>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <?php if (!empty($sucesso)): ?>
            <div class="alert alert-sucesso"><?= $sucesso ?></div>
        <?php endif; ?>

        <div class="form-card">
            <form method="post" enctype="multipart/form-data" class="admin-form">
                <div class="form-group">
                    <label for="titulo">Título do Livro *</label>
                    <input type="text" id="titulo" name="titulo" required 
                           value="<?= htmlspecialchars($livro['titulo']) ?>">
                </div>

                <div class="form-group">
                    <label for="autor">Autor</label>
                    <input type="text" id="autor" name="autor"
                           value="<?= htmlspecialchars($livro['autor']) ?>">
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao" rows="4"><?= htmlspecialchars($livro['descricao']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="pdf">Substituir PDF (deixe vazio para manter o atual)</label>
                    <p class="form-hint">Arquivo atual: <strong><?= htmlspecialchars($livro['pdf_arquivo']) ?></strong></p>
                    <div class="file-upload">
                        <input type="file" id="pdf" name="pdf" accept=".pdf,application/pdf">
                        <div class="file-upload-label" id="file-label">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            <span>Clique para selecionar novo PDF</span>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="rascunho" <?= $livro['status'] === 'rascunho' ? 'selected' : '' ?>>Rascunho</option>
                        <option value="publicado" <?= $livro['status'] === 'publicado' ? 'selected' : '' ?>>Publicado</option>
                        <option value="arquivado" <?= $livro['status'] === 'arquivado' ? 'selected' : '' ?>>Arquivado</option>
                    </select>
                </div>

                <?php if ($livro['status'] === 'publicado'): ?>
                <div class="form-group">
                    <label>Link de Compartilhamento</label>
                    <div class="share-link-box">
                        <input type="text" readonly 
                               value="<?= APP_URL ?>/view.php?slug=<?= $livro['slug'] ?>" 
                               id="share-link">
                        <button type="button" class="btn btn-primary" onclick="copiarLink()">Copiar</button>
                    </div>
                </div>
                <?php endif; ?>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    <a href="index.php" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </main>

    <script>
    function copiarLink() {
        var input = document.getElementById('share-link');
        input.select();
        navigator.clipboard.writeText(input.value).then(function() {
            var btn = event.target;
            btn.textContent = 'Copiado!';
            setTimeout(function() { btn.textContent = 'Copiar'; }, 2000);
        });
    }
    
    document.getElementById('pdf').addEventListener('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            document.querySelector('#file-label span').textContent = file.name;
        }
    });
    </script>
</body>
</html>

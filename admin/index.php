<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funcoes.php';
requerLogin();

$livros = listarLivros();
$totalPublicados = count(array_filter($livros, fn($l) => $l['status'] === 'publicado'));
$totalVisualizacoes = array_sum(array_column($livros, 'visualizacoes'));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-page">
    <nav class="admin-nav">
        <div class="nav-brand"><?= APP_NAME ?></div>
        <div class="nav-links">
            <a href="index.php" class="active">Dashboard</a>
            <a href="novo.php">Novo Livro</a>
            <a href="<?= APP_URL ?>" target="_blank">Ver Site</a>
            <a href="logout.php" class="nav-logout">Sair</a>
        </div>
    </nav>

    <main class="admin-main">
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-num"><?= count($livros) ?></span>
                <span class="stat-label">Total de Livros</span>
            </div>
            <div class="stat-card">
                <span class="stat-num"><?= $totalPublicados ?></span>
                <span class="stat-label">Publicados</span>
            </div>
            <div class="stat-card">
                <span class="stat-num"><?= $totalVisualizacoes ?></span>
                <span class="stat-label">Visualizações</span>
            </div>
        </div>

        <div class="admin-header">
            <h2>Meus Livros</h2>
            <a href="novo.php" class="btn btn-primary">+ Novo Livro</a>
        </div>

        <?php if (empty($livros)): ?>
            <div class="empty-state">
                <p>Nenhum livro cadastrado ainda.</p>
                <a href="novo.php" class="btn btn-primary">Criar Primeiro Livro</a>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Status</th>
                            <th>Visualizações</th>
                            <th>Criado em</th>
                            <th>Link</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($livros as $livro): ?>
                        <tr>
                            <td class="td-title"><?= htmlspecialchars($livro['titulo']) ?></td>
                            <td><?= htmlspecialchars($livro['autor']) ?></td>
                            <td>
                                <span class="badge badge-<?= $livro['status'] ?>">
                                    <?= ucfirst($livro['status']) ?>
                                </span>
                            </td>
                            <td><?= $livro['visualizacoes'] ?></td>
                            <td><?= formatarData($livro['criado_em']) ?></td>
                            <td>
                                <?php if ($livro['status'] === 'publicado'): ?>
                                    <a href="<?= APP_URL ?>/view.php?slug=<?= $livro['slug'] ?>" 
                                       target="_blank" class="link-icon" title="Abrir livro">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                    </a>
                                    <button class="link-icon btn-copy" 
                                            data-url="<?= APP_URL ?>/view.php?slug=<?= $livro['slug'] ?>" 
                                            title="Copiar link">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="td-actions">
                                <a href="editar.php?id=<?= $livro['id'] ?>" class="btn btn-sm btn-outline">Editar</a>
                                <button onclick="excluirLivro(<?= $livro['id'] ?>, '<?= htmlspecialchars($livro['titulo']) ?>')" 
                                        class="btn btn-sm btn-danger">Excluir</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <form id="form-excluir" method="post" action="excluir.php" style="display:none;">
        <input type="hidden" name="id" id="excluir-id">
    </form>

    <script>
    function excluirLivro(id, titulo) {
        if (confirm('Tem certeza que deseja excluir "' + titulo + '"?\nEsta acao nao pode ser desfeita.')) {
            document.getElementById('excluir-id').value = id;
            document.getElementById('form-excluir').submit();
        }
    }
    
    document.querySelectorAll('.btn-copy').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var url = this.dataset.url;
            navigator.clipboard.writeText(url).then(function() {
                var original = btn.innerHTML;
                btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>';
                setTimeout(function() { btn.innerHTML = original; }, 2000);
            });
        });
    });
    </script>
</body>
</html>

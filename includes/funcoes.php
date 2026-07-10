<?php
function gerarSlug($titulo) {
    $slug = strtolower(trim($titulo));
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s]+/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    
    if (empty($slug)) {
        $slug = 'livro-' . substr(md5(uniqid()), 0, 8);
    }
    
    global $pdo;
    $original = $slug;
    $count = 1;
    while (true) {
        $stmt = $pdo->prepare('SELECT id FROM livros WHERE slug = ?');
        $stmt->execute([$slug]);
        if (!$stmt->fetch()) break;
        $slug = $original . '-' . $count;
        $count++;
    }
    
    return $slug;
}

function listarLivros($apenasPublicados = false) {
    global $pdo;
    $sql = 'SELECT * FROM livros';
    if ($apenasPublicados) {
        $sql .= " WHERE status = 'publicado'";
    }
    $sql .= ' ORDER BY criado_em DESC';
    return $pdo->query($sql)->fetchAll();
}

function buscarLivro($id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM livros WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function buscarLivroPorSlug($slug) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM livros WHERE slug = ? AND status = ?');
    $stmt->execute([$slug, 'publicado']);
    return $stmt->fetch();
}

function criarLivro($dados) {
    global $pdo;
    $stmt = $pdo->prepare(
        'INSERT INTO livros (titulo, autor, descricao, pdf_arquivo, slug, status) 
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $dados['titulo'],
        $dados['autor'] ?? '',
        $dados['descricao'] ?? '',
        $dados['pdf_arquivo'],
        $dados['slug'],
        $dados['status'] ?? 'rascunho'
    ]);
    return $pdo->lastInsertId();
}

function atualizarLivro($id, $dados) {
    global $pdo;
    $sql = 'UPDATE livros SET titulo = ?, autor = ?, descricao = ?, status = ?';
    $params = [$dados['titulo'], $dados['autor'] ?? '', $dados['descricao'] ?? '', $dados['status'] ?? 'rascunho'];
    
    if (!empty($dados['pdf_arquivo'])) {
        $sql .= ', pdf_arquivo = ?';
        $params[] = $dados['pdf_arquivo'];
    }
    
    $sql .= ' WHERE id = ?';
    $params[] = $id;
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
}

function excluirLivro($id) {
    global $pdo;
    $livro = buscarLivro($id);
    if ($livro && !empty($livro['pdf_arquivo'])) {
        $filepath = UPLOAD_DIR . $livro['pdf_arquivo'];
        if (file_exists($filepath)) {
            unlink($filepath);
        }
    }
    $stmt = $pdo->prepare('DELETE FROM livros WHERE id = ?');
    $stmt->execute([$id]);
}

function incrementarVisualizacao($slug) {
    global $pdo;
    $stmt = $pdo->prepare('UPDATE livros SET visualizacoes = visualizacoes + 1 WHERE slug = ?');
    $stmt->execute([$slug]);
}

function formatarData($date) {
    return date('d/m/Y H:i', strtotime($date));
}

function formatarTamanho($bytes) {
    if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
    if ($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
    return $bytes . ' B';
}

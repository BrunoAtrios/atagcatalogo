<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/funcoes.php';

$slug = $_GET['slug'] ?? '';
$livro = buscarLivroPorSlug($slug);

if (!$livro) {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Livro não encontrado</title>';
    echo '<style>body{font-family:sans-serif;background:#1a1a2e;color:#eee;display:flex;align-items:center;justify-content:center;height:100vh;text-align:center;}</style>';
    echo '</head><body><div><h1 style="color:#e94560">404</h1><p>Livro não encontrado.</p><a href="/" style="color:#e94560">Voltar</a></div></body></html>';
    exit;
}

incrementarVisualizacao($slug);
$pdfUrl = APP_URL . '/pdf.php?slug=' . $slug;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($livro['titulo']) ?> — <?= APP_NAME ?></title>
    <meta property="og:title" content="<?= htmlspecialchars($livro['titulo']) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($livro['descricao']) ?>">
    <meta property="og:type" content="book">
    <meta property="og:url" content="<?= APP_URL ?>/view.php?slug=<?= $slug ?>">
    <link rel="stylesheet" href="css/viewer.css">
</head>
<body>
    <header class="toolbar">
        <div class="toolbar-left">
            <a href="<?= APP_URL ?>/" class="tool-btn" title="Início">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            </a>
            <span class="toolbar-title"><?= htmlspecialchars($livro['titulo']) ?></span>
        </div>
        <div class="toolbar-center">
            <span id="page-info" class="page-info">Carregando...</span>
        </div>
        <div class="toolbar-right">
            <button id="btn-fullscreen" class="tool-btn" title="Tela cheia">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
            </button>
            <button id="btn-share" class="tool-btn" title="Compartilhar">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
            </button>
        </div>
    </header>

    <main class="main-container">
        <div class="book-wrapper">
            <button id="btn-prev" class="nav-btn nav-prev" title="Página anterior">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>

            <div id="flipbook"></div>

            <button id="btn-next" class="nav-btn nav-next" title="Próxima página">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>
    </main>

    <footer class="bottom-bar">
        <div class="page-indicator">
            <span id="current-page">0</span> / <span id="total-pages">0</span>
        </div>
        <div class="bottom-controls">
            <button id="btn-first" class="control-btn" title="Primeira página">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg>
            </button>
            <button id="btn-prev-bottom" class="control-btn" title="Página anterior">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <span class="page-dots" id="page-dots"></span>
            <button id="btn-next-bottom" class="control-btn" title="Próxima página">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
            <button id="btn-last" class="control-btn" title="Última página">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="13 17 18 12 13 7"/><polyline points="6 17 11 12 6 7"/></svg>
            </button>
        </div>
    </footer>

    <div id="share-modal" class="modal">
        <div class="modal-content">
            <button class="modal-close">&times;</button>
            <h3>Compartilhar</h3>
            <div class="share-options">
                <button class="share-btn" data-platform="facebook">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    Facebook
                </button>
                <button class="share-btn" data-platform="twitter">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                    Twitter
                </button>
                <button class="share-btn" data-platform="whatsapp">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                    WhatsApp
                </button>
                <button class="share-btn" id="btn-copy-link">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                    Copiar Link
                </button>
            </div>
            <div class="share-url">
                <input type="text" id="share-url-input" readonly value="<?= APP_URL ?>/view.php?slug=<?= $slug ?>">
                <button id="btn-copy-url">Copiar</button>
            </div>
        </div>
    </div>

    <div id="loading-overlay" class="loading-overlay">
        <div class="loading-spinner"></div>
        <p>Carregando livro...</p>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/turn.js/3/turn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    </script>
    <script src="js/viewer.js"></script>
    <script>
    var viewer = new FlipbookViewer({
        flipbookId: '#flipbook',
        pdfUrl: '<?= $pdfUrl ?>',
        shareUrl: '<?= APP_URL ?>/view.php?slug=<?= $slug ?>'
    });
    </script>
</body>
</html>

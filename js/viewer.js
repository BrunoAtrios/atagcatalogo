var FlipbookViewer = function(options) {
    var $flipbook = $(options.flipbookId);
    var pdfUrl = options.pdfUrl;
    var shareUrl = options.shareUrl || window.location.href;
    var pdfDoc = null;
    var totalPages = 0;
    var currentPage = 1;
    var bookWidth, bookHeight;
    var pagesRendered = 0;

    function calcSize() {
        var vw = $(window).width();
        var vh = $(window).height();
        var availW = vw - 160;
        var availH = vh - 140;
        var ratio = 0.7071;
        var w, h;

        if (vw < 768) {
            w = Math.min(availW, 500);
            h = w / ratio;
        } else if (availW / availH > ratio * 2) {
            h = Math.min(availH, 700);
            w = h * ratio * 2;
        } else {
            w = Math.min(availW, 1000);
            h = w / (ratio * 2);
        }

        bookWidth = Math.floor(w);
        bookHeight = Math.floor(h);
    }

    function updateUI(page) {
        currentPage = Math.max(1, Math.min(totalPages, page));
        $('#current-page').text(currentPage);
        $('#total-pages').text(totalPages);
        $('#page-info').text('Pagina ' + currentPage + ' de ' + totalPages);

        $('#page-dots .page-dot').removeClass('active');
        $('#page-dots .page-dot').eq(currentPage - 1).addClass('active');

        $('#btn-prev').css('opacity', currentPage <= 1 ? 0.3 : 1);
        $('#btn-next').css('opacity', currentPage >= totalPages ? 0.3 : 1);
        $('#btn-first, #btn-prev-bottom').prop('disabled', currentPage <= 1);
        $('#btn-last, #btn-next-bottom').prop('disabled', currentPage >= totalPages);
    }

    function renderPage(pageNum, callback) {
        pdfDoc.getPage(pageNum).then(function(page) {
            var pageRatio = page.getViewport({ scale: 1 }).width / page.getViewport({ scale: 1 }).height;
            var pageW, pageH;

            if (bookWidth / bookHeight > pageRatio * 2) {
                pageH = bookHeight;
                pageW = pageH * pageRatio;
            } else {
                pageW = bookWidth / 2;
                pageH = pageW / pageRatio;
            }

            var scale = pageW / page.getViewport({ scale: 1 }).width;
            var viewport = page.getViewport({ scale: scale });
            var canvas = document.createElement('canvas');
            var ctx = canvas.getContext('2d');

            canvas.width = viewport.width;
            canvas.height = viewport.height;

            var $pageDiv = $('<div class="page"><canvas></canvas></div>');
            $pageDiv.find('canvas').attr({
                width: viewport.width,
                height: viewport.height
            });

            page.render({
                canvasContext: ctx,
                viewport: viewport
            }).promise.then(function() {
                $pageDiv.find('canvas')[0].getContext('2d').drawImage(canvas, 0, 0);
                $pageDiv.addClass('page-' + pageNum);
                callback($pageDiv);
            }).catch(function(err) {
                callback($('<div class="page"><div style="padding:40px;text-align:center;"><p>Erro ao renderizar pagina ' + pageNum + '</p></div></div>'));
            });
        }).catch(function(err) {
            callback($('<div class="page"><div style="padding:40px;text-align:center;"><p>Erro ao carregar pagina ' + pageNum + '</p></div></div>'));
        });
    }

    function initTurnJs() {
        calcSize();

        if ($flipbook.data('turn')) {
            $flipbook.turn('destroy');
            $flipbook.empty();
        }

        var displayMode = $(window).width() < 768 ? 'single' : 'double';

        $flipbook.turn({
            width: bookWidth,
            height: bookHeight,
            autoCenter: true,
            display: displayMode,
            acceleration: true,
            gradients: true,
            elevation: 50,
            page: 1,
            when: {
                turning: function(e, page) { updateUI(page); },
                turned: function(e, page) { updateUI(page); }
            }
        });

        $flipbook.on('click', '.page', function(e) {
            var offset = $(this).offset();
            var x = e.pageX - offset.left;
            var w = $(this).width();
            if (x < w * 0.4 && currentPage > 1) {
                $flipbook.turn('previous');
            } else if (x > w * 0.6 && currentPage < totalPages) {
                $flipbook.turn('next');
            }
        });
    }

    function loadPdf() {
        pdfjsLib.getDocument(pdfUrl).promise.then(function(pdf) {
            pdfDoc = pdf;
            totalPages = pdf.numPages;
            $('#total-pages').text(totalPages);
            $('#page-info').text('Pagina 1 de ' + totalPages);
            $('#loading-overlay').find('p').text('Renderizando ' + totalPages + ' paginas...');

            var dotsHtml = '';
            for (var i = 0; i < totalPages; i++) {
                dotsHtml += '<button class="page-dot" data-page="' + (i + 1) + '"></button>';
            }
            $('#page-dots').html(dotsHtml);

            var batchSize = 4;
            var rendered = [];

            function renderBatch(startIdx) {
                var promises = [];
                var endIdx = Math.min(startIdx + batchSize, totalPages);

                for (var i = startIdx; i < endIdx; i++) {
                    (function(pageNum) {
                        promises.push(new Promise(function(resolve) {
                            renderPage(pageNum, function($pageDiv) {
                                rendered[pageNum - 1] = $pageDiv;
                                pagesRendered++;
                                var pct = Math.round((pagesRendered / totalPages) * 100);
                                $('#loading-overlay p').text('Renderizando paginas... ' + pct + '%');
                                resolve();
                            });
                        }));
                    })(i + 1);
                }

                Promise.all(promises).then(function() {
                    if (endIdx < totalPages) {
                        renderBatch(endIdx);
                    } else {
                        finishLoading();
                    }
                });
            }

            renderBatch(0);
        }).catch(function(err) {
            console.error('Erro ao carregar PDF:', err);
            $('#loading-overlay p').text('Erro ao carregar o PDF. Tente novamente.');
        });
    }

    function finishLoading() {
        for (var i = 0; i < totalPages; i++) {
            $flipbook.append(rendered[i]);
        }

        initTurnJs();

        setTimeout(function() {
            updateUI(1);
            $('#loading-overlay').addClass('hidden');
        }, 100);
    }

    function setupControls() {
        $('#btn-next, #btn-next-bottom').on('click', function() {
            if (currentPage < totalPages) $flipbook.turn('next');
        });

        $('#btn-prev, #btn-prev-bottom').on('click', function() {
            if (currentPage > 1) $flipbook.turn('previous');
        });

        $('#btn-first').on('click', function() {
            $flipbook.turn('page', 1);
        });

        $('#btn-last').on('click', function() {
            $flipbook.turn('page', totalPages);
        });

        $('#page-dots').on('click', '.page-dot', function() {
            var p = parseInt($(this).data('page'));
            $flipbook.turn('page', p);
        });

        $(document).on('keydown', function(e) {
            if (e.key === 'ArrowRight') {
                if (currentPage < totalPages) $flipbook.turn('next');
            } else if (e.key === 'ArrowLeft') {
                if (currentPage > 1) $flipbook.turn('previous');
            } else if (e.key === 'Home') {
                $flipbook.turn('page', 1);
                e.preventDefault();
            } else if (e.key === 'End') {
                $flipbook.turn('page', totalPages);
                e.preventDefault();
            }
        });

        $('#btn-fullscreen').on('click', function() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(function(){});
            } else {
                document.exitFullscreen();
            }
        });

        var $shareModal = $('#share-modal');
        $('#btn-share').on('click', function() {
            $('#share-url-input').val(shareUrl);
            $shareModal.addClass('active');
        });

        $('.modal-close').on('click', function() {
            $shareModal.removeClass('active');
        });

        $shareModal.on('click', function(e) {
            if (e.target === this) $shareModal.removeClass('active');
        });

        $('.share-btn').on('click', function() {
            var platform = $(this).data('platform');
            var url = encodeURIComponent(shareUrl);
            var text = encodeURIComponent('Confira este livro interativo!');
            var links = {
                facebook: 'https://www.facebook.com/sharer/sharer.php?u=' + url,
                twitter: 'https://twitter.com/intent/tweet?url=' + url + '&text=' + text,
                whatsapp: 'https://api.whatsapp.com/send?text=' + text + '%20' + url
            };
            if (links[platform]) {
                window.open(links[platform], '_blank', 'width=600,height=400');
            }
        });

        $('#btn-copy-link, #btn-copy-url').on('click', function() {
            var $input = $('#share-url-input');
            $input.select();
            navigator.clipboard.writeText($input.val()).then(function() {
                var $btn = $(this);
                var original = $btn.html();
                $btn.text('Copiado!');
                setTimeout(function() { $btn.text('Copiar'); }, 1500);
            }.bind(this));
        });
    }

    function setupResize() {
        var resizeTimeout;
        $(window).on('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(function() {
                if ($flipbook.data('turn')) {
                    currentPage = $flipbook.turn('page') || 1;
                    $flipbook.turn('destroy');
                    $flipbook.empty();
                    for (var i = 0; i < totalPages; i++) {
                        $flipbook.append(rendered[i]);
                    }
                    initTurnJs();
                    updateUI(currentPage);
                    $flipbook.turn('page', currentPage);
                }
            }, 300);
        });
    }

    loadPdf();
    setupControls();
    setupResize();
};

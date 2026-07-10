$(function () {
    var $flipbook = $('#flipbook');
    var $currentPage = $('#current-page');
    var $totalPages = $('#total-pages');
    var $zoomLevel = $('#zoom-level');
    var $pageDots = $('#page-dots');

    var total = $flipbook.children('.page').length;
    var current = 1;

    function pageNum(n) {
        return Math.max(1, Math.min(total, n));
    }

    function pageDisplay(n) {
        return n === 1 ? 'Capa' : n === total ? 'Contracapa' : n - 1;
    }

    $totalPages.text(total - 2);

    function updateUI(p) {
        current = pageNum(p);
        if (current === 1) {
            $currentPage.text('Capa');
        } else if (current === total) {
            $currentPage.text('Contracapa');
        } else {
            $currentPage.text(current - 1);
        }

        $pageDots.find('.page-dot').removeClass('active');
        $pageDots.find('.page-dot').eq(current - 1).addClass('active');

        $('#btn-prev').css('opacity', current <= 1 ? 0.3 : 1);
        $('#btn-next').css('opacity', current >= total ? 0.3 : 1);
        $('#btn-first, #btn-prev-bottom').prop('disabled', current <= 1);
        $('#btn-last, #btn-next-bottom').prop('disabled', current >= total);
    }

    var pageDotsHtml = '';
    for (var i = 0; i < total; i++) {
        pageDotsHtml += '<button class="page-dot" data-page="' + (i + 1) + '"></button>';
    }
    $pageDots.html(pageDotsHtml);

    var bookWidth, bookHeight;

    function calcSize() {
        var vw = $(window).width();
        var vh = $(window).height();
        var availW = vw - 160;
        var availH = vh - 140;

        var ratio = 0.7071;
        var w, h;

        if (availW / availH > ratio * 2) {
            h = Math.min(availH, 700);
            w = h * ratio * 2;
        } else {
            w = Math.min(availW, 1000);
            h = w / (ratio * 2);
        }

        if (vw < 768) {
            w = Math.min(availW, 500);
            h = w / ratio;
        }

        bookWidth = Math.floor(w);
        bookHeight = Math.floor(h);
    }

    function initFlipbook() {
        calcSize();

        if ($flipbook.data('turn')) {
            $flipbook.turn('destroy');
            $flipbook.empty();
            $flipbook.append($('.page'));
        }

        $flipbook.turn({
            width: bookWidth,
            height: bookHeight,
            autoCenter: true,
            display: $(window).width() < 768 ? 'single' : 'double',
            acceleration: true,
            gradients: true,
            elevation: 50,
            page: current,
            when: {
                turning: function (e, page) {
                    updateUI(page);
                },
                turned: function (e, page) {
                    updateUI(page);
                }
            }
        });
    }

    $flipbook.on('click', '.page', function (e) {
        var offset = $(this).offset();
        var x = e.pageX - offset.left;
        var w = $(this).width();
        if (x < w * 0.4 && current > 1) {
            $flipbook.turn('previous');
        } else if (x > w * 0.6 && current < total) {
            $flipbook.turn('next');
        }
    });

    $('#btn-next, #btn-next-bottom').on('click', function () {
        if (current < total) $flipbook.turn('next');
    });

    $('#btn-prev, #btn-prev-bottom').on('click', function () {
        if (current > 1) $flipbook.turn('previous');
    });

    $('#btn-first').on('click', function () {
        $flipbook.turn('page', 1);
    });

    $('#btn-last').on('click', function () {
        $flipbook.turn('page', total);
    });

    $pageDots.on('click', '.page-dot', function () {
        var p = parseInt($(this).data('page'));
        $flipbook.turn('page', p);
    });

    $(document).on('keydown', function (e) {
        if (e.key === 'ArrowRight') {
            if (current < total) $flipbook.turn('next');
        } else if (e.key === 'ArrowLeft') {
            if (current > 1) $flipbook.turn('previous');
        } else if (e.key === 'Home') {
            $flipbook.turn('page', 1);
            e.preventDefault();
        } else if (e.key === 'End') {
            $flipbook.turn('page', total);
            e.preventDefault();
        }
    });

    var zoom = 100;
    function applyZoom() {
        var scale = zoom / 100;
        $('#flipbook').css('transform', 'scale(' + scale + ')');
        $zoomLevel.text(zoom + '%');
    }

    $('#btn-zoom-in').on('click', function () {
        if (zoom < 200) { zoom += 10; applyZoom(); }
    });

    $('#btn-zoom-out').on('click', function () {
        if (zoom > 50) { zoom -= 10; applyZoom(); }
    });

    $('#btn-fullscreen').on('click', function () {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(function () {});
        } else {
            document.exitFullscreen();
        }
    });

    $('#btn-home').on('click', function () {
        $flipbook.turn('page', 1);
    });

    var $shareModal = $('#share-modal');
    $('#btn-share').on('click', function () {
        $('#share-url-input').val(window.location.href);
        $shareModal.addClass('active');
    });

    $('.modal-close').on('click', function () {
        $shareModal.removeClass('active');
    });

    $shareModal.on('click', function (e) {
        if (e.target === this) $shareModal.removeClass('active');
    });

    $('.share-btn').on('click', function () {
        var platform = $(this).data('platform');
        var url = encodeURIComponent(window.location.href);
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

    $('#btn-copy-link, #btn-copy-url').on('click', function () {
        var $input = $('#share-url-input');
        $input.select();
        document.execCommand('copy');
        var $btn = $(this);
        var originalHtml = $btn.html();
        $btn.text('Copiado!');
        setTimeout(function () {
            if ($btn.attr('id') === 'btn-copy-link') {
                $btn.html(originalHtml);
            } else {
                $btn.text('Copiar');
            }
        }, 1500);
    });

    updateUI(1);
    initFlipbook();

    var resizeTimeout;
    $(window).on('resize', function () {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function () {
            current = $flipbook.turn('page') || 1;
            var wasDouble = $(window).width() >= 768;
            initFlipbook();
        }, 250);
    });
});

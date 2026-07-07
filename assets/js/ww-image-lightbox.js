/* 2G-06R: 文章正文图片灯箱 —— 浮窗 + 放大/缩小(按钮/滚轮/双击/双指) + 拖动看细节 + 明显关闭按钮。
   纯本地实现,无远程库,无 jQuery 依赖。仅作用于 .entry-content 正文图片,不碰评论/头像/表情。 */
(function () {
    'use strict';
    var SVG = {
        plus:  '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>',
        minus: '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12h14"/></svg>',
        reset: '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 2.6-6.4L3 8"/><path d="M3 3v5h5"/></svg>',
        close: '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>'
    };
    var overlay = null, stage = null, imgEl = null;
    var scale = 1, tx = 0, ty = 0, MIN = 1, MAX = 6;
    var dragging = false, lastX = 0, lastY = 0, moved = false;
    var pinchDist = 0, pinchScale = 1;

    function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }
    function apply(anim) {
        if (!imgEl) { return; }
        imgEl.style.transition = anim ? 'transform .18s ease' : 'none';
        imgEl.style.transform = 'translate(' + tx + 'px,' + ty + 'px) scale(' + scale + ')';
        stage.classList.toggle('ww-lb-zoomed', scale > 1.01);
    }
    function reset(anim) { scale = 1; tx = 0; ty = 0; apply(anim); }
    function zoomTo(ns, anim) {
        ns = clamp(ns, MIN, MAX);
        if (ns <= 1.01) { reset(anim); return; }
        scale = ns; apply(anim);
    }

    function build() {
        if (overlay) { return; }
        overlay = document.createElement('div');
        overlay.className = 'ww-lb-overlay';
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.innerHTML =
            '<div class="ww-lb-stage"><img class="ww-lb-img" alt="" draggable="false"></div>' +
            '<div class="ww-lb-toolbar" role="toolbar" aria-label="图片控制 Image controls">' +
              '<button type="button" class="ww-lb-btn" data-act="out" title="缩小 ｜ Zoom out" aria-label="缩小 Zoom out">' + SVG.minus + '</button>' +
              '<button type="button" class="ww-lb-btn" data-act="reset" title="复位 ｜ Reset" aria-label="复位 Reset">' + SVG.reset + '</button>' +
              '<button type="button" class="ww-lb-btn" data-act="in" title="放大 ｜ Zoom in" aria-label="放大 Zoom in">' + SVG.plus + '</button>' +
            '</div>' +
            '<button type="button" class="ww-lb-close" data-act="close" title="关闭 ｜ Close" aria-label="关闭 Close">' + SVG.close + '</button>';
        document.body.appendChild(overlay);
        stage = overlay.querySelector('.ww-lb-stage');
        imgEl = overlay.querySelector('.ww-lb-img');
        bind();
    }

    function open(src, alt) {
        build();
        reset(false);
        imgEl.src = src; imgEl.alt = alt || '';
        overlay.classList.add('show');
        document.documentElement.classList.add('ww-lb-lock');
    }
    function close() {
        if (!overlay) { return; }
        overlay.classList.remove('show');
        document.documentElement.classList.remove('ww-lb-lock');
        setTimeout(function () { if (overlay && !overlay.classList.contains('show')) { imgEl.src = ''; reset(false); } }, 220);
    }

    function tdist(t) { var a = t[0], b = t[1]; return Math.hypot(a.clientX - b.clientX, a.clientY - b.clientY); }

    function bind() {
        overlay.addEventListener('click', function (e) {
            var b = e.target.closest && e.target.closest('[data-act]');
            if (b) {
                var a = b.getAttribute('data-act');
                if (a === 'close') { close(); }
                else if (a === 'in') { zoomTo(scale * 1.4, true); }
                else if (a === 'out') { zoomTo(scale / 1.4, true); }
                else if (a === 'reset') { reset(true); }
                e.stopPropagation();
                return;
            }
            if (e.target === overlay || e.target === stage) { if (!moved) { close(); } }
        });
        stage.addEventListener('wheel', function (e) {
            e.preventDefault();
            zoomTo(scale * (e.deltaY < 0 ? 1.12 : 1 / 1.12), false);
        }, { passive: false });
        imgEl.addEventListener('dblclick', function (e) {
            e.preventDefault();
            zoomTo(scale > 1.01 ? 1 : 2.5, true);
        });
        imgEl.addEventListener('pointerdown', function (e) {
            if (scale <= 1.01) { return; }
            dragging = true; moved = false; lastX = e.clientX; lastY = e.clientY;
            if (imgEl.setPointerCapture) { try { imgEl.setPointerCapture(e.pointerId); } catch (x) {} }
            stage.classList.add('ww-lb-grabbing');
        });
        imgEl.addEventListener('pointermove', function (e) {
            if (!dragging) { return; }
            var dx = e.clientX - lastX, dy = e.clientY - lastY;
            if (Math.abs(dx) + Math.abs(dy) > 2) { moved = true; }
            tx += dx; ty += dy; lastX = e.clientX; lastY = e.clientY; apply(false);
        });
        function endDrag() { dragging = false; stage.classList.remove('ww-lb-grabbing'); setTimeout(function () { moved = false; }, 30); }
        imgEl.addEventListener('pointerup', endDrag);
        imgEl.addEventListener('pointercancel', endDrag);
        stage.addEventListener('touchstart', function (e) {
            if (e.touches.length === 2) { pinchDist = tdist(e.touches); pinchScale = scale; }
        }, { passive: true });
        stage.addEventListener('touchmove', function (e) {
            if (e.touches.length === 2 && pinchDist > 0) {
                e.preventDefault();
                zoomTo(pinchScale * (tdist(e.touches) / pinchDist), false);
            }
        }, { passive: false });
        stage.addEventListener('touchend', function (e) { if (e.touches.length < 2) { pinchDist = 0; } });
        document.addEventListener('keydown', function (e) {
            if (!overlay || !overlay.classList.contains('show')) { return; }
            if (e.key === 'Escape') { close(); }
            else if (e.key === '+' || e.key === '=') { zoomTo(scale * 1.4, true); }
            else if (e.key === '-') { zoomTo(scale / 1.4, true); }
        });
    }

    function onClick(e) {
        var img = e.target;
        if (!img || img.tagName !== 'IMG') { return; }
        var inBody = img.closest && img.closest('.entry-content');
        var isCmt = img.classList.contains('comment_inline_img');   // 评论区 [img] 图片也用同一灯箱
        if (!inBody && !isCmt) { return; }
        if (img.closest('.ww-lb-overlay')) { return; }
        if (img.classList.contains('emoji')) { return; }
        var src = img.getAttribute('data-src') || img.currentSrc || img.src;
        var a = img.closest('a');
        if (a && a.getAttribute('href')) {
            var href = a.getAttribute('href');
            if (!/\.(jpe?g|png|gif|webp|bmp|svg|avif)(\?|#|$)/i.test(href)) { return; } // 链接指向非图片页 -> 放行导航
            src = href;
        }
        if (!src) { return; }
        e.preventDefault();
        open(src, img.getAttribute('alt'));
    }
    document.addEventListener('click', onClick, false);
})();

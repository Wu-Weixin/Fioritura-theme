/* ============================================================================
 * footer-signature.js — Stage 2G-03C-FOOTER-ONLY.
 * Live-updates the footer runtime counter (本站已在风雨中度过：X天 HH小时 MM分 SS秒).
 * Pure display: NO network, NO cookie, NO localStorage, NO tracking/fingerprint.
 * Singleton: reuses/clears any prior interval so PJAX page switches never stack
 * multiple setInterval (no acceleration). Silent no-op if the footer DOM is absent
 * (e.g. the home page, which has no footer).
 * ========================================================================== */
(function () {
    function pad(n) { return (n < 10 ? '0' : '') + n; }

    function render() {
        var el = document.getElementById('ww-runtime');
        if (!el) { return false; }
        var start = parseInt(el.getAttribute('data-start'), 10);
        if (!start) { return false; }
        var now = Math.floor(Date.now() / 1000);
        var s = now - start;
        if (s < 0) { s = 0; }
        var d = Math.floor(s / 86400),
            h = Math.floor((s % 86400) / 3600),
            m = Math.floor((s % 3600) / 60),
            sec = s % 60;
        el.textContent = d + '天 ' + pad(h) + '小时 ' + pad(m) + '分 ' + pad(sec) + '秒';
        return true;
    }

    function start() {
        // singleton: clear any previous interval before creating a new one
        if (window.__wwFooterTimer) { clearInterval(window.__wwFooterTimer); window.__wwFooterTimer = null; }
        if (!render()) { return; }            // no footer here (e.g. home) -> silent exit
        window.__wwFooterTimer = setInterval(render, 1000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
    // Sakura PJAX keeps #colophon (footer is outside #page), but re-sync defensively.
    try {
        if (window.jQuery) {
            window.jQuery(document).on('pjax:complete pjax:end', start);
        }
    } catch (e) {}
})();

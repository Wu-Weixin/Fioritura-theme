/* ============================================================================
 * footer-reveal.js — Stage 2G-03C-FOOTER-REVEAL.
 * Sakurairo-style "slide up from the bottom" reveal for the non-home footer.
 * ORIGINAL implementation (no Sakurairo code copied). Pure display:
 *   - adds .ww-footer-reveal-show to #colophon when scrolled near the page bottom,
 *     removes it when away — CSS animates opacity + translateY (in normal flow,
 *     NO fixed positioning, so the footer never covers content / is always reachable).
 *   - progressive enhancement: JS adds .ww-reveal-on; without JS the footer just
 *     shows normally (CSS hidden state only applies once .ww-reveal-on is present).
 *   - singleton: named handlers + teardown before re-init -> PJAX never stacks
 *     listeners / never accelerates. Silent no-op when #colophon is absent (home).
 *   - NO setInterval, NO cookie/localStorage, NO network, NO fingerprint.
 * ========================================================================== */
(function () {
    var THRESHOLD = 100;            // px from the bottom that triggers the reveal
    var colophon = null;
    var ticking = false;

    function nearBottom() {
        var scrollY = window.scrollY || window.pageYOffset || 0;
        var vh = window.innerHeight || document.documentElement.clientHeight;
        var docH = Math.max(
            document.body ? document.body.scrollHeight : 0,
            document.documentElement.scrollHeight
        );
        return (scrollY + vh) >= (docH - THRESHOLD);
    }

    function update() {
        ticking = false;
        if (!colophon) { return; }
        if (nearBottom()) { colophon.classList.add('ww-footer-reveal-show'); }
        else { colophon.classList.remove('ww-footer-reveal-show'); }
    }

    function onScroll() {
        if (!ticking) { ticking = true; window.requestAnimationFrame(update); }
    }

    function teardown() {
        window.removeEventListener('scroll', onScroll);
        window.removeEventListener('resize', onScroll);
    }

    function init() {
        teardown();                         // singleton: drop any prior listeners first
        colophon = document.getElementById('colophon');
        if (!colophon) { return; }          // home / no footer -> silent exit
        colophon.classList.add('ww-reveal-on');
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll, { passive: true });
        update();                           // evaluate immediately (handles short pages)
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    // Re-evaluate after full load (images/lazyload settle the final document height),
    // so the initial reveal state is correct even if it was computed too early.
    window.addEventListener('load', function () { if (colophon) { onScroll(); } });
    // Sakura PJAX keeps #colophon (outside #page); re-init to refresh state/listeners.
    try {
        if (window.jQuery) { window.jQuery(document).on('pjax:complete pjax:end', init); }
    } catch (e) {}
})();

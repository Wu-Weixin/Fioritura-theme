/* ============================================================================
 * ww-page-state.js — Stage 2G-04C. PJAX page-state machine.
 * Sakura PJAX swaps only #page; the footer #colophon shell and the 看板娘 (.prpr) live
 * OUTSIDE #page and persist across PJAX. This drives their per-page state by PATHNAME
 * (re-evaluated on every navigation incl PJAX), so home<->non-home no longer needs a
 * full reload:
 *   - HOME  -> hide #colophon (one-screen, no footer);  non-home -> show it.
 * No network, no cookie/localStorage, no eval. Idempotent; safe to call repeatedly.
 * (Scroll-lock is handled by home-scroll-lock.js; footer reveal by footer-reveal.js;
 *  Live2D singleton init by live2d-local.js — all already pathname/pjax-aware.)
 * ========================================================================== */
(function () {
    'use strict';
    function path() { return (location.pathname || '/').replace(/\/+$/, ''); }
    function isHome() { return path() === ''; }

    function apply() {
        var col = document.getElementById('colophon');
        if (col) {
            if (isHome()) { col.classList.add('ww-footer-hidden'); }
            else { col.classList.remove('ww-footer-hidden'); }
        }
    }
    window.wwApplyPageState = apply;

    if (document.readyState !== 'loading') { apply(); }
    else { document.addEventListener('DOMContentLoaded', apply); }
    window.addEventListener('load', apply);
    window.addEventListener('popstate', apply);
    if (window.jQuery) { window.jQuery(document).on('pjax:complete pjax:end ready', apply); }
    document.addEventListener('pjax:complete', apply);
    document.addEventListener('pjax:end', apply);
})();

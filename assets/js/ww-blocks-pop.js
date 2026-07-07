/* ============================================================================
 * ww-blocks-pop.js — 2G-06B: QQ-style pop-in for 正文块 / 条目块. Above-the-fold
 * blocks animate in on load; below-the-fold ones pop as they scroll into view
 * (IntersectionObserver). Self-cleans classes on animationend so hover/transform
 * keep working. No-JS / reduced-motion => blocks are just normally visible. PJAX-safe.
 * ========================================================================== */
(function () {
    'use strict';
    try { if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; } } catch (e) {}
    var SEL = '#content article.post:not(.post-list), #content article.page, .ww-fl-c-main, #comments .commentwrap > li, .link-item';
    var hasIO = 'IntersectionObserver' in window;
    function show(el) {
        el.classList.remove('ww-pop');
        el.classList.add('ww-pop-show');
        el.addEventListener('animationend', function () { el.classList.remove('ww-pop-show'); }, { once: true });
    }
    var io = hasIO ? new IntersectionObserver(function (entries) {
        entries.forEach(function (e) { if (e.isIntersecting) { show(e.target); io.unobserve(e.target); } });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' }) : null;
    function run() {
        var vh = window.innerHeight || document.documentElement.clientHeight || 0;
        var els = document.querySelectorAll(SEL);
        for (var i = 0; i < els.length; i++) {
            var el = els[i];
            if (el.__wwPop) { continue; } el.__wwPop = 1;
            var r = el.getBoundingClientRect();
            var inView = r.top < vh * 0.92 && r.bottom > 0;
            if (inView || !io) { show(el); }            // animate immediately (no lingering hidden state)
            else { el.classList.add('ww-pop'); io.observe(el); }
        }
    }
    if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', run); } else { run(); }
    if (window.jQuery) { try { jQuery(document).on('pjax:end pjax:complete', function () { setTimeout(run, 60); }); } catch (e) {} }
})();

/* ============================================================================
 * home-link-fullreload.js — keep selected page-scoped routes OUT of PJAX.
 * It ONLY ever touches real same-tab, same-host page links. It explicitly ignores: non-left clicks,
 * modified clicks, target=_blank/new, download links, empty/#, javascript:, mailto:, tel:, and
 * same-page hash links — so the search icon, dropdown toggles and theme controls are never hijacked.
 * Handle name kept (ww-home-link-fullreload) so the existing enqueue stays valid.
 * ========================================================================== */
(function () {
    'use strict';
    function norm(p) { return (p || '').replace(/\/+$/, ''); }
    function isArticlePath(p) {
        // 日期型固定链接 /年/月/日/名 = 单篇文章;整页加载,让播放器/图片灯箱/评论(IP图标/图片尺寸)等文章资源都正常加载
        return /^\/\d{4}\/\d{2}\/\d{2}\//.test(p || '');
    }
    function isBoardPath(p) { p = norm(p); return p === '/link'; }   // 2G-05C-FIX7M: /link/ board full-loads (assets are page-scoped)
    function isBioPath(p) { p = norm(p); return p === '/biography'; }   // 2G-06B: biography full-loads so BotUI (Vue+botui) + DOMContentLoaded run
    function isContactPath(p) { p = norm(p); return p === '/contact'; }   // 2G-06U: /contact/ full-loads so its page-scoped ww-contact.css/js load (PJAX never carries head assets)
    function isHomePath(p) { p = norm(p); return p === '' || p === '/index.php'; }   // 2G-06B: home switcher lives in the footer (not PJAX-swapped) -> full-load in/out of home
    function onBoardPage() {
        try { if (document.body && document.body.className.indexOf('page-id-354') !== -1) { return true; } } catch (e) {}
        return isBoardPath(location.pathname);
    }
    function onBioPage() {
        try { if (document.body && document.body.className.indexOf('page-id-23') !== -1) { return true; } } catch (e) {}
        return isBioPath(location.pathname);
    }
    function onContactPage() {
        return isContactPath(location.pathname);
    }
    function onHomePage() {
        try { if (document.body && document.body.className.indexOf('home') !== -1) { return true; } } catch (e) {}
        return isHomePath(location.pathname);
    }
    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) { return; }
        var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
        if (!a) { return; }
        if (a.hasAttribute('download')) { return; }
        if (a.target && a.target !== '' && a.target !== '_self') { return; }
        var raw = a.getAttribute('href');
        if (!raw) { return; }
        var low = raw.trim().toLowerCase();
        if (low === '' || low.charAt(0) === '#' ||
            low.indexOf('javascript:') === 0 || low.indexOf('mailto:') === 0 ||
            low.indexOf('tel:') === 0) { return; }                       // not a page navigation
        var url;
        try { url = new URL(a.href, location.href); } catch (_) { return; }
        if (url.protocol !== 'http:' && url.protocol !== 'https:') { return; }
        if (url.hostname !== location.hostname) { return; }              // external -> leave alone
        if (url.pathname === location.pathname && url.hash) { return; }  // same-page anchor -> leave alone
        if (isArticlePath(url.pathname) || isBoardPath(url.pathname) || onBoardPage() || isBioPath(url.pathname) || onBioPage() || isContactPath(url.pathname) || onContactPage() || isHomePath(url.pathname) || onHomePage()) {
            e.preventDefault();
            e.stopImmediatePropagation();                                // beat any PJAX delegated handler
            window.location.href = a.href;
        }
    }, true);                                                            // capture phase
})();

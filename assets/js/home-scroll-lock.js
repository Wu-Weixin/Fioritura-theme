/* ============================================================================
   home-scroll-lock.js  (Stage 2F-RESET, Part 7)
   Owner requirement: the HOME page is a non-scrollable one-screen cover; every
   other page scrolls normally.

   THE BUG THIS FIXES: Sakura uses PJAX (jquery.pjax, container #page). A server-
   side body class (is_front_page) is set once at full load and then PERSISTS when
   PJAX swaps only #page — so navigating Home -> /biography/ left the home lock on
   the <body>, making the section page feel frozen. Here the lock is driven purely
   by PATHNAME and re-evaluated on every navigation, including PJAX completion.

   syncHomeScrollLock():
     - isHome() == pathname is exactly "/" (the one-screen blog-index cover).
       /page/2/ and all section pages are NOT home -> unlocked -> scrollable.
     - home  -> add  ww-home-locked to <html> AND <body>
     - !home -> remove it from both.
   Only toggles OUR class; never writes inline overflow, so it CANNOT interfere
   with Sakura's search-modal overflow lock (which manages its own inline style).
   Bound to: DOMContentLoaded, load, popstate, and jQuery pjax:complete/pjax:end.
   ============================================================================ */
(function () {
    'use strict';
    var LOCK = 'ww-home-locked';

    function isHome() {
        // strip trailing slashes; home is the site root path only
        var p = (location.pathname || '/').replace(/\/+$/, '');
        // 搜索页 /?s= 的 pathname 也是 '/',必须排除,否则搜索结果被误当首页锁定
        return p === '' && !/[?&]s=/.test(location.search);
    }
    function syncHomeScrollLock() {
        var html = document.documentElement, body = document.body;
        if (!html || !body) { return; }
        if (isHome()) {
            html.classList.add(LOCK);
            body.classList.add(LOCK);
        } else {
            html.classList.remove(LOCK);
            body.classList.remove(LOCK);
            // We never set inline overflow ourselves; the lock is class-driven.
            // So there is nothing of ours to clean here, and we deliberately do
            // NOT touch any inline overflow that the search modal may have set.
        }
    }
    // expose for diagnostics / manual calls
    window.syncHomeScrollLock = syncHomeScrollLock;

    if (document.readyState !== 'loading') { syncHomeScrollLock(); }
    else { document.addEventListener('DOMContentLoaded', syncHomeScrollLock); }
    window.addEventListener('load', syncHomeScrollLock);
    window.addEventListener('popstate', syncHomeScrollLock);

    // Sakura fires jQuery events on document after PJAX. Hook the real callbacks.
    if (window.jQuery) {
        window.jQuery(document).on('pjax:complete pjax:end ready', syncHomeScrollLock);
    }
    // vanilla fallback in case a non-jQuery pjax dispatches a DOM event
    document.addEventListener('pjax:complete', syncHomeScrollLock);
    document.addEventListener('pjax:end', syncHomeScrollLock);
})();

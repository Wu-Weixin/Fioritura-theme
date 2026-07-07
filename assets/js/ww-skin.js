/* ============================================================================
 * ww-skin.js — controller for the Sakurairo-style theme switcher (local). v2.
 * ONE skin choice: day(default) | night | music | sakura | dots | pastoral
 *   - sun(day)   = light, NO background pattern  (this is the "no background")
 *   - moon(night)= dark,  NO background pattern
 *   - a pattern  = light + that tiled background
 * Plus an independent Font: sans(default) | serif.
     * Persisted in cookies (1y). Background is a fixed full-viewport layer; on the HOME
     * one-screen (its own wallpaper covers it) the pattern is NOT applied — but the
     * cookie still remembers it for normal pages.
 * Uses its own .ww-skin-btn buttons (not .menu-list), so the clean app never conflicts.
 * ========================================================================== */
(function () {
    'use strict';
    var DOC = document, $ = window.jQuery;
    var PATTERNS = ['music', 'sakura', 'dots', 'pastoral'];

    function getCookie(n) { var m = DOC.cookie.match('(^|;)\\s*' + n + '\\s*=\\s*([^;]+)'); return m ? decodeURIComponent(m.pop()) : ''; }
    function setCookie(n, v) { try { var d = new Date(); d.setTime(d.getTime() + 365 * 86400000); DOC.cookie = n + '=' + encodeURIComponent(v) + ';expires=' + d.toUTCString() + ';path=/'; } catch (e) {} }

    function skipPattern() {
        var b = DOC.body;
        var p = (location.pathname || '/').replace(/\/+$/, '');
        return p === '';   // home one-screen (its own wallpaper covers any pattern)
    }
    function ensureLayer() {
        var l = DOC.querySelector('.ww-skin-bg-layer');
        if (!l) { l = DOC.createElement('div'); l.className = 'ww-skin-bg-layer'; l.setAttribute('aria-hidden', 'true'); DOC.body.insertBefore(l, DOC.body.firstChild); }
        return l;
    }
    function markActive(group, val) {
        var btns = DOC.querySelectorAll('.ww-skin-btn[data-group="' + group + '"]');
        for (var i = 0; i < btns.length; i++) { btns[i].classList.toggle('active', btns[i].getAttribute('data-val') === val); }
    }

    function applySkin(skin, persist) {
        if (PATTERNS.indexOf(skin) < 0 && skin !== 'night') { skin = 'day'; }
        var b = DOC.body, h = DOC.documentElement;
        b.classList.remove('dark');
        for (var i = 0; i < PATTERNS.length; i++) { b.classList.remove('ww-bg-' + PATTERNS[i]); }
        h.style.background = '';
        ensureLayer();
        if (skin === 'night') { b.classList.add('dark'); h.style.background = '#31363b'; }
        else if (PATTERNS.indexOf(skin) >= 0 && !skipPattern()) { b.classList.add('ww-bg-' + skin); }
        if (persist !== false) { setCookie('ww_skin', skin); setCookie('dark', skin === 'night' ? '1' : '0'); }
        markActive('skin', skin);   // highlight the chosen skin even where the pattern is not painted
    }
    function applyFont(font, persist) {
        font = (font === 'serif') ? 'serif' : 'sans';
        DOC.body.classList.toggle('ww-font-serif', font === 'serif');
        if (persist !== false) { setCookie('ww_font', font); }
        markActive('font', font);
    }

    function applyAll() { applySkin(getCookie('ww_skin') || 'music', false); applyFont(getCookie('ww_font') || 'sans', false); }

    function onClick(t) {
        var g = t.getAttribute('data-group'), v = t.getAttribute('data-val');
        if (g === 'skin') { applySkin(v, true); }
        else if (g === 'font') { applyFont(v, true); }
        var menu = DOC.querySelector('.skin-menu'); if (menu) { menu.classList.remove('show'); }
    }
    function bind() {
        if (DOC.body.__wwSkinBound) { return; } DOC.body.__wwSkinBound = true;
        DOC.addEventListener('click', function (e) { var t = e.target && e.target.closest ? e.target.closest('.ww-skin-btn') : null; if (t) { e.preventDefault(); onClick(t); } }, false);
        DOC.addEventListener('keydown', function (e) { if (e.key !== 'Enter' && e.key !== ' ') { return; } var t = e.target && e.target.closest ? e.target.closest('.ww-skin-btn') : null; if (t) { e.preventDefault(); onClick(t); } }, false);
    }

    function init() { bind(); applyAll(); }
    if (DOC.readyState === 'loading') { DOC.addEventListener('DOMContentLoaded', init); } else { init(); }
    window.addEventListener('load', function () { setTimeout(applyAll, 150); });   // re-assert after the clean app's ~100ms auto-init
    if ($) { try { $(DOC).on('pjax:end pjax:complete', applyAll); } catch (e) {} }
})();

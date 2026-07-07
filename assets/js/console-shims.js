/* ============================================================================
   console-shims.js  (Stage 2F-CONSOLE-CLEAN, hardened in 2G-04E)
   Head shims that stop Sakura runtime errors WITHOUT restoring DOM/feature.

   A) IntersectionObserver.observe(null) guard (one-screen home has no .footer-device).

   B) addComment.I — Sakura sakura-app.js:413 calls addComment.I("content") in the
      skin-switcher. WP core comment-reply.js (async, only on comment pages) sets
      window.addComment to a function that has .moveForm/.cancelReply but NO .I, so the
      call throws "addComment.I is not a function" — intermittently on refresh, and
      reliably when re-applied on pjax:complete. Old shim only stubbed when addComment
      was undefined, so once WP's async script replaced it, .I was lost.
      FIX: install an accessor (getter/setter) on window.addComment whose SETTER patches
      ANY assigned value to always carry a working .I (getElementById) while preserving the
      real .moveForm/.cancelReply, and whose GETTER returns that patched object. So whoever
      assigns addComment (WP async, pjax, refresh, any order), .I always exists. Reply
      threading is untouched (we never replace moveForm when a real one is present).
      Loaded in <head> -> the accessor is in place before WP's footer/async comment-reply.
   ============================================================================ */
(function () {
    'use strict';

    /* A) IntersectionObserver.observe null/invalid-target guard */
    try {
        if (typeof IntersectionObserver !== 'undefined' &&
            IntersectionObserver.prototype && IntersectionObserver.prototype.observe) {
            var _observe = IntersectionObserver.prototype.observe;
            IntersectionObserver.prototype.observe = function (target) {
                if (!(target instanceof Element)) { return; }
                return _observe.apply(this, arguments);
            };
        }
    } catch (e) { if (window.console) { console.warn('io-shim skipped', e); } }

    /* B) addComment.I always present (preserve real moveForm/cancelReply) */
    function patchAC(o) {
        if (o === null || (typeof o !== 'object' && typeof o !== 'function')) { o = {}; }
        try {
            if (typeof o.I !== 'function') {
                o.I = function (id) { return document.getElementById(id); };
            }
            if (typeof o.moveForm !== 'function') { o.moveForm = function () { return false; }; }
            if (typeof o.cancelReply !== 'function') { o.cancelReply = function () { return false; }; }
        } catch (e) {}
        return o;
    }

    try {
        var _ac = patchAC(window.addComment);
        Object.defineProperty(window, 'addComment', {
            configurable: true,
            enumerable: true,
            get: function () { return _ac; },
            set: function (v) { _ac = patchAC(v); }   // WP/async/pjax assign -> re-add .I, keep moveForm
        });
    } catch (e) {
        // Fallback if defineProperty unavailable: at least ensure a stub now.
        window.addComment = patchAC(window.addComment);
    }

    // Belt-and-suspenders: re-ensure across lifecycle / PJAX (in case of unusual reassignments).
    function ensureAddCommentShim() {
        try { window.addComment = patchAC(window.addComment); } catch (e) {}
    }
    if (document.addEventListener) {
        document.addEventListener('DOMContentLoaded', ensureAddCommentShim);
    }
    window.addEventListener('load', ensureAddCommentShim);
    // jQuery may not exist yet in <head>; bind pjax handlers once it does (after footer parse).
    document.addEventListener('DOMContentLoaded', function () {
        try {
            if (window.jQuery) {
                window.jQuery(document).on('pjax:send pjax:complete pjax:end ready', ensureAddCommentShim);
            }
        } catch (e) {}
    });
    window.ensureAddCommentShim = ensureAddCommentShim;
})();

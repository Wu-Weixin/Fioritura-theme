/* ============================================================================
 * avatar-local-fallback.js — Stage 2G-04D/E, DOWNGRADED in 2G-04H (source-cut).
 * The MAIN fix is the source-cut: the child-local clean sakura-app (getqqinfo) no longer calls
 * get_gravatar() and no longer hits the qqinfo route, so nothing builds s3/gravatar/d41d8 URLs.
 * This file is therefore reduced to a tiny LOCAL-default helper (NO MutationObserver, NO DOM
 * scrubber, NO post-request scrub): it sets window.get_gravatar -> local default svg and forces
 * Poi.gravatar_url -> local base, re-asserted after PJAX. qlogo untouched. It is NOT the primary
 * fix — just defence-in-depth in case any third-party code calls get_gravatar.
 * No cookie, no localStorage, no network.
 * ========================================================================== */
(function () {
    var CFG = window.wwAvatarFB || {};
    var DEF = CFG.def || '/wp-content/themes/Fioritura/assets/avatars/avatar-default.svg';
    var BASE = CFG.base || '';

    function apply() {
        try { window.get_gravatar = function () { return DEF; }; } catch (e) {}
        try { if (window.Poi && typeof window.Poi === 'object' && BASE) { window.Poi.gravatar_url = BASE; } } catch (e) {}
    }
    apply();

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', apply);
    } else {
        apply();
    }
    window.addEventListener('load', apply);
    try {
        var $ = window.jQuery;
        if ($) { $(document).on('pjax:complete pjax:end', apply); }
    } catch (e) {}
})();

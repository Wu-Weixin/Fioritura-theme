/* ============================================================================
   mobile-nav-fix.js  (Stage 2F-HOME-ONLY-REPAIR-D)
   Makes the mobile hamburger (.iconflat) reliably open/close the #mo-nav drawer.

   Diagnosis: every required piece is present server-side — the .openNav bar +
   .iconflat + #mo-nav drawer DOM (home footer-front.php and non-home footer.php),
   the 990 .open state CSS (#main-container.open / #mo-nav.open / .openNav.open),
   and sakura-app.js which defines Siren.MN() ($('.iconflat').on('click', ...) ->
   toggleClass 'open' + body 'navOpen') and calls it in $(function(){...}). Yet the
   tap did nothing, i.e. the theme's click binding was not reliably in effect at
   runtime. This installs EXACTLY the theme's toggle as the SOLE .iconflat handler.

   Safety: enqueued with a dependency on 'app' (sakura-app.js) so this runs AFTER
   Siren.MN(); it calls .off('click') first so there is never a double toggle, and
   re-applies on window load and after PJAX. It does NOT touch the menu DOM/CSS, the
   mobile logo, the hero, the home footer, or the 990px rules. Toggle is copied
   verbatim from sakura-app.js Siren.MN. The theme's MNH() (auto-close on PJAX
   navigation) is a separate function and is left intact.
   ============================================================================ */
(function ($) {
    if (!$) { return; }
    function toggle() {
        $('body').toggleClass('navOpen');
        $('#main-container,#mo-nav,.openNav').toggleClass('open');
    }
    function rebind() {
        // remove any existing direct click handler on .iconflat (incl. the theme's)
        // and install ours as the single source of truth -> no double-toggle.
        $('.iconflat').off('click').on('click', toggle);
    }
    $(rebind);                                          // after 'app' dep -> after Siren.MN()
    $(window).on('load', rebind);                       // after all ready callbacks
    $(document).on('pjax:complete pjax:end', rebind);   // re-assert after PJAX
})(window.jQuery);

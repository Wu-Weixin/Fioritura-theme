/* ============================================================================
   hero-typing.js  (Stage 2F-HOME-ONLY-REPAIR-B, Fix C)
   The two sequenced hero effects on .center-text: (1) TYPE the title out
   char-by-char with a blinking "|" cursor, then (2) add the GLITCH.

   SOURCE: old-site (prod) js/sakura-app.js typing() (lines 2226-2240):
     var t=$('.center-text'); var title=t.attr('data-text'); typing();
     function typing(){ if(i<=title.length){ t.html(title.slice(0,i++)+'<span class="typing">|</span>');
       timer=setTimeout('typing()',200);} else { clearTimeout(timer); t.addClass('glitch is-glitching'); } }

   WHY the previous version displayed abnormally: it ran against the clean PARENT
   imgbox markup (static "HI, MUSICIAN" + glitch already rendered), so it had to
   removeClass('glitch') and reset innerHTML -> a visible flash/retype after the
   text had already shown. Now the child imgbox (layouts/imgbox.php) ships the
   OLD-SITE markup (empty <h1> + cursor, NO static text, NO glitch), so typing
   starts clean with NO flash and we only ADD glitch at the end (faithful to prod).

   Hardening: runs ONLY on the home (pathname '/'); never initialises on non-home;
   clears any prior timer so PJAX returns to home re-init ONCE without stacking.
   ============================================================================ */
(function () {
    'use strict';
    var timer = null;

    function isHome() {
        return (location.pathname || '/').replace(/\/+$/, '') === '';
    }
    function initHeroTyping() {
        if (!isHome()) { return; }                 // home only
        if (timer) { clearTimeout(timer); timer = null; } // no stacking on re-init
        var el = document.querySelector('.center-text');
        if (!el) { return; }
        var title = el.getAttribute('data-text');
        if (!title) { return; }
        el.classList.remove('glitch', 'is-glitching'); // ensure a clean start on re-init
        var i = 0;
        (function typing() {
            if (i <= title.length) {
                el.innerHTML = title.slice(0, i++) + '<span class="typing">|</span>';
                timer = setTimeout(typing, 200);
            } else {
                clearTimeout(timer); timer = null;
                el.classList.add('glitch', 'is-glitching'); // effect 2 after typing
            }
        })();
    }
    window.wwInitHeroTyping = initHeroTyping;

    if (document.readyState !== 'loading') { initHeroTyping(); }
    else { document.addEventListener('DOMContentLoaded', initHeroTyping); }
    // re-init only when PJAX/popstate lands back on the home; non-home returns early
    if (window.jQuery) { window.jQuery(document).on('pjax:complete pjax:end', initHeroTyping); }
    window.addEventListener('popstate', initHeroTyping);
})();

/* ww-music-loader.js — show bouncing music notes during navigation instead of the orange bar.
 * Hooks Siren/jQuery-pjax events (pjax:send/complete) + beforeunload (full-reload pages). */
(function () {
  'use strict';
  var el, t;
  function ensure() {
    if (el) { return el; }
    el = document.createElement('div');
    el.className = 'ww-mloader';
    el.setAttribute('aria-hidden', 'true');
    el.innerHTML = '<span class="n">♪</span><span class="n">♫</span><span class="n">♩</span>';
    (document.body || document.documentElement).appendChild(el);
    return el;
  }
  function show() { clearTimeout(t); ensure().classList.add('show'); t = setTimeout(hide, 12000); }
  function hide() { clearTimeout(t); if (el) { el.classList.remove('show'); } }
  if (window.jQuery) {
    window.jQuery(document)
      .on('pjax:send pjax:start', show)
      .on('pjax:complete pjax:end pjax:success pjax:error pjax:timeout', hide);
  }
  window.addEventListener('beforeunload', show);   // full-page nav (bio/link/contact) - show during the wait
  window.addEventListener('pageshow', hide);       // back/forward cache
  if (document.readyState !== 'loading') { hide(); } else { document.addEventListener('DOMContentLoaded', hide); }
})();

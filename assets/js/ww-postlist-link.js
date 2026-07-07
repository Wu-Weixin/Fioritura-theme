/* ww-postlist-link.js — click anywhere on a post-list card to open the post.
 * DELEGATED on document (robust: works for PJAX-added content, no per-card timing issues).
 * Real inner links/buttons/inputs still work. */
(function () {
  'use strict';
  document.addEventListener('click', function (e) {
    if (e.target.closest('a[href], button, input, textarea, label, select')) { return; }
    var card = e.target.closest('#content article.post.post-list');
    if (!card) { return; }
    var a = card.querySelector('.entry-title a[href]');
    if (a && a.getAttribute('href')) { window.location.href = a.getAttribute('href'); }
  }, false);
  function mark() {
    var c = document.querySelectorAll('#content article.post.post-list');
    for (var i = 0; i < c.length; i++) { c[i].style.cursor = 'pointer'; }
  }
  if (document.readyState !== 'loading') { mark(); } else { document.addEventListener('DOMContentLoaded', mark); }
  document.addEventListener('pjax:complete', mark);
  document.addEventListener('pjax:end', mark);
})();

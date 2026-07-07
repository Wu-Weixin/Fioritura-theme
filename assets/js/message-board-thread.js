/* ============================================================================
 * message-board-thread.js — Stage 2G-05C-FIX7M (/link/ only).
 * Thread cards: collapse each main comment's replies (<ul class="children">) by default and inject a
 * compact icon toggle ("💬 N replies"). Front-end only, NO DB change. NO-JS fallback: the CSS leaves
 * replies visible, so if this script never runs the replies are still readable. Vanilla JS.
 * ========================================================================== */
(function () {
    function directChild(li, tag) {
        for (var i = 0; i < li.children.length; i++) {
            if (li.children[i].nodeName === tag && li.children[i].className.indexOf('children') !== -1) { return li.children[i]; }
        }
        return null;
    }
    function init() {
        var list = document.querySelector('.ww-fl-list');
        if (!list) { return; }
        var tops = list.children;
        for (var i = 0; i < tops.length; i++) {
            var li = tops[i];
            if (li.nodeName !== 'LI') { continue; }
            if (li.getAttribute('data-thread') === '1') { continue; }
            var kids = directChild(li, 'UL');
            if (!kids) { continue; }
            li.setAttribute('data-thread', '1');
            var n = kids.querySelectorAll('li').length;
            kids.classList.add('ww-fl-replies');
            kids.style.display = 'none';
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ww-fl-toggle';
            btn.setAttribute('aria-expanded', 'false');
            btn.innerHTML = '<span class="ww-fl-toggle-ic">💬</span> <span class="ww-fl-toggle-n">' + n + '</span>'
                          + '<span class="ww-fl-toggle-tx"> ' + (n > 1 ? 'replies' : 'reply') + '</span>';
            (function (k, b) {
                b.addEventListener('click', function () {
                    var open = k.style.display !== 'none';
                    k.style.display = open ? 'none' : '';
                    b.setAttribute('aria-expanded', open ? 'false' : 'true');
                    if (open) { b.classList.remove('open'); } else { b.classList.add('open'); }
                }, false);
            })(kids, btn);
            kids.parentNode.insertBefore(btn, kids);
        }
    }
    if (document.addEventListener) { document.addEventListener('DOMContentLoaded', init, false); }
    init();
    if (window.jQuery) { try { window.jQuery(document).on('pjax:complete pjax:end', init); } catch (e) {} }
})();

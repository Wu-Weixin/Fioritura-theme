/* emote-panel.js — ARTICLE/page comment emote popup: tab switch (bilibili / 颜文字) + kaomoji insert.
 * Board (/link/) has the same logic in message-board.js; scopes are mutually exclusive so no double-bind.
 * bilibili cells keep the app's grin() onclick; kaomoji insert the literal text at the caret in #comment. */
(function () {
    function insertAtCaret(text) {
        var ta = document.getElementById('comment');
        if (!ta) { return; }
        var s = typeof ta.selectionStart === 'number' ? ta.selectionStart : ta.value.length;
        var e = typeof ta.selectionEnd === 'number' ? ta.selectionEnd : ta.value.length;
        ta.value = ta.value.slice(0, s) + text + ta.value.slice(e);
        ta.focus();
        var pos = s + text.length;
        try { ta.selectionStart = ta.selectionEnd = pos; } catch (x) {}
    }
    document.addEventListener('click', function (ev) {
        var tab = ev.target.closest && ev.target.closest('.ww-emo-tab');
        if (tab) {
            ev.preventDefault();
            var box = tab.closest('.emotion-box');
            if (!box) { return; }
            var key = tab.getAttribute('data-tab');
            box.querySelectorAll('.ww-emo-tab').forEach(function (t) { t.classList.toggle('active', t === tab); });
            box.querySelectorAll('.ww-emo-panel').forEach(function (p) { p.style.display = (p.getAttribute('data-tab') === key) ? '' : 'none'; });
            return;
        }
        var kao = ev.target.closest && ev.target.closest('.ww-kao');
        if (kao) { ev.preventDefault(); insertAtCaret(kao.getAttribute('data-kao') || kao.textContent); }
    });
    document.addEventListener('keydown', function (ev) {
        if (ev.key !== 'Enter' && ev.key !== ' ') { return; }
        var kao = ev.target.closest && ev.target.closest('.ww-kao');
        if (kao) { ev.preventDefault(); insertAtCaret(kao.getAttribute('data-kao') || kao.textContent); }
    });
})();

/* ============================================================================
 * message-board.js — Stage 2G-05C-FIX7K.
 * /link/ message board: kill the legacy QQ-avatar cookie-revival chain.
 *
 * The old link-qq-avatar.js / clean-app getqqinfo() wrote and re-read these app
 * cookies to rebuild a q1.qlogo.cn avatar into `.comment-user-avatar`. The new
 * comment form (.ww-comment-form) has NO such avatar DOM, but stale cookies could
 * still prefill fields, so we proactively DELETE them on the front end only.
 *
 * SCOPE: only these app cookies are cleared. WordPress auth/login cookies
 * (wordpress_*, wordpress_logged_in_*, wp-settings*, comment_author_*) are NEVER
 * touched. No network, no localStorage, no external request. Vanilla JS.
 * ========================================================================== */
(function () {
    var STALE = ['user_qq', 'user_qq_email', 'user_author', 'user_email', 'user_url'];

    function expire(name) {
        try {
            // path=/ matches how link-qq-avatar.js wrote them; expire in the past.
            document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
            document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; domain=' + location.hostname;
        } catch (e) {}
    }

    function clearStale() {
        for (var i = 0; i < STALE.length; i++) { expire(STALE[i]); }
    }

    clearStale();
    if (document.addEventListener) {
        document.addEventListener('DOMContentLoaded', clearStale, false);
    }
    // Sakura PJAX swaps #page; re-run after a board navigation so cookies never linger.
    if (window.jQuery) {
        try { window.jQuery(document).on('pjax:complete pjax:end', clearStale); } catch (e) {}
    }
})();


/* 2G(emote): emote popup tab switch (bilibili / 颜文字) + kaomoji insert. Delegated so it survives PJAX.
 * bilibili cells keep the parent grin() onclick ({{name}} -> localized on display); kaomoji insert the
 * literal text at the caret in #comment. */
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
        var up = ev.target.closest && ev.target.closest('.ww-fl-upload');
        if (up) {
            ev.preventDefault();
            // #upload-img-file is injected after #submit by the app's add_upload_tips() (SM.MS pipeline).
            var fi = document.getElementById('upload-img-file');
            if (fi) { fi.click(); }
            else { if (window.addComment && addComment.createButterbar) { addComment.createButterbar('上传组件加载中,请稍候重试<br>Uploader is loading, try again'); } }
            return;
        }
        var kao = ev.target.closest && ev.target.closest('.ww-kao');
        if (kao) { ev.preventDefault(); insertAtCaret(kao.getAttribute('data-kao') || kao.textContent); }
    });
    document.addEventListener('keydown', function (ev) {
        if (ev.key !== 'Enter' && ev.key !== ' ') { return; }
        var up = ev.target.closest && ev.target.closest('.ww-fl-upload');
        if (up) {
            ev.preventDefault();
            // #upload-img-file is injected after #submit by the app's add_upload_tips() (SM.MS pipeline).
            var fi = document.getElementById('upload-img-file');
            if (fi) { fi.click(); }
            else { if (window.addComment && addComment.createButterbar) { addComment.createButterbar('上传组件加载中,请稍候重试<br>Uploader is loading, try again'); } }
            return;
        }
        var kao = ev.target.closest && ev.target.closest('.ww-kao');
        if (kao) { ev.preventDefault(); insertAtCaret(kao.getAttribute('data-kao') || kao.textContent); }
    });
})();


/* 2G-06Q: tidyUpload 删除 —— 父主题可见上传按钮已在 add_upload_tips 根上取消,无需再藏。 */

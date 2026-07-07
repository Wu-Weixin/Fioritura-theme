/* ============================================================================
 * message-board-ui.js — Stage 2G-05C-FIX7L.
 * flandre-style click-to-verify for the /link/ board, over the EXISTING LOCAL backend.
 *
 * The form ships hidden name="ww_ct" (empty) + name="no-robot" (empty) + a honeypot, plus a
 * verify pill carrying the real one-time token in data-token. Until the visitor clicks the pill,
 * ww_ct stays EMPTY -> the server (functions.php pre_comment_on_post, prio 5) rejects with the
 * original bilingual "上车请刷卡。/ Verification expired/invalid — please reload and retry." On click
 * we copy data-token into ww_ct and set no-robot=1 (so the parent siren_robot also passes), and the
 * pill text becomes "滴，学生卡 ｜ I am not a robot". No answer key is shipped (the token is random and
 * short-lived, validated server-side). Logged-in users skip all of this (no checks rendered).
 * Vanilla JS; no network; never touches WordPress login cookies.
 * ========================================================================== */
(function () {
    function verify(pill) {
        if (!pill || pill.getAttribute('data-verified') === '1') { return; }
        var form = document.getElementById('commentform');
        if (!form) { return; }
        var tok = pill.getAttribute('data-token') || '';
        var ct  = form.querySelector('input[name="ww_ct"]');
        var nr  = form.querySelector('input[name="no-robot"]');
        if (ct) { ct.value = tok; }          // optimistic: page-render token (fine if fresh)
        if (nr) { nr.value = '1'; }
        // Upgrade to a FRESH token on click: the page-render token lives only 10 min, so a
        // slowly-composed comment would fail the captcha. ww_ct_refresh mints a new transient.
        try {
            var wwAjax = (window.Poi && Poi.ajaxurl) || '';
            if (wwAjax && window.jQuery) {
                window.jQuery.post(wwAjax, { action: 'ww_ct_refresh' }, function (r) {
                    if (r && r.success && r.data && r.data.token && ct) { ct.value = r.data.token; }
                });
            }
        } catch (e) {}
        pill.setAttribute('data-verified', '1');
        pill.setAttribute('aria-pressed', 'true');
        pill.classList.add('verified');
        var txt = pill.querySelector('.ww-fl-verify-text');
        if (txt) { txt.textContent = '滴，学生卡 ｜ I am not a robot'; }
    }

    function wire(root) {
        var scope = root || document;
        var pills = scope.querySelectorAll('.ww-fl-verify');
        for (var i = 0; i < pills.length; i++) {
            (function (pill) {
                if (pill.getAttribute('data-wired') === '1') { return; }
                pill.setAttribute('data-wired', '1');
                pill.addEventListener('click', function () { verify(pill); }, false);
                pill.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ' || e.keyCode === 13 || e.keyCode === 32) {
                        e.preventDefault(); verify(pill);
                    }
                }, false);
            })(pills[i]);
        }
    }

    /* 2G-06P: 每条评论/回复提交后都要重新验证。旧版用 MutationObserver 观察列表,但回复是
       插进父评论深层的 ul.children(非 .commentwrap 直接子)-> observer 不触发、回复不重置。
       改为暴露 resetPill,由 app 的 AJAX 成功回调在"提交成功的确切时刻"确定性调用,顶层/回复全覆盖。 */
    function resetPill() {
        var pill = document.querySelector('#commentform .ww-fl-verify');
        var ct   = document.querySelector('#commentform input[name="ww_ct"]');
        if (pill) {
            pill.removeAttribute('data-verified');
            pill.setAttribute('aria-pressed', 'false');
            pill.classList.remove('verified');
            var tx = pill.querySelector('.ww-fl-verify-text');
            if (tx) { tx.textContent = '点击此处验证 ｜ Click to verify'; }
        }
        if (ct) { ct.value = 'unverified'; }
    }
    window.wwResetVerifyPill = resetPill;
    if (document.addEventListener) { document.addEventListener('DOMContentLoaded', function () { wire(); }, false); }
    wire();
    if (window.jQuery) {
        try { window.jQuery(document).on('pjax:complete pjax:end', function () { wire(); }); } catch (e) {}
    }
})();

/* ============================================================================
 * 2G-05C-FIX7M — Markdown insert toolbar (syntax-only, NO HTML/XSS).
 * The Markdown buttons only wrap/insert plain Markdown syntax into the #comment textarea; they NEVER
 * inject HTML. Server-side comment filtering is unchanged. NOTE: the image-upload button is ENABLED —
 * message-board.js drives it into the clean app's REST upload (fioritura/v1/image/upload, 5MB cap); this
 * file no longer touches it (the old data-disabled branch was dead code and has been removed).
 * ========================================================================== */
(function () {
    var WRAP = {
        bold:   ['**', '**', '加粗文字 bold text'],
        italic: ['*', '*', '斜体 italic'],
        code:   ['`', '`', 'code 代码'],
        link:   ['[', '](https://)', '链接文字 link text'],
        quote:  ['\n> ', '', '引用 quote'],
        list:   ['\n- ', '', '列表项 list item']
    };
    function ta() { return document.getElementById('comment'); }
    function insert(kind) {
        var t = ta(); if (!t) { return; }
        var w = WRAP[kind]; if (!w) { return; }
        var s = t.selectionStart || 0, e = t.selectionEnd || 0;
        var sel = t.value.substring(s, e) || w[2];
        var out = w[0] + sel + w[1];
        t.value = t.value.substring(0, s) + out + t.value.substring(e);
        t.focus();
        var caret = s + w[0].length + sel.length;
        try { t.setSelectionRange(caret, caret); } catch (_) {}
    }
    function wire(scope) {
        var root = scope || document;
        var btns = root.querySelectorAll('.ww-fl-tool[data-md]');
        for (var i = 0; i < btns.length; i++) {
            (function (b) {
                if (b.getAttribute('data-wired') === '1') { return; }
                b.setAttribute('data-wired', '1');
                b.addEventListener('click', function (e) { e.preventDefault(); insert(b.getAttribute('data-md')); }, false);
            })(btns[i]);
        }
    }
    if (document.addEventListener) { document.addEventListener('DOMContentLoaded', function () { wire(); }, false); }
    wire();
    if (window.jQuery) { try { window.jQuery(document).on('pjax:complete pjax:end', function () { wire(); }); } catch (e) {} }
})();


/* ============================================================================
 * WW comment draft — never lose what the visitor typed. Save the #comment textarea to
 * localStorage on every keystroke; restore it on load/pjax if the box is empty; it is
 * cleared only after a comment actually posts (see the clean app's ajax_comment success).
 * So a failed submit, an accidental refresh, or a closed tab no longer wipes the message.
 * ========================================================================== */
(function () {
    if (typeof window.jQuery === 'undefined') { return; }
    var $ = window.jQuery;
    function key() {
        var el = document.getElementById('comment_post_ID');
        var id = el && el.value ? el.value : ((document.body.className.match(/page-id-(\d+)/) || [])[1] || 'x');
        return 'ww_cmt_draft_' + id;
    }
    function ta() { return document.getElementById('comment'); }
    function save() { try { var t = ta(); if (!t) { return; } if (t.value) { localStorage.setItem(key(), t.value); } else { localStorage.removeItem(key()); } } catch (e) {} }
    function restore() { try { var t = ta(); if (t && !t.value) { var d = localStorage.getItem(key()); if (d) { t.value = d; } } } catch (e) {} }
    var _wwStatusEl = null;
    function statusEl() {
        if (_wwStatusEl && document.body.contains(_wwStatusEl)) { return _wwStatusEl; }
        var t = ta(); if (!t) { return null; }
        var el = document.createElement('span');
        el.className = 'ww-draft-status'; el.setAttribute('aria-live', 'polite');
        var bar = document.querySelector('.ww-fl-toolbar');
        if (bar) { bar.appendChild(el); }
        else { var w = t.closest('.ww-fl-textarea-wrap') || t.parentNode; if (w && w.parentNode) { w.parentNode.insertBefore(el, w.nextSibling); } }
        _wwStatusEl = el; return el;
    }
    function flashSaved() {
        var el = statusEl(); if (!el) { return; }
        var t = ta(); if (!t || !t.value) { el.classList.remove('show'); return; }   // empty box -> no badge
        el.textContent = '✓ 已保存草稿 ｜ Draft saved';
        el.classList.add('show');
        clearTimeout(el._h); el._h = setTimeout(function () { el.classList.remove('show'); }, 2200);
    }
    function bind() {
        var t = ta(); if (!t || t.getAttribute('data-wwdraft') === '1') { return; }
        t.setAttribute('data-wwdraft', '1');
        restore();
        var _dt = null;
        $(t).on('input.wwdraft change.wwdraft', function () { save(); clearTimeout(_dt); _dt = setTimeout(flashSaved, 600); });
    }
    $(function () { bind(); });
    $(window).on('load', bind);
    $(document).on('pjax:complete pjax:end', bind);
})();

/* ============================================================================
 * ww-qq-avatar.js — Stage 2G-05C-FIX7M (QQ state machine, fixed).
 * /link/ board QQ-avatar preview. LOCAL logic, NO cookies, NO nickname REST. States:
 *   initial   : #author focus -> floating bubble ABOVE the input "输入QQ号将自动拉取头像".
 *   detecting : on blur, value matches QQ regex (debounced by blur, not per-keystroke).
 *   qq-success: qlogo onload -> show avatar, CLEAR #author, bubble/status "头像已获取，请填写昵称",
 *               sync #email=<qq>@qq.com (overwrites a previously auto-filled <oldqq>@qq.com), the
 *               initial bubble is no longer shown unless a NEW QQ is entered.
 *   nickname  : a non-QQ value -> no QQ trigger.
 *   re-qq     : a DIFFERENT QQ -> re-fetch avatar AND re-sync the email to the new <qq>@qq.com.
 *   qlogo-fail: onerror -> LOCAL default avatar, keep #author, light warn status, no wrong email.
 * No qqinfo, no nickname pull, no user_* cookies, WP login cookies untouched. Only network call is
 * the visitor's own qlogo image. Article forms (no .ww-comment-form) are left to link-qq-avatar.js.
 * ========================================================================== */
(function () {
    if (typeof window.jQuery === 'undefined') { return; }
    var $ = window.jQuery;
    var QQ_RE = /^[1-9]\d{4,9}$/;
    var AV = window.wwQQAvatar || { def: '' };
    var LOCAL = AV.def;
    var lastQQ = '', lastAutoEmail = '', succeeded = false;

    function isBoard() { var f = document.getElementById('commentform'); return !!(f && f.className.indexOf('ww-comment-form') !== -1); }
    function $img()    { return $('#comments.ww-mb-comments div.comment-user-avatar img'); }
    function $bubble() { return $('#comments.ww-mb-comments .ww-fl-qq-bubble'); }
    function $status() { return $('#comments.ww-mb-comments .ww-fl-qq-status'); }
    function setStatus(t, k) { $status().attr('data-kind', k || '').text(t || ''); }
    function showBubble(t) { $bubble().text(t).addClass('show'); }
    function hideBubble() { $bubble().removeClass('show'); }

    function recognize(qq) {
        $('#qq').val(qq);
        // email SYNC: set when empty OR when the current value is one WE auto-filled (so a new QQ updates it)
        var cur = $.trim($('#email').val() || '');
        if (cur === '' || cur === lastAutoEmail || /^[1-9]\d{4,9}@qq\.com$/i.test(cur)) { var em = qq + '@qq.com'; $('#email').val(em); lastAutoEmail = em; }
        $('.qq-check').css('display', 'block'); $('.gravatar-check').css('display', 'none');
        var url = 'https://q1.qlogo.cn/g?b=qq&nk=' + qq + '&s=100';
        var probe = new Image();
        probe.onload = function () {
            $img().attr('src', url);
            $('#author').val('').attr('placeholder', '请填写昵称 ｜ Your nickname');
            succeeded = true;
            showBubble('头像已获取，请填写昵称');
            setStatus('头像已获取，请填写昵称 ｜ Avatar fetched — please enter your nickname', 'ok');
        };
        probe.onerror = function () {
            if (LOCAL) { $img().attr('src', LOCAL); }
            $('.qq-check').css('display', 'none'); $('.gravatar-check').css('display', 'block');
            setStatus('头像获取失败，已用默认头像，可直接填写昵称 ｜ Avatar failed — using the default', 'warn');
        };
        probe.src = url;
    }

    function evaluate() {
        var v = $.trim($('#author').val() || '');
        if (QQ_RE.test(v)) { if (v !== lastQQ) { lastQQ = v; recognize(v); } }     // new QQ re-recognises + re-syncs email
        else if (v) { if ($status().attr('data-kind') === 'ok') { setStatus('', ''); } }  // typing a nickname
    }

    function onFocus() { showBubble(succeeded ? '头像已获取，请填写昵称' : '输入QQ号将自动拉取头像'); }
    function onBlur()  { hideBubble(); evaluate(); }

    function bind() {
        if (!isBoard()) { return; }
        var $a = $('#author');
        if (!$a.length) { return; }
        lastQQ = ''; lastAutoEmail = ''; succeeded = false;
        $a.off('focus.wwqq blur.wwqq').on('focus.wwqq', onFocus).on('blur.wwqq', onBlur);
    }

    $(function () { bind(); });
    $(window).on('load', bind);
    $(document).on('pjax:complete pjax:end', bind);
})();

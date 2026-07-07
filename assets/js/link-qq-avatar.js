/* ============================================================================
 * link-qq-avatar.js — Stage 2G-03C-REPAIR-A.
 * Comment-form client logic. THREE concerns, all guarded, no eval/Function/document.write:
 *
 *  (A) QQ number -> avatar. Built CLIENT-SIDE from the public QQ image host
 *      (https://q1.qlogo.cn/g?b=qq&nk=<qq>&s=100). The image is PRELOADED; only on a
 *      successful load is the visible avatar swapped — on failure (qlogo unreachable from
 *      the visitor's network) it falls back to a LOCAL cartoon avatar, so it NEVER 图裂.
 *      Nickname is a best-effort pull via the theme's existing REST endpoint; on any
 *      failure the QQ number / user input is kept and the avatar is unaffected.
 *  (B) get_gravatar override -> returns a LOCAL cartoon avatar (no Gravatar in the form preview).
 *  2G-04H: removed the qqinfo REST nickname pull + unbind the parent #email-blur get_gravatar
 *      handler -> 0 /wp-json/fioritura/v1/qqinfo/json and 0 s3/gravatar/d41d8 avatar request.
 *  (C) After a successful comment, fetch a fresh one-time captcha token so a 2nd comment
 *      works without a page reload.
 * ========================================================================== */
(function () {
    if (typeof window.jQuery === 'undefined') { return; }
    var $ = window.jQuery;
    var QQ_RE = /^[1-9]\d{4,9}$/;
    var AV = window.wwAvatar || { base: '', def: 'avatar-default.svg', ajaxurl: '' };
    var LOCAL_DEFAULT = AV.base + AV.def;

    function cookie(k, v, days) {
        try {
            var d = new Date(); d.setTime(d.getTime() + days * 86400000);
            document.cookie = k + '=' + encodeURIComponent(v) + ';expires=' + d.toGMTString() + ';path=/';
        } catch (e) {}
    }

    // (B) any theme call to get_gravatar() returns a LOCAL avatar (kills Gravatar in the preview)
    try { window.get_gravatar = function () { return LOCAL_DEFAULT; }; } catch (e) {}

    function setAvatar(url, fallback) {
        var $img = $('div.comment-user-avatar img');
        if (!$img.length) { return; }
        var probe = new Image();
        probe.onload = function () { $img.attr('src', url); };
        probe.onerror = function () { $img.attr('src', fallback); };
        probe.src = url;
    }

    function applyQQ(qq) {
        var avatar = 'https://q1.qlogo.cn/g?b=qq&nk=' + qq + '&s=100';
        // avatar with onerror -> local default (never broken image)
        setAvatar(avatar, LOCAL_DEFAULT);
        $('.qq-check').css('display', 'block');
        $('.gravatar-check').css('display', 'none');
        $('#email').val(qq + '@qq.com');
        $('#qq').val(qq);
        cookie('user_qq', qq, 30);
        cookie('user_qq_email', qq + '@qq.com', 30);
        cookie('user_email', qq + '@qq.com', 30);   // the cookie getqqinfo() restores from — keep it in sync so email follows the current QQ
        // 2G-04H: the nickname auto-pull via /wp-json/fioritura/v1/qqinfo/json is REMOVED. That route
        // 404s on the clean child and was the ONLY source of the qqinfo REST request. The QQ number
        // the visitor typed stays as the nickname; the qlogo avatar above is purely client-side.
        // NO REST call, NO remote dependency for the nickname.
    }

    function onAuthorBlur() {
        var v = $.trim($('#author').val() || '');
        if (QQ_RE.test(v)) {
            applyQQ(v);
        } else if (v) {
            // non-QQ -> local cartoon preview (no Gravatar), gravatar indicator on
            $('.qq-check').css('display', 'none');
            $('.gravatar-check').css('display', 'block');
            $('#qq').val('');
            $('div.comment-user-avatar img').attr('src', LOCAL_DEFAULT);
            cookie('user_author', v, 30);
        }
    }

    function bindAuthor() {
        // 2G-05C-FIX7K: do NOT run on the new /link/ board form (.ww-comment-form). It has no
        // .comment-user-avatar and must not pull qlogo or write user_qq*/user_author cookies.
        // Article comment forms (old Sakura structure, no ww-comment-form class) are unaffected.
        var __cf = document.getElementById('commentform');
        if (__cf && __cf.className.indexOf('ww-comment-form') !== -1) { return; }
        // 2G-04H: remove the parent getqqinfo() #email blur handler (sakura-app.js:996), the source
        // of the get_gravatar(email) -> (stale) s3/gravatar/d41d8 avatar request. The form's avatar
        // preview is driven entirely by #author (QQ qlogo / local default) below. Comment submission
        // and the #email field value are unaffected (we only drop the blur-time avatar build).
        try { $('#email').off('blur'); } catch (e) {}
        var $a = $('#author');
        if (!$a.length) { return; }
        $a.off('blur').on('blur', onAuthorBlur);     // sole deterministic handler
    }

    // (C) refresh the one-time captcha token after a successful comment submit
    function refreshToken() {
        try {
            if (!AV.ajaxurl) { return; }
            $.post(AV.ajaxurl, { action: 'ww_ct_refresh' }, function (r) {
                if (r && r.success && r.data && r.data.token) {
                    $('input[name="ww_ct"]').val(r.data.token);
                }
            });
        } catch (e) {}
    }
    $(document).ajaxComplete(function (e, xhr, settings) {
        try {
            if (settings && typeof settings.data === 'string' && settings.data.indexOf('action=ajax_comment') !== -1) {
                if (xhr && xhr.status === 200) { refreshToken(); }
            }
        } catch (err) {}
    });

    $(function () { bindAuthor(); });
    $(window).on('load', bindAuthor);
    $(document).on('pjax:complete pjax:end', bindAuthor);
})();

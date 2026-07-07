/* ============================================================================
 * article-comment-send.js — 文章(is_single)评论:两件事,别的不做。
 *  回复卡注入"回复 @父级昵称"(纯前端,article-only;不改列表 markup、不影响留言板)。
 * 验证由点击 pill(message-board-ui.js)负责;此文件不碰令牌/验证。
 * ========================================================================== */
(function () {
    if (typeof window.jQuery === 'undefined') { return; }
    var $ = window.jQuery;


    /* 2) 回复卡注入 "回复 @父级昵称" */
    function labelReplies(scope) {
        var root = scope && scope.querySelectorAll ? scope : document;
        var reps = root.querySelectorAll('.ww-fl .ww-fl-c-reply');
        for (var i = 0; i < reps.length; i++) {
            var rep = reps[i];
            if (rep.getAttribute('data-wwreplyto') === '1') { continue; }
            rep.setAttribute('data-wwreplyto', '1');
            var head = rep.querySelector(':scope > .ww-fl-c-row .ww-fl-c-head');
            if (!head) { continue; }
            var ul = rep.closest ? rep.closest('ul.children') : null;
            var pLi = ul && ul.closest ? ul.closest('li.ww-fl-c') : null;
            if (!pLi) { continue; }
            var pName = pLi.querySelector(':scope > .ww-fl-c-row .ww-fl-c-name');
            if (!pName) { continue; }
            var nm = (pName.textContent || '').replace(/\s+/g, ' ').trim();
            if (!nm) { continue; }
            var tag = document.createElement('span');
            tag.className = 'ww-fl-c-replyto';
            tag.appendChild(document.createTextNode('回复 '));
            var b = document.createElement('b');
            b.textContent = '@' + nm;
            tag.appendChild(b);
            head.appendChild(tag);
        }
    }
    $(function () { labelReplies(); });
    $(window).on('load', function () { labelReplies(); });
    $(document).on('pjax:complete pjax:end', function () { labelReplies(); });
})();

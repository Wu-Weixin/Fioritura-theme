<?php
/**
 * Sakura-child (Clean Rebase) — comments template.
 *
 * 2G-05C-FIX7M: /link/ (page 354) standalone message board, flandre.vip/comment-style thread cards +
 *   a flandre toolbar (Markdown insert / image-upload DISABLED / emoji / send) + symmetric
 *   verify + mail-notify row + QQ focus bubble. flandre runs Sakurairo; the CSS is an EQUIVALENT
 *   re-implementation (NOT a GPL copy), the "guest fields only / [] when logged-in" idea is from
 *   Sakurairo comments.php (GPL-2.0-or-later).
 *
 *   - Comment LIST uses ww_fl_comment (functions.php), thread cards, LOCAL avatars, escaped output.
 *     WP threading still nests replies in <ul class="children">; message-board-thread.js collapses
 *     them with an icon toggle (no DB change; no-JS fallback = replies visible).
 *   - Image upload is DISABLED (no audited-safe pipeline) — the button shows a "safety review" tip.
 *   - Markdown buttons only INSERT syntax into the textarea (no new HTML/XSS; server filtering
 *     unchanged). QQ avatar preview (avatar-only, no nickname pull) + local ww_ct click-to-verify +
 *     real mail-notify all carried over from FIX7L.
 *
 * ALL OTHER posts/pages delegate to the parent Sakura comments.php (article comments unchanged).
 */
if (!defined('ABSPATH')) { exit; }

if ( ! is_page(354) && ! is_single() ) {
    require get_template_directory() . '/comments-article.php'; // 非(留言板 354 / 单篇文章)才用父级文章评论模板;文章(is_single)改用下面的 .ww-fl 表单(点击验证 pill,同留言板)
    return;
}

if ( post_password_required() ) { return; }
$ww_count = (int) get_comments_number();
?>
<?php if (comments_open()): ?>
<section id="comments" class="comments ww-mb-comments ww-fl">

    <div class="comments-main">
        <h3 id="comments-list-title" class="ww-fl-title"><?php echo is_page(354) ? 'Messages ｜ ' . $ww_count . ' 条留言' : 'Comments ｜ ' . $ww_count . ' 条评论'; ?></h3>
        <div id="loading-comments"><span></span></div>
        <?php if (have_comments()): ?>
            <ul class="commentwrap ww-fl-list">
                <?php wp_list_comments('type=comment&callback=ww_fl_comment'); ?>
            </ul>
            <nav id="comments-navi">
                <?php paginate_comments_links('prev_text=« Older&next_text=Newer »'); ?>
            </nav>
        <?php else: ?>
            <ul class="commentwrap ww-fl-list"></ul>
            <div class="notification-hidden ww-fl-empty"><i class="iconfont icon-mark"></i> <?php _e('no comment', 'fioritura'); ?></div>
        <?php endif; ?>

        <?php
        if (comments_open()) {
            $cm   = wp_get_current_commenter();
            $ca   = $cm['comment_author']; $ce = $cm['comment_author_email']; $cu = $cm['comment_author_url'];
            $req  = get_option('require_name_email') ? true : false;
            $star = $req ? ' *' : ''; $areq = $req ? " aria-required='true'" : '';
            $defav = get_stylesheet_directory_uri() . '/assets/avatars/avatar-default.svg';

            // LOCAL emotion panel — Sakurairo-style popup, two tabs: bilibili (local sprites) + 颜文字 (kaomoji). No tieba, no jsdelivr.
            $emotion = '<div class="emotion-box ww-fl-emotion no-select" style="display:none;">'
                     . '<div class="ww-emo-tabs">'
                     . '<button type="button" class="ww-emo-tab active" data-tab="bili">bilibili</button>'
                     . '<button type="button" class="ww-emo-tab" data-tab="kao">颜文字</button>'
                     . '</div>'
                     . '<div class="ww-emo-panel bili-container" data-tab="bili">' . ww_bili_panel_local() . '</div>'
                     . '<div class="ww-emo-panel kao-container" data-tab="kao" style="display:none;">' . ww_kaomoji_panel() . '</div>'
                     . '</div>';

            // flandre toolbar: Markdown insert buttons + DISABLED image upload + emoji toggle.
            // Icons are inline line-SVGs (Sakurairo look) — NO FontAwesome/iconfont/emoji (FA isn't loaded here).
            $ic_link  = '<svg class="ww-fl-ico" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.07 0l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>';
            $ic_img   = '<svg class="ww-fl-ico" width="19" height="19" viewBox="0 0 24 24" fill="#565c66" style="display:block" aria-hidden="true"><path d="M21 3H3c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H3V5h18v14zM13.96 12.29l-2.75 3.54-1.96-2.36L6.5 17h11l-3.54-4.71zM8 10a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/></svg>';
            // face-kiss-wink-heart: round face, two happy (winking) eyes, a kiss pucker + a small heart.
            $ic_face  = '<svg class="ww-fl-ico" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="9" cy="10.2" r="1.15" fill="currentColor" stroke="none"/><circle cx="15" cy="10.2" r="1.15" fill="currentColor" stroke="none"/><path d="M8.2 14c1 1.35 2.3 2 3.8 2s2.8-.65 3.8-2"/></svg>';
            $toolbar = '<div class="ww-fl-toolbar" role="toolbar" aria-label="Comment tools">'
                     . '<div class="ww-fl-md">'
                     . '<button type="button" class="ww-fl-tool" data-md="bold"   title="粗体 ｜ Bold" aria-label="Bold"><b>B</b></button>'
                     . '<button type="button" class="ww-fl-tool" data-md="italic" title="斜体 ｜ Italic" aria-label="Italic"><i>I</i></button>'
                     . '<button type="button" class="ww-fl-tool" data-md="link"   title="链接 ｜ Link" aria-label="Link">' . $ic_link . '</button>'
                     . '<button type="button" class="ww-fl-tool" data-md="quote"  title="引用 ｜ Quote" aria-label="Quote">❝</button>'
                     . '<button type="button" class="ww-fl-tool" data-md="code"   title="行内代码 ｜ Inline code" aria-label="Code">&lt;/&gt;</button>'
                     . '<button type="button" class="ww-fl-tool" data-md="list"   title="列表 ｜ List" aria-label="List">☰</button>'
                     . '<span class="ww-fl-md-sep" aria-hidden="true"></span>'
                     . '<button type="button" id="emotion-toggle" class="ww-fl-tool ww-fl-emoji-btn no-select" title="表情 ｜ Emoji" aria-label="Emoji">' . $ic_face . '</button>'
                     . '</div>'
                     . '<button type="button" class="ww-fl-tool ww-fl-upload" data-tip="点我 ~ 传张本地图片吧 ｜ Upload a local image" aria-label="插入图片 Insert image">' . $ic_img . '</button>'
                     . '</div>';

            // Guest-only checks: click-to-verify pill. Mail-notify moves to the submit row (left of BiuBiuBiu).
            $checks = ''; $mailnotify = '';
            if (!is_user_logged_in()) {
                $tok = wp_generate_password(20, false);
                set_transient('ww_ct_' . $tok, time(), 600);
                $mailnotify = '<label class="ww-fl-check ww-fl-mailnotify"><input class="siren-checkbox-radio" type="checkbox" name="mail-notify" value="1"><span class="siren-checkbox-radioInput"></span><span class="ww-fl-check-text">Notify me ｜ 回复通知</span></label>';
                // 点击验证 pill(留言板 + 文章统一;message-board-ui.js 驱动:点了把真令牌写进 ww_ct)。
                $checks = '<div class="comment-checks ww-fl-checks">'
                        . '<div class="ww-fl-verify" data-token="' . esc_attr($tok) . '" role="button" tabindex="0" aria-pressed="false"><span class="ww-fl-verify-dot"></span><span class="ww-fl-verify-text">点击此处验证 ｜ Click to verify</span></div>'
                        . '<input type="hidden" name="ww_ct" value="unverified" />'
                        . '<input type="hidden" name="no-robot" value="" />'
                        . '<input type="text" name="ww_hp" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="ww-cf-hp" />'
                        . '</div>';
            }

            $logged_in_as = '';
            if (is_user_logged_in()) {
                $u  = wp_get_current_user(); $nm = esc_html($u->display_name);
                $av = get_avatar($u->ID, 44, '', $nm, array('class' => array('ww-fl-me-avatar')));
                $logged_in_as = '<div class="ww-fl-loggedin logged-in-as">' . $av
                              . '<span class="ww-fl-loggedin-txt">已登录为 <b>' . $nm . '</b> ｜ Logged in as <b>' . $nm . '</b>'
                              . '<a class="ww-fl-logout" href="' . esc_url(wp_logout_url(get_permalink())) . '" onclick="if(confirm(\'确定退出登录吗? ｜ Log out?\')){window.location.href=this.href;}return false;">退出 / Log out</a></span></div>';
            }

            comment_form(array(
                'id_form'             => 'commentform',
                'id_submit'           => 'submit',
                'class_form'          => 'comment-form ww-comment-form ww-fl-form',
                'title_reply'         => '',
                'title_reply_to'      => '<div class="graybar"><i class="fa fa-comments-o"></i>' . __('Leave a Reply to', 'fioritura') . ' %s</div>',
                'cancel_reply_link'   => '✕ Cancel ｜ 取消回复',
                'label_submit'        => 'BiuBiuBiu~',
                'comment_notes_before'=> '', 'comment_notes_after' => '',
                'logged_in_as'        => $logged_in_as,
                'comment_field'       =>
                    '<div class="comment-textarea ww-fl-textarea-wrap"><textarea placeholder="你是我一生只会遇见一次的惊喜 &#13;&#10;The lovely gaze where every eye doth dwell..." name="comment" class="commentbody ww-fl-textarea" id="comment" rows="5" tabindex="4"></textarea>'
                    . '<label class="input-label">你是我一生只会遇见一次的惊喜<br/>The lovely gaze where every eye doth dwell ...</label></div>'
                    . $toolbar . $emotion . '<div id="upload-img-show" class="ww-fl-upload-show" aria-live="polite"></div>',
                'fields'              => ( !is_user_logged_in() ? array(
                    'avatar' => '<div class="cmt-info-container ww-fl-identity"><div class="comment-user-avatar ww-fl-avatar"><img alt="avatar" src="' . esc_url($defav) . '"><div class="socila-check qq-check"><i class="fa fa-qq" aria-hidden="true"></i></div><div class="socila-check gravatar-check"><i class="fa fa-heart" aria-hidden="true"></i></div></div>',
                    'author' => '<div class="popup cmt-popup cmt-author ww-fl-field ww-fl-author-wrap"><span class="ww-fl-qq-bubble" aria-hidden="true">输入QQ号将自动拉取头像</span><input type="text" placeholder="昵称或QQ号 ｜ Name' . $star . '" name="author" id="author" value="' . esc_attr($ca) . '" size="22" autocomplete="off" tabindex="1"' . $areq . ' /></div>',
                    'email'  => '<div class="popup cmt-popup ww-fl-field"><input type="text" placeholder="邮箱 ｜ E-mail' . $star . '" name="email" id="email" value="' . esc_attr($ce) . '" size="22" tabindex="1" autocomplete="off"' . $areq . ' /></div>',
                    'url'    => '<div class="popup cmt-popup ww-fl-field"><input type="text" placeholder="网站 ｜ Website" name="url" id="url" value="' . esc_attr($cu) . '" size="22" autocomplete="off" tabindex="1" /></div></div>',
                    'qq'     => '<input type="text" placeholder="QQ" name="new_field_qq" id="qq" value="" style="display:none" autocomplete="off"/><!--hidden-->',
                    'checks' => $checks . '<div class="ww-fl-qq-status" aria-live="polite"></div>',
                ) : array() ),
                'submit_field'        => '<div class="form-submit ww-fl-actions">' . $mailnotify . '%1$s %2$s</div>',
                'submit_button'       => '<button name="%1$s" type="submit" id="%2$s" class="submit ww-fl-submit"><svg class="ww-fl-send-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.5 2.5 11 13"/><path d="M21.5 2.5 14.7 21.5 11 13 2.5 9.3z"/></svg> %4$s</button>',
            ));
        }
        ?>

    </div>
</section>
<?php endif; ?>

<?php
/**
 * Sakura-child (Clean Rebase) — functions.php
 * Stage 2F-RESET clean rebaseline. Intentionally minimal. It does ONLY:
 *   1. enqueue the clean PARENT Sakura stylesheet,
 *   2. enqueue the old-site visual CONTRACT sheet (last) + system font fallback,
 *   3. enqueue the home scroll-lock script (+ a no-flash inline <html> lock),
 *   4. (opt-in) load the read-only debug overlay when ?wwscroll=1.
 * Front-end login removal lives in header.php (header_user_menu() not called).
 * NO Live2D / BotUI / aplayer / gettext / inline-diagnostic blocks — those are
 * feature layers to be RE-migrated onto this clean base in later stages, each
 * re-audited. Versions use filemtime() so edits bust browser cache automatically.
 */
if (!defined('ABSPATH')) { exit; }

/* 1) Parent Sakura stylesheet. Sakura loads CSS via get_stylesheet_uri(), which
 *    under a child points at THIS child's tiny style.css, so we must load the
 *    parent style.css explicitly. */
add_action('wp_enqueue_scripts', function () {
    $p = get_template_directory() . '/style.css';
    wp_enqueue_style(
        'fioritura-parent-style',
        get_template_directory_uri() . '/style.css',
        array(),
        is_file($p) ? filemtime($p) : '3.3.9'
    );
}, 5);

/* Fioritura merge dedup: parent sakura_scripts() also enqueues the SAME merged
 * style.css under 'saukra_css' (get_stylesheet_uri()). Post-merge that is byte-identical
 * to 'fioritura-parent-style' above -> style.css double-loaded. Nothing depends on the
 * 'saukra_css' handle, and 'fioritura-parent-style' is unconditional + always-local (more
 * robust than saukra_css, which is gated on the jsdelivr flag), so drop the redundant one. */
add_action('wp_enqueue_scripts', function () { wp_dequeue_style('saukra_css'); }, 9999);

/* 2) Old-site visual CONTRACT (last-loaded so it wins by order + specificity),
 *    then a short system font fallback. */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();

    $contract = $dir . '/assets/css/site-contract.css';
    wp_enqueue_style(
        'ww-site-contract',
        $uri . '/assets/css/site-contract.css',
        array('fioritura-parent-style'),
        is_file($contract) ? filemtime($contract) : null
    );

    $over = $dir . '/assets/css/system-font.css';
    wp_enqueue_style(
        'ww-system-font',
        $uri . '/assets/css/system-font.css',
        array('ww-site-contract'),
        is_file($over) ? filemtime($over) : null
    );
}, 999);

/* 3) Home scroll-lock (Part 7). Depends on jQuery so the pjax:* hooks bind. */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();
    $js  = $dir . '/assets/js/home-scroll-lock.js';
    wp_enqueue_script(
        'ww-home-scroll-lock',
        $uri . '/assets/js/home-scroll-lock.js',
        array('jquery'),
        is_file($js) ? filemtime($js) : null,
        true
    );
}, 20);

/* 3b) No-flash lock: add ww-home-locked to <html> immediately on the home path,
 *     BEFORE first paint. Pathname-based (identical logic to home-scroll-lock.js),
 *     NOT is_front_page(), so it never persists across PJAX onto section pages.
 *     home-scroll-lock.js then keeps <html>+<body> in sync on every navigation. */
add_action('wp_head', function () {
    echo "<script>(function(){try{var p=(location.pathname||'/').replace(/\\/+\$/,'');"
       . "if(p===''&&!/[?&]s=/.test(location.search)){document.documentElement.classList.add('ww-home-locked');}}catch(e){}})();</script>\n";
}, 1);

// 2G-06R: ?wwscroll debug overlay enqueue 已删(生产环境不需要)。

/* 2G-06R: 文章/页面正文图片灯箱(浮窗 + 缩放 + 拖动 + 关闭按钮),纯本地。仅 is_singular。 */
add_action('wp_enqueue_scripts', function () {
    if (!is_singular()) { return; }
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $css = $dir . '/assets/css/ww-image-lightbox.css';
    $js  = $dir . '/assets/js/ww-image-lightbox.js';
    if (is_file($css)) { wp_enqueue_style('ww-image-lightbox', $uri . '/assets/css/ww-image-lightbox.css', array(), filemtime($css)); }
    if (is_file($js))  { wp_enqueue_script('ww-image-lightbox', $uri . '/assets/js/ww-image-lightbox.js', array(), filemtime($js), true); }
}, 60);

/**
 * Stage 2F-HOME-ONLY enqueues.
 * Fix B: header-mobile-990.css — original old-site mobile-header switch at <=990px
 *        (loaded AFTER the contract so its 990 rules win where they overlap).
 * Fix D: hero-typing.js — restores the missing TYPING layer on .center-text
 *        (types the title, then re-adds the glitch). Source-cited in the file.
 */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();

    $mob = $dir . '/assets/css/header-mobile-990.css';
    wp_enqueue_style(
        'ww-header-mobile-990',
        $uri . '/assets/css/header-mobile-990.css',
        array('ww-site-contract'),
        is_file($mob) ? filemtime($mob) : null
    );

    $hero = $dir . '/assets/js/hero-typing.js';
    wp_enqueue_script(
        'ww-hero-typing',
        $uri . '/assets/js/hero-typing.js',
        array('jquery'),
        is_file($hero) ? filemtime($hero) : null,
        true
    );
}, 1000);

/**
 * Stage 2F-HOME-ONLY-REPAIR.
 * (1) Server-side body class on the front page so the cover-show CSS is present at
 *     first paint (no flash) and never leaks to other pages.
 * (2) Enqueue home-front-cover.css LAST so its !important reveals the cover that
 *     sakura-app.js would otherwise collapse (front-page has no h1.main-title).
 */
/* 2F-HOME-ONLY-REPAIR-B: ww-front-cover body_class removed; cover-show now
   keyed on the PJAX-synced html.ww-home-locked (home-scroll-lock.js). */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();
    $f = $dir . '/assets/css/home-front-cover.css';
    wp_enqueue_style(
        'ww-home-front-cover',
        $uri . '/assets/css/home-front-cover.css',
        array('ww-site-contract'),
        is_file($f) ? filemtime($f) : null
    );
}, 1001);

/**
 * Stage 2F-HOME-ONLY-REPAIR-C: HI MUSICIAN hero typing CSS (prod .center-text{color}
 * + .typing caret + @keyframes wink), enqueued after the contract so it applies.
 */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();
    $f = $dir . '/assets/css/hero-fx.css';
    wp_enqueue_style('ww-hero-fx', $uri . '/assets/css/hero-fx.css', array('ww-site-contract'),
        is_file($f) ? filemtime($f) : null);
}, 1002);

/**
 * Stage 2F-HOME-ONLY-REPAIR-D: ensure the mobile hamburger toggles the drawer.
 * Depends on 'app' (sakura-app.js) so it binds AFTER the theme's Siren.MN().
 */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();
    $f = $dir . '/assets/js/mobile-nav-fix.js';
    if (is_file($f)) {
        wp_enqueue_script('ww-mobile-nav-fix', $uri . '/assets/js/mobile-nav-fix.js',
            array('jquery', 'app'), filemtime($f), true);
    }
}, 1003);

/**
 * Stage 2F-HOME-ONLY-CONSOLE-CLEAN: two conservative shims (in <head>, before
 * sakura-app.js): guard IntersectionObserver.observe(null) (Siren.XLS observes the
 * .footer-device that the one-screen home no longer renders) and provide an
 * addComment.I stub on pages without WP comment-reply (Sakura's skin-switcher uses it).
 */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();
    $f = $dir . '/assets/js/console-shims.js';
    if (is_file($f)) {
        wp_enqueue_script('ww-console-shims', $uri . '/assets/js/console-shims.js',
            array(), filemtime($f), false); // false => <head>, before footer scripts
    }
}, 4);

/**
 * Stage 2G-02A: force a full reload on Home-root links so PJAX never lands on the
 * home (which would leave the non-home #colophon footer/theme-switcher behind, since
 * those live outside the #page PJAX fragment). Non-home PJAX is unaffected.
 */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $f = $dir . '/assets/js/home-link-fullreload.js';
    if (is_file($f)) {
        wp_enqueue_script('ww-home-link-fullreload', $uri . '/assets/js/home-link-fullreload.js', array(), filemtime($f), true);
    }
    $dcf = $dir . '/assets/js/bg-dice.js';
    if (is_file($dcf)) {
        wp_enqueue_script('ww-bg-dice', $uri . '/assets/js/bg-dice.js', array(), filemtime($dcf), true);
    }
}, 1005);

/**
 * Stage 2G-03 message-board original-position clone.
 * A) 念两句诗 poem: restore at its ORIGINAL position (top of #main on the /link/ message-board
 *    page, page ID 354 = page-friends.php "Friends"). Original used a remote jinrishici API; we
 *    use FIXED text (no remote, no JS). Prepended via the_content ONLY on page 354 so it renders
 *    at the top of that page's content (above content, far above the comment area), NOT in the
 *    footer, NOT on the home, NOT site-wide. .poem-wrap structure + CSS cloned from prod.
 * B) Comment textarea placeholder: restore the OLD-SITE bilingual placeholder + input-label
 *    (prod comments.php) on ALL comment forms (matches the original scope), via a field filter
 *    (no comments.php copy, no JS, no DB). The clean parent only had the Chinese half.
 */
if (!function_exists('ww_mb_poem_html')) {
    function ww_mb_poem_html() {
        // 2G-05E: 本地随机诗句池(替代被封的远程 jinrishici 接口;每次加载随机一联,无远程请求)。
        $pool = array(
            array('共愁日照芳难驻，仍张帷幕垂阴凉。', '【唐】白居易《牡丹芳》'),
            array('落霞与孤鹜齐飞，秋水共长天一色。', '【唐】王勃《滕王阁序》'),
            array('明月松间照，清泉石上流。', '【唐】王维《山居秋暝》'),
            array('大漠孤烟直，长河落日圆。', '【唐】王维《使至塞上》'),
            array('蝉噪林逾静，鸟鸣山更幽。', '【南朝】王籍《入若耶溪》'),
            array('山气日夕佳，飞鸟相与还。', '【晋】陶渊明《饮酒·其五》'),
            array('疏影横斜水清浅，暗香浮动月黄昏。', '【宋】林逋《山园小梅》'),
            array('沙上并禽池上暝，云破月来花弄影。', '【宋】张先《天仙子》'),
            array('小楼一夜听春雨，深巷明朝卖杏花。', '【宋】陆游《临安春雨初霁》'),
            array('曲终人不见，江上数峰青。', '【唐】钱起《省试湘灵鼓瑟》'),
            array('此曲只应天上有，人间能得几回闻。', '【唐】杜甫《赠花卿》'),
            array('大弦嘈嘈如急雨，小弦切切如私语。', '【唐】白居易《琵琶行》'),
            array('高山流水琴三弄，明月清风酒一樽。', '【宋】朱敦儒《西江月》'),
        );
        $p = $pool[array_rand($pool)];
        $seal = get_stylesheet_directory_uri() . '/assets/img/poem-seal.png';
        // 2G-05J: 随机诗句长短不一,固定宽卡片 + 单行(nowrap)会让长联溢出。根修:按「，」拆成上下联,
        // 每个分句内部不换行(.poem-clause),仅在分句之间放 <wbr> 断点 —— 宽屏一行、窄屏折成对联两行,
        // 任意长度都不会超出卡片。无逗号的整句走 fallback(交由 CSS 常规换行兜底)。
        $parts = explode('，', $p[0]);
        if (count($parts) > 1) {
            $poem_html = ''; $last = count($parts) - 1;
            foreach ($parts as $i => $seg) {
                $poem_html .= '<span class="poem-clause">' . esc_html($seg) . ($i < $last ? '，' : '') . '</span>';
                if ($i < $last) { $poem_html .= '<wbr>'; }
            }
        } else {
            $poem_html = esc_html($p[0]);
        }
        return '<div class="poem-wrap poem-card">'
             . '<h1>念两句诗</h1>'
             . '<p id="poem">' . $poem_html . '</p>'
             . '<p id="info">' . esc_html($p[1]) . '</p>'
             . '<span class="poem-seal" style="background-image:url(' . esc_url($seal) . ')" aria-hidden="true"></span>'
             . '</div>';
    }
}
/* 2G-03B: poem moved from the_content (it nested inside .entry-content -> wrong style) to a
   minimal child page-friends.php so it renders at the ORIGINAL position (top of #main, outside
   .entry-content). ww_mb_poem_html() is reused there. */
add_action('wp_enqueue_scripts', function () {
    if (!is_page(354)) { return; }  // 2G-05C-FIX7M: /link/-only (entering /link/ full-loads -> assets load)
    // 2G-04E (superseded by FIX7M): was SITE-WIDE. Sakura PJAX swaps only #page, not <head>; a page-only
    // <head> CSS never loads when entering /link/ via PJAX -> poem rendered unstyled ('崩'). Loading
    // it site-wide (scoped to .poem-wrap) keeps it in <head> on every entry. Harmless elsewhere.
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $f = $dir . '/assets/css/message-board-poem.css';
    if (is_file($f)) {
        wp_enqueue_style('ww-mb-poem', $uri . '/assets/css/message-board-poem.css', array('ww-site-contract'), filemtime($f));
    }
}, 1006);
add_filter('comment_form_field_comment', function ($field) {
    $cn = '你是我一生只会遇见一次的惊喜';
    // placeholder attribute: Chinese + CR/LF + English (prod comments.php)
    $field = str_replace(
        'placeholder="' . $cn . ' ..."',
        'placeholder="' . $cn . ' &#13;&#10;The lovely gaze where every eye doth dwell..."',
        $field
    );
    // input-label text: Chinese + <br/> + English (prod comments.php)
    $field = str_replace(
        '>' . $cn . ' ...</label>',
        '>' . $cn . '<br/>The lovely gaze where every eye doth dwell ...</label>',
        $field
    );
    // 2G-03B B: emotion-toggle bilingual (prod comments.php)
    $field = str_replace('>戳我试试 OωO</span>', '>戳我试试/Click OωO  </span>', $field);
    $field = str_replace('>嘿嘿嘿 ヾ(≧∇≦*)ゝ</span>', '>嘿嘿嘿/Bingo! ヾ(≧∇≦*)ゝ</span>', $field);
    return $field;
}, 20);

/**
 * Stage 2G-03B B+D: restore old-site BILINGUAL comment-form fields (prod comments.php) and
 * REMOVE the WordPress cookies-consent checkbox. Targeted str_replace on the comment-form fields
 * only (no comments.php copy, no JS). Scope = all comment forms (matches the prod scope).
 */
add_filter('comment_form_default_fields', function ($fields) {
    if (isset($fields['author'])) {
        $fields['author'] = str_replace('placeholder="昵称或QQ号 (昵称 )"', 'placeholder="昵称或QQ号｜Name"', $fields['author']);
    }
    if (isset($fields['email'])) {
        $fields['email'] = str_replace('placeholder="邮箱 (必须* )"', 'placeholder="E-mail (*必须)"', $fields['email']);
        $fields['email'] = str_replace('>你将收到回复通知</span>', '>你将收到回复通知 <br>You will receive notification by email</span>', $fields['email']);
    }
    if (isset($fields['url'])) {
        $fields['url'] = str_replace('placeholder="网站"', 'placeholder="网站 (Site)"', $fields['url']);
        $fields['url'] = str_replace('>禁止小广告😀</span>', '>禁止小广告😀<br/>No Ads</span>', $fields['url']);
        $fields['url'] = str_replace('></span>邮件通知</label>', '></span>订阅邮件 Comment reply notify</label>', $fields['url']);
        // 2G-03C C: restore old-site BILINGUAL "滴，学生卡" no-robot label (prod comments.php hardcodes
        // "滴，学生卡 | I am not not a robot"; clean parent uses __('I\'m not a robot') = Chinese-only).
        // The no-robot label is appended to the url field. Server-side validation (siren_robot_comment
        // on pre_comment_on_post, gated by akina_option('norobot')) is unchanged and still enforces it.
        $fields['url'] = str_replace('>滴，学生卡</label>', '>滴，学生卡 | I am not not a robot</label>', $fields['url']);
    }
    return $fields;
}, 20);

/**
 * Stage 2G-03B D: remove the WordPress cookies-consent checkbox (no CSS hiding).
 * The parent comments.php passes a custom `fields` array WITHOUT a cookies key, but
 * WP core (comment-template.php) RE-ADDS the cookies field afterward whenever the
 * show_comments_cookies_opt_in option is on — so unsetting it in
 * comment_form_default_fields is too early. The final `comment_form_fields` filter
 * runs AFTER that core re-add, so we drop it here where it actually sticks.
 */
add_filter('comment_form_fields', function ($fields) {
    unset($fields['cookies']);
    return $fields;
}, 20);


/* ============================================================================
 * Stage 2G-03C: /link 留言板 — friends list + message-board readability + QQ avatar.
 * Scope: only /link/ (page 354) template + the comment system. Home / other pages untouched.
 * ========================================================================== */

/**
 * 2G-03C D: 友情链接 list, restored from prod page-friends.php (hardcoded source — wp_links is empty).
 * Minimal: only the two friend groups + the 留言板 separator. NO remote jinrishici poem script, NO
 * get_sidebar, NO full page-friends.php copy. Avatars are the LOCAL parent-theme images/touxiang/*.jpg
 * (all 200), referenced via get_template_directory_uri() (parent). Rendered by page-friends.php.
 */
if (!function_exists('ww_link_friends_html')) {
    function ww_link_friends_html() {
        $t = get_template_directory_uri(); // parent Sakura dir (touxiang avatars live here)
        $friends = array(
            array('group' => '1. 老师们的主页- My teachers ', 'rel' => 'teacher', 'desc' => '伟大的作曲家们- I Grandi Compositori < (￣︶￣)>', 'items' => array(
                array('Gabriele Manca', 'http://www.gamank.it/www.gabrielemanca.com/home.html', 'manca.jpg', ' 恩师'),
                array('Sonia Bo', 'http://www.soniabo.eu', 'bo.jpg', 'Mia Cara Maestra'),
                array('James Harkins', 'http://www.dewdrop-world.net/index.php', 'harkins.jpg', 'Electronic Music'),
                array('Carlo Ballarini', 'https://www.carloballarini.com', 'ballarini.jpg', ' Strumentazione'),
                array('Giorgio Taccani', 'http://www.colombotaccani.it', 'taccani.jpg', ' 我的引路人'),
            )),
            array('group' => '2. 友链 Friend Links', 'rel' => 'friend', 'desc' => '友人帐 < (￣︶￣)>', 'items' => array(
                array('Mashiro', 'https://2heng.xin/', 'sakura.jpg', '本站最大贡献'),
                array('Claude', 'https://claude.com/claude-code', 'claude.svg', '主人的 AI 苦力 🤖 改码·背锅·熬夜删死代码'),
            )),
        );
        $h = '<div class="poem-music-sep" aria-hidden="true">' . '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 -6 620 84" width="620" height="84" preserveAspectRatio="xMidYMid meet" role="presentation"><path d="M16,22.0 L26,22.5 L36,23.0 L46,23.4 L56,23.9 L66,24.3 L76,24.8 L86,25.1 L96,25.5 L106,25.8 L116,26.0 L126,26.2 L136,26.4 L146,26.5 L156,26.6 L166,26.6 L176,26.6 L186,26.5 L196,26.3 L206,26.1 L216,25.9 L226,25.6 L236,25.3 L246,24.9 L256,24.5 L266,24.1 L276,23.6 L286,23.2 L296,22.7 L306,22.2 L316,21.7 L326,21.2 L336,20.7 L346,20.3 L356,19.8 L366,19.4 L376,19.0 L386,18.7 L396,18.3 L406,18.1 L416,17.8 L426,17.7 L436,17.5 L446,17.4 L456,17.4 L466,17.4 L476,17.5 L486,17.6 L496,17.8 L506,18.0 L516,18.3 L526,18.6 L536,18.9 L546,19.3 L556,19.7 L566,20.2 L576,20.6 L586,21.1 L596,21.6" fill="none" stroke="#a89e8d" stroke-width="1" stroke-linejoin="round"/><path d="M16,31.0 L26,31.5 L36,32.0 L46,32.4 L56,32.9 L66,33.3 L76,33.8 L86,34.1 L96,34.5 L106,34.8 L116,35.0 L126,35.2 L136,35.4 L146,35.5 L156,35.6 L166,35.6 L176,35.6 L186,35.5 L196,35.3 L206,35.1 L216,34.9 L226,34.6 L236,34.3 L246,33.9 L256,33.5 L266,33.1 L276,32.6 L286,32.2 L296,31.7 L306,31.2 L316,30.7 L326,30.2 L336,29.7 L346,29.3 L356,28.8 L366,28.4 L376,28.0 L386,27.7 L396,27.3 L406,27.1 L416,26.8 L426,26.7 L436,26.5 L446,26.4 L456,26.4 L466,26.4 L476,26.5 L486,26.6 L496,26.8 L506,27.0 L516,27.3 L526,27.6 L536,27.9 L546,28.3 L556,28.7 L566,29.2 L576,29.6 L586,30.1 L596,30.6" fill="none" stroke="#a89e8d" stroke-width="1" stroke-linejoin="round"/><path d="M16,40.0 L26,40.5 L36,41.0 L46,41.4 L56,41.9 L66,42.3 L76,42.8 L86,43.1 L96,43.5 L106,43.8 L116,44.0 L126,44.2 L136,44.4 L146,44.5 L156,44.6 L166,44.6 L176,44.6 L186,44.5 L196,44.3 L206,44.1 L216,43.9 L226,43.6 L236,43.3 L246,42.9 L256,42.5 L266,42.1 L276,41.6 L286,41.2 L296,40.7 L306,40.2 L316,39.7 L326,39.2 L336,38.7 L346,38.3 L356,37.8 L366,37.4 L376,37.0 L386,36.7 L396,36.3 L406,36.1 L416,35.8 L426,35.7 L436,35.5 L446,35.4 L456,35.4 L466,35.4 L476,35.5 L486,35.6 L496,35.8 L506,36.0 L516,36.3 L526,36.6 L536,36.9 L546,37.3 L556,37.7 L566,38.2 L576,38.6 L586,39.1 L596,39.6" fill="none" stroke="#a89e8d" stroke-width="1" stroke-linejoin="round"/><path d="M16,49.0 L26,49.5 L36,50.0 L46,50.4 L56,50.9 L66,51.3 L76,51.8 L86,52.1 L96,52.5 L106,52.8 L116,53.0 L126,53.2 L136,53.4 L146,53.5 L156,53.6 L166,53.6 L176,53.6 L186,53.5 L196,53.3 L206,53.1 L216,52.9 L226,52.6 L236,52.3 L246,51.9 L256,51.5 L266,51.1 L276,50.6 L286,50.2 L296,49.7 L306,49.2 L316,48.7 L326,48.2 L336,47.7 L346,47.3 L356,46.8 L366,46.4 L376,46.0 L386,45.7 L396,45.3 L406,45.1 L416,44.8 L426,44.7 L436,44.5 L446,44.4 L456,44.4 L466,44.4 L476,44.5 L486,44.6 L496,44.8 L506,45.0 L516,45.3 L526,45.6 L536,45.9 L546,46.3 L556,46.7 L566,47.2 L576,47.6 L586,48.1 L596,48.6" fill="none" stroke="#a89e8d" stroke-width="1" stroke-linejoin="round"/><path d="M16,58.0 L26,58.5 L36,59.0 L46,59.4 L56,59.9 L66,60.3 L76,60.8 L86,61.1 L96,61.5 L106,61.8 L116,62.0 L126,62.2 L136,62.4 L146,62.5 L156,62.6 L166,62.6 L176,62.6 L186,62.5 L196,62.3 L206,62.1 L216,61.9 L226,61.6 L236,61.3 L246,60.9 L256,60.5 L266,60.1 L276,59.6 L286,59.2 L296,58.7 L306,58.2 L316,57.7 L326,57.2 L336,56.7 L346,56.3 L356,55.8 L366,55.4 L376,55.0 L386,54.7 L396,54.3 L406,54.1 L416,53.8 L426,53.7 L436,53.5 L446,53.4 L456,53.4 L466,53.4 L476,53.5 L486,53.6 L496,53.8 L506,54.0 L516,54.3 L526,54.6 L536,54.9 L546,55.3 L556,55.7 L566,56.2 L576,56.6 L586,57.1 L596,57.6" fill="none" stroke="#a89e8d" stroke-width="1" stroke-linejoin="round"/><g transform="translate(0 1.4)"><circle cx="34" cy="31" r="6.6" fill="#8a8074"/><path d="M37 25.5 C47 16 59 23 55 35 C52 44 43 44 41 37" fill="none" stroke="#8a8074" stroke-width="4.6" stroke-linecap="round"/><circle cx="63" cy="26" r="2.4" fill="#8a8074"/><circle cx="63" cy="36" r="2.4" fill="#8a8074"/></g><g transform="translate(0 4.6)"><ellipse cx="150" cy="58" rx="6.4" ry="4.9" fill="#8a8074" transform="rotate(-20 150 58)"/><rect x="155.0" y="28" width="1.7" height="30.0" rx="0.6" fill="#8a8074"/></g><g transform="translate(0 3.2)"><ellipse cx="222" cy="40" rx="6.4" ry="4.9" fill="#8a8074" transform="rotate(-20 222 40)"/><ellipse cx="256" cy="45" rx="6.4" ry="4.9" fill="#8a8074" transform="rotate(-20 256 45)"/><rect x="227.0" y="10" width="1.7" height="30.0" rx="0.6" fill="#8a8074"/><rect x="261.0" y="10" width="1.7" height="35.0" rx="0.6" fill="#8a8074"/><rect x="227.0" y="10" width="35.7" height="4.4" rx="1" fill="#8a8074"/></g><g transform="translate(0 -1.0)"><ellipse cx="330" cy="53" rx="6.4" ry="4.9" fill="#8a8074" transform="rotate(-20 330 53)"/><rect x="335.0" y="23" width="1.7" height="30.0" rx="0.6" fill="#8a8074"/><path d="M336.7 23 q11 4 7 18 q0.5 -10 -7 -12 z" fill="#8a8074"/></g><g transform="translate(0 -3.8)"><ellipse cx="402" cy="36" rx="6.4" ry="4.9" fill="#8a8074" transform="rotate(-20 402 36)"/><rect x="395.4" y="36" width="1.7" height="30" rx="0.6" fill="#8a8074"/></g><g transform="translate(0 -4.6)"><ellipse cx="470" cy="45" rx="6.4" ry="4.9" fill="#b23a2e" transform="rotate(-20 470 45)"/><rect x="475.0" y="15" width="1.7" height="30.0" rx="0.6" fill="#b23a2e"/><path d="M476.7 15 q11 4 7 18 q0.5 -10 -7 -12 z" fill="#b23a2e"/></g></svg>' . '</div>';
        $h .= '<div class="ww-friends">';
        foreach ($friends as $g) {
            if (empty($g['items'])) { continue; }   // 2G-06W: 跳过空组(如删空的友链组),不显示空标题
            $h .= '<h3 class="ww-fr-gtitle"><span>' . esc_html($g['group']) . '</span></h3>';
            $h .= '<div class="ww-fr-gdesc">' . esc_html($g['desc']) . '</div>';
            $h .= '<ul class="ww-fr-list">';
            foreach ($g['items'] as $it) {
                list($name, $url, $img, $des) = $it;
                $relcls = (isset($g['rel']) && $g['rel'] === 'teacher') ? ' ww-fr-teacher' : ' ww-fr-friend';
                $h .= '<li>'
                    . '<a class="ww-fr-card' . $relcls . '" href="' . esc_url($url) . '" title="' . esc_attr($name) . '" target="_blank" rel="friend noopener nofollow">'
                    . '<img class="ww-fr-avatar lazyload" onerror="imgError(this,1)" data-src="' . esc_url($t . '/images/touxiang/' . $img) . '">'
                    . '<span class="ww-fr-name">' . esc_html($name) . '</span>'
                    . '<span class="ww-fr-desc">' . esc_html($des) . '</span>'
                    . '</a></li>';
            }
            $h .= '</ul>';
        }
        $h .= '</div>';
        // 留言板 separator (prod page-friends.php), just above the comments.
        $h .= '<div class="moe-separator"><div class="moe-separator-border moe-separator-left"></div>'
            . '<h2>留言板 <span class="ww-mb-sub">Message Board</span></h2><div class="moe-separator-border moe-separator-right"></div></div>';
        return $h;
    }
}

/**
 * 2G-03C D+E: enqueue message-board CSS (friends .moe-separator + comment-list readability) ONLY on
 * the /link/ board (page 354). Friends grid CSS (.links ul li) already ships in the parent style.css.
 */
add_action('wp_enqueue_scripts', function () {
    // WW根治: 评论表单资源站级加载 —— PJAX 只换 #page 不动 <head>,CSS 必须常驻;贴纸/便签特效在 CSS 内按 body.page-id-354 限定,站级安全。
    // 2G-04E (superseded by FIX7M): was SITE-WIDE for PJAX <head>; /link/ now full-loads instead.
    // Scoped to .comments / .moe-separator -> no effect on non-/link/ pages.
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $f = $dir . '/assets/css/message-board.css';
    if (is_file($f)) {
        wp_enqueue_style('ww-message-board', $uri . '/assets/css/message-board.css', array('ww-site-contract'), filemtime($f));
    }
    // 2G-05C-FIX7K: message-board.js clears the legacy user_qq/user_author/... app cookies
    // (front-end only; never WP login cookies) so the old qlogo-avatar revival chain cannot run
    // on the new /link/ comment form. Site-wide enqueue (PJAX swaps only #page, not <head>).
    $mbjs = $dir . '/assets/js/message-board.js';
    if (is_file($mbjs)) {
        wp_enqueue_script('ww-message-board', $uri . '/assets/js/message-board.js', array(), filemtime($mbjs), true);
    }
    // 2G-05C-FIX7K2: QQ-number -> qlogo avatar preview + email autofill on the /link/ board form
    // (LOCAL logic, no cookies, no nickname REST). Scoped to #commentform.ww-comment-form by the JS.
    $qqjs = $dir . '/assets/js/ww-qq-avatar.js';
    if (is_file($qqjs)) {
        wp_enqueue_script('ww-qq-avatar', $uri . '/assets/js/ww-qq-avatar.js', array('jquery'), filemtime($qqjs), true);
        wp_localize_script('ww-qq-avatar', 'wwQQAvatar', array(
            'def' => $uri . '/assets/avatars/avatar-default.svg',
        ));
    }
    // 2G-05C-FIX7L: flandre-style click-to-verify UI over the LOCAL ww_ct token (message-board-ui.js).
    $uijs = $dir . '/assets/js/message-board-ui.js';
    if (is_file($uijs)) {
        wp_enqueue_script('ww-message-board-ui', $uri . '/assets/js/message-board-ui.js', array(), filemtime($uijs), true);
    }
    // 2G-05C-FIX7M: thread-card collapse/expand of replies (front-end only, no DB).
    $thjs = $dir . '/assets/js/message-board-thread.js';
    if (is_file($thjs)) {
        wp_enqueue_script('ww-message-board-thread', $uri . '/assets/js/message-board-thread.js', array(), filemtime($thjs), true);
    }
    // 2G-06M: 文章(is_single)专属 —— 干净列表卡 + 缩进嵌套回复 + 纸飞机发送动画(排在 message-board.css 之后)。
    if (true) { // WW根治: article-comments.css 站级(其规则本就 body.single 作用域,pjax-bodyclass 同步后正确匹配)
        $acss = $dir . '/assets/css/article-comments.css';
        if (is_file($acss)) { wp_enqueue_style('ww-article-comments', $uri . '/assets/css/article-comments.css', array('ww-message-board'), filemtime($acss)); }
        $ajs = $dir . '/assets/js/article-comment-send.js';
        if (is_file($ajs)) { wp_enqueue_script('ww-article-comment-send', $uri . '/assets/js/article-comment-send.js', array('jquery'), filemtime($ajs), true); }
    }
}, 1007);

/**
 * 2G-05C-FIX7M: /link/-only thread-card comment renderer (flandre/comment style). Used ONLY by the
 * child comments.php on page 354; article comments keep akina_comment_format. Avatars are LOCAL
 * (ww_local_avatar_url; 0 qlogo in the list). All output is escaped. WP threading still nests replies
 * in <ul class="children"> inside each top-level <li>, so message-board-thread.js can collapse them.
 */
if (!function_exists('ww_fl_comment')) {
    function ww_fl_comment($comment, $args, $depth) {
        $GLOBALS['comment'] = $comment;
        $is_reply = ($depth > 1);
        $email = $comment->comment_author_email;
        // avatar priority: the QQ the commenter actually typed (new_field_qq meta) -> its qlogo;
        // otherwise email/author. (Email may hold a DIFFERENT/old qq, which used to win -> stale avatar.)
        $ww_qq = get_comment_meta($comment->comment_ID, 'new_field_qq', true);
        $ww_qq = preg_match('/^[1-9][0-9]{4,9}$/', (string) $ww_qq) ? (string) $ww_qq : '';
        if ($ww_qq !== '') {
            $av  = 'https://q1.qlogo.cn/g?b=qq&nk=' . $ww_qq . '&s=100';
            $avf = function_exists('ww_local_avatar_fallback') ? ww_local_avatar_fallback($email ? $email : $comment->comment_author) : (get_stylesheet_directory_uri() . '/assets/avatars/avatar-default.svg');
        } else {
            $av    = function_exists('ww_local_avatar_url') ? ww_local_avatar_url($email ? $email : $comment->comment_author) : (get_stylesheet_directory_uri() . '/assets/avatars/avatar-default.svg');
            $avf   = function_exists('ww_local_avatar_fallback') ? ww_local_avatar_fallback($email ? $email : $comment->comment_author) : $av;
        }
        $name  = get_comment_author();
        $url   = get_comment_author_url();
        $when  = function_exists('poi_time_since') ? poi_time_since(strtotime($comment->comment_date_gmt), true) : get_comment_date('Y-m-d');
        $is_author = ($comment->user_id && user_can($comment->user_id, 'manage_options'));
        ?>
        <li <?php comment_class($is_reply ? 'ww-fl-c ww-fl-c-reply' : 'ww-fl-c ww-fl-c-main'); ?> id="comment-<?php echo esc_attr(comment_ID()); ?>">
            <div class="ww-fl-c-row">
                <div class="ww-fl-c-ava"><img src="<?php echo esc_url($av); ?>" onerror="this.onerror=null;this.src='<?php echo esc_js($avf); ?>'" alt="" width="44" height="44" loading="lazy"></div>
                <div class="ww-fl-c-body">
                    <div class="ww-fl-c-head">
                        <span class="ww-fl-c-name"><?php
                            if ($url) { echo '<a href="' . esc_url($url) . '" target="_blank" rel="nofollow ugc">' . esc_html($name) . '</a>'; }
                            else { echo esc_html($name); }
                            if (((int) $comment->user_id === 1) || (strtolower((string) $comment->comment_author_email) === strtolower((string) get_option('admin_email')))) { echo ' ' . ww_owner_badge(); }
                        ?></span>
                        <span class="ww-fl-c-time"><?php echo esc_html($when); ?></span>
                    </div>
                    <?php /* 2G-05C-FIX7N: restore device/source meta — LOCAL only (UA parse from
                        comment_agent + convertip reads a LOCAL ip .dat via fopen, NO remote API). */ ?>
                    <div class="ww-fl-c-meta"><?php
                        /* 2G-05C-FIX7O: ONLY the named .useragent-info variant (parent calls both as
                           responsive variants; without the parent's hide-CSS that duplicated + the svgs
                           rendered huge). One variant + the 14px CSS below = one small UA group. */
                        if (function_exists('siren_get_useragent'))     { echo siren_get_useragent($comment->comment_agent); }
                        if (function_exists('akina_option') && akina_option('open_location') && function_exists('convertip')) {
                            $ww_loc = @convertip(get_comment_author_IP($comment->comment_ID));
                            if ($ww_loc) { echo ' <span class="ww-fl-c-loc">来自: ' . esc_html($ww_loc) . '</span>'; }
                        }
                    ?></div>
                    <div class="ww-fl-c-content"><?php comment_text(); ?></div>
                    <div class="ww-fl-c-actions"><?php
                        comment_reply_link(array_merge($args, array(
                            'depth' => $depth, 'max_depth' => $args['max_depth'],
                            'reply_text' => '↩ 回复',
                        )));
                        // 2G-06N: 管理员前台 编辑/删除(编辑跳 wp-admin 评论页;删除走 trash + nonce + 确认)。
                        if ( current_user_can('edit_comment', $comment->comment_ID) ) {
                            echo ' <a class="ww-fl-c-admin" href="' . esc_url( get_edit_comment_link($comment->comment_ID) ) . '">✎ 编辑</a>';
                            echo ' <a class="ww-fl-c-admin ww-fl-c-del" href="' . esc_url( wp_nonce_url( admin_url('comment.php?action=trashcomment&c=' . $comment->comment_ID), 'delete-comment_' . $comment->comment_ID ) ) . '" onclick="return confirm(\'确定删除这条评论? / Delete this comment?\')">🗑 删除</a>';
                        }
                    ?></div>
                </div>
            </div>
        <?php
        // NOTE: no </li> — WP walker closes it after nesting the <ul class="children"> replies.
    }
}

/**
 * 2G-03C A: QQ-number -> avatar (and best-effort nickname) on the comment form. The avatar is built
 * CLIENT-SIDE from the public HTTPS image host q2.qlogo.cn (no server call, no remote API). The
 * nickname is a BEST-EFFORT pull via the theme's existing, already-present REST endpoint
 * (/wp-json/fioritura/v1/qqinfo/json) which server-side queries r.qzone.qq.com — if it fails, the QQ
 * number is kept and the avatar still shows (no regression). Loaded after sakura-app.js ('app') so it
 * can re-bind the #author handler deterministically. Scope = comment forms (pages + singular posts),
 * matching the prod site-wide comment scope.
 */
add_action('wp_enqueue_scripts', function () {
    // 2G-04E: SITE-WIDE (was is_singular()||is_page()) so the QQ-avatar binding survives PJAX into
    // /link/ from the home/front page. The script only acts on comment forms, harmless elsewhere.
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $f = $dir . '/assets/js/link-qq-avatar.js';
    if (is_file($f)) {
        wp_enqueue_script('ww-link-qq-avatar', $uri . '/assets/js/link-qq-avatar.js', array('jquery', 'app'), filemtime($f), true);
        wp_localize_script('ww-link-qq-avatar', 'wwAvatar', array(
            'base'    => $uri . '/assets/avatars/',
            'def'     => 'avatar-default.svg',
            'ajaxurl' => admin_url('admin-ajax.php'),
        ));
    }
}, 1008);


/* ============================================================================
 * Stage 2G-03C-REPAIR-A — (B) local default avatars (no Gravatar) + (C) server-side
 * comment captcha (token + honeypot + min-time). QQ avatars (A) stay in JS.
 * Scope: comment system (matches prod). Home / front-page / footer untouched.
 * ========================================================================== */

/** Stable LOCAL cartoon avatar (assets/avatars/avatarNN.svg) by md5(key) % 48. Original CC0 art. */
if (!function_exists('ww_local_avatar_file')) {
    function ww_local_avatar_file($key) {
        $key = strtolower(trim((string)$key));
        if ($key === '') { $key = 'anon'; }
        $idx = hexdec(substr(md5($key), 0, 8)) % 48;
        return sprintf('avatar%02d.svg', $idx);
    }
    // LOCAL-ONLY avatar url (owner png or cartoon svg, never remote) — used as the qlogo onerror fallback.
    function ww_local_avatar_fallback($key) {
        $k = strtolower(trim((string) $key));
        if ($k === strtolower((string) get_option('admin_email')) || $k === '1') {
            return get_stylesheet_directory_uri() . '/assets/avatars/owner-avatar.png';
        }
        return get_stylesheet_directory_uri() . '/assets/avatars/' . ww_local_avatar_file($key);
    }
    // Unified avatar url (message board + article comments share this):
    //   owner -> local owner png; a real QQ commenter (<qq>@qq.com) -> their REAL QQ avatar (qlogo,
    //   a purely client-side public image on q1.qlogo.cn — no API, no nickname pull, no server call);
    //   everyone else -> a stable local cartoon svg. If qlogo fails to load, the <img> onerror swaps
    //   to ww_local_avatar_fallback() (local). This is the "留言板的设置" applied everywhere.
    function ww_local_avatar_url($key) {
        $k = strtolower(trim((string) $key));
        if ($k === strtolower((string) get_option('admin_email')) || $k === '1') {
            return get_stylesheet_directory_uri() . '/assets/avatars/owner-avatar.png';
        }
        if (preg_match('/^([1-9][0-9]{4,9})@qq\\.com$/', $k, $m)) {  // 与留言板 ww-qq-avatar.js / link-qq-avatar.js 的 /^[1-9]\\d{4,9}$/ 完全一致(5-10位)
            return 'https://q1.qlogo.cn/g?b=qq&nk=' . $m[1] . '&s=100';
        }
        return get_stylesheet_directory_uri() . '/assets/avatars/' . ww_local_avatar_file($key);
    }
}

/**
 * B: replace EVERY non-QQ avatar with a LOCAL cartoon SVG. Runs at priority 99 (AFTER the parent
 * change_avatar at 10, which renders QQ commenters' q*.qlogo.cn avatars). QQ avatars (qlogo.cn) are
 * kept untouched; everything else (previously Gravatar) becomes a stable local SVG -> NO Gravatar /
 * secure.gravatar.com / s3.mashiro.top anywhere, no remote avatar request for non-QQ users.
 */
add_filter('get_avatar', function ($avatar, $id_or_email, $size = 96, $default = '', $alt = '', $args = array()) {
    // 2G(unify): QQ avatars are localized EVERYWHERE (same as the /link/ message board, which renders
    // all avatars locally). Previously qlogo.cn was kept off page 354; now no remote qlogo is ever emitted
    // -> article comments match the board, no remote QQ image request. (QQ form-preview JS is unaffected.)
    $key = '';
    if (is_object($id_or_email)) {
        if (!empty($id_or_email->comment_author_email)) { $key = $id_or_email->comment_author_email; }
        elseif (!empty($id_or_email->user_email))       { $key = $id_or_email->user_email; }
        elseif (!empty($id_or_email->comment_author))   { $key = $id_or_email->comment_author; }
        elseif (!empty($id_or_email->comment_ID))       { $key = 'comment-' . $id_or_email->comment_ID; }
    } elseif (is_numeric($id_or_email)) {
        $u = get_userdata($id_or_email); $key = $u ? $u->user_email : ('user-' . $id_or_email);
    } elseif (is_string($id_or_email)) { $key = $id_or_email; }
    if ($key === '') { $key = (is_string($alt) && $alt !== '') ? $alt : 'anon'; }
    $sz  = $size ? intval($size) : 80;
    $cls = 'avatar avatar-' . $sz . ' photo ww-local-avatar';
    if (is_array($args) && !empty($args['class'])) {
        $cls .= ' ' . (is_array($args['class']) ? implode(' ', $args['class']) : $args['class']);
    }
    return '<img src="' . esc_url(ww_local_avatar_url($key)) . '" onerror="this.onerror=null;this.src=\'' . esc_js(ww_local_avatar_fallback($key)) . '\'" class="' . esc_attr($cls) . '" alt="'
         . esc_attr(is_string($alt) ? $alt : '') . '" width="' . $sz . '" height="' . $sz . '" />';
}, 99, 6);

/**
 * 2G-04D B/A: also filter get_avatar_url (the URL-only WP API) at priority 99 so NO code path
 * (REST, data attributes, third-party) can emit a Gravatar / secure.gravatar.com / s3.mashiro.top
 * URL. QQ qlogo URLs are kept; everything else (incl empty email) maps to a stable LOCAL svg.
 * QQ commenters still get their qlogo avatar because the parent change_avatar runs on the
 * 'get_avatar' (HTML) filter and our get_avatar filter above keeps qlogo.
 */
add_filter('get_avatar_url', function ($url, $id_or_email = null, $args = array()) {
    // 2G(unify): see get_avatar above — no remote qlogo URL is emitted anywhere; QQ maps to a local avatar.
    $key = '';
    if (is_object($id_or_email)) {
        if (!empty($id_or_email->comment_author_email)) { $key = $id_or_email->comment_author_email; }
        elseif (!empty($id_or_email->user_email))       { $key = $id_or_email->user_email; }
        elseif (!empty($id_or_email->comment_author))   { $key = $id_or_email->comment_author; }
        elseif (!empty($id_or_email->comment_ID))       { $key = 'comment-' . $id_or_email->comment_ID; }
    } elseif (is_numeric($id_or_email)) {
        $u = get_userdata($id_or_email); $key = $u ? $u->user_email : ('user-' . $id_or_email);
    } elseif (is_string($id_or_email)) { $key = $id_or_email; }
    return ww_local_avatar_url($key); // empty key -> 'anon' -> stable local svg
}, 99, 3);

/**
 * 2G-04D C: SITE-WIDE avatar front-end fallback (avatar-local-fallback.js). Globally overrides
 * window.get_gravatar -> local default (kills the comment-form preview's remote/404 build, even
 * from a stale-cached inline Poi), and scrubs any img[src*="s3.mashiro.top/avatar"] / gravatar.com
 * (incl PJAX-inserted / cached HTML) to a local avatar. QQ qlogo is never touched. No cookie,
 * no localStorage, no network. Loaded after 'app' so get_gravatar is already defined.
 */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $f = $dir . '/assets/js/avatar-local-fallback.js';
    if (is_file($f)) {
        wp_enqueue_script('ww-avatar-fallback', $uri . '/assets/js/avatar-local-fallback.js', array('jquery', 'app'), filemtime($f), true);
        wp_localize_script('ww-avatar-fallback', 'wwAvatarFB', array(
            'def'  => $uri . '/assets/avatars/avatar-default.svg',
            'base' => $uri . '/assets/avatars',   // 2G-04E: force Poi.gravatar_url local (defence in depth)
        ));
    }
}, 1009);

/** B: comment-form PREVIEW default avatar -> local default cartoon (was parent images/avatar.jpeg). */
add_filter('comment_form_default_fields', function ($fields) {
    if (isset($fields['avatar'])) {
        $local = get_stylesheet_directory_uri() . '/assets/avatars/avatar-default.svg';
        $fields['avatar'] = preg_replace('#src="[^"]*images/avatar\.jpe?g"#', 'src="' . esc_url($local) . '"', $fields['avatar']);
    }
    return $fields;
}, 25);

/**
 * C: server-side comment captcha — token (one-time, 10-min transient, min 3s) + honeypot.
 * Injected into the comment form (serialized & submitted by the theme's ajax_comment). Logged-in
 * users are exempt (matches the parent norobot's !is_user_logged_in()). Keeps the bilingual
 * "滴，学生卡" checkbox + label (parent siren_robot_comment still also enforces the checkbox).
 */
add_filter('comment_form_default_fields', function ($fields) {
    if (is_user_logged_in()) { return $fields; }
    $token = wp_generate_password(20, false);
    set_transient('ww_ct_' . $token, time(), 600); // value = render time; 10-min expiry
    $hidden = '<input type="hidden" name="ww_ct" value="' . esc_attr($token) . '" />'
            . '<input type="text" name="ww_hp" value="" tabindex="-1" autocomplete="off" aria-hidden="true"'
            . ' style="position:absolute!important;left:-9999px!important;width:1px;height:1px;opacity:0;" />';
    if (isset($fields['url']))        { $fields['url']    .= $hidden; }
    elseif (isset($fields['email']))  { $fields['email']  .= $hidden; }
    elseif (isset($fields['author'])) { $fields['author'] .= $hidden; }
    else { $fields['ww_ct_field'] = $hidden; }
    return $fields;
}, 30);

/** C: validate the captcha server-side on every comment post (theme uses pre_comment_on_post + ajax). */
add_action('pre_comment_on_post', function () {
    if (is_user_logged_in()) { return; }
    $fail = function ($msg) {
        if (function_exists('siren_ajax_comment_err')) { siren_ajax_comment_err($msg); }
        wp_die($msg, '', array('response' => 403));
    };
    if (!empty($_POST['ww_hp'])) { $fail('Spam blocked.'); }                                  // honeypot
    // 2G-06M: 按 IP 隐形限流(防爆破/灌水)。transient 计数,无需 DB 表;只统计通过全部校验的成功评论。
    $ww_ip = isset($_SERVER['REMOTE_ADDR']) ? preg_replace('/[^0-9A-Fa-f:.]/', '', (string) $_SERVER['REMOTE_ADDR']) : '';
    $ww_rk = $ww_ip !== '' ? 'ww_crl_' . md5($ww_ip) : '';
    if ($ww_rk !== '') {
        $ww_rl = get_transient($ww_rk); if (!is_array($ww_rl)) { $ww_rl = array('n' => 0, 'last' => 0); }
        if ((time() - intval($ww_rl['last'])) < 10) { $fail('慢一点 ~ 两条评论至少间隔 10 秒。<br>Please wait ~10 seconds between comments.'); }
        if (intval($ww_rl['n']) >= 5)               { $fail('评论太频繁啦,过几分钟再来吧。<br>Too many comments — please try again in a few minutes.'); }
    }
    $token = isset($_POST['ww_ct']) ? preg_replace('/[^A-Za-z0-9]/', '', (string) $_POST['ww_ct']) : '';
    if ($token === '') { $fail('上车请刷卡。<br>Verification missing — please reload the page.'); }
    $ts = get_transient('ww_ct_' . $token);
    if ($ts === false) { $fail('上车请刷卡。<br>Verification expired/invalid — please reload and retry.'); }
    if ((time() - intval($ts)) < 3) { $fail('慢一点 ~ <br>Please wait a moment before submitting.'); } // min-time
    delete_transient('ww_ct_' . $token);                                                       // one-time
    if ($ww_rk !== '') { set_transient($ww_rk, array('n' => intval($ww_rl['n']) + 1, 'last' => time()), 600); } // 2G-06M: 记一次成功评论
}, 5);

/** C: issue a fresh captcha token after a successful comment (so a 2nd comment works w/o reload). */
function ww_ct_refresh_handler() {
    $token = wp_generate_password(20, false);
    set_transient('ww_ct_' . $token, time(), 600);
    wp_send_json_success(array('token' => $token));
}
add_action('wp_ajax_nopriv_ww_ct_refresh', 'ww_ct_refresh_handler');
add_action('wp_ajax_ww_ct_refresh', 'ww_ct_refresh_handler');

/* Override the AJAX comment renderer (parent siren_ajax_comment_callback, theme_plus.php) so a
 * freshly-posted /link/ (page 354) comment uses the SAME ww_fl_comment sticky-note markup as the
 * page-load list. The parent version emits the old .contents/.main markup -> the board's paper/
 * pushpin CSS (which targets .ww-fl-c-main > .ww-fl-c-row) never applies, so the fresh card had no
 * frame and the avatar floated outside it. Defined in the child body (loads first) -> the parent's
 * function_exists guard skips its copy. Other posts keep the original markup unchanged. */
if (!function_exists('siren_ajax_comment_callback')) {
    function siren_ajax_comment_callback() {
        $comment = wp_handle_comment_submission( wp_unslash( $_POST ) );
        if ( is_wp_error( $comment ) ) {
            $data = $comment->get_error_data();
            if ( !empty( $data ) ) { siren_ajax_comment_err( $comment->get_error_message() ); }
            else { exit; }
        }
        $user = wp_get_current_user();
        do_action( 'set_comment_cookies', $comment, $user );
        $GLOBALS['comment'] = $comment;
        // /link/ board(354)与单篇文章:新评论用和页面加载列表一致的 ww_fl_comment 卡片(2G-06M)。
        if ( function_exists('ww_fl_comment') && ( (int) $comment->comment_post_ID === 354 || get_post_type( $comment->comment_post_ID ) === 'post' ) ) {
            $depth = $comment->comment_parent ? 2 : 1;
            ww_fl_comment( $comment, array( 'max_depth' => (int) get_option('thread_comments_depth', 5) ), $depth );
            echo '</li>';   // ww_fl_comment leaves <li> open for the WP walker; close the single AJAX node
            die();
        }
        // other posts: original Sakura markup (unchanged).
        ?>
        <li <?php comment_class(); ?> id="comment-<?php echo esc_attr(comment_ID()); ?>">
          <div class="contents">
            <div class="comment-arrow">
              <div class="main shadow">
                  <div class="profile">
                    <a href="<?php comment_author_url(); ?>"><?php echo get_avatar( $comment->comment_author_email, '80', '', get_comment_author() ); ?></a>
                  </div>
                  <div class="commentinfo">
                    <section class="commeta">
                      <div class="left">
                        <h4 class="author"><a href="<?php comment_author_url(); ?>"><?php echo get_avatar( $comment->comment_author_email, '80', '', get_comment_author() ); ?><?php comment_author(); ?> <span class="isauthor" title="<?php esc_attr_e('Author', 'fioritura'); ?>"></span></a></h4>
                      </div>
                      <div class="right">
                        <div class="info"><time datetime="<?php comment_date('Y-m-d'); ?>"><?php echo poi_time_since(strtotime($comment->comment_date), true ); ?></time></div>
                      </div>
                    </section>
                  </div>
                  <div class="body">
                    <?php comment_text(); ?>
                  </div>
              </div>
              <div class="arrow-left"></div>
            </div>
          </div>
        </li>
        <?php die();
    }
}

/* ============================================================================
 * WW image upload -> REMOTE image bed (NO permanent local storage).
 * The parent upload_image() (inc/api.php) fatals (PHP 8.2 null->property) when the
 * SM.MS backend has no token -> HTTP 500. Owner requirement: user comment images must
 * go to an external image-bed API, NOT be stored on this server (temp only, then gone).
 * We override the route with a handler that: validates (nonce, real image, 5MB), streams
 * the PHP temp upload straight to the image bed via cURL (the temp file is PHP's own
 * $_FILES tmp, auto-removed at request end -> nothing persists locally), and returns the
 * REMOTE url. If no bed token is configured, it fails GRACEFULLY (clean JSON, never 500).
 * Backend: Cloudinary (credentials in wp-config.php WW_CLOUDINARY_*; secret stays server-side).
 * ========================================================================== */
add_action('rest_api_init', function () {
    register_rest_route('fioritura/v1', '/image/upload', array(
        'methods'             => 'POST',
        'callback'            => 'ww_upload_image_bed',
        'permission_callback' => '__return_true',
    ), true); // override the parent's fatal SM.MS route
}, 11);

function ww_upload_image_bed(WP_REST_Request $request) {
    $reply = function ($ok, $msg, $url = '') {
        return new WP_REST_Response(array(
            'status' => $ok ? 200 : 415, 'success' => (bool) $ok,
            'message' => $msg, 'link' => $url, 'proxy' => $url,
        ), 200);
    };
    if (!check_ajax_referer('wp_rest', '_wpnonce', false)) {
        return new WP_REST_Response(array('status' => 403, 'success' => false, 'message' => 'Unauthorized client.'), 403);
    }
    if (empty($_FILES['cmt_img_file']) || empty($_FILES['cmt_img_file']['tmp_name'])) {
        return $reply(false, '没有收到图片 ｜ No image received.');
    }
    $file = $_FILES['cmt_img_file'];
    if (!empty($file['error']))              { return $reply(false, '上传出错 ｜ Upload error.'); }
    if ((int) $file['size'] > 5*1024*1024)   { return $reply(false, '图片太大,限 5MB ｜ Image too large (5MB max).'); }
    $info = @getimagesize($file['tmp_name']);
    $allowed = array('image/jpeg','image/png','image/gif','image/webp');
    if ($info === false || !in_array($info['mime'], $allowed, true)) {
        return $reply(false, '只支持 JPG/PNG/GIF/WebP 图片 ｜ Only JPG/PNG/GIF/WebP allowed.');
    }
    // Cloudinary signed upload. Credentials live in wp-config.php (WW_CLOUDINARY_*); the secret
    // never reaches the browser. Streams PHP's own $_FILES temp straight to Cloudinary -> nothing
    // is written to our uploads dir (PHP removes the temp file at request end).
    $cloud  = defined('WW_CLOUDINARY_CLOUD')  ? WW_CLOUDINARY_CLOUD  : '';
    $apikey = defined('WW_CLOUDINARY_KEY')    ? WW_CLOUDINARY_KEY    : '';
    $secret = defined('WW_CLOUDINARY_SECRET') ? WW_CLOUDINARY_SECRET : '';
    if ($cloud === '' || $apikey === '' || $secret === '') {
        return $reply(false, '图床还没配置好,先用文字留言吧~ ｜ Image upload isn\'t set up yet.');
    }
    if (!function_exists('curl_init')) { return $reply(false, '服务器不支持上传 ｜ Server cannot upload.'); }
    $name   = preg_replace('/[^\w.\-]/', '_', (string) $file['name']);
    $ts     = time();
    $folder = 'fioritura_comments';
    // Cloudinary signs all non-file params (alphabetical) + api_secret.
    $signature = sha1('folder=' . $folder . '&timestamp=' . $ts . $secret);
    $ch = curl_init('https://api.cloudinary.com/v1_1/' . $cloud . '/image/upload');
    curl_setopt_array($ch, array(
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => array(
            'file'      => new CURLFile($file['tmp_name'], $info['mime'], $name),
            'api_key'   => $apikey,
            'timestamp' => $ts,
            'folder'    => $folder,
            'signature' => $signature,
        ),
        CURLOPT_TIMEOUT => 30,
        CURLOPT_USERAGENT => 'fioritura-board',
    ));
    $body = curl_exec($ch);
    $cerr = curl_error($ch);
    curl_close($ch);
    if ($body === false) { return $reply(false, '图床连接失败,请重试 ｜ Image host unreachable: ' . $cerr); }
    $r = json_decode($body, true);
    if (is_array($r) && !empty($r['secure_url'])) {
        // f_auto = pick best format per browser (webp/avif); q_auto = auto quality -> smaller & faster.
        $url = str_replace('/image/upload/', '/image/upload/f_auto,q_auto/', $r['secure_url']);
        return $reply(true, 'ok', esc_url_raw($url));
    }
    $msg = is_array($r) && isset($r['error']['message']) ? $r['error']['message'] : '上传失败,请重试 ｜ Upload failed.';
    return $reply(false, $msg);
}

/* ============================================================================
 * WW Cloudinary orphan cleanup — an image uploaded but never submitted (user closed the
 * tab / failed the captcha / changed their mind) would otherwise sit in Cloudinary forever.
 * Hourly WP-cron: list the fioritura_comments folder, keep only images actually referenced by
 * a comment, delete the rest once they're older than 2h (grace for in-progress comments).
 * Uses the Cloudinary Admin API (Basic auth key:secret from wp-config).
 * ========================================================================== */
add_action('init', function () {
    if (defined('WW_CLOUDINARY_SECRET') && !wp_next_scheduled('ww_cloudinary_cleanup')) {
        wp_schedule_event(time() + 600, 'hourly', 'ww_cloudinary_cleanup');
    }
});
add_action('ww_cloudinary_cleanup', 'ww_cloudinary_cleanup_run');
function ww_cloudinary_cleanup_run() {
    if (!defined('WW_CLOUDINARY_CLOUD') || !defined('WW_CLOUDINARY_KEY') || !defined('WW_CLOUDINARY_SECRET')) { return; }
    $cloud = WW_CLOUDINARY_CLOUD;
    $auth  = 'Basic ' . base64_encode(WW_CLOUDINARY_KEY . ':' . WW_CLOUDINARY_SECRET);
    // 1) list images in the comments folder
    $list = wp_remote_get(
        'https://api.cloudinary.com/v1_1/' . $cloud . '/resources/image/upload?prefix=fioritura_comments/&max_results=300',
        array('headers' => array('Authorization' => $auth), 'timeout' => 20)
    );
    if (is_wp_error($list)) { return; }
    $data = json_decode(wp_remote_retrieve_body($list), true);
    if (empty($data['resources']) || !is_array($data['resources'])) { return; }
    // 2) public_ids currently referenced by ANY comment
    global $wpdb;
    $used = array();
    $rows = $wpdb->get_col("SELECT comment_content FROM {$wpdb->comments} WHERE comment_content LIKE '%res.cloudinary.com%'");
    foreach ((array) $rows as $c) {
        if (preg_match_all('#/(fioritura_comments/[A-Za-z0-9]+)#', $c, $m)) {
            foreach ($m[1] as $pid) { $used[$pid] = true; }
        }
    }
    // 3) orphans older than 2h -> delete (batched)
    $orphans = array();
    foreach ($data['resources'] as $r) {
        if (empty($r['public_id']) || empty($r['created_at'])) { continue; }
        if (!isset($used[$r['public_id']]) && (time() - strtotime($r['created_at'])) > 7200) {
            $orphans[] = $r['public_id'];
        }
    }
    if (!$orphans) { return; }
    foreach (array_chunk($orphans, 90) as $chunk) {
        $qs = array();
        foreach ($chunk as $pid) { $qs[] = 'public_ids[]=' . rawurlencode($pid); }
        wp_remote_request(
            'https://api.cloudinary.com/v1_1/' . $cloud . '/resources/image/upload?' . implode('&', $qs),
            array('method' => 'DELETE', 'headers' => array('Authorization' => $auth), 'timeout' => 25)
        );
    }
}

/**
 * 2G-05C-FIX7L: comment reply-notification fix + reuse for the /link/ "邮件通知" checkbox.
 * The parent comment_mail_notify() (Sakura/functions.php:933) FATALS on PHP 8.2 — it calls date(Y)
 * with a bareword constant Y at line 991, so a reply to an opted-in comment returns HTTP 500 and
 * sends nothing (a latent crash on article replies too). We remove that broken hook and replace it
 * with a corrected, LOCAL-only (no remote email images) bilingual reply notification that reuses the
 * SAME opt-in meta ('mail_notify') the parent already saves via sakura_comment_notify(), and the same
 * SMTP (FIX7A). The visible article comment UI/templates are unchanged; only the crashing backend
 * notify hook is corrected. Opt-in = the parent commenter checked 邮件通知 (no 'mail_notify'=false meta).
 */
// Child functions.php loads BEFORE the parent, so the parent's add_action('comment_post',
// 'comment_mail_notify') is not registered yet at include time -> remove it on 'init' (after the
// parent registered it) to actually unhook the PHP 8.2 fatal.
add_action('init', function () { remove_action('comment_post', 'comment_mail_notify'); }, 5);
add_action('comment_post', 'ww_comment_reply_notify', 20);
function ww_comment_reply_notify($comment_id) {
    if (function_exists('akina_option') && !akina_option('mail_notify')) { return; }
    $comment = get_comment($comment_id);
    if (!$comment || empty($comment->comment_parent)) { return; }      // only replies
    if ($comment->comment_approved === 'spam') { return; }
    $parent = get_comment($comment->comment_parent);
    if (!$parent) { return; }
    if (get_comment_meta($comment->comment_parent, 'mail_notify', true) === 'false') { return; }  // opted out
    $to = trim((string) $parent->comment_author_email);
    if (!is_email($to)) { return; }
    if (strtolower($to) === strtolower(trim((string) $comment->comment_author_email))) { return; } // not self
    $blog = get_option('blogname');
    $subject = '你在 [' . $blog . '] 的留言有了新回复 ｜ New reply to your comment';
    $link = get_comment_link($comment);
    $msg = '<div style="max-width:600px;margin:0 auto;font-family:-apple-system,Segoe UI,sans-serif;color:#333;line-height:1.7;">'
         . '<p>Dear ' . esc_html($parent->comment_author) . '，</p>'
         . '<p>你在《' . esc_html(get_the_title($comment->comment_post_ID)) . '》的留言收到了来自 <b>' . esc_html($comment->comment_author) . '</b> 的回复：<br>'
         . 'Your comment received a reply from <b>' . esc_html($comment->comment_author) . '</b>:</p>'
         . '<blockquote style="border-left:3px solid #ff9bb3;padding:10px 16px;background:#faf7f8;border-radius:8px;">' . wp_kses_post($comment->comment_content) . '</blockquote>'
         . '<p><a href="' . esc_url($link) . '" style="color:#e26d8a;">点击查看回复 ｜ View the reply</a></p>'
         . '<p style="font-size:12px;color:#999;">本邮件由系统自动发送，请勿直接回复。This is an automated message, please do not reply.</p></div>';
    $headers = array('Content-Type: text/html; charset=UTF-8');
    wp_mail($to, $subject, $msg, $headers);
}


/* ============================================================================
 * Stage 2G-03C-FOOTER-ONLY — non-home footer signature (runtime + pageviews + credit).
 * Enqueue scoped to non-home (footer.php renders there; home uses footer-front.php).
 * Pageview counter = one site-wide integer option, NO cookie/localStorage/fingerprint/IP.
 * ========================================================================== */
/* 2G-06B: hand-made ww-theme-switch REMOVED from the runtime chain (enqueue deleted; JS/CSS moved to
 * /opt/backup). The ORIGINAL Sakura skin switcher (.changeSkin-gear / .skin-menu, Light/Dark + skin
 * backgrounds) is restored — it lives in the child clean-local app (GT() scroll-reveal + changeBG()).
 * The clean app's bg-skin click is repaired so an empty (none) sakura_skin_bg can no longer produce the
 * narrow blank-background residual that ww-theme-switch was created to mask. */

add_action('wp_enqueue_scripts', function () {
    // 2G-04C: enqueue on ALL pages (incl home) so the PJAX-persistent footer shell is styled
    // regardless of entry point. On home the #colophon shell is display:none (no visual footer).
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $css = $dir . '/assets/css/footer-signature.css';
    if (is_file($css)) {
        wp_enqueue_style('ww-footer-signature', $uri . '/assets/css/footer-signature.css', array('ww-site-contract'), filemtime($css));
    }
    $js = $dir . '/assets/js/footer-signature.js';
    if (is_file($js)) {
        wp_enqueue_script('ww-footer-signature', $uri . '/assets/js/footer-signature.js', array(), filemtime($js), true);
    }
    // 2G-03C-FOOTER-REVEAL: Sakurairo-style bottom reveal effect (non-home footer only).
    $rcss = $dir . '/assets/css/footer-reveal.css';
    if (is_file($rcss)) {
        wp_enqueue_style('ww-footer-reveal', $uri . '/assets/css/footer-reveal.css', array('ww-footer-signature'), filemtime($rcss));
    }
    $rjs = $dir . '/assets/js/footer-reveal.js';
    if (is_file($rjs)) {
        wp_enqueue_script('ww-footer-reveal', $uri . '/assets/js/footer-reveal.js', array(), filemtime($rjs), true);
    }
}, 1009);

/**
 * Pageview counter — "本站已被轻轻翻阅：X 次" (page opens, NOT unique visitors).
 * Increments a single site-wide integer option on real front-end full page loads.
 * Privacy: no cookie, no localStorage, no fingerprint, no IP — just one integer +1.
 * Excludes admin/REST/AJAX/cron/feed/robots/sitemap/preview/404/favicon and PJAX
 * fragment requests (X-PJAX), so only full page loads count. Refresh counts. The home
 * IS counted (it just shows no footer). wp-login/xmlrpc don't reach template_redirect.
 */
/**
 * 2G-06B Sakurairo-style theme switcher (local): ww-skin.css + ww-skin.js, site-wide. Operates the
 * original .skin-menu shell (gear toggle stays the clean app's); its buttons use .ww-skin-btn (NOT
 * .menu-list) so the clean app's changeBG()/font_control never bind to them. No remote, no parent app.
 */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $c = $dir . '/assets/css/ww-skin.css';
    if (is_file($c)) { wp_enqueue_style('ww-skin', $uri . '/assets/css/ww-skin.css', array('ww-site-contract'), filemtime($c)); }
    $j = $dir . '/assets/js/ww-skin.js';
    if (is_file($j)) { wp_enqueue_script('ww-skin', $uri . '/assets/js/ww-skin.js', array(), filemtime($j), true); }
}, 1012);

/**
 * 2G-06B: depth + "QQ pop-in" for content/item blocks (ww-blocks.css + ww-blocks-pop.js), site-wide.
 * Pop is IntersectionObserver-driven and self-cleaning; reduced-motion safe. Dequeued on /test.
 */
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $c = $dir . '/assets/css/ww-blocks.css';
    if (is_file($c)) { wp_enqueue_style('ww-blocks', $uri . '/assets/css/ww-blocks.css', array('ww-site-contract'), filemtime($c)); }
    $j = $dir . '/assets/js/ww-blocks-pop.js';
    if (is_file($j)) { wp_enqueue_script('ww-blocks-pop', $uri . '/assets/js/ww-blocks-pop.js', array(), filemtime($j), true); }
    $jl = $dir . '/assets/js/ww-postlist-link.js';
    if (is_file($jl)) { wp_enqueue_script('ww-postlist-link', $uri . '/assets/js/ww-postlist-link.js', array(), filemtime($jl), true); }
    $mlc = $dir . '/assets/css/ww-music-loader.css';
    if (is_file($mlc)) { wp_enqueue_style('ww-music-loader', $uri . '/assets/css/ww-music-loader.css', array(), filemtime($mlc)); }
    $mlj = $dir . '/assets/js/ww-music-loader.js';
    if (is_file($mlj)) { wp_enqueue_script('ww-music-loader', $uri . '/assets/js/ww-music-loader.js', array(), filemtime($mlj), true); }
}, 1013);

add_action('template_redirect', function () {
    if (is_admin() || is_feed() || is_robots() || is_preview() || is_404()) { return; }
    if (defined('REST_REQUEST') && REST_REQUEST) { return; }
    if (defined('DOING_AJAX') && DOING_AJAX) { return; }
    if (defined('DOING_CRON') && DOING_CRON) { return; }
    if (function_exists('is_favicon') && is_favicon()) { return; }
    if (!empty($_SERVER['HTTP_X_PJAX'])) { return; }          // skip PJAX fragment loads
    if (isset($_GET['sitemap']) || isset($_GET['robots'])) { return; }
    $v = (int) get_option('ww_site_pageviews', 0);
    update_option('ww_site_pageviews', $v + 1);
}, 1);


/* ============================================================================
 * Stage 2G-04 — Live2D / 看板娘 (LOCAL-only). Non-home pages only (home uses
 * footer-front.php and must stay a clean one-screen). NO remote, NO api/index.php
 * (the model texture is now a static local PNG), NO cookie/localStorage.
 * ========================================================================== */
add_action('wp_enqueue_scripts', function () {
    // 2G-04B: 看板娘 on ALL public pages incl HOME + mobile (original site behavior).
    // Home one-screen is position:fixed-safe.
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $lib = $dir . '/assets/js/live2d.js';
    $loc = $dir . '/assets/js/live2d-local.js';
    $css = $dir . '/assets/css/live2d-local.css';
    if (!is_file($dir . '/assets/live2d/Pio/appv4.json')) { return; } // OSS: Live2D off by default (no bundled model). Drop a model into assets/live2d/ and wire it up to enable.
    if (is_file($lib)) {
        wp_enqueue_script('ww-live2d', $uri . '/assets/js/live2d.js', array(), filemtime($lib), true);
    }
    if (is_file($loc)) {
        wp_enqueue_script('ww-live2d-local', $uri . '/assets/js/live2d-local.js', array('ww-live2d'), filemtime($loc), true);
        wp_localize_script('ww-live2d-local', 'wwLive2D', array(
            'model'    => $uri . '/assets/live2d/Pio/appv4.json',          // default (costume-0)
            'costumes' => array(                                            // LOCAL static costume list (no api/index.php)
                $uri . '/assets/live2d/Pio/appv4_0.json',
                $uri . '/assets/live2d/Pio/appv4_1.json',
                $uri . '/assets/live2d/Pio/appv4_2.json',
                $uri . '/assets/live2d/Pio/appv4_3.json',
                $uri . '/assets/live2d/Pio/appv4_4.json',
                $uri . '/assets/live2d/Pio/appv4_5.json',
            ),
            'tips'     => $uri . '/assets/live2d/tips.json?ver=' . filemtime($dir . '/assets/live2d/tips.json'), // LOCAL tips (no remote hitokoto); filemtime cache-bust so edits show without hard refresh
        ));
    }
    if (is_file($css)) {
        wp_enqueue_style('ww-live2d-local', $uri . '/assets/css/live2d-local.css', array('ww-site-contract'), filemtime($css));
    }
}, 1010);

/* Live2D DOM (canvas + tips bubble + Hide/Switch/Save tools), printed via wp_footer so
 * it sits OUTSIDE #page (PJAX-persistent), non-home only. Source: prod footer.php 125-133,
 * onclick handlers reimplemented locally in live2d-local.js. */
add_action('wp_footer', function () {
    if (!is_file(get_stylesheet_directory() . '/assets/live2d/Pio/appv4.json')) { return; } // OSS: no bundled model -> no Live2D DOM.
    $ww_l2d_hide = '';
    echo "\n<!-- 2G-04C Live2D (local) -->\n"
       . '<div class="prpr"' . $ww_l2d_hide . '><div class="mashiro-tips"></div>'
       . '<canvas id="live2d" width="280" height="250" class="live2d"></canvas>'
       . '<div class="ww-l2d-tools" role="group" aria-label="Live2D tools">'
       .   '<span class="ww-l2d-btn" data-act="talk"   role="button" tabindex="0" aria-label="说话 Talk"   title="说话 Talk"><span class="ww-l2d-ico"><svg class="ww-l2d-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5.5 4h13A1.5 1.5 0 0 1 20 5.5v8a1.5 1.5 0 0 1-1.5 1.5H12l-4 3.5V15H5.5A1.5 1.5 0 0 1 4 13.5v-8A1.5 1.5 0 0 1 5.5 4z"/></svg></span></span>'
       .   '<span class="ww-l2d-btn" data-act="switch" role="button" tabindex="0" aria-label="换装 Switch" title="换装 Switch"><span class="ww-l2d-ico"><svg class="ww-l2d-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 4 4.5 7l1.8 2.8L8 9v10a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V9l1.7.8L19.5 7 15 4a3 3 0 0 1-6 0z"/></svg></span></span>'
       .   '<span class="ww-l2d-btn" data-act="save"   role="button" tabindex="0" aria-label="拍照 Save"   title="拍照 Save"><span class="ww-l2d-ico"><svg class="ww-l2d-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 8h2.2l1.3-2h7l1.3 2H19a1 1 0 0 1 1 1v8.5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13" r="3"/></svg></span></span>'
       .   '<span class="ww-l2d-btn ww-l2d-hide-btn" data-act="hide" role="button" tabindex="0" aria-label="隐藏 Hide" title="隐藏 Hide"><span class="ww-l2d-ico"><svg class="ww-l2d-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3.5 12s3.5-6 8.5-6 8.5 6 8.5 6-3.5 6-8.5 6-8.5-6-8.5-6z"/><circle cx="12" cy="12" r="2.6"/><path d="M4 4 20 20"/></svg></span></span>'
       . '</div></div>' . "
";
}, 20);


/* ============================================================================
 * Stage 2G-04C — PJAX smooth shell: unified footer #colophon shell + page-state machine.
 * footer.php prints #colophon on non-home; footer-front.php now prints the SAME shell
 * HIDDEN on home (via ww_footer_colophon_html(true)). A pathname-driven state machine
 * (ww-page-state.js) toggles #colophon visibility so Sakura PJAX can swap #page
 * across the home<->non-home boundary without a full reload.
 * ========================================================================== */
if (!function_exists('ww_footer_colophon_html')) {
    function ww_footer_colophon_html($hidden = false) {
        $ww_start   = 1474736725;
        $ww_elapsed = max(0, time() - $ww_start);
        $ww_d = floor($ww_elapsed / 86400);
        $ww_h = floor(($ww_elapsed % 86400) / 3600);
        $ww_m = floor(($ww_elapsed % 3600) / 60);
        $ww_s = $ww_elapsed % 60;
        $ww_views = (int) get_option('ww_site_pageviews', 0);
        $cls = 'site-footer' . ($hidden ? ' ww-footer-hidden' : '');
        ob_start(); ?>
	<footer id="colophon" class="<?php echo $cls; ?>" role="contentinfo"<?php echo $hidden ? ' aria-hidden="true"' : ''; ?>>
		<div class="site-info" theme-info="Fioritura v<?php echo FIORITURA_VERSION; ?>">
			<div class="footertext">
				<p style="color: #666666;"><?php echo akina_option('footer_info', ''); ?></p>
			</div>
			<div class="footer-device">
				<div class="ww-footer-signature" aria-label="Site footer signature">
					<p class="ww-footer-line ww-footer-runtime">
						<span class="ww-footer-main">本站已在风雨中度过：<span id="ww-runtime" data-start="<?php echo $ww_start; ?>"><?php printf('%d天 %02d小时 %02d分 %02d秒', $ww_d, $ww_h, $ww_m, $ww_s); ?></span></span>
						<span class="ww-footer-sub">weathered, still here.</span>
					</p>
					<p class="ww-footer-line ww-footer-views">
						<span class="ww-footer-main">本站已被轻轻翻阅：<span id="ww-pageviews"><?php echo esc_html($ww_views); ?></span> 次</span>
						<span class="ww-footer-sub">opened like a quiet page.</span>
					</p>
					<p class="ww-footer-line ww-footer-credit">© Crafted with <span class="ww-heart" aria-label="love">❤</span> by Your Name</p>
				</div>
			</div>
		</div>
	</footer>
		<?php return ob_get_clean();
    }
}
add_action('wp_enqueue_scripts', function () {
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $f = $dir . '/assets/js/ww-page-state.js';
    if (is_file($f)) {
        wp_enqueue_script('ww-page-state', $uri . '/assets/js/ww-page-state.js', array(), filemtime($f), true);
    }
}, 1011);


/**
 * 2G-04H SOURCE-CUT: serve a child-local CLEAN sakura-app for the 'app' handle, so the parent
 * getqqinfo() (which called get_gravatar() -> s3/gravatar/d41d8 .jpg and an $.ajax to the qqinfo
 * REST route) is NEVER loaded. We only swap the REGISTERED 'app' src + ver (keeping its localized
 * Poi / fioritura_option / fioritura_global and its dependents), so every script that deps on 'app'
 * still works. The parent theme files are NOT modified. Test child only.
 */
add_action('wp_enqueue_scripts', function () {
    // 2G-06B FAIL-CLOSED: always repoint the 'app' handle to the child clean-local app. If that file is
    // missing we DO NOT silently fall back to the parent Sakura/js/sakura-app.js (which carries
    // getqqinfo() -> gravatar/qqinfo/s3/d41d8). Instead we log a clear error and leave 'app' pointing at
    // the (missing) clean path so the dangerous parent app is NEVER served.
    global $wp_scripts;
    if (!isset($wp_scripts->registered['app'])) { return; }
    $clean_path = get_stylesheet_directory() . '/assets/js/fioritura-app.js';
    $clean_uri  = get_stylesheet_directory_uri() . '/assets/js/fioritura-app.js';
    if (!is_file($clean_path)) {
        error_log('[2G-06B] FATAL: child clean app missing (' . $clean_path . '); refusing to fall back to parent sakura-app.js. The "app" handle will 404 by design (fail-closed).');
    }
    $wp_scripts->registered['app']->src = $clean_uri;
    $wp_scripts->registered['app']->ver = is_file($clean_path) ? filemtime($clean_path) : 'missing-failclosed';
}, 9999);

/**
 * 2G-05C-FIX7D: force LOCAL Sakura base assets (no jsdelivr). The parent theme enqueues js_lib /
 * saukra_css from cdn.jsdelivr.net unless two akina_options are true; those flipped to false and the
 * remote bundles 404'd (Refused-to-execute lib.min.js -> "$ is not a function" -> whole site fell back
 * to default styling). Instead of relying on the option, we rewrite the registered handles to the
 * LOCAL copies that already ship with the parent theme (cdn/js/lib.js, cdn/css/lib.css, child style.css).
 * Mirrors the app-swap above; parent files are NOT modified; the clean-local 'app' swap is unaffected.
 */
add_action('wp_enqueue_scripts', function () {
    global $wp_scripts, $wp_styles;
    $turi = get_template_directory_uri(); $tdir = get_template_directory();
    if (isset($wp_scripts->registered['js_lib']) && strpos((string) $wp_scripts->registered['js_lib']->src, 'jsdelivr') !== false) {
        $lf = $tdir . '/cdn/js/lib.js';
        $wp_scripts->registered['js_lib']->src = $turi . '/cdn/js/lib.js';
        $wp_scripts->registered['js_lib']->ver = is_file($lf) ? filemtime($lf) : FIORITURA_VERSION;
    }
    if (isset($wp_styles->registered['saukra_css']) && strpos((string) $wp_styles->registered['saukra_css']->src, 'jsdelivr') !== false) {
        $sf = get_stylesheet_directory() . '/style.css';
        $wp_styles->registered['saukra_css']->src = get_stylesheet_uri();
        $wp_styles->registered['saukra_css']->ver = is_file($sf) ? filemtime($sf) : FIORITURA_VERSION;
    }
    foreach ($wp_styles->registered as $h => $obj) {
        if (isset($obj->src) && strpos((string) $obj->src, 'jsdelivr') !== false && strpos((string) $obj->src, 'cdn/css/lib') !== false) {
            $cf = $tdir . '/cdn/css/lib.css';
            $wp_styles->registered[$h]->src = $turi . '/cdn/css/lib.css';
            $wp_styles->registered[$h]->ver = is_file($cf) ? filemtime($cf) : FIORITURA_VERSION;
        }
    }
}, 10000);

/*
 * 2G-05C-FIX7I (ROOT FIX): the read-time filter on option_optionsframework_sakura_child_clean_rebase
 * that USED to live here (FIX7D/FIX7G — forcing jsdelivr_cdn_test=1, app_no_jsdelivr_cdn=1,
 * sakura_skin_bg='none,...', aplayer_server='off', focus_skin scrub) has been REMOVED. It was a
 * firefighting patch needed only because OptionsFramework had silently re-created the child store
 * 'optionsframework_sakura_child_clean_rebase' from Sakura DEFAULTS (empty cover + jsdelivr on). The
 * child store is now the CANONICAL store: rebuilt from the real config (optionsframework_sakura) with
 * those same safe values written into it PERSISTENTLY (jsdelivr_cdn_test=1, app_no_jsdelivr_cdn=1,
 * sakura_skin_bg='none,...', aplayer_server='off', lazyload_spinner=''). akina_option() now reads the
 * correct values directly from the DB — no read-time backfill, no borrowing from the parent store. The
 * local-asset handle swap above (jsdelivr-guarded, a no-op while jsdelivr_cdn_test=1) and the Meting
 * REST unregister below are kept only as cheap defense-in-depth; neither rewrites option values.
 */

/**
 * 2G-05C-FIX7G: defensively remove the parent Sakura Meting/APlayer REST route on the test site so a
 * stray/cached request returns 404 instead of the 301-empty-Location redirect loop. Child-layer only;
 * parent files untouched; other fioritura/v1 routes (and the source-cut) are unaffected.
 */
// 2G-06R: meting/qqinfo 死路由已从根上在 inc/api.php 删除，原 rest_endpoints 擦除器(叠屎)一并移除。

/**
 * 2G-06B: BotUI biography chat (LOCAL). Enqueue Vue -> BotUI -> init + css on the biography template
 * only. botui-init.js is self-contained (bundles Vue) + auto-starts on #hello-mashiro; fontawesome:false
 * so the 1.2MB FA never loads; all paths are local (assets/botui/), no dirty-theme / remote dependency.
 */
add_action('wp_enqueue_scripts', function () {
    if (!is_page_template('page-biography.php')) { return; }
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri(); $b = '/assets/botui/';
    if (is_file($dir . $b . 'botui.min.css')) { wp_enqueue_style('ww-botui', $uri . $b . 'botui.min.css', array(), filemtime($dir . $b . 'botui.min.css')); }
    $card = get_stylesheet_directory() . '/assets/css/botui-card.css';
    if (is_file($card)) { wp_enqueue_style('ww-botui-card', $uri . '/assets/css/botui-card.css', array('ww-botui'), filemtime($card)); }
    wp_enqueue_script('ww-vue', $uri . $b . 'vue.min.js', array(), filemtime($dir . $b . 'vue.min.js'), true);
    wp_enqueue_script('ww-botui', $uri . $b . 'botui.min.js', array('ww-vue'), filemtime($dir . $b . 'botui.min.js'), true);
    wp_enqueue_script('ww-botui-init', $uri . $b . 'botui-init.js', array('ww-botui'), filemtime($dir . $b . 'botui-init.js'), true);
}, 20);

/* 2G-06B: 通用摘要清理 —— 有些正文含手敲的 &nbsp;/多空格,自动摘要会带出难看的大空隙。
 * 全站把连续空白(空格/制表/换行/&nbsp;)压成单个空格。不针对任何单篇文章。 */
add_filter('get_the_excerpt', function ($e) {
    if (!is_string($e) || $e === '') { return $e; }
    $e = str_replace(array('&nbsp;', "\xc2\xa0"), ' ', $e);
    // 双语两行摘要:压掉行内多余空格,但保留换行(行间);去掉空行,最多两行。
    $lines = preg_split('/\r\n|\r|\n/', $e);
    $lines = array_map(function ($l) { return trim(preg_replace('/[ \t\x{00a0}]+/u', ' ', $l)); }, $lines);
    $lines = array_values(array_filter($lines, function ($l) { return $l !== ''; }));
    return implode("\n", array_slice($lines, 0, 2));
}, 99);

/* 站主(user 1 / admin_email)的头像 = 本地占位副本(assets/avatars/owner-avatar.png)。
 * 其他人仍走既有的本地默认头像逻辑。优先级 100,在既有 prio99 覆盖之后。 */
function ww_owner_avatar($url, $id_or_email, $args = array()) {
    $owner_email = strtolower((string) get_option('admin_email'));
    $is_owner = false;
    if (is_numeric($id_or_email)) { $is_owner = ((int) $id_or_email === 1); }
    elseif (is_object($id_or_email)) {
        if (!empty($id_or_email->user_id) && (int) $id_or_email->user_id === 1) { $is_owner = true; }
        elseif (!empty($id_or_email->comment_author_email) && strtolower($id_or_email->comment_author_email) === $owner_email) { $is_owner = true; }
    } elseif (is_string($id_or_email)) { $is_owner = (strtolower(trim($id_or_email)) === $owner_email); }
    if ($is_owner) { return get_stylesheet_directory_uri() . '/assets/avatars/owner-avatar.png'; }
    return $url;
}
add_filter('get_avatar_url', 'ww_owner_avatar', 100, 3);


/* shared site-owner verified badge (icon + bilingual tooltip) used in BOTH the article comments
 * (akina_comment_format) and the /link/ message board (ww_fl_comment) — anti-impersonation. */
if (!function_exists('ww_owner_badge')) {
    function ww_owner_badge() {
        return '<span class="ww-owner-badge" title="站长本人 ｜ Verified Site Owner" aria-label="Verified Site Owner"><svg viewBox="0 0 24 24" width="12" height="12" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="11" fill="rgba(255,255,255,.9)"></circle><path d="M7.5 12.4l2.7 2.7 6-6.2" fill="none" stroke="#c0532f" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg><span class="ww-owner-badge-t">站长 · Owner</span></span>';
    }
}

/* 2G-06B: child override of the parent comment renderer (parent wraps it in function_exists and the
 * child loads first, so THIS wins). ww child comment renderer. Changes vs parent:
 *   - REMOVED the level/VIP badge (get_author_class) entirely — level system gone at the root.
 *   - Replaced the text "Blogger/博主" tag with an ICON verified badge shown ONLY for the site
 *     owner (user 1 / owner email), with a bilingual tooltip (站长 ｜ Site Owner). */
if (!function_exists('akina_comment_format')) {
    function akina_comment_format($comment, $args, $depth) {
        $GLOBALS['comment'] = $comment;
        $ww_is_owner = ((int) $comment->user_id === 1) || (strtolower((string) $comment->comment_author_email) === strtolower((string) get_option('admin_email')));
        $ww_badge = $ww_is_owner ? ww_owner_badge() : '';
        ?>
        <li <?php comment_class(); ?> id="comment-<?php echo esc_attr(comment_ID()); ?>">
            <div class="contents">
                <div class="comment-arrow">
                    <div class="main shadow">
                        <div class="profile">
                            <a href="<?php comment_author_url(); ?>" target="_blank" rel="nofollow"><?php echo str_replace('src=', 'src="/wp-content/themes/Fioritura/images/svg/loader/trans.ajax-spinner-preloader.svg" onerror="imgError(this,1)" data-src=', get_avatar($comment->comment_author_email, '80', '', get_comment_author(), array('class' => array('lazyload')))); ?></a>
                        </div>
                        <div class="commentinfo">
                            <section class="commeta">
                                <div class="left">
                                    <h4 class="author"><a href="<?php comment_author_url(); ?>" target="_blank" rel="nofollow"><?php echo get_avatar($comment->comment_author_email, '24', '', get_comment_author()); ?><?php echo $ww_badge; ?> <?php comment_author(); ?></a></h4>
                                </div>
                                <?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth']))); ?>
                                <div class="right">
                                    <div class="info"><time datetime="<?php comment_date('Y-m-d'); ?>"><?php echo poi_time_since(strtotime($comment->comment_date_gmt), true); ?></time><?php echo siren_get_useragent($comment->comment_agent); ?><?php echo mobile_get_useragent_icon($comment->comment_agent); ?>&nbsp;<?php if (akina_option('open_location')) { _e('Location', 'fioritura'); ?>: <?php echo convertip(get_comment_author_ip()); } ?>
                                        <?php if (current_user_can('manage_options') && (wp_is_mobile() == false)) {
                                            $comment_ID = $comment->comment_ID;
                                            $i_private = get_comment_meta($comment_ID, '_private', true);
                                            $flag = ' <i class="fa fa-snowflake-o" aria-hidden="true"></i> <a href="javascript:;" data-actionp="set_private" data-idp="' . get_comment_id() . '" id="sp" class="sm" style="color:rgba(0,0,0,.35)">' . __("Private", "fioritura") . ': <span class="has_set_private">';
                                            if (!empty($i_private)) { $flag .= __("Yes", "fioritura") . ' <i class="fa fa-lock" aria-hidden="true"></i>'; }
                                            else { $flag .= __("No", "fioritura") . ' <i class="fa fa-unlock" aria-hidden="true"></i>'; }
                                            $flag .= '</span></a>';
                                            $flag .= edit_comment_link('<i class="fa fa-pencil-square-o" aria-hidden="true"></i> ' . __("Edit", "mashiro"), ' <span style="color:rgba(0,0,0,.35)">', '</span>');
                                            echo $flag;
                                        } ?></div>
                                </div>
                            </section>
                        </div>
                        <div class="body">
                            <?php comment_text(); ?>
                        </div>
                    </div>
                    <div class="arrow-left"></div>
                </div>
            </div>
            <hr>
        <?php
    }
}

/* 2G-06B: bilibili 评论表情本地化 —— 父主题显示评论时把表情指向远程 jsdelivr,但 50 个小图在
 * images/smilies/bili/ 本地已有。把评论文本里的远程 bili URL 重写为本地(先长后短,避免 hd 漏网)。
 * 只改指向、不下载、不占额外流量。ww_localize_bili */
add_filter('comment_text', function ($t) {
    if (strpos($t, 'moezx/cdn') === false) { return $t; }
    $local = '/wp-content/themes/Fioritura/images/smilies/bili/';
    $t = str_replace('https://cdn.jsdelivr.net/gh/moezx/cdn@2.9.4/img/bili/hd/ic_emoji_', $local, $t);
    $t = str_replace('https://cdn.jsdelivr.net/gh/moezx/cdn@2.9.4/img/bili/', $local, $t);
    return $t;
}, 20);

/* 2G(emote): LOCAL bilibili emote picker panel (child). The parent push_bili_smilies() points the
 * panel images at remote jsdelivr; the 50 sprite PNGs already live in Sakura/images/smilies/bili/.
 * This rebuilds the SAME markup/classes (so the parent emotion CSS + grin() insert still apply) but
 * with LOCAL urls, and uses each sprite's FIRST FRAME as the static icon (inline background-size
 * overrides the parent .emotion-select-parent{background-size:cover}); on hover the parent CSS shows
 * .emotion-select-child which animates the full sprite. No remote request, no hd/ic_emoji needed. */
if (!function_exists('ww_bili_panel_local')) {
    function ww_bili_panel_local() {
        $names = array('baiyan','fadai','koubi','qinqin','weiqu','bishi','fanu','kun','se','weixiao','bizui','ganga','lengmo','shengbing','wunai','chan','guilian','liubixue','shengqi','xiaoku','daku','guzhang','liuhan','shuizhao','xieyanxiao','dalao','haixiu','liulei','sikao','yiwen','dalian','heirenwenhao','miantian','tiaokan','yun','dianzan','huaixiao','mudengkoudai','tiaopi','zaijian','doge','jingxia','nanguo','touxiao','zhoumei','facai','keai','outu','tuxue','zhuakuang');
        $base = get_template_directory_uri() . '/images/smilies/bili/';
        $dir  = get_template_directory() . '/images/smilies/bili/';
        $out = '';
        foreach ($names as $n) {
            $p = $dir . $n . '.png';
            $h = 32;
            if (is_file($p)) { $sz = @getimagesize($p); if ($sz && !empty($sz[1])) { $h = (int) $sz[1]; } }
            $frames = max(1, (int) round($h / 32));
            $url = esc_url($base . $n . '.png');
            $out .= '<span class="emotion-secter emotion-item emotion-select-parent" onclick="grin(\'' . esc_js($n) . '\',type=\'Math\')" '
                  . 'style="background-image:url(' . $url . ');background-size:32px auto;background-position:center top;background-repeat:no-repeat;">'
                  . '<div class="img emotion-select-child" style="background-image:url(' . $url . ');'
                  . 'animation-duration:' . ($frames * 40) . 'ms;animation-timing-function:steps(' . $frames . ');'
                  . 'transform:translateY(-' . ($h - 32) . 'px);height:' . $h . 'px;"></div></span>';
        }
        return $out;
    }
}

/* 2G(emote): LOCAL 颜文字 (kaomoji) panel — plain text emoticons; clicking inserts the literal text
 * into the comment box (handled in message-board.js). No images, no remote. Paired with bilibili tab. */
if (!function_exists('ww_kaomoji_panel')) {
    function ww_kaomoji_panel() {
        $kao = array(
            '(｡･ω･｡)',
            '(=・ω・=)',
            '(・∀・)',
            '(◕‿◕)',
            '(＾▽＾)',
            '(¬‿¬)',
            '(＞﹏＜)',
            '(T_T)',
            '(￣▽￣)',
            '(≧▽≦)',
            '(◔◡◔)',
            '(・_・;)',
            '(｡♥‿♥｡)',
            '(￢‿￢)',
            '(；一_一)',
            '(・ω<)',
            '(｀・ω・´)',
            '(☆▽☆)',
            '(ノ_<。)',
            '(づ｡◕‿‿◕｡)づ',
            '(๑•̀ㅂ•́)و✧',
            'ヽ(°〇°)ﾉ',
            '( ˘ ³˘)♥',
            '(*≧ω≦)'
        );
        $out = '<div class="ww-kao-grid">';
        foreach ($kao as $k) {
            $out .= '<span class="ww-kao" role="button" tabindex="0" data-kao="' . esc_attr($k) . '" title="' . esc_attr($k) . '">' . esc_html($k) . '</span>';
        }
        $out .= '</div>';
        return $out;
    }
}


/* 2G(unify): drop the parent Sakura change_avatar filter. Our get_avatar filter (prio 99) already
 * rebuilds every avatar from ww_local_avatar_url (QQ -> qlogo, else local), and the parent's
 * 'type_3' branch does a server-side file_get_contents() to ptlogin2.qq.com — a remote call we never
 * want. Removed on 'init' (child loads before the parent adds it, so we cannot remove at file scope). */
add_action('init', function () { remove_filter('get_avatar', 'change_avatar', 10); }, 20);


/* 2G(emote): enqueue the shared emote popup (bilibili + 颜文字) on ARTICLE/page comment pages — NOT the
 * /link/ board (page 354), which loads its own copy via message-board.css/js. Parent comments.php now
 * renders the two-tab panel with ww_bili_panel_local() + ww_kaomoji_panel(). */
add_action('wp_enqueue_scripts', function () {
    if (is_page(354)) { return; } // WW根治: emote 站级(留言板除外),供 PJAX 后仍在 <head>
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $c = $dir . '/assets/css/emote-panel.css';
    if (is_file($c)) { wp_enqueue_style('ww-emote-panel', $uri . '/assets/css/emote-panel.css', array(), filemtime($c)); }
    $j = $dir . '/assets/js/emote-panel.js';
    if (is_file($j)) { wp_enqueue_script('ww-emote-panel', $uri . '/assets/js/emote-panel.js', array(), filemtime($j), true); }
}, 20);


/* 2G(excerpt): the parent Sakura excerpt_length filter mb_substr()'s the_excerpt output to 80 chars,
 * which cut our bilingual two-line excerpts (Chinese line + <p>/<br> tags already ~80). Our excerpts are
 * hand-written and already concise, so drop the truncation and show them in full (both languages). */
add_action('init', function () { remove_filter('the_excerpt', 'excerpt_length'); }, 20);


/* ============================================================================
 * 2G(excerpt UI): bilingual excerpt editor — two length-capped fields (one Chinese line + one English
 * line) in the post editor. Each is hard-capped (client maxlength + server mb_substr) so it stays a
 * single line without overflow or mid-word truncation. On save they are combined into post_excerpt as
 * "zh\nen", which the front end already renders as two lines (get_the_excerpt keeps the newline; the
 * parent 80-char cut was removed). The native Excerpt box is removed to keep one source of truth.
 * ========================================================================== */
if (!defined('WW_EXC_ZH_MAX')) { define('WW_EXC_ZH_MAX', 50); }   // 中文一行上限
if (!defined('WW_EXC_EN_MAX')) { define('WW_EXC_EN_MAX', 120); }  // English one line max

add_action('add_meta_boxes', function () {
    remove_meta_box('postexcerpt', 'post', 'normal');   // hide the native single Excerpt box
    add_meta_box('ww_excerpt_bi', '双语摘要 ｜ Bilingual excerpt', 'ww_excerpt_metabox', 'post', 'normal', 'high');
});

function ww_excerpt_metabox($post) {
    wp_nonce_field('ww_excerpt_save', 'ww_excerpt_nonce');
    $zh = get_post_meta($post->ID, '_ww_excerpt_zh', true);
    $en = get_post_meta($post->ID, '_ww_excerpt_en', true);
    // 兼容:若旧数据只在 post_excerpt(两行),拆出来预填
    if ($zh === '' && $en === '' && $post->post_excerpt !== '') {
        $parts = preg_split('/\r\n|\r|\n/', $post->post_excerpt);
        $zh = isset($parts[0]) ? $parts[0] : '';
        $en = isset($parts[1]) ? $parts[1] : '';
    }
    $zhmax = WW_EXC_ZH_MAX; $enmax = WW_EXC_EN_MAX;
    ?>
    <style>
    .ww-exc-row{margin:12px 0}
    .ww-exc-row label{display:block;font-weight:600;margin-bottom:5px}
    .ww-exc-row input{width:100%;box-sizing:border-box;font-size:14px;padding:8px 10px;border:1px solid #ccd0d4;border-radius:4px}
    .ww-exc-count{float:right;color:#888;font-weight:400;font-size:12px}
    .ww-exc-count.ww-over{color:#d63638;font-weight:600}
    .ww-exc-note{color:#888;margin:8px 0 0;font-size:12px}
    </style>
    <div class="ww-exc-row">
        <label>中文摘要 <span class="ww-exc-count" data-for="ww_exc_zh" data-max="<?php echo $zhmax; ?>"></span></label>
        <input type="text" id="ww_exc_zh" name="ww_exc_zh" maxlength="<?php echo $zhmax; ?>" value="<?php echo esc_attr($zh); ?>" placeholder="一行中文摘要，最多 <?php echo $zhmax; ?> 字">
    </div>
    <div class="ww-exc-row">
        <label>English excerpt <span class="ww-exc-count" data-for="ww_exc_en" data-max="<?php echo $enmax; ?>"></span></label>
        <input type="text" id="ww_exc_en" name="ww_exc_en" maxlength="<?php echo $enmax; ?>" value="<?php echo esc_attr($en); ?>" placeholder="One English line, up to <?php echo $enmax; ?> characters">
    </div>
    <p class="ww-exc-note">前台显示为两行(中文 / English)。字数已锁上限，避免溢出、绝不中途截断。</p>
    <script>
    (function(){
        function upd(id){var el=document.getElementById(id);if(!el)return;var c=document.querySelector('.ww-exc-count[data-for="'+id+'"]');if(!c)return;var max=+c.getAttribute('data-max');var n=el.value.length;c.textContent=n+' / '+max;c.classList.toggle('ww-over',n>=max);}
        ['ww_exc_zh','ww_exc_en'].forEach(function(id){var el=document.getElementById(id);if(!el)return;el.addEventListener('input',function(){upd(id);});upd(id);});
    })();
    </script>
    <?php
}

// 读取并清洗提交的两行(共用)
function ww_excerpt_from_post() {
    if (!isset($_POST['ww_excerpt_nonce']) || !wp_verify_nonce($_POST['ww_excerpt_nonce'], 'ww_excerpt_save')) { return null; }
    $zh = isset($_POST['ww_exc_zh']) ? sanitize_text_field(wp_unslash($_POST['ww_exc_zh'])) : '';
    $en = isset($_POST['ww_exc_en']) ? sanitize_text_field(wp_unslash($_POST['ww_exc_en'])) : '';
    $zh = trim(function_exists('mb_substr') ? mb_substr($zh, 0, WW_EXC_ZH_MAX) : substr($zh, 0, WW_EXC_ZH_MAX));
    $en = trim(function_exists('mb_substr') ? mb_substr($en, 0, WW_EXC_EN_MAX) : substr($en, 0, WW_EXC_EN_MAX));
    return array($zh, $en);
}
// 保存两个 meta 字段(编辑器回填用)
add_action('save_post_post', function ($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
    if (!current_user_can('edit_post', $post_id)) { return; }
    $r = ww_excerpt_from_post();
    if ($r === null) { return; }
    update_post_meta($post_id, '_ww_excerpt_zh', $r[0]);
    update_post_meta($post_id, '_ww_excerpt_en', $r[1]);
}, 10);
// 把两行合成写入 post_excerpt —— 用 wp_insert_post_data(保存前改数据,无递归)
add_filter('wp_insert_post_data', function ($data, $postarr) {
    if (!isset($postarr['post_type']) || $postarr['post_type'] !== 'post') { return $data; }
    $r = ww_excerpt_from_post();
    if ($r === null) { return $data; }
    $lines = array();
    if ($r[0] !== '') { $lines[] = $r[0]; }
    if ($r[1] !== '') { $lines[] = $r[1]; }
    $data['post_excerpt'] = implode("\n", $lines);
    return $data;
}, 10, 2);


/* ============================================================================
 * 2G-06E 文章页摘要盒(独立字段)—— 与上面的「双语摘要(列表/标签页描述 -> post_excerpt)」
 * 完全分开:这里存 _ww_summary_zh / _ww_summary_en,只在【单篇文章正文顶部】渲染成 .ww-excerpt
 * 盒子(见 tpl/content-single.php)。留空 = 不显示。无 API / key / 外部请求。
 * ========================================================================== */
add_action('add_meta_boxes', function () {
    add_meta_box('ww_post_summary', '文章页摘要盒 | Article summary（标题下显示）', 'ww_post_summary_metabox', 'post', 'normal', 'high');
});
function ww_post_summary_metabox($post) {
    wp_nonce_field('ww_post_summary_save', 'ww_post_summary_nonce');
    $zh = get_post_meta($post->ID, '_ww_summary_zh', true);
    $en = get_post_meta($post->ID, '_ww_summary_en', true);
    $ta = 'width:100%;box-sizing:border-box;font-size:14px;padding:8px 10px;border:1px solid #ccd0d4;border-radius:4px;line-height:1.7';
    echo '<div style="margin:12px 0"><label style="display:block;font-weight:600;margin-bottom:5px">中文摘要（正文页显示）</label>';
    echo '<textarea name="ww_sum_zh" rows="3" style="'.$ta.'" placeholder="显示在文章标题下方的摘要盒里，可多行。留空则不显示。">'.esc_textarea($zh).'</textarea></div>';
    echo '<div style="margin:12px 0"><label style="display:block;font-weight:600;margin-bottom:5px">English summary（可选）</label>';
    echo '<textarea name="ww_sum_en" rows="3" style="'.$ta.'" placeholder="Optional English summary, shown under the title too.">'.esc_textarea($en).'</textarea></div>';
    echo '<p style="color:#888;margin:8px 0 0;font-size:12px">这是<strong>文章页正文顶部</strong>的摘要盒，和上面「双语摘要（列表/标签页描述）」是<strong>两个独立字段</strong>，互不影响。留空则文章页不显示。</p>';
}
add_action('save_post_post', function ($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
    if (wp_is_post_revision($post_id)) { return; }
    if (!isset($_POST['ww_post_summary_nonce']) || !wp_verify_nonce($_POST['ww_post_summary_nonce'], 'ww_post_summary_save')) { return; }
    if (!current_user_can('edit_post', $post_id)) { return; }
    $zh = isset($_POST['ww_sum_zh']) ? sanitize_textarea_field(wp_unslash($_POST['ww_sum_zh'])) : '';
    $en = isset($_POST['ww_sum_en']) ? sanitize_textarea_field(wp_unslash($_POST['ww_sum_en'])) : '';
    if (trim($zh) !== '') { update_post_meta($post_id, '_ww_summary_zh', $zh); } else { delete_post_meta($post_id, '_ww_summary_zh'); }
    if (trim($en) !== '') { update_post_meta($post_id, '_ww_summary_en', $en); } else { delete_post_meta($post_id, '_ww_summary_en'); }
}, 10);

// 浮动封面的弧形裁剪(见 ww-skin.css:把 mask 换成 clip-path 以免冻结 loader 动画)。
// 隐藏内联 <clipPath>,objectBoundingBox 坐标=原 mask 路径 M0,0 H100 V100 Q50,84 0,100 Z 除以 100。
// 用 width/height:0 + overflow:hidden(不是 display:none,否则 clip-path 引用在部分浏览器失效)。
add_action('wp_footer', function () {
    echo '<svg width="0" height="0" aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden">'
       . '<defs><clipPath id="ww-cover-arc" clipPathUnits="objectBoundingBox">'
       . '<path d="M0,0 H1 V1 Q0.5,0.84 0,1 Z"/></clipPath></defs></svg>';
}, 99);

/* WW reading-progress bar (rewritten). The old Sakura #bar/.scrollbar was deleted at the root
 * (header.php div + style.css .scrollbar + app scroll handler) — ugly + a stubborn cached orange.
 * This fresh bar is output INLINE in the footer, so there is no cached CSS/JS to fight: every page
 * load ships the current markup, style and script. Blue gradient, tracks scroll %. */
add_action('wp_footer', function () {
    ?>
    <div id="ww-reading-bar" aria-hidden="true"></div>
    <style id="ww-reading-bar-css">#ww-reading-bar{position:fixed;top:0;left:0;height:3px;width:0;background:linear-gradient(to right,rgb(127,127,213),rgb(134,168,231),rgb(145,234,228));z-index:100000;transition:width .12s ease;pointer-events:none;box-shadow:0 0 6px -1px rgba(127,127,213,.5)}</style>
    <script>(function(){var b=document.getElementById('ww-reading-bar');if(!b)return;function u(){var h=document.documentElement,sc=h.scrollTop||document.body.scrollTop||0,m=h.scrollHeight-h.clientHeight;b.style.width=(m>0?Math.min(100,sc/m*100):0)+'%';}window.addEventListener('scroll',u,{passive:true});window.addEventListener('resize',u);u();})();</script>
    <?php
}, 20);

/* ============================================================================
 * FIORITURA MERGE — parent Sakura functions.php appended below the child body,
 * reproducing the EXACT WordPress child-theme load order (child first, parent
 * second). The only cross-file collision, akina_comment_format(), is
 * function_exists-guarded on BOTH sides, so the child's owner-badge version
 * (defined above) wins and the parent's guarded copy is skipped — no redeclare.
 * ========================================================================== */
/**
 * Sakura functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Sakura
 */

define('FIORITURA_VERSION', wp_get_theme()->get('Version'));
define('BUILD_VERSION', '3');

//ini_set('display_errors', true);
//error_reporting(E_ALL);
error_reporting(E_ALL ^ E_NOTICE);

if (!function_exists('akina_setup')):
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */

    if (!function_exists('optionsframework_init')) {
        define('OPTIONS_FRAMEWORK_DIRECTORY', get_template_directory_uri() . '/inc/');
        require_once dirname(__FILE__) . '/inc/options-framework.php';
    }

    function akina_setup()
{
        /*
         * Make theme available for translation.
         * Translations can be filed in the /languages/ directory.
         * If you're building a theme based on Akina, use a find and replace
         * to change 'akina' to the name of your theme in all the template files.
         */
        load_theme_textdomain('fioritura', get_template_directory() . '/languages');

        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
         */
        add_theme_support('post-thumbnails');
        set_post_thumbnail_size(150, 150, true);

        // This theme uses wp_nav_menu() in one location.
        register_nav_menus(array(
            'primary' => __('Nav Menus', 'fioritura'), //导航菜单
        ));

        /*
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ));

        /*
         * Enable support for Post Formats.
         * See https://developer.wordpress.org/themes/functionality/post-formats/
         */
        add_theme_support('post-formats', array(
            'aside',
            'image',
            'status',
        ));

        // Set up the WordPress core custom background feature.
        add_theme_support('custom-background', apply_filters('akina_custom_background_args', array(
            'default-color' => 'ffffff',
            'default-image' => '',
        )));

        add_filter('pre_option_link_manager_enabled', '__return_true');

        // 优化代码
        //去除头部冗余代码
        remove_action('wp_head', 'feed_links_extra', 3);
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'index_rel_link');
        remove_action('wp_head', 'start_post_rel_link', 10, 0);
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', 'wp_generator'); //隐藏wordpress版本
        remove_filter('the_content', 'wptexturize'); //取消标点符号转义

        //remove_action('rest_api_init', 'wp_oembed_register_route');
        //remove_filter('rest_pre_serve_request', '_oembed_rest_pre_serve_request', 10, 4);
        //remove_filter('oembed_dataparse', 'wp_filter_oembed_result', 10);
        //remove_filter('oembed_response_data', 'get_oembed_response_data_rich', 10, 4);
        //remove_action('wp_head', 'wp_oembed_add_discovery_links');
        //remove_action('wp_head', 'wp_oembed_add_host_js');
        remove_action('template_redirect', 'rest_output_link_header', 11, 0);

        function coolwp_remove_open_sans_from_wp_core()
    {
            wp_deregister_style('open-sans');
            wp_register_style('open-sans', false);
            wp_enqueue_style('open-sans', '');
        }
        add_action('init', 'coolwp_remove_open_sans_from_wp_core');

        /**
         * Disable the emoji's
         */
        function disable_emojis()
    {
            remove_action('wp_head', 'print_emoji_detection_script', 7);
            remove_action('admin_print_scripts', 'print_emoji_detection_script');
            remove_action('wp_print_styles', 'print_emoji_styles');
            remove_action('admin_print_styles', 'print_emoji_styles');
            remove_filter('the_content_feed', 'wp_staticize_emoji');
            remove_filter('comment_text_rss', 'wp_staticize_emoji');
            remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
            add_filter('tiny_mce_plugins', 'disable_emojis_tinymce');
        }
        add_action('init', 'disable_emojis');

        /**
         * Filter function used to remove the tinymce emoji plugin.
         *
         * @param    array  $plugins
         * @return   array             Difference betwen the two arrays
         */
        function disable_emojis_tinymce($plugins)
    {
            if (is_array($plugins)) {
                return array_diff($plugins, array('wpemoji'));
            } else {
                return array();
            }
        }

        // 移除菜单冗余代码
        add_filter('nav_menu_css_class', 'my_css_attributes_filter', 100, 1);
        add_filter('nav_menu_item_id', 'my_css_attributes_filter', 100, 1);
        add_filter('page_css_class', 'my_css_attributes_filter', 100, 1);
        function my_css_attributes_filter($var)
    {
            return is_array($var) ? array_intersect($var, array('current-menu-item', 'current-post-ancestor', 'current-menu-ancestor', 'current-menu-parent')) : '';
        }

    }
endif;
add_action('after_setup_theme', 'akina_setup');

function admin_lettering()
{
    echo '<style type="text/css">body{font-family: Microsoft YaHei;}</style>';
}
add_action('admin_head', 'admin_lettering');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function akina_content_width()
{
    $GLOBALS['content_width'] = apply_filters('akina_content_width', 640);
}
add_action('after_setup_theme', 'akina_content_width', 0);

/**
 * Enqueue scripts and styles.
 */
function sakura_scripts()
{
    if (akina_option('jsdelivr_cdn_test')) {
        wp_enqueue_script('js_lib', get_template_directory_uri() . '/cdn/js/lib.js', array(), FIORITURA_VERSION . akina_option('cookie_version', ''), true);
    } else {
        wp_enqueue_script('js_lib', 'https://cdn.jsdelivr.net/gh/mashirozx/Sakura@' . FIORITURA_VERSION . '/cdn/js/lib.min.js', array(), FIORITURA_VERSION, true);
    }
    if (akina_option('app_no_jsdelivr_cdn')) {
        wp_enqueue_style('saukra_css', get_stylesheet_uri(), array(), FIORITURA_VERSION);
        wp_enqueue_script('app', get_template_directory_uri() . '/js/sakura-app.js', array(), FIORITURA_VERSION, true);
    } else {
        wp_enqueue_style('saukra_css', 'https://cdn.jsdelivr.net/gh/mashirozx/Sakura@' . FIORITURA_VERSION . '/style.min.css', array(), FIORITURA_VERSION);
        wp_enqueue_script('app', 'https://cdn.jsdelivr.net/gh/mashirozx/Sakura@' . FIORITURA_VERSION . '/js/sakura-app.min.js', array(), FIORITURA_VERSION, true);
    }

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    // 20161116 @Louie
    $mv_live = akina_option('focus_mvlive') ? 'open' : 'close';
    $movies = akina_option('focus_amv') ? array('url' => akina_option('amv_url'), 'name' => akina_option('amv_title'), 'live' => $mv_live) : 'close';
    $auto_height = akina_option('focus_height') ? 'fixed' : 'auto';
    $code_lamp = 'close';
    // if (wp_is_mobile()) {
    //     $auto_height = 'fixed';
    // }
    //拦截移动端
    version_compare($GLOBALS['wp_version'], '5.1', '>=') ? $reply_link_version = 'new' : $reply_link_version = 'old';
    $gravatar_url = akina_option('gravatar_proxy') ?: 'secure.gravatar.com/avatar';
    wp_localize_script('app', 'Poi', array(
        'pjax' => akina_option('poi_pjax'),
        'movies' => $movies,
        'windowheight' => $auto_height,
        'codelamp' => $code_lamp,
        'ajaxurl' => admin_url('admin-ajax.php'),
        'order' => get_option('comment_order'), // ajax comments
        'formpostion' => 'bottom', // ajax comments 默认为bottom，如果你的表单在顶部则设置为top。
        'reply_link_version' => $reply_link_version,
        'api' => esc_url_raw(rest_url()),
        'nonce' => wp_create_nonce('wp_rest'),
        'google_analytics_id' => akina_option('google_analytics_id', ''),
        'gravatar_url' => $gravatar_url
    ));
}
add_action('wp_enqueue_scripts', 'sakura_scripts');

/**
 * load .php.
 */
require get_template_directory() . '/inc/decorate.php';
require get_template_directory() . '/inc/swicher.php';
require get_template_directory() . '/inc/api.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * function update
 */
require get_template_directory() . '/inc/theme_plus.php';
require get_template_directory() . '/inc/categories-images.php';

//Comment Location Start
function convertip($ip)
{
    error_reporting(E_ALL ^ E_NOTICE);
    $dat_path = dirname(__FILE__) . '/inc/QQWry.Dat';
    if (!$fd = @fopen($dat_path, 'rb')) {
        return 'IP date file not exists or access denied';
    }
    $ip = explode('.', $ip);
    $ipNum = intval($ip[0]) * 16777216 + intval($ip[1]) * 65536 + intval($ip[2]) * 256 + intval($ip[3]);
    $DataBegin = fread($fd, 4);
    $DataEnd = fread($fd, 4);
    $ipbegin = implode('', unpack('L', $DataBegin));
    if ($ipbegin < 0) {
        $ipbegin += pow(2, 32);
    }

    $ipend = implode('', unpack('L', $DataEnd));
    if ($ipend < 0) {
        $ipend += pow(2, 32);
    }

    $ipAllNum = ($ipend - $ipbegin) / 7 + 1;
    $BeginNum = 0;
    $EndNum = $ipAllNum;
    // 显式初始化:while 条件与后续字符串拼接依赖这些变量(PHP8+ 未定义变量会告警)
    $ip1num = 0; $ip2num = 0;
    $ipAddr1 = ''; $ipAddr2 = '';
    while ($ip1num > $ipNum || $ip2num < $ipNum) {
        $Middle = intval(($EndNum + $BeginNum) / 2);
        fseek($fd, $ipbegin + 7 * $Middle);
        $ipData1 = fread($fd, 4);
        if (strlen($ipData1) < 4) {
            fclose($fd);
            return 'System Error';
        }
        $ip1num = implode('', unpack('L', $ipData1));
        if ($ip1num < 0) {
            $ip1num += pow(2, 32);
        }

        if ($ip1num > $ipNum) {
            $EndNum = $Middle;
            continue;
        }
        $DataSeek = fread($fd, 3);
        if (strlen($DataSeek) < 3) {
            fclose($fd);
            return 'System Error';
        }
        $DataSeek = implode('', unpack('L', $DataSeek . chr(0)));
        fseek($fd, $DataSeek);
        $ipData2 = fread($fd, 4);
        if (strlen($ipData2) < 4) {
            fclose($fd);
            return 'System Error';
        }
        $ip2num = implode('', unpack('L', $ipData2));
        if ($ip2num < 0) {
            $ip2num += pow(2, 32);
        }

        if ($ip2num < $ipNum) {
            if ($Middle == $BeginNum) {
                fclose($fd);
                return 'Unknown';
            }
            $BeginNum = $Middle;
        }
    }
    $ipFlag = fread($fd, 1);
    if ($ipFlag == chr(1)) {
        $ipSeek = fread($fd, 3);
        if (strlen($ipSeek) < 3) {
            fclose($fd);
            return 'System Error';
        }
        $ipSeek = implode('', unpack('L', $ipSeek . chr(0)));
        fseek($fd, $ipSeek);
        $ipFlag = fread($fd, 1);
    }
    if ($ipFlag == chr(2)) {
        $AddrSeek = fread($fd, 3);
        if (strlen($AddrSeek) < 3) {
            fclose($fd);
            return 'System Error';
        }
        $ipFlag = fread($fd, 1);
        if ($ipFlag == chr(2)) {
            $AddrSeek2 = fread($fd, 3);
            if (strlen($AddrSeek2) < 3) {
                fclose($fd);
                return 'System Error';
            }
            $AddrSeek2 = implode('', unpack('L', $AddrSeek2 . chr(0)));
            fseek($fd, $AddrSeek2);
        } else {
            fseek($fd, -1, SEEK_CUR);
        }
        while (($char = fread($fd, 1)) != chr(0)) {
            $ipAddr2 .= $char;
        }

        $AddrSeek = implode('', unpack('L', $AddrSeek . chr(0)));
        fseek($fd, $AddrSeek);
        while (($char = fread($fd, 1)) != chr(0)) {
            $ipAddr1 .= $char;
        }

    } else {
        fseek($fd, -1, SEEK_CUR);
        while (($char = fread($fd, 1)) != chr(0)) {
            $ipAddr1 .= $char;
        }

        $ipFlag = fread($fd, 1);
        if ($ipFlag == chr(2)) {
            $AddrSeek2 = fread($fd, 3);
            if (strlen($AddrSeek2) < 3) {
                fclose($fd);
                return 'System Error';
            }
            $AddrSeek2 = implode('', unpack('L', $AddrSeek2 . chr(0)));
            fseek($fd, $AddrSeek2);
        } else {
            fseek($fd, -1, SEEK_CUR);
        }
        while (($char = fread($fd, 1)) != chr(0)) {
            $ipAddr2 .= $char;
        }
    }
    fclose($fd);
    if (preg_match('/http/i', $ipAddr2)) {
        $ipAddr2 = '';
    }
    $ipaddr = "$ipAddr1 $ipAddr2";
    $ipaddr = preg_replace('/CZ88.Net/is', '', $ipaddr);
    $ipaddr = preg_replace('/^s*/is', '', $ipaddr);
    $ipaddr = preg_replace('/s*$/is', '', $ipaddr);
    if (preg_match('/http/i', $ipaddr) || $ipaddr == '') {
        $ipaddr = 'Unknown';
    }
    $ipaddr = iconv('gbk', 'utf-8//IGNORE', $ipaddr);
    if ($ipaddr != '  ') {
        return $ipaddr;
    } else {
        $ipaddr = 'Unknown';
    }

    return $ipaddr;
}
//Comment Location End

/**
 * COMMENT FORMATTING
 *
 * 标准的 lazyload 输出头像
 * <?php echo str_replace( 'src=', 'src="/wp-content/themes/Fioritura/images/svg/loader/index.ajax-spinner-preloader.svg" onerror="imgError(this,1)" data-src=', get_avatar( $comment->comment_author_email, '80', '', get_comment_author(), array( 'class' => array( 'lazyload' ) ) ) ); ?>
 *
 * 如果不延时是这样的
 * <?php echo get_avatar( $comment->comment_author_email, '80', '', get_comment_author() ); ?>
 *
 */
if (!function_exists('akina_comment_format')) {
    function akina_comment_format($comment, $args, $depth)
    {
        $GLOBALS['comment'] = $comment;
        ?>
		<li <?php comment_class();?> id="comment-<?php echo esc_attr(comment_ID()); ?>">
			<div class="contents">
				<div class="comment-arrow">
					<div class="main shadow">
						<div class="profile">
							<a href="<?php comment_author_url();?>" target="_blank" rel="nofollow"><?php echo str_replace('src=', 'src="/wp-content/themes/Fioritura/images/svg/loader/trans.ajax-spinner-preloader.svg" onerror="imgError(this,1)" data-src=', get_avatar($comment->comment_author_email, '80', '', get_comment_author(), array('class' => array('lazyload')))); ?></a>
						</div>
						<div class="commentinfo">
							<section class="commeta">
								<div class="left">
									<h4 class="author"><a href="<?php comment_author_url();?>" target="_blank" rel="nofollow"><?php echo get_avatar($comment->comment_author_email, '24', '', get_comment_author()); ?><span class="bb-comment isauthor" title="<?php _e('Author', 'fioritura');?>"><?php _e('Blogger', 'fioritura'); /*博主*/?></span> <?php comment_author();?> <?php echo get_author_class($comment->comment_author_email, $comment->user_id); ?></a></h4>
								</div>
								<?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth'])));?>
								<div class="right">
									<div class="info"><time datetime="<?php comment_date('Y-m-d');?>"><?php echo poi_time_since(strtotime($comment->comment_date_gmt), true); //comment_date(get_option('date_format'));  ?></time><?php echo siren_get_useragent($comment->comment_agent); ?><?php echo mobile_get_useragent_icon($comment->comment_agent); ?>&nbsp;<?php if(akina_option('open_location')){ _e('Location', 'fioritura'); /*来自*/?>: <?php echo convertip(get_comment_author_ip());} ?>
    									<?php if (current_user_can('manage_options') and (wp_is_mobile() == false)) {
            $comment_ID = $comment->comment_ID;
            $i_private = get_comment_meta($comment_ID, '_private', true);
            $flag .= ' <i class="fa fa-snowflake-o" aria-hidden="true"></i> <a href="javascript:;" data-actionp="set_private" data-idp="' . get_comment_id() . '" id="sp" class="sm" style="color:rgba(0,0,0,.35)">' . __("Private", "fioritura") . ': <span class="has_set_private">';
            if (!empty($i_private)) {
                $flag .= __("Yes", "fioritura") . ' <i class="fa fa-lock" aria-hidden="true"></i>';
            } else {
                $flag .= __("No", "fioritura") . ' <i class="fa fa-unlock" aria-hidden="true"></i>';
            }
            $flag .= '</span></a>';
            $flag .= edit_comment_link('<i class="fa fa-pencil-square-o" aria-hidden="true"></i> ' . __("Edit", "mashiro"), ' <span style="color:rgba(0,0,0,.35)">', '</span>');
            echo $flag;
        }?></div>
								</div>
							</section>
						</div>
						<div class="body">
							<?php comment_text();?>
						</div>
					</div>
					<div class="arrow-left"></div>
				</div>
			</div>
			<hr>
		<?php
}
}

/**
 * 获取访客VIP样式
 */
function get_author_class($comment_author_email, $user_id)
{
    global $wpdb;
    $author_count = count($wpdb->get_results(
        "SELECT comment_ID as author_count FROM $wpdb->comments WHERE comment_author_email = '$comment_author_email' "));
    if ($author_count >= 1 && $author_count < 5) //数字可自行修改，代表评论次数。
    {
        echo '<span class="showGrade0" title="Lv0"><img src="/wp-content/themes/Fioritura/images/level/level_0.svg" style="height: 1.5em; max-height: 1.5em; display: inline-block;"></span>';
    } else if ($author_count >= 6 && $author_count < 10) {
        echo '<span class="showGrade1" title="Lv1"><img src="/wp-content/themes/Fioritura/images/level/level_1.svg" style="height: 1.5em; max-height: 1.5em; display: inline-block;"></span>';
    } else if ($author_count >= 10 && $author_count < 20) {
        echo '<span class="showGrade2" title="Lv2"><img src="/wp-content/themes/Fioritura/images/level/level_2.svg" style="height: 1.5em; max-height: 1.5em; display: inline-block;"></span>';
    } else if ($author_count >= 20 && $author_count < 40) {
        echo '<span class="showGrade3" title="Lv3"><img src="/wp-content/themes/Fioritura/images/level/level_3.svg" style="height: 1.5em; max-height: 1.5em; display: inline-block;"></span>';
    } else if ($author_count >= 40 && $author_count < 80) {
        echo '<span class="showGrade4" title="Lv4"><img src="/wp-content/themes/Fioritura/images/level/level_4.svg" style="height: 1.5em; max-height: 1.5em; display: inline-block;"></span>';
    } else if ($author_count >= 80 && $author_count < 160) {
        echo '<span class="showGrade5" title="Lv5"><img src="/wp-content/themes/Fioritura/images/level/level_5.svg" style="height: 1.5em; max-height: 1.5em; display: inline-block;"></span>';
    } else if ($author_count >= 160) {
        echo '<span class="showGrade6" title="Lv6"><img src="/wp-content/themes/Fioritura/images/level/level_6.svg" style="height: 1.5em; max-height: 1.5em; display: inline-block;"></span>';
    }

}

/**
 * post views
 */
function restyle_text($number)
{
    switch (akina_option('statistics_format')) {
        case "type_2": //23,333 次访问
            return number_format($number);
            break;
        case "type_3": //23 333 次访问
            return number_format($number, 0, '.', ' ');
            break;
        case "type_4": //23k 次访问
            if ($number >= 1000) {
                return round($number / 1000, 2) . 'k';
            } else {
                return $number;
            }
            break;
        default:
            return $number;
    }
}

function set_post_views()
{
    if (is_singular()) {
        global $post;
        $post_id = intval($post->ID);
        if ($post_id) {
            $views = (int) get_post_meta($post_id, 'views', true);
            if (!update_post_meta($post_id, 'views', ($views + 1))) {
                add_post_meta($post_id, 'views', 1, true);
            }
        }
    }
}

add_action('get_header', 'set_post_views');

function get_post_views($post_id)
{
    if (akina_option('statistics_api') == 'wp_statistics') {
        if (!function_exists('wp_statistics_pages')) {
            return __('Please install pulgin <a href="https://wordpress.org/plugins/wp-statistics/" target="_blank">WP-Statistics</a>', 'fioritura');
        } else {
            return restyle_text(wp_statistics_pages('total', 'uri', $post_id));
        }
    } else {
        $views = get_post_meta($post_id, 'views', true);
        if ($views == '') {
            return 0;
        } else {
            return restyle_text($views);
        }
    }
}

/*
 * Ajax点赞
 */
add_action('wp_ajax_nopriv_specs_zan', 'specs_zan');
add_action('wp_ajax_specs_zan', 'specs_zan');
function specs_zan()
{
    global $wpdb, $post;
    $id = $_POST["um_id"];
    $action = $_POST["um_action"];
    if ($action == 'ding') {
        $specs_raters = get_post_meta($id, 'specs_zan', true);
        $expire = time() + 99999999;
        $domain = ($_SERVER['HTTP_HOST'] != 'localhost') ? $_SERVER['HTTP_HOST'] : false; // make cookies work with localhost
        setcookie('specs_zan_' . $id, $id, $expire, '/', $domain, false);
        if (!$specs_raters || !is_numeric($specs_raters)) {
            update_post_meta($id, 'specs_zan', 1);
        } else {
            update_post_meta($id, 'specs_zan', ($specs_raters + 1));
        }
        echo get_post_meta($id, 'specs_zan', true);
    }
    die;
}

/*
 * 友情链接
 */
function get_the_link_items($id = null)
{
    $bookmarks = get_bookmarks('orderby=date&category=' . $id);
    $output = '';
    if (!empty($bookmarks)) {
        $output .= '<ul class="link-items fontSmooth">';
        foreach ($bookmarks as $bookmark) {
            if (empty($bookmark->link_description)) {
                $bookmark->link_description = __('This guy is so lazy ╮(╯▽╰)╭', 'fioritura');
            }

            if (empty($bookmark->link_image)) {
                $bookmark->link_image = 'https://view.moezx.cc/images/2017/12/30/Transparent_Akkarin.th.jpg';
            }

            $output .= '<li class="link-item"><a class="link-item-inner effect-apollo" href="' . $bookmark->link_url . '" title="' . $bookmark->link_description . '" target="_blank" rel="friend"><img class="lazyload" onerror="imgError(this,1)" data-src="' . $bookmark->link_image . '" src="/wp-content/themes/Fioritura/images/svg/loader/trans.ajax-spinner-preloader.svg"><span class="sitename">' . $bookmark->link_name . '</span><div class="linkdes">' . $bookmark->link_description . '</div></a></li>';
        }
        $output .= '</ul>';
    }
    return $output;
}

function get_link_items()
{
    $linkcats = get_terms('link_category');
    if (!empty($linkcats)) {
        foreach ($linkcats as $linkcat) {
            $result .= '<h3 class="link-title"><span class="link-fix">' . $linkcat->name . '</span></h3>';
            if ($linkcat->description) {
                $result .= '<div class="link-description">' . $linkcat->description . '</div>';
            }

            $result .= get_the_link_items($linkcat->term_id);
        }
    } else {
        $result = get_the_link_items();
    }
    return $result;
}

// 2G-06R: gravatar_cn 远程代理已删——priority 99 的 get_avatar_url 本地过滤器(2G-04D)已无条件把所有头像映射为本地,gravatar_cn(priority 4)的输出被完全覆盖,是死代码。

/*
 * 自定义默认头像
 */
add_filter('avatar_defaults', 'mytheme_default_avatar');

function mytheme_default_avatar($avatar_defaults)
{
    //$new_avatar_url = get_template_directory_uri() . '/images/default_avatar.png';
    $new_avatar_url = 'https://cn.gravatar.com/avatar/b745710ae6b0ce9dfb13f5b7c0956be1';
    $avatar_defaults[$new_avatar_url] = 'Default Avatar';
    return $avatar_defaults;
}

/*
 * 阻止站内文章互相Pingback
 */
function theme_noself_ping(&$links)
{
    $home = get_option('home');
    foreach ($links as $l => $link) {
        if (0 === strpos($link, $home)) {
            unset($links[$l]);
        }
    }

}
add_action('pre_ping', 'theme_noself_ping');

/*
 * 订制body类
 */
function akina_body_classes($classes)
{
    // Adds a class of group-blog to blogs with more than 1 published author.
    if (is_multi_author()) {
        $classes[] = 'group-blog';
    }
    // Adds a class of hfeed to non-singular pages.
    if (!is_singular()) {
        $classes[] = 'hfeed';
    }
    // 定制中文字体class
    $classes[] = 'chinese-font';
    /*if(!wp_is_mobile()) {
    $classes[] = 'serif';
    }*/
    $classes[] = $_COOKIE['dark'.akina_option('cookie_version', '')] == '1' ? 'dark' : ' ';
    return $classes;
}
add_filter('body_class', 'akina_body_classes');

/*
 * 图片CDN
 */
add_filter('upload_dir', 'wpjam_custom_upload_dir');
function wpjam_custom_upload_dir($uploads)
{
    $upload_path = '';
    $upload_url_path = akina_option('qiniu_cdn');

    if (empty($upload_path) || 'wp-content/uploads' == $upload_path) {
        $uploads['basedir'] = WP_CONTENT_DIR . '/uploads';
    } elseif (0 !== strpos($upload_path, ABSPATH)) {
        $uploads['basedir'] = path_join(ABSPATH, $upload_path);
    } else {
        $uploads['basedir'] = $upload_path;
    }

    $uploads['path'] = $uploads['basedir'] . $uploads['subdir'];

    if ($upload_url_path) {
        $uploads['baseurl'] = $upload_url_path;
        $uploads['url'] = $uploads['baseurl'] . $uploads['subdir'];
    }
    return $uploads;
}

/*
 * 删除自带小工具
 */
function unregister_default_widgets()
{
    unregister_widget("WP_Widget_Pages");
    unregister_widget("WP_Widget_Calendar");
    unregister_widget("WP_Widget_Archives");
    unregister_widget("WP_Widget_Links");
    unregister_widget("WP_Widget_Meta");
    unregister_widget("WP_Widget_Search");
    //unregister_widget("WP_Widget_Text");
    unregister_widget("WP_Widget_Categories");
    unregister_widget("WP_Widget_Recent_Posts");
    //unregister_widget("WP_Widget_Recent_Comments");
    //unregister_widget("WP_Widget_RSS");
    //unregister_widget("WP_Widget_Tag_Cloud");
    unregister_widget("WP_Nav_Menu_Widget");
}
add_action("widgets_init", "unregister_default_widgets", 11);

/**
 * Jetpack setup function.
 *
 * See: https://jetpack.com/support/infinite-scroll/
 * See: https://jetpack.com/support/responsive-videos/
 */
function akina_jetpack_setup()
{
    // Add theme support for Infinite Scroll.
    add_theme_support('infinite-scroll', array(
        'container' => 'main',
        'render' => 'akina_infinite_scroll_render',
        'footer' => 'page',
    ));

    // Add theme support for Responsive Videos.
    add_theme_support('jetpack-responsive-videos');
}
add_action('after_setup_theme', 'akina_jetpack_setup');

/**
 * Custom render function for Infinite Scroll.
 */
function akina_infinite_scroll_render()
{
    while (have_posts()) {
        the_post();
        if (is_search()):
            get_template_part('tpl/content', 'search');
        else:
            get_template_part('tpl/content', get_post_format());
        endif;
    }
}

/*
 * 编辑器增强
 */
function enable_more_buttons($buttons)
{
    $buttons[] = 'hr';
    $buttons[] = 'del';
    $buttons[] = 'sub';
    $buttons[] = 'sup';
    $buttons[] = 'fontselect';
    $buttons[] = 'fontsizeselect';
    $buttons[] = 'cleanup';
    $buttons[] = 'styleselect';
    $buttons[] = 'wp_page';
    $buttons[] = 'anchor';
    $buttons[] = 'backcolor';
    return $buttons;
}
add_filter("mce_buttons_3", "enable_more_buttons");
// 下载按钮
function download($atts, $content = null)
{
    return '<a class="download" href="' . $content . '" rel="external"
target="_blank" title="下载地址">
<span><i class="iconfont down icon-pulldown"></i>Download</span></a>';}
add_shortcode("download", "download");

add_action('after_wp_tiny_mce', 'bolo_after_wp_tiny_mce');
function bolo_after_wp_tiny_mce($mce_settings)
{
    ?>
<script type="text/javascript">
QTags.addButton( 'download', '下载按钮', "[download]下载地址[/download]" );
function bolo_QTnextpage_arg1() {
}
</script>
<?php }

/*
 * 后台登录页
 * @M.J
 */
//Login Page style
function custom_login()
{
    //echo '<link rel="stylesheet" type="text/css" href="' . get_bloginfo('template_directory') . '/inc/login.css" />'."\n";
    echo '<link rel="stylesheet" type="text/css" href="' . get_template_directory_uri() . '/inc/login.css?' . FIORITURA_VERSION . '" />' . "\n";
    //echo '<script type="text/javascript" src="'.get_bloginfo('template_directory').'/js/jquery.min.js"></script>'."\n";
    echo '<script type="text/javascript" src="/wp-content/themes/Fioritura/local-assets/js/jquery-1.9.0.min.js"></script>' . "\n";
}

add_action('login_head', 'custom_login');

//Login Page Title
function custom_headertitle($title)
{
    return get_bloginfo('name');
}
add_filter('login_headertitle', 'custom_headertitle');

//Login Page Link
function custom_loginlogo_url($url)
{
    return esc_url(home_url('/'));
}
add_filter('login_headerurl', 'custom_loginlogo_url');

//Login Page Footer
function custom_html()
{
    if (akina_option('login_bg')) {
        $loginbg = akina_option('login_bg');
    } else {
        $loginbg = 'https://cdn.jsdelivr.net/gh/mashirozx/Sakura@3.2.7/images/hd.png';
    }
    echo '<script type="text/javascript" src="' . get_template_directory_uri() . '/js/login.js"></script>' . "\n";
    echo '<script type="text/javascript">' . "\n";
    echo 'jQuery("body").prepend("<div class=\"loading\"><img src=\"/wp-content/themes/Fioritura/images/login_loading.gif\" width=\"58\" height=\"10\"></div><div id=\"bg\"><img /></div>");' . "\n";
    echo 'jQuery(\'#bg\').children(\'img\').attr(\'src\', \'' . $loginbg . '\').load(function(){' . "\n";
    echo '	resizeImage(\'bg\');' . "\n";
    echo '	jQuery(window).bind("resize", function() { resizeImage(\'bg\'); });' . "\n";
    echo '	jQuery(\'.loading\').fadeOut();' . "\n";
    echo '});';
    echo '</script>' . "\n";
    echo '<script>
	function verificationOK(){
		var x, y, z = "verification";
		var x=$(\'#loginform\').find(\'input[name="verification"]\').val();
		//var x=document.forms["loginform"]["verification"].value; //原生js实现
		var y=$(\'#registerform\').find(\'input[name="verification"]\').val();
		var z=$(\'#lostpasswordform\').find(\'input[name="verification"]\').val();
		if (x=="verification" || y=="verification" || z=="verification"){
		  alert("Please slide the block to verificate!");
		  return false;
	  }
	}
	$(document).ready(function(){
		$( \'<p><div id="verification-slider"><div id="slider"><div id="slider_bg"></div><span id="label">»</span><span id="labelTip">Slide to Verificate</span></div><input type="hidden" name="verification" value="verification" /></div><p>\' ).insertBefore( $( ".submit" ) );
		$(\'form\').attr(\'onsubmit\',\'return verificationOK();\');
        $(\'h1 a\').attr(\'style\',\'background-image: url(' . akina_option('logo_img') . '); \');
		$(".forgetmenot").replaceWith(\'<p class="forgetmenot">Remember Me<input name="rememberme" id="rememberme" value="forever" type="checkbox"><label for="rememberme" style="float: right;margin-top: 5px;transform: scale(2);margin-right: -10px;"></label></p>\');
	});
	</script>';
    echo '<script type="text/javascript">
		var startTime = 0;
		var endTime = 0;
		var numTime = 0;
		$(function () {
			var slider = new SliderUnlock("#slider",{
			successLabelTip : "OK"
		},function(){
			var sli_width = $("#slider_bg").width();
			$(\'#verification-slider\').html(\'\').append(\'<input id="verification-ok" class="input" type="text" size="25" value="OK!" name="verification" disabled="true" />\');

			endTime = nowTime();
			numTime = endTime-startTime;
			endTime = 0;
			startTime = 0;
			// 获取到滑动使用的时间 滑动的宽度
			// alert( numTime );
			// alert( sli_width );
		});
			slider.init();
		})

		/**
		* 获取时间精确到毫秒
		* @type
		*/
		function nowTime(){
			var myDate = new Date();
			var H = myDate.getHours();//获取小时
			var M = myDate.getMinutes(); //获取分钟
			var S = myDate.getSeconds();//获取秒
			var MS = myDate.getMilliseconds();//获取毫秒
			var milliSeconds = H * 3600 * 1000 + M * 60 * 1000 + S * 1000 + MS;
			return milliSeconds;
		}
	</script>
	<script type="text/javascript" src="' . get_template_directory_uri() . '/user/verification.js"></script>';
}
add_action('login_footer', 'custom_html');

//Login message
//* Add custom message to WordPress login page
function smallenvelop_login_message($message)
{
    if (empty($message)) {
        return '<p class="message"><strong>You may try 3 times for every 5 minutes!</strong></p>';
    } else {
        return $message;
    }
}
//add_filter( 'login_message', 'smallenvelop_login_message' );

//Fix password reset bug </>
function resetpassword_message_fix($message)
{
    $message = str_replace("<", "", $message);
    $message = str_replace(">", "", $message);
    return $message;
}
add_filter('retrieve_password_message', 'resetpassword_message_fix');

//Fix register email bug </>
function new_user_message_fix($message)
{
    $show_register_ip = "注册IP | Registration IP: " . get_the_user_ip() . " (" . convertip(get_the_user_ip()) . ")\r\n\r\n如非本人操作请忽略此邮件 | Please ignore this email if this was not your operation.\r\n\r\n";
    $message = str_replace("To set your password, visit the following address:", $show_register_ip . "在此设置密码 | To set your password, visit the following address:", $message);
    $message = str_replace("<", "", $message);
    $message = str_replace(">", "\r\n\r\n设置密码后在此登陆 | Login here after setting password: ", $message);
    return $message;
}
add_filter('wp_new_user_notification_email', 'new_user_message_fix');

/*
 * 评论邮件回复
 */
function comment_mail_notify($comment_id)
{
    $mail_user_name = akina_option('mail_user_name') ? akina_option('mail_user_name') : 'poi';
    $comment = get_comment($comment_id);
    $parent_id = $comment->comment_parent ? $comment->comment_parent : '';
    $spam_confirmed = $comment->comment_approved;
    $mail_notify = akina_option('mail_notify') ? get_comment_meta($parent_id, 'mail_notify', false) : false;
    $admin_notify = akina_option('admin_notify') ? '1' : (get_comment($parent_id)->comment_author_email != get_bloginfo('admin_email') ? '1' : '0');
    if (($parent_id != '') && ($spam_confirmed != 'spam') && ($admin_notify != '0') && (!$mail_notify)) {
        $wp_email = $mail_user_name . '@' . preg_replace('#^www\.#', '', strtolower($_SERVER['SERVER_NAME']));
        $to = trim(get_comment($parent_id)->comment_author_email);
        $subject = '你在 [' . get_option("blogname") . '] 的留言有了回应';
        $message = '
      <div style="background: white;
      width: 95%;
      max-width: 800px;
      margin: auto auto;
      border-radius: 5px;
      border:orange 1px solid;
      overflow: hidden;
      -webkit-box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, 0.12);
      box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, 0.18);">
        <header style="overflow: hidden;">
            <img style="width:100%;z-index: 666;" src="https://cdn.jsdelivr.net/gh/moezx/cdn@3.1.4/img/other/head.jpg">
        </header>
        <div style="padding: 5px 20px;">
        <p style="position: relative;
        color: white;
        float: left;
        z-index: 999;
        background: orange;
        padding: 5px 30px;
        margin: -25px auto 0 ;
        box-shadow: 5px 5px 5px rgba(0, 0, 0, 0.30)">Dear&nbsp;' . trim(get_comment($parent_id)->comment_author) . '</p>
        <br>
        <h3>您有一条来自<a style="text-decoration: none;color: orange " target="_blank" href="' . home_url() . '/">' . get_option("blogname") . '</a>的回复</h3>
        <br>
        <p style="font-size: 14px;">您在文章《' . get_the_title($comment->comment_post_ID) . '》上发表的评论：</p>
        <div style="border-bottom:#ddd 1px solid;border-left:#ddd 1px solid;padding-bottom:20px;background-color:#eee;margin:15px 0px;padding-left:20px;padding-right:20px;border-top:#ddd 1px solid;border-right:#ddd 1px solid;padding-top:20px">'
        . trim(get_comment($parent_id)->comment_content) . '</div>
        <p style="font-size: 14px;">' . trim($comment->comment_author) . ' 给您的回复如下：</p>
        <div style="border-bottom:#ddd 1px solid;border-left:#ddd 1px solid;padding-bottom:20px;background-color:#eee;margin:15px 0px;padding-left:20px;padding-right:20px;border-top:#ddd 1px solid;border-right:#ddd 1px solid;padding-top:20px">'
        . trim($comment->comment_content) . '</div>

      <div style="text-align: center;">
          <img src="https://cdn.jsdelivr.net/gh/moezx/cdn@3.1.4/img/other/hr.png" alt="hr" style="width:100%;
                                                                                                  margin:5px auto 5px auto;
                                                                                                  display: block;">
          <a style="text-transform: uppercase;
                      text-decoration: none;
                      font-size: 14px;
                      border: 2px solid #6c7575;
                      color: #2f3333;
                      padding: 10px;
                      display: inline-block;
                      margin: 10px auto 0; " target="_blank" href="' . htmlspecialchars(get_comment_link($parent_id)) . '">点击查看回复的完整內容</a>
      </div>
        <p style="font-size: 12px;text-align: center;color: #999;">本邮件为系统自动发出，请勿直接回复<br>
        &copy; ' . date(Y) . ' ' . get_option("blogname") . '</p>
      </div>
    </div>
';
        $message = convert_smilies($message);
        $message = str_replace("{{", '<img src="https://cdn.jsdelivr.net/gh/moezx/cdn@2.9.4/img/bili/hd/ic_emoji_', $message);
        $message = str_replace("}}", '.png" alt="emoji" style="height: 2em; max-height: 2em;">', $message);

        $message = str_replace('{UPLOAD}', 'https://i.loli.net/', $message);
        $message = str_replace('[/img][img]', '[/img^img]', $message);

        $message = str_replace('[img]', '<img src="', $message);
        $message = str_replace('[/img]', '" style="width:80%;display: block;margin-left: auto;margin-right: auto;">', $message);

        $message = str_replace('[/img^img]', '" style="width:80%;display: block;margin-left: auto;margin-right: auto;"><img src="', $message);
        $from = "From: \"" . get_option('blogname') . "\" <$wp_email>";
        $headers = "$from\nContent-Type: text/html; charset=" . get_option('blog_charset') . "\n";
        wp_mail($to, $subject, $message, $headers);
    }
}
add_action('comment_post', 'comment_mail_notify');

/*
 * 链接新窗口打开
 */
function rt_add_link_target($content)
{
    $content = str_replace('<a', '<a rel="nofollow"', $content);
    // use the <a> tag to split into segments
    $bits = explode('<a ', $content);
    // loop though the segments
    foreach ($bits as $key => $bit) {
        // fix the target="_blank" bug after the link
        if (strpos($bit, 'href') === false) {
            continue;
        }

        // fix the target="_blank" bug in the codeblock
        if (strpos(preg_replace('/code([\s\S]*?)\/code[\s]*/m', 'temp', $content), $bit) === false) {
            continue;
        }

        // find the end of each link
        $pos = strpos($bit, '>');
        // check if there is an end (only fails with malformed markup)
        if ($pos !== false) {
            // get a string with just the link's attibutes
            $part = substr($bit, 0, $pos);
            // for comparison, get the current site/network url
            $siteurl = network_site_url();
            // if the site url is in the attributes, assume it's in the href and skip, also if a target is present
            if (strpos($part, $siteurl) === false && strpos($part, 'target=') === false) {
                // add the target attribute
                $bits[$key] = 'target="_blank" ' . $bits[$key];
            }
        }
    }
    // re-assemble the content, and return it
    return implode('<a ', $bits);
}
add_filter('comment_text', 'rt_add_link_target');

// 评论通过BBCode插入图片
function comment_picture_support($content)
{
    $content = str_replace('http://', 'https://', $content); // 干掉任何可能的 http
    $content = str_replace('{UPLOAD}', 'https://i.loli.net/', $content);
    $content = str_replace('[/img][img]', '[/img^img]', $content);
    $content = str_replace('[img]', '<br><img src="/wp-content/themes/Fioritura/images/svg/loader/trans.ajax-spinner-preloader.svg" data-src="', $content);
    $content = str_replace('[/img]', '" class="lazyload comment_inline_img" onerror="imgError(this)"><br>', $content);
    $content = str_replace('[/img^img]', '" class="lazyload comment_inline_img" onerror="imgError(this)"><img src="/wp-content/themes/Fioritura/images/svg/loader/trans.ajax-spinner-preloader.svg" data-src="', $content);
    return $content;
}
add_filter('comment_text', 'comment_picture_support');

/*
 * 修改评论表情调用路径
 */
add_filter('smilies_src', 'custom_smilies_src', 1, 10);
function custom_smilies_src($img_src, $img, $siteurl)
{
    return '/wp-content/themes/Fioritura/images/smilies/' . $img;
}
// 简单遍历系统表情库，今后应考虑标识表情包名——使用增加的扩展名，同时保留原有拓展名
// 还有一个思路是根据表情调用路径来判定<-- 此法最好！
// 贴吧
function push_smilies()
{
    global $wpsmiliestrans;
    foreach ($wpsmiliestrans as $k => $v) {
        $Sname = str_replace(":", "", $k);
        $Svalue = $v;
        $return_smiles = $return_smiles . '<span title="' . $Sname . '" onclick="grin(' . "'" . $Sname . "'" . ')"><img src="/wp-content/themes/Fioritura/images/smilies/' . $Svalue . '" /></span>';
    }
    return $return_smiles;
}

function smilies_reset()
{
    global $wpsmiliestrans;
// don't bother setting up smilies if they are disabled
    if (!get_option('use_smilies')) {
        return;
    }

    $wpsmiliestrans = array(
        ':good:' => 'icon_good.gif',
        ':han:' => 'icon_han.gif',
        ':spray:' => 'icon_spray.gif',
        ':Grievance:' => 'icon_Grievance.gif',
        ':shui:' => 'icon_shui.gif',
        ':reluctantly:' => 'icon_reluctantly.gif',
        ':anger:' => 'icon_anger.gif',
        ':tongue:' => 'icon_tongue.gif',
        ':se:' => 'icon_se.gif',
        ':haha:' => 'icon_haha.gif',
        ':rmb:' => 'icon_rmb.gif',
        ':doubt:' => 'icon_doubt.gif',
        ':tear:' => 'icon_tear.gif',
        ':surprised2:' => 'icon_surprised2.gif',
        ':Happy:' => 'icon_Happy.gif',
        ':ku:' => 'icon_ku.gif',
        ':surprised:' => 'icon_surprised.gif',
        ':theblackline:' => 'icon_theblackline.gif',
        ':smilingeyes:' => 'icon_smilingeyes.gif',
        ':spit:' => 'icon_spit.gif',
        ':huaji:' => 'icon_huaji.gif',
        ':bbd:' => 'icon_bbd.gif',
        ':hu:' => 'icon_hu.gif',
        ':shame:' => 'icon_shame.gif',
        ':naive:' => 'icon_naive.gif',
        ':rbq:' => 'icon_rbq.gif',
        ':britan:' => 'icon_britan.gif',
        ':aa:' => 'icon_aa.gif',
        ':niconiconi:' => 'icon_niconiconi.gif',
        ':niconiconi-t:' => 'icon_niconiconi_t.gif',
        ':niconiconit:' => 'icon_niconiconit.gif',
        ':awesome:' => 'icon_awesome.gif',
    );
}
smilies_reset();

function push_emoji_panel()
{
    return '
        <a class="emoji-item">(⌒▽⌒)</a>
        <a class="emoji-item">（￣▽￣）</a>
        <a class="emoji-item">(=・ω・=)</a>
        <a class="emoji-item">(｀・ω・´)</a>
        <a class="emoji-item">(〜￣△￣)〜</a>
        <a class="emoji-item">(･∀･)</a>
        <a class="emoji-item">(°∀°)ﾉ</a>
        <a class="emoji-item">(￣3￣)</a>
        <a class="emoji-item">╮(￣▽￣)╭</a>
        <a class="emoji-item">(´_ゝ｀)</a>
        <a class="emoji-item">←_←</a>
        <a class="emoji-item">→_→</a>
        <a class="emoji-item">(&lt;_&lt;)</a>
        <a class="emoji-item">(&gt;_&gt;)</a>
        <a class="emoji-item">(;¬_¬)</a>
        <a class="emoji-item">("▔□▔)/</a>
        <a class="emoji-item">(ﾟДﾟ≡ﾟдﾟ)!?</a>
        <a class="emoji-item">Σ(ﾟдﾟ;)</a>
        <a class="emoji-item">Σ(￣□￣||)</a>
        <a class="emoji-item">(’；ω；‘)</a>
        <a class="emoji-item">（/TДT)/</a>
        <a class="emoji-item">(^・ω・^ )</a>
        <a class="emoji-item">(｡･ω･｡)</a>
        <a class="emoji-item">(●￣(ｴ)￣●)</a>
        <a class="emoji-item">ε=ε=(ノ≧∇≦)ノ</a>
        <a class="emoji-item">(’･_･‘)</a>
        <a class="emoji-item">(-_-#)</a>
        <a class="emoji-item">（￣へ￣）</a>
        <a class="emoji-item">(￣ε(#￣)Σ</a>
        <a class="emoji-item">ヽ(‘Д’)ﾉ</a>
        <a class="emoji-item">（#-_-)┯━┯</a>
        <a class="emoji-item">(╯°口°)╯(┴—┴</a>
        <a class="emoji-item">←◡←</a>
        <a class="emoji-item">( ♥д♥)</a>
        <a class="emoji-item">_(:3」∠)_</a>
        <a class="emoji-item">Σ&gt;―(〃°ω°〃)♡→</a>
        <a class="emoji-item">⁄(⁄ ⁄•⁄ω⁄•⁄ ⁄)⁄</a>
        <a class="emoji-item">(╬ﾟдﾟ)▄︻┻┳═一</a>
        <a class="emoji-item">･*･:≡(　ε:)</a>
        <a class="emoji-item">(笑)</a>
        <a class="emoji-item">(汗)</a>
        <a class="emoji-item">(泣)</a>
        <a class="emoji-item">(苦笑)</a>
    ';
}

function get_wp_root_path()
{
    $base = dirname(__FILE__);
    $path = false;

    if (@file_exists(dirname(dirname($base)))) {
        $path = dirname(dirname($base));
    } else
    if (@file_exists(dirname(dirname(dirname($base))))) {
        $path = dirname(dirname(dirname($base)));
    } else {
        $path = false;
    }

    if ($path != false) {
        $path = str_replace("\\", "/", $path);
    }
    return $path;
}

// bilibili smiles
$bilismiliestrans = array();
function push_bili_smilies()
{
    global $bilismiliestrans;
    $smiles_path = __DIR__ . "/images/smilies/bili/";
    $name = array('baiyan', 'fadai', 'koubi', 'qinqin', 'weiqu', 'bishi', 'fanu', 'kun', 'se', 'weixiao', 'bizui', 'ganga', 'lengmo', 'shengbing', 'wunai', 'chan', 'guilian', 'liubixue', 'shengqi', 'xiaoku', 'daku', 'guzhang', 'liuhan', 'shuizhao', 'xieyanxiao', 'dalao', 'haixiu', 'liulei', 'sikao', 'yiwen', 'dalian', 'heirenwenhao', 'miantian', 'tiaokan', 'yun', 'dianzan', 'huaixiao', 'mudengkoudai', 'tiaopi', 'zaijian', 'doge', 'jingxia', 'nanguo', 'touxiao', 'zhoumei', 'facai', 'keai', 'outu', 'tuxue', 'zhuakuang');
    $return_smiles = '';
    for ($i = 0; $i < count($name); $i++) {
        $img_size = getimagesize($smiles_path . $name[$i] . ".png");
        $img_height = $img_size["1"];
        // 选择面版
        $return_smiles = $return_smiles . '<span class="emotion-secter emotion-item emotion-select-parent" onclick="grin(' . "'" . $name[$i] . "'" . ',type = \'Math\')" style="background-image: url(https://cdn.jsdelivr.net/gh/moezx/cdn@2.9.4/img/bili/hd/ic_emoji_' . $name[$i] . '.png);"><div class="img emotion-select-child" style="background-image: url(https://cdn.jsdelivr.net/gh/moezx/cdn@2.9.4/img/bili/' . $name[$i] . '.png);
        animation-duration: ' . ($img_height / 32 * 40) . 'ms;
        animation-timing-function: steps(' . ($img_height / 32) . ');
        transform: translateY(-' . ($img_height - 32) . 'px);
        height: ' . $img_height . 'px;
        "></div></span>';
        // 正文转换
        $bilismiliestrans['{{' . $name[$i] . '}}'] = '<span class="emotion-inline emotion-item"><img src="https://cdn.jsdelivr.net/gh/moezx/cdn@2.9.4/img/bili/' . $name[$i] . '.png" class="img" style="/*background-image: url();*/
        animation-duration: ' . ($img_height / 32 * 40) . 'ms;
        animation-timing-function: steps(' . ($img_height / 32) . ');
        transform: translateY(-' . ($img_height - 32) . 'px);
        height: ' . $img_height . 'px;
        "></span>';
    }
    return $return_smiles;
}
push_bili_smilies();

function bili_smile_filter($content)
{
    global $bilismiliestrans;
    $content = str_replace(array_keys($bilismiliestrans), $bilismiliestrans, $content);
    return $content;
}
add_filter('the_content', 'bili_smile_filter'); //替换文章关键词
add_filter('comment_text', 'bili_smile_filter'); //替换评论关键词

function featuredtoRSS($content)
{
    global $post;
    if (has_post_thumbnail($post->ID)) {
        $content = '<div>' . get_the_post_thumbnail($post->ID, 'medium', array('style' => 'margin-bottom: 15px;')) . '</div>' . $content;
    }
    return $content;
}
add_filter('the_excerpt_rss', 'featuredtoRSS');
add_filter('the_content_feed', 'featuredtoRSS');

//
function bili_smile_filter_rss($content)
{
    $content = str_replace("{{", '<img src="https://cdn.jsdelivr.net/gh/moezx/cdn@2.9.4/img/bili/hd/ic_emoji_', $content);
    $content = str_replace("}}", '.png" alt="emoji" style="height: 2em; max-height: 2em;">', $content);
    $content = str_replace('[img]', '<img src="', $content);
    $content = str_replace('[/img]', '" style="display: block;margin-left: auto;margin-right: auto;">', $content);
    return $content;
}
add_filter('comment_text_rss', 'bili_smile_filter_rss'); //替换评论rss关键词

function toc_support($content)
{
    $content = str_replace('[toc]', '<div class="has-toc have-toc"></div>', $content); // TOC 支持
    $content = str_replace('[begin]', '<span class="begin">', $content); // 首字格式支持
    $content = str_replace('[/begin]', '</span>', $content); // 首字格式支持
    return $content;
}
add_filter('the_content', 'toc_support');
add_filter('the_excerpt_rss', 'toc_support');
add_filter('the_content_feed', 'toc_support');

// 显示访客当前 IP
function get_the_user_ip()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
//check ip from share internet
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
//to check ip is pass from proxy
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return apply_filters('wpb_get_ip', $ip);
}

add_shortcode('show_ip', 'get_the_user_ip');

/*歌词*/
function hero_get_lyric()
{
    /** These are the lyrics to Hero */
    $lyrics = "";

    // Here we split it into lines
    $lyrics = explode("\n", $lyrics);

    // And then randomly choose a line
    return wptexturize($lyrics[mt_rand(0, count($lyrics) - 1)]);
}

// This just echoes the chosen line, we'll position it later
function hello_hero()
{
    $chosen = hero_get_lyric();
    echo $chosen;
}

/*私密评论*/
add_action('wp_ajax_nopriv_siren_private', 'siren_private');
add_action('wp_ajax_siren_private', 'siren_private');
function siren_private()
{
    $comment_id = isset($_POST["p_id"]) ? absint($_POST["p_id"]) : 0;
    $action = isset($_POST["p_action"]) ? $_POST["p_action"] : '';
    if (!$comment_id || $action !== 'set_private') {
        die;
    }
    $comment = get_comment($comment_id);
    if (!$comment) {
        die;
    }
    // 仅「评论作者本人」(按 WP 评论 cookie 邮箱匹配)或「有审核权限的管理员」可操作,
    // 防止任何匿名访客遍历 ID 把别人的评论标记为私密。
    $cookie_email = isset($_COOKIE['comment_author_email_' . COOKIEHASH])
        ? strtolower(trim(wp_unslash($_COOKIE['comment_author_email_' . COOKIEHASH]))) : '';
    $is_owner = ($cookie_email !== '' && $cookie_email === strtolower(trim($comment->comment_author_email)));
    if (!$is_owner && !current_user_can('moderate_comments')) {
        die;
    }
    update_comment_meta($comment_id, '_private', 'true');
    $i_private = get_comment_meta($comment_id, '_private', true);
    echo (!empty($i_private)) ? '否' : '是';
    die;
}

//时间序列
function memory_archives_list()
{
    if (true) {
        $output = '<div id="archives"><p style="text-align:right;">[<span id="al_expand_collapse">' . __("All expand/collapse", "fioritura") /*全部展开/收缩*/ . '</span>]<!-- (注: 点击月份可以展开)--></p>';
        $the_query = new WP_Query('posts_per_page=-1&ignore_sticky_posts=1&post_type=post'); //update: 加上忽略置顶文章
        $year = 0;
        $mon = 0;
        $i = 0;
        $j = 0;
        while ($the_query->have_posts()): $the_query->the_post();
            $year_tmp = get_the_time('Y');
            $mon_tmp = get_the_time('m');
            $y = $year;
            $m = $mon;
            if ($mon != $mon_tmp && $mon > 0) {
                $output .= '</ul></li>';
            }

            if ($year != $year_tmp && $year > 0) {
                $output .= '</ul>';
            }

            if ($year != $year_tmp) {
                $year = $year_tmp;
                $output .= '<h3 class="al_year">' . $year . __(" ", "year", "fioritura") . /*年*/' </h3><ul class="al_mon_list">'; //输出年份
            }
            if ($mon != $mon_tmp) {
                $mon = $mon_tmp;
                $output .= '<li class="al_li"><span class="al_mon"><span style="color:#0bf;">' . get_the_time('M') . '</span> (<span id="post-num"></span>' . __(" post(s)", "fioritura") /*篇文章*/ . ')</span><ul class="al_post_list">'; //输出月份
            }
            $output .= '<li>' . '<a href="' . get_permalink() . '"><span style="color:#0bf;">' /*get_the_time('d'.__(" ","fioritura")) 日*/ . '</span>' . get_the_title() . ' <span>(' . get_post_views(get_the_ID()) . ' <span class="fa fa-fire" aria-hidden="true"></span> / ' . get_comments_number('0', '1', '%') . ' <span class="fa fa-commenting" aria-hidden="true"></span>)</span></a></li>'; //输出文章日期和标题
        endwhile;
        wp_reset_postdata();
        $output .= '</ul></li></ul> <!--<ul class="al_mon_list"><li><ul class="al_post_list" style="display: block;"><li>博客已经萌萌哒运行了<span id="monitorday"></span>天</li></ul></li></ul>--></div>';
        #update_option('memory_archives_list', $output);
    }
    echo $output;
}

/*
 * 隐藏 Dashboard
 */
/* Remove the "Dashboard" from the admin menu for non-admin users */
function remove_dashboard()
{
    global $current_user, $menu, $submenu;
    wp_get_current_user();

    if (!in_array('administrator', $current_user->roles)) {
        reset($menu);
        $page = key($menu);
        while ((__('Dashboard') != $menu[$page][0]) && next($menu)) {
            $page = key($menu);
        }
        if (__('Dashboard') == $menu[$page][0]) {
            unset($menu[$page]);
        }
        reset($menu);
        $page = key($menu);
        while (!$current_user->has_cap($menu[$page][1]) && next($menu)) {
            $page = key($menu);
        }
        if (preg_match('#wp-admin/?(index.php)?$#', $_SERVER['REQUEST_URI']) &&
            ('index.php' != $menu[$page][2])) {
            wp_redirect(get_option('siteurl') . '/wp-admin/profile.php');
        }
    }
}
add_action('admin_menu', 'remove_dashboard');

/**
 * Filter the except length to 20 words. 限制摘要长度
 *
 * @param int $length Excerpt length.
 * @return int (Maybe) modified excerpt length.
 */

function GBsubstr($string, $start, $length)
{
    if (strlen($string) > $length) {
        $str = null;
        $len = 0;
        $i = $start;
        while ($len < $length) {
            if (ord(substr($string, $i, 1)) > 0xc0) {
                $str .= substr($string, $i, 3);
                $i += 3;
            } elseif (ord(substr($string, $i, 1)) > 0xa0) {
                $str .= substr($string, $i, 2);
                $i += 2;
            } else {
                $str .= substr($string, $i, 1);
                $i++;
            }
            $len++;
        }
        return $str;
    } else {
        return $string;
    }
}

function excerpt_length($exp)
{
    if (!function_exists('mb_substr')) {
        $exp = GBsubstr($exp, 0, 80);
    } else {
        /*
         * To use mb_substr() function, you should uncomment "extension=php_mbstring.dll" in php.ini
         */
        $exp = mb_substr($exp, 0, 80);
    }
    return $exp;
}
add_filter('the_excerpt', 'excerpt_length');

/*
 * 后台路径
 */
/*
add_filter('site_url',  'wpadmin_filter', 10, 3);
function wpadmin_filter( $url, $path, $orig_scheme ) {
$old  = array( "/(wp-admin)/");
$admin_dir = WP_ADMIN_DIR;
$new  = array($admin_dir);
return preg_replace( $old, $new, $url, 1);
}
 */

function admin_ini()
{
    wp_enqueue_style('admin-styles-fix-icon', get_site_url() . '/wp-includes/css/dashicons.css');
    wp_enqueue_style('cus-styles-fit', get_template_directory_uri() . '/inc/css/dashboard-fix.css');
    wp_enqueue_script('lazyload', '/wp-content/themes/Fioritura/local-assets/js/lazyload.min.js');
}
add_action('admin_enqueue_scripts', 'admin_ini');

function custom_admin_js()
{
    echo '<script>
    window.onload=function(){
        lazyload();

        try{
            document.querySelector("#scheme-tip .notice-dismiss").addEventListener("click", function(){
                location.href="?scheme-tip-dismissed' . BUILD_VERSION . '";
            });
        } catch(e){}
    }
    </script>';
}
add_action('admin_footer', 'custom_admin_js');

/*
 * 后台通知
 */
function scheme_tip()
{
    $msg = '<b>Why not try the new admin dashboard color scheme <a href="/wp-admin/profile.php">here</a>?</b>';
    if (get_user_locale(get_current_user_id()) == "zh_CN") {
        $msg = '<b>试一试新后台界面<a href="/wp-admin/profile.php">配色方案</a>吧？</b>';
    }
    if (get_user_locale(get_current_user_id()) == "zh_TW") {
        $msg = '<b>試一試新後台界面<a href="/wp-admin/profile.php">色彩配置</a>吧？</b>';
    }
    if (get_user_locale(get_current_user_id()) == "ja") {
        $msg = '<b>新しい<a href="/wp-admin/profile.php">管理画面の配色</a>を試しますか？</b>';
    }
    if (get_user_locale(get_current_user_id()) == "ja-JP") {
        $msg = '<b>新しい<a href="/wp-admin/profile.php">管理画面の配色</a>を試しますか？</b>';
    }

    $user_id = get_current_user_id();
    if (!get_user_meta($user_id, 'scheme-tip-dismissed' . BUILD_VERSION)) {
        echo '<div class="notice notice-success is-dismissible" id="scheme-tip"><p><b>' . $msg . '</b></p></div>';
    }
}

add_action('admin_notices', 'scheme_tip');

function scheme_tip_dismissed()
{
    $user_id = get_current_user_id();
    if (isset($_GET['scheme-tip-dismissed' . BUILD_VERSION])) {
        add_user_meta($user_id, 'scheme-tip-dismissed' . BUILD_VERSION, 'true', true);
    }

}
add_action('admin_init', 'scheme_tip_dismissed');

//dashboard scheme
function dash_scheme($key, $name, $col1, $col2, $col3, $col4, $base, $focus, $current, $rules = "")
{
    $hash = "color_1=" . str_replace("#", "", $col1) .
    "&color_2=" . str_replace("#", "", $col2) .
    "&color_3=" . str_replace("#", "", $col3) .
    "&color_4=" . str_replace("#", "", $col4) .
    "&rules=" . urlencode($rules);

    wp_admin_css_color(
        $key,
        $name,
        get_template_directory_uri() . "/inc/dash-scheme.php?" . $hash,
        array($col1, $col2, $col3, $col4),
        array('base' => $base, 'focus' => $focus, 'current' => $current)
    );
}

//Sakura
dash_scheme($key = "sakura", $name = "Sakura🌸",
    $col1 = '#8fbbb1', $col2 = '#bfd8d2', $col3 = '#fedcd2', $col4 = '#df744a',
    $base = "#e5f8ff", $focus = "#fff", $current = "#fff",
    $rules = "#adminmenu .wp-has-current-submenu .wp-submenu a,#adminmenu .wp-has-current-submenu.opensub .wp-submenu a,#adminmenu .wp-submenu a,#adminmenu a.wp-has-current-submenu:focus+.wp-submenu a,#wpadminbar .ab-submenu .ab-item,#wpadminbar .quicklinks .menupop ul li a,#wpadminbar .quicklinks .menupop.hover ul li a,#wpadminbar.nojs .quicklinks .menupop:hover ul li a,.folded #adminmenu .wp-has-current-submenu .wp-submenu a{color:#f3f2f1}body{background-image:url(https://view.moezx.cc/images/2018/01/03/sakura.png);background-attachment:fixed;}#wpcontent{background:rgba(255,255,255,.0)}.wp-core-ui .button-primary{background:#bfd8d2!important;border-color:#8fbbb1 #8fbbb1 #8fbbb1!important;color:#fff!important;box-shadow:0 1px 0 #8fbbb1!important;text-shadow:0 -1px 1px #8fbbb1,1px 0 1px #8fbbb1,0 1px 1px #8fbbb1,-1px 0 1px #8fbbb1!important}");

//custom
dash_scheme($key = "custom", $name = "Custom",
    $col1 = akina_option('dash_scheme_color_a'), $col2 = akina_option('dash_scheme_color_b'), $col3 = akina_option('dash_scheme_color_c'), $col4 = akina_option('dash_scheme_color_d'),
    $base = akina_option('dash_scheme_color_base'), $focus = akina_option('dash_scheme_color_focus'), $current = akina_option('dash_scheme_color_current'),
    $rules = akina_option('dash_scheme_css_rules'));

//Set Default Admin Color Scheme for New Users
function set_default_admin_color($user_id)
{
    $args = array(
        'ID' => $user_id,
        'admin_color' => 'sunrise',
    );
    wp_update_user($args);
}
//add_action('user_register', 'set_default_admin_color');

//Stop Users From Switching Admin Color Schemes
//if ( !current_user_can('manage_options') ) remove_action( 'admin_color_scheme_picker', 'admin_color_scheme_picker' );

// WordPress Custom Font @ Admin
function custom_admin_open_sans_font()
{
    echo '<link href="https://fonts.googleapis.com/css?family=Noto+Serif+SC&display=swap" rel="stylesheet">' . PHP_EOL;
    echo '<style>body, #wpadminbar *:not([class="ab-icon"]), .wp-core-ui, .media-menu, .media-frame *, .media-modal *{font-family:"Noto Serif SC","Source Han Serif SC","Source Han Serif","source-han-serif-sc","PT Serif","SongTi SC","MicroSoft Yahei",Georgia,serif !important;}</style>' . PHP_EOL;
}
add_action('admin_head', 'custom_admin_open_sans_font');

// WordPress Custom Font @ Admin Frontend Toolbar
function custom_admin_open_sans_font_frontend_toolbar()
{
    if (current_user_can('administrator')) {
        echo '<link href="https://fonts.googleapis.com/css?family=Noto+Serif+SC&display=swap" rel="stylesheet">' . PHP_EOL;
        echo '<style>#wpadminbar *:not([class="ab-icon"]){font-family:"Noto Serif SC","Source Han Serif SC","Source Han Serif","source-han-serif-sc","PT Serif","SongTi SC","MicroSoft Yahei",Georgia,serif !important;}</style>' . PHP_EOL;
    }
}
add_action('wp_head', 'custom_admin_open_sans_font_frontend_toolbar');

// WordPress Custom Font @ Admin Login
function custom_admin_open_sans_font_login_page()
{
    if (stripos($_SERVER["SCRIPT_NAME"], strrchr(wp_login_url(), '/')) !== false) {
        echo '<link href="https://fonts.googleapis.com/css?family=Noto+Serif+SC&display=swap" rel="stylesheet">' . PHP_EOL;
        echo '<style>body{font-family:"Noto Serif SC","Source Han Serif SC","Source Han Serif","source-han-serif-sc","PT Serif","SongTi SC","MicroSoft Yahei",Georgia,serif !important;}</style>' . PHP_EOL;
    }
}
add_action('login_head', 'custom_admin_open_sans_font_login_page');

// 阻止垃圾注册
add_action('register_post', 'codecheese_register_post', 10, 3);

function codecheese_register_post($sanitized_user_login, $user_email, $errors)
{

    // Blocked domains
    $domains = array('net.buzzcluby.com',
        'buzzcluby.com',
        'mail.ru',
        'h.captchaeu.info',
        'edge.codyting.com');

    // Get visitor email domain
    $email = explode('@', $user_email);

    // Check and display error message for the registration form if exists
    if (in_array($email[1], $domains)) {
        $errors->add('invalid_email', __('<b>ERROR</b>: This email domain (<b>@' . $email[1] . '</b>) has been blocked. Please use another email.'));
    }

}

// html 标签处理器
function html_tag_parser($content)
{
    if (!is_feed()) {
        if (akina_option('lazyload') && akina_option('lazyload_spinner')) {
            $content = preg_replace(
                '/<img(.+)src=[\'"]([^\'"]+)[\'"](.*)>/i',
                "<img $1 class=\"lazyload\" data-src=\"$2\" src=\"" . akina_option('lazyload_spinner') . "\" onerror=\"imgError(this)\" $3 >\n<noscript>$0</noscript>",
                $content
            );
        }

        //Fancybox
        /* Markdown Regex Pattern for Matching URLs:
         * https://daringfireball.net/2010/07/improved_regex_for_matching_urls
         */
        $url_regex = '((?:https?:\/\/|www\d{0,3}[.]|[a-z0-9.\-]+[.][a-z]{2,4}\/)(?:[^\s()<>]+|\(([^\s()<>]+|(\([^\s()<>]+\)))*\))+(?:\(([^\s()<>]+|(\([^\s()<>]+\)))*\)|[^\s`!()\[\]{};:\'".,<>?«»“”‘’]))';

        //With Thumbnail: !{alt}(url)[th_url]
        if (preg_match_all('/\!\{.*?\)\[.*?\]/i', $content, $matches)) {
            for ($i = 0; $i < sizeof($matches); $i++) {
                $content = str_replace($matches[$i], preg_replace(
                    '/!\{([^\{\}]+)*\}\(' . $url_regex . '\)\[' . $url_regex . '\]/i',
                    '<a data-fancybox="gallery"
                        data-caption="$1"
                        class="fancybox"
                        href="$2"
                        alt="$1"
                        title="$1"><img src="$7" target="_blank" rel="nofollow" class="fancybox"></a>',
                    $matches[$i]),
                    $content);
            }
        }

        //Without Thumbnail :!{alt}(url)
        $content = preg_replace(
            '/!\{([^\{\}]+)*\}\(' . $url_regex . '\)/i',
            '<a data-fancybox="gallery"
                data-caption="$1"
                class="fancybox"
                href="$2"
                alt="$1"
                title="$1"><img src="$2" target="_blank" rel="nofollow" class="fancybox"></a>',
            $content
        );

        //Github cards
        $content = preg_replace(
            '/\[github repo=[\'"]([^\'"]+)[\'"]\]/i',
            '
            <iframe frameborder="0" scrolling="0" allowtransparency="true"
                    src="https://api.2heng.xin/github-card/?repo=$1"
                    width="400" height="153"
                    style="margin-left: 50%; transform: translateX(-50%);"></iframe>
            ',
            $content
        );
    }
    //html tag parser for rss
    if (is_feed()) {
        //Fancybox
        $url_regex = '((?:https?:\/\/|www\d{0,3}[.]|[a-z0-9.\-]+[.][a-z]{2,4}\/)(?:[^\s()<>]+|\(([^\s()<>]+|(\([^\s()<>]+\)))*\))+(?:\(([^\s()<>]+|(\([^\s()<>]+\)))*\)|[^\s`!()\[\]{};:\'".,<>?«»“”‘’]))';
        if (preg_match_all('/\!\{.*?\)\[.*?\]/i', $content, $matches)) {
            for ($i = 0; $i < sizeof($matches); $i++) {
                $content = str_replace(
                    $matches[$i],
                    preg_replace('/!\{([^\{\}]+)*\}\(' . $url_regex . '\)\[' . $url_regex . '\]/i', '<a href="$2"><img src="$7" alt="$1" title="$1"></a>', $matches[$i]),
                    $content
                );
            }
        }
        $content = preg_replace('/!\{([^\{\}]+)*\}\(' . $url_regex . '\)/i', '<a href="$2"><img src="$2" alt="$1" title="$1"></a>', $content);

        //Github cards
        $content = preg_replace(
            '/\[github repo=[\'"]([^\'"]+)[\'"]\]/i',
            '<a href="https://github.com/$1">',
            $content
        );
    }
    return $content;
}
add_filter('the_content', 'html_tag_parser'); //替换文章关键词
//add_filter( 'comment_text', 'html_tag_parser' );//替换评论关键词

/*
 * QQ 评论
 */
// 数据库插入评论表单的qq字段
add_action('wp_insert_comment', 'sql_insert_qq_field', 10, 2);
function sql_insert_qq_field($comment_ID, $commmentdata)
{
    $qq = isset($_POST['new_field_qq']) ? $_POST['new_field_qq'] : false;
    update_comment_meta($comment_ID, 'new_field_qq', $qq); // new_field_qq 是表单name值，也是存储在数据库里的字段名字
}
// 后台评论中显示qq字段
add_filter('manage_edit-comments_columns', 'add_comments_columns');
add_action('manage_comments_custom_column', 'output_comments_qq_columns', 10, 2);
function add_comments_columns($columns)
{
    $columns['new_field_qq'] = __('QQ'); // 新增列名称
    return $columns;
}
function output_comments_qq_columns($column_name, $comment_id)
{
    switch ($column_name) {
        case "new_field_qq":
            // 这是输出值，可以拿来在前端输出，这里已经在钩子manage_comments_custom_column上输出了
            echo get_comment_meta($comment_id, 'new_field_qq', true);
            break;
    }
}
/**
 * 头像调用路径
 */
add_filter('get_avatar', 'change_avatar', 10, 3);
function change_avatar($avatar)
{
    global $comment, $sakura_privkey;
    if ($comment) {
        if (get_comment_meta($comment->comment_ID, 'new_field_qq', true)) {
            $qq_number = get_comment_meta($comment->comment_ID, 'new_field_qq', true);
            if (akina_option('qq_avatar_link') == 'off') {
                return '<img src="https://q2.qlogo.cn/headimg_dl?dst_uin=' . $qq_number . '&spec=100" data-src="' . stripslashes($m[1]) . '" class="lazyload avatar avatar-24 photo" alt="😀" width="24" height="24" onerror="imgError(this,1)">';
            } elseif (akina_option('qq_avatar_link') == 'type_3') {
                $qqavatar = file_get_contents('http://ptlogin2.qq.com/getface?appid=1006102&imgtype=3&uin=' . $qq_number);
                preg_match('/:\"([^\"]*)\"/i', $qqavatar, $matches);
                return '<img src="' . $matches[1] . '" data-src="' . stripslashes($m[1]) . '" class="lazyload avatar avatar-24 photo" alt="😀" width="24" height="24" onerror="imgError(this,1)">';
            } else {
                $iv = str_repeat($sakura_privkey, 2);
                $encrypted = openssl_encrypt($qq_number, 'aes-128-cbc', $sakura_privkey, 0, $iv);
                $encrypted = urlencode(base64_encode($encrypted));
                return '<img src="' . rest_url("fioritura/v1/qqinfo/avatar") . '?qq=' . $encrypted . '"class="lazyload avatar avatar-24 photo" alt="😀" width="24" height="24" onerror="imgError(this,1)">';
            }
        } else {
            return $avatar;
        }
    } else {
        return $avatar;
    }
}

// default feature image
function DEFAULT_FEATURE_IMAGE()
{
    return rest_url('fioritura/v1/image/feature') . '?' . rand(1, 1000);
}

//评论回复
function sakura_comment_notify($comment_id)
{
    if (!$_POST['mail-notify']) {
        update_comment_meta($comment_id, 'mail_notify', 'false');
    }

}
add_action('comment_post', 'sakura_comment_notify');

//侧栏小工具
if (akina_option('sakura_widget')) {
    if (function_exists('register_sidebar')) {
        register_sidebar(array(
            'name' => __('Sidebar'), //侧栏
            'id' => 'sakura_widget',
            'before_widget' => '<div class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<div class="title"><h2>',
            'after_title' => '</h2></div>',
        ));
    }
}

// 评论Markdown解析
function markdown_parser($incoming_comment)
{
    global $wpdb, $comment_markdown_content;
    $re = '/```([\s\S]*?)```[\s]*|`{1,2}[^`](.*?)`{1,2}|\[.*?\]\([\s\S]*?\)/m';
    if (preg_replace($re, 'temp', $incoming_comment['comment_content']) != strip_tags(preg_replace($re, 'temp', $incoming_comment['comment_content']))) {
        siren_ajax_comment_err('评论只支持Markdown啦，见谅╮(￣▽￣)╭<br>Markdown Supported while <i class="fa fa-code" aria-hidden="true"></i> Forbidden');
        return ($incoming_comment);
    }
    $myCustomer = $wpdb->get_row("SELECT * FROM wp_comments");
    //Add column if not present.
    if (!isset($myCustomer->comment_markdown)) {
        $wpdb->query("ALTER TABLE wp_comments ADD comment_markdown text");
    }
    $comment_markdown_content = $incoming_comment['comment_content'];
    include 'inc/Parsedown.php';
    $Parsedown = new Parsedown();
    $incoming_comment['comment_content'] = $Parsedown->setUrlsLinked(false)->text($incoming_comment['comment_content']);
    return $incoming_comment;
}
add_filter('preprocess_comment', 'markdown_parser');
remove_filter( 'comment_text', 'make_clickable', 9 );

//保存Markdown评论
function save_markdown_comment($comment_ID, $comment_approved)
{
    global $wpdb, $comment_markdown_content;
    $comment = get_comment($comment_ID);
    $comment_content = $comment_markdown_content;
    //store markdow content
    $wpdb->query($wpdb->prepare("UPDATE {$wpdb->comments} SET comment_markdown = %s WHERE comment_ID = %d", $comment_content, $comment_ID));
}
add_action('comment_post', 'save_markdown_comment', 10, 2);

//打开评论HTML标签限制
function allow_more_tag_in_comment()
{
    global $allowedtags;
    $allowedtags['pre'] = array('class' => array());
    $allowedtags['code'] = array('class' => array());
    $allowedtags['h1'] = array('class' => array());
    $allowedtags['h2'] = array('class' => array());
    $allowedtags['h3'] = array('class' => array());
    $allowedtags['h4'] = array('class' => array());
    $allowedtags['h5'] = array('class' => array());
    $allowedtags['ul'] = array('class' => array());
    $allowedtags['ol'] = array('class' => array());
    $allowedtags['li'] = array('class' => array());
    $allowedtags['td'] = array('class' => array());
    $allowedtags['th'] = array('class' => array());
    $allowedtags['tr'] = array('class' => array());
    $allowedtags['table'] = array('class' => array());
    $allowedtags['thead'] = array('class' => array());
    $allowedtags['tbody'] = array('class' => array());
    $allowedtags['span'] = array('class' => array());
}
add_action('pre_comment_on_post', 'allow_more_tag_in_comment');

/*
 * 随机图
 */
function create_sakura_table()
{
    global $wpdb, $sakura_image_array, $sakura_privkey;
    $sakura_table_name = $wpdb->base_prefix . 'sakura';
    require_once ABSPATH . "wp-admin/includes/upgrade.php";
    dbDelta("CREATE TABLE IF NOT EXISTS `" . $sakura_table_name . "` (
        `mate_key` varchar(50) COLLATE utf8_bin NOT NULL,
        `mate_value` text COLLATE utf8_bin NOT NULL,
        PRIMARY KEY (`mate_key`)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=1 ;");
    //default data
    if (!$wpdb->get_var("SELECT COUNT(*) FROM $sakura_table_name WHERE mate_key = 'manifest_json'")) {
        $manifest = array(
            "mate_key" => "manifest_json",
            "mate_value" => file_get_contents(get_template_directory() . "/manifest/manifest.json"),
        );
        $wpdb->insert($sakura_table_name, $manifest);
    }
    if (!$wpdb->get_var("SELECT COUNT(*) FROM $sakura_table_name WHERE mate_key = 'json_time'")) {
        $time = array(
            "mate_key" => "json_time",
            "mate_value" => date("Y-m-d H:i:s", time()),
        );
        $wpdb->insert($sakura_table_name, $time);
    }
    if (!$wpdb->get_var("SELECT COUNT(*) FROM $sakura_table_name WHERE mate_key = 'privkey'")) {
        $privkey = array(
            "mate_key" => "privkey",
            "mate_value" => wp_generate_password(8),
        );
        $wpdb->insert($sakura_table_name, $privkey);
    }
    //reduce sql query
    $sakura_image_array = $wpdb->get_var("SELECT `mate_value` FROM  $sakura_table_name WHERE `mate_key`='manifest_json'");
    $sakura_privkey = $wpdb->get_var("SELECT `mate_value` FROM  $sakura_table_name WHERE `mate_key`='privkey'");
}
add_action('after_setup_theme', 'create_sakura_table');

//rest api支持
function permalink_tip()
{
    if ( !get_option('permalink_structure') ){
        $msg = __('<b> For a better experience, please do not set <a href="/wp-admin/options-permalink.php"> permalink </a> as plain. To do this, you may need to configure <a href="https://www.wpdaxue.com/wordpress-rewriterule.html" target="_blank"> pseudo-static </a>. </ b>','fioritura'); /*<b>为了更好的使用体验，请不要将<a href="/wp-admin/options-permalink.php">固定链接</a>设置为朴素。为此，您可能需要配置<a href="https://www.wpdaxue.com/wordpress-rewriterule.html" target="_blank">伪静态</a>。</b>*/
        echo '<div class="notice notice-success is-dismissible" id="scheme-tip"><p><b>' . $msg . '</b></p></div>';
    }
}
add_action('admin_notices', 'permalink_tip');
//code end


/* ============================================================================
 * 2G-06S: 文章内嵌本地音乐播放器(Plyr)。短代码 [ww_music],一行一曲:
 *   曲名 | 音频URL | 作者(可选) | 封面URL(可选)
 * 单曲=一个播放器;多曲=播放器 + 可点击曲目列表(点击切换、放完自动续播)。
 * 纯本地:Plyr js/css/图标全在 assets/plyr/,音频用作者提供的本地 URL。
 * 安全:内容先 wp_strip_all_tags,所有输出 esc_url/esc_html/esc_attr。只在用到该短代码的文章加载。
 * ========================================================================== */
if (!function_exists('ww_music_mime')) {
    function ww_music_mime($u) {
        $ext = strtolower(pathinfo((string) parse_url($u, PHP_URL_PATH), PATHINFO_EXTENSION));
        $map = array('mp3'=>'audio/mpeg','ogg'=>'audio/ogg','oga'=>'audio/ogg','wav'=>'audio/wav',
                     'm4a'=>'audio/mp4','aac'=>'audio/aac','flac'=>'audio/flac','opus'=>'audio/ogg');
        return isset($map[$ext]) ? $map[$ext] : 'audio/mpeg';
    }
}
add_shortcode('ww_music', 'ww_music_shortcode');
function ww_music_shortcode($atts, $content = '') {
    if ($content === null) { $content = ''; }
    // 还原换行(wpautop 可能把行变成 <br>/<p>),再剥标签只留纯文本行,防注入
    $content = preg_replace('#<br\s*/?>#i', "\n", $content);
    $content = preg_replace('#</p>#i', "\n", $content);
    $content = trim(wp_strip_all_tags($content));
    if ($content === '') { return ''; }
    $ph = 'data:image/svg+xml;charset=utf-8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#e0662b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>');
    $tracks = array();
    foreach (preg_split('/\r\n|\r|\n/', $content) as $ln) {
        $ln = trim($ln);
        if ($ln === '') { continue; }
        $parts = array_map('trim', explode('|', $ln));
        $title  = isset($parts[0]) ? $parts[0] : '';
        $src    = isset($parts[1]) ? $parts[1] : '';
        $artist = isset($parts[2]) ? $parts[2] : '';
        $cover  = isset($parts[3]) ? $parts[3] : '';
        if ($src === '' && preg_match('#\.(mp3|ogg|oga|wav|m4a|aac|flac|opus)(\?|\#|$)#i', $title)) { $src = $title; $title = ''; }
        if ($src === '') { continue; }
        if ($title === '') { $title = preg_replace('/\.[a-z0-9]+$/i', '', basename((string) parse_url($src, PHP_URL_PATH))); }
        $tracks[] = array('title'=>$title, 'src'=>$src, 'artist'=>$artist, 'cover'=>$cover);
    }
    if (empty($tracks)) { return ''; }
    $multi = count($tracks) > 1;
    $first = $tracks[0];
    $fcover = $first['cover'] !== '' ? $first['cover'] : $ph;
    ob_start();
    ?>
    <div class="ww-music-player <?php echo $multi ? 'ww-mp-list-mode' : 'ww-mp-single'; ?>">
      <div class="ww-mp-main">
        <div class="ww-mp-cover"><img class="ww-mp-cover-img" src="<?php echo esc_url($fcover); ?>" alt="" loading="lazy"></div>
        <div class="ww-mp-body">
          <div class="ww-mp-meta">
            <span class="ww-mp-title"><?php echo esc_html($first['title']); ?></span>
            <span class="ww-mp-artist"><?php echo esc_html($first['artist']); ?></span>
          </div>
          <audio class="ww-mp-audio" controls preload="metadata" playsinline>
            <source src="<?php echo esc_url($first['src']); ?>" type="<?php echo esc_attr(ww_music_mime($first['src'])); ?>">
          </audio>
        </div>
      </div>
      <?php if ($multi): ?>
      <ol class="ww-mp-list">
        <?php foreach ($tracks as $i => $t): $tc = $t['cover'] !== '' ? $t['cover'] : $ph; ?>
          <li class="ww-mp-item<?php echo $i === 0 ? ' active' : ''; ?>" tabindex="0" role="button"
              data-src="<?php echo esc_url($t['src']); ?>"
              data-type="<?php echo esc_attr(ww_music_mime($t['src'])); ?>"
              data-title="<?php echo esc_attr($t['title']); ?>"
              data-artist="<?php echo esc_attr($t['artist']); ?>"
              data-cover="<?php echo esc_url($tc); ?>">
            <span class="ww-mp-idx"><?php echo (int) ($i + 1); ?></span>
            <span class="ww-mp-item-title"><?php echo esc_html($t['title']); ?></span>
            <?php if ($t['artist'] !== ''): ?><span class="ww-mp-item-artist"><?php echo esc_html($t['artist']); ?></span><?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ol>
      <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
/* 仅在用到 [ww_music] 的文章/页面加载 Plyr(本地)+ 初始化 + 样式 */
add_action('wp_enqueue_scripts', function () {
    if (!is_singular()) { return; }
    $post = get_post();
    if (!$post || !has_shortcode((string) $post->post_content, 'ww_music')) { return; }
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $pc = $dir . '/assets/plyr/plyr.css';   $pj = $dir . '/assets/plyr/plyr.min.js';
    $ic = $dir . '/assets/css/ww-plyr.css'; $ij = $dir . '/assets/js/ww-plyr-init.js';
    if (is_file($pc)) { wp_enqueue_style('plyr', $uri . '/assets/plyr/plyr.css', array(), filemtime($pc)); }
    if (is_file($ic)) { wp_enqueue_style('ww-plyr', $uri . '/assets/css/ww-plyr.css', array('plyr'), filemtime($ic)); }
    if (is_file($pj)) { wp_enqueue_script('plyr', $uri . '/assets/plyr/plyr.min.js', array(), filemtime($pj), true); }
    if (is_file($ij)) {
        wp_enqueue_script('ww-plyr-init', $uri . '/assets/js/ww-plyr-init.js', array('plyr'), filemtime($ij), true);
        wp_localize_script('ww-plyr-init', 'WW_PLYR', array('icon' => $uri . '/assets/plyr/plyr.svg'));
    }
}, 60);


/* 2G-06U: 联系页自管表单后端(隔离) */
require_once get_stylesheet_directory() . '/inc/ww-contact.php';


/* 2G-06V: 全站 SEO 增强(隔离) */
require_once get_stylesheet_directory() . '/inc/ww-seo.php';


/* WW: 把音乐测验的内部步骤页(答题/得分/评价)排除出搜索结果——它们是测验内部流程,不是可搜索内容。 */
add_action('pre_get_posts', function ($q) {
    if ( is_admin() || ! $q->is_main_query() || ! $q->is_search() ) { return; }
    $q->set('post_type', 'post'); // 主搜索只出文章;页面在 search.php 里单独一栏(含内部步骤页排除)
}, 20);


/* WW根治: PJAX 后同步 <body> class(jquery-pjax 只换 #page,不更新 body class,导致 body.single 等作用域失效)。 */
add_action('wp_enqueue_scripts', function () {
    $p = get_template_directory() . '/assets/js/ww-pjax-bodyclass.js';
    if (file_exists($p)) {
        wp_enqueue_script('ww-pjax-bodyclass', get_template_directory_uri() . '/assets/js/ww-pjax-bodyclass.js', array('jquery'), filemtime($p), true);
    }
}, 6);

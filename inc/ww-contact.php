<?php
/**
 * 2G-06U — 联系页自管表单后端(隔离文件)。纯本地,无 CF7、无第三方。
 *  - 本地 GD 图片算术验证码(无状态:bcrypt(答案+时间戳) 当令牌,不占 DB/session),机制借鉴 Sakurairo(GPL)、自实现。
 *  - REST GET  ww/v1/captcha         -> 发一张验证码图 {data,id,time}
 *  - admin-ajax ww_contact_submit    -> 校验(验证码+nonce+蜜罐+IP/邮箱限流)-> wp_mail(走已配 Exmail SMTP)
 *  只在 /contact/ 页 enqueue 前端。不影响其它页面。
 */
if (!defined('ABSPATH')) { exit; }

/* ---- 本地验证码:出题 + 画图 ---- */
function ww_captcha_create() {
    $n1 = mt_rand(10, 99); $n2 = mt_rand(10, 99);
    if (mt_rand(0, 1)) { $text = "$n1 + $n2 = ?"; $res = $n1 + $n2; }
    else { $a = max($n1,$n2); $b = min($n1,$n2); $text = "$a - $b = ?"; $res = $a - $b; }
    $ts = time();
    $id = password_hash($res . $ts, PASSWORD_DEFAULT);   // 无状态令牌:答案+时间戳的 bcrypt
    // 画图(GD + 可爱圆体字)
    $font = get_stylesheet_directory() . '/assets/fonts/KumoFont.ttf';   // 有完整数字/符号字形
    $W = 210; $H = 64;
    $img = imagecreatetruecolor($W, $H);
    $bg = imagecolorallocate($img, mt_rand(238,255), mt_rand(238,255), mt_rand(240,255));
    imagefill($img, 0, 0, $bg);
    $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);
    $x = 14;
    foreach ($chars as $ch) {
        if ($ch === ' ') { $x += 8; continue; }
        $col = imagecolorallocate($img, mt_rand(20,120), mt_rand(20,120), mt_rand(20,130));
        $ang = ($ch === '=' || $ch === '?' || $ch === '+' || $ch === '-') ? 0 : mt_rand(-18, 18);
        $sz  = 22;
        $y   = 42 + mt_rand(-4, 4);
        if (is_file($font)) { imagettftext($img, $sz, $ang, $x, $y, $col, $font, $ch); }
        else { imagestring($img, 5, $x, 22, $ch, $col); }
        $x += 26;
    }
    // 噪点
    for ($i = 0; $i < 620; $i++) { imagesetpixel($img, mt_rand(0,$W), mt_rand(0,$H), imagecolorallocate($img, mt_rand(0,255), mt_rand(0,255), mt_rand(0,255))); }
    // 干扰线
    for ($i = 0; $i < 4; $i++) { $c = imagecolorallocate($img, mt_rand(80,180), mt_rand(80,180), mt_rand(80,180)); imageline($img, mt_rand(0,$W), mt_rand(0,$H), mt_rand(0,$W), mt_rand(0,$H), $c); }
    if (function_exists('imagefilter')) { imagefilter($img, IMG_FILTER_GAUSSIAN_BLUR); }
    ob_start(); imagepng($img); $bin = ob_get_clean(); imagedestroy($img);
    return array('code'=>0, 'data'=>'data:image/png;base64,' . base64_encode($bin), 'id'=>$id, 'time'=>$ts, 'msg'=>'');
}

/* ---- 本地验证码:校验(无状态)---- */
function ww_captcha_check($answer, $ts, $id) {
    $answer = trim((string)$answer);
    if ($id === '' || !preg_match('#^[\w$./]+$#', (string)$id) || !ctype_digit((string)$ts)) return array(false, 'bad');
    if (!preg_match('/^(?:[0-9]|[1-9][0-9]|1[0-8][0-9]|19[0-8])$/', $answer)) return array(false, 'empty'); // 0-198
    $now = time();
    if ((int)$ts < $now - 120) return array(false, 'timeout');      // 120 秒有效
    if ((int)$ts > $now + 5)   return array(false, 'bad');
    if (password_verify($answer . $ts, $id)) return array(true, 'ok');
    return array(false, 'wrong');
}

/* ---- REST:发验证码图 ---- */
add_action('rest_api_init', function () {
    register_rest_route('ww/v1', '/captcha', array(
        'methods' => 'GET',
        'callback' => function () {
            $r = new WP_REST_Response(ww_captcha_create()); $r->set_status(200);
            $r->set_headers(array('Content-Type'=>'application/json','Cache-Control'=>'no-store, no-cache, must-revalidate'));
            return $r;
        },
        'permission_callback' => '__return_true',
    ));
});

/* ---- admin-ajax:提交联系表单 ---- */
add_action('wp_ajax_nopriv_ww_contact_submit', 'ww_contact_submit');
add_action('wp_ajax_ww_contact_submit', 'ww_contact_submit');
function ww_contact_submit() {
    $fail = function ($msg, $reload = true) { wp_send_json(array('success'=>false, 'data'=>array('message'=>$msg, 'reload'=>$reload))); };
    // nonce
    if (!isset($_POST['ww_contact_nonce']) || !wp_verify_nonce($_POST['ww_contact_nonce'], 'ww_contact')) { $fail('页面过期啦,刷新一下再发~ ｜ Page expired, please refresh.'); }
    // 蜜罐(机器人常填)
    if (!empty($_POST['ww_hp'])) { wp_send_json(array('success'=>true, 'data'=>array('message'=>'谢谢你~ ｜ Thanks!'))); } // 静默吞掉
    // 验证码
    list($ok, $why) = ww_captcha_check($_POST['captcha'] ?? '', $_POST['captcha_time'] ?? '', $_POST['captcha_id'] ?? '');
    if (!$ok) {
        $m = array('empty'=>'先帮 Mio 算一算那道题嘛~ ｜ Please solve Mio\'s little sum first.',
                   'wrong'=>'诶,算错咯,再试一次? ｜ Oops, that\'s not right — try again?',
                   'timeout'=>'验证码歇太久过期啦,点图换一张~ ｜ Captcha expired, tap it for a new one.',
                   'bad'=>'验证码数据怪怪的,刷新页面再来~ ｜ Captcha data looks off, please refresh.');
        $fail($m[$why] ?? $m['bad']);
    }
    // 字段
    $name = trim(wp_strip_all_tags($_POST['name'] ?? ''));
    $email= trim($_POST['email'] ?? '');
    $subj = trim(wp_strip_all_tags($_POST['subject'] ?? ''));
    $msg  = trim(wp_strip_all_tags($_POST['message'] ?? '', true));
    if ($name === '' || $email === '') { $fail('名字和邮箱要填一下哦~ ｜ Name and email are required.'); }
    if (!is_email($email)) { $fail('这个邮箱好像不太对~ ｜ That email looks off.'); }
    if (mb_strlen($name) > 60 || mb_strlen($subj) > 120 || mb_strlen($msg) > 5000) { $fail('内容有点太长啦~ ｜ A bit too long.'); }
    // IP/邮箱限流(10 分钟 5 条、间隔 10 秒)
    $ip = ww_contact_ip();
    foreach (array('ip'=>$ip, 'em'=>strtolower($email)) as $k => $v) {
        $key = 'ww_ctc_' . $k . '_' . md5($v);
        $rec = get_transient($key);
        if ($rec && is_array($rec)) {
            if ($rec['n'] >= 5) { $fail('今天发得有点多啦,晚点再来找主人吧~ ｜ Too many messages, please try later.', false); }
            if (time() - $rec['t'] < 10) { $fail('慢一点点,10 秒后再发~ ｜ Slow down, wait 10 seconds.', false); }
            set_transient($key, array('n'=>$rec['n']+1, 't'=>time()), 600);
        } else { set_transient($key, array('n'=>1, 't'=>time()), 600); }
    }
    // 发信(走已配 Exmail SMTP 的 phpmailer_init)
    $to = get_option('admin_email');
    $site = get_bloginfo('name');
    $mail_subject = $site . ' - ' . ($subj !== '' ? $subj : '(无主题 / no subject)');
    $body = "姓名 / Name: {$name}\n邮箱 / Email: {$email}\n主题 / Subject: {$subj}\n\n信息 / Message:\n{$msg}\n\n--\n来自 {$site} 的联系表单 (IP: {$ip})";
    $headers = array('Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>');
    $sent = wp_mail($to, $mail_subject, $body, $headers);
    if ($sent) { wp_send_json(array('success'=>true, 'data'=>array('message'=>'寄出去啦!主人会尽快回信的~ ｜ Sent! My master will write back soon~'))); }
    $fail('信没寄出去 T_T 稍后再试一次? ｜ Sending failed, please try again later.', false);
}
function ww_contact_ip() {
    foreach (array('HTTP_CF_CONNECTING_IP','HTTP_X_FORWARDED_FOR','REMOTE_ADDR') as $k) {
        if (!empty($_SERVER[$k])) { $ip = explode(',', $_SERVER[$k])[0]; return trim($ip); }
    }
    return '0.0.0.0';
}

/* ---- 仅 /contact/ 页 enqueue 前端 ---- */
add_action('wp_enqueue_scripts', function () {
    if (!is_page('contact')) { return; }
    $dir = get_stylesheet_directory(); $uri = get_stylesheet_directory_uri();
    $js = $dir . '/assets/js/ww-contact.js'; $css = $dir . '/assets/css/ww-contact.css';
    if (is_file($css)) { wp_enqueue_style('ww-contact', $uri . '/assets/css/ww-contact.css', array(), filemtime($css)); }
    if (is_file($js)) {
        wp_enqueue_script('ww-contact', $uri . '/assets/js/ww-contact.js', array(), filemtime($js), true);
        wp_localize_script('ww-contact', 'WW_CONTACT', array(
            'captcha' => rest_url('ww/v1/captcha'),
            'ajax'    => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('ww_contact'),
        ));
    }
}, 60);

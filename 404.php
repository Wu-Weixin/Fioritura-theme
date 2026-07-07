<?php
/**
 * The template for displaying 404 pages (not found).
 * @package Fioritura
 */
?>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="shortcut icon" href="<?php echo get_template_directory_uri().'/images/favicon.ico'; ?>"/>
<title itemprop="name"><?php global $page, $paged; wp_title( '-', true, 'right' ); bloginfo( 'name' ); ?></title>
<?php wp_head(); ?>
<style>
.error-404{text-align:center;padding:6vh 16px 11vh}
.error-img{text-align:center}
.error-img .anim-icon{width:340px;height:340px;max-width:82vw;max-height:82vw;margin:0 auto;display:block}
.err-404-tip{color:#8a9099;font-size:15px;margin:-12px 0 20px;letter-spacing:.02em}
.err-button.back{display:flex;justify-content:center;gap:14px;flex-wrap:wrap;margin-bottom:22px}
.err-404-stip{color:#8a9099;font-size:13px;margin:0 0 12px}
.ww-404-search{position:relative;max-width:430px;margin:0 auto;display:flex;align-items:center}
.ww-404-search .ww-mag{position:absolute;left:16px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:#b3b8bf;pointer-events:none}
.ww-404-search input[type=search]{flex:1;width:100%;padding:12px 96px 12px 44px;border:1px solid #e2e4e8;border-radius:26px;font-size:15px;outline:none;box-sizing:border-box;transition:border-color .2s}
.ww-404-search input[type=search]:focus{border-color:#3a8891}
.ww-404-search .ww-go{position:absolute;right:6px;top:50%;transform:translateY(-50%);border:none;background:#3a8891;color:#fff;padding:9px 18px;border-radius:22px;font-size:14px;cursor:pointer;transition:background .2s}
.ww-404-search .ww-go:hover{background:#327c76}
.err-button.back a{border-color:#3a8891 !important;color:#3a8891 !important}
.err-button.back a:hover{box-shadow:0 0 6px rgba(58,136,145,.55) !important}
#gohome{background:#3a8891 !important;border-color:#3a8891 !important;color:#fff !important}
#gohome:hover{background:#327c76 !important}
</style>
</head>
<body <?php body_class(); ?>>
<section class="error-404 not-found">
  <div class="error-img"><div class="anim-icon" id="404"></div></div>
  <p class="err-404-tip">喵呜~ 这一页溜走啦 &middot; Meow~ this page slipped away</p>
  <div class="err-button back">
    <a id="golast" href="<?php echo esc_url( home_url('/') ); ?>" onclick="if(history.length>1){history.back();return false;}">返回上一页 &middot; Back</a>
    <a id="gohome" href="<?php echo esc_url( home_url('/') ); ?>">回首页 &middot; Home</a>
  </div>
  <p class="err-404-stip">要不…让小猫帮你在站里嗅一嗅? &middot; Let the little cat sniff around the site?</p>
  <form class="ww-404-search" method="get" action="<?php echo esc_url( home_url('/') ); ?>" role="search">
    <svg class="ww-mag" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
    <input type="search" name="s" placeholder="搜点什么… Search…" required>
    <button type="submit" class="ww-go">搜索 Go</button>
  </form>
</section>
<script src="<?php echo get_template_directory_uri().'/assets/js/lottie-light.min.js?ver='.filemtime(get_template_directory().'/assets/js/lottie-light.min.js'); ?>"></script>
<script>
(function(){
  var el = document.getElementById('404');
  var L = window.lottie || window.bodymovin;
  if (el && L) {
    L.loadAnimation({
      container: el, renderer: 'svg', loop: true, autoplay: true,
      path: '<?php echo get_template_directory_uri().'/assets/404lottie.json?ver='.filemtime(get_template_directory().'/assets/404lottie.json'); ?>'
    });
  }
})();
</script>
</body>

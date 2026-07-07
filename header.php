<?php
/**
 * The header for our theme — Sakura-child (Clean Rebase).
 *
 * This is a VERBATIM copy of the clean parent Sakura v3.3.9 header.php with
 * exactly TWO documented edits (search this file for "REBASE EDIT"):
 *   1) Logo branch: parent's "serif / site_name option" logo replaced with the
 *      old-site "moe-mashiro" name label (Fioritura / Fioritura), using an
 *      open-source-safe system font stack.
 *   2) header_user_menu() call REMOVED -> no front-end login button / none.png
 *      anywhere (whitelist B.1). Admin still reaches /wp-admin/ directly.
 * Nothing else is changed from the clean parent.
 *
 * @package Akina
 */
?>
<?php header('X-Frame-Options: SAMEORIGIN'); ?>
<!--

    · · ·   巫 偉 鑫   ·   Wu  Weixin   · · ·
            作曲家 & 音乐学家
            Composer · Musicologist · Compositore · Musicologo

    𝄞 ══●════♩══════♫═══════●══════♪══════●═════♩══○══
       ───────♪──────────●────────♩──────────────
    𝄞 ══●══════♫════════●══════♩═══════♪══════●══════
       ──♩────────♫─────────────●─────────♪──────────

            «  音乐，是会发光的语言。  »
            «  Music is the language that glows.  »

                                  ✎  Fioritura — example.com

-->
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" name="viewport">
<title itemprop="name"><?php global $page, $paged;wp_title( '-', true, 'right' );
bloginfo( 'name' );$site_description = get_bloginfo( 'description', 'display' );
if ( $site_description && ( is_home() || is_front_page() ) ) echo " - $site_description";if ( $paged >= 2 || $page >= 2 ) echo ' - ' . sprintf( __( 'page %s ','fioritura'), max( $paged, $page ) );/*第 %s 页*/?>
</title>
<?php
if (akina_option('akina_meta') == true) {
	$keywords = '';
	$description = '';
	if ( is_singular() ) {
		$keywords = '';
		$tags = get_the_tags();
		$categories = get_the_category();
		if ($tags) {
			foreach($tags as $tag) {
				$keywords .= $tag->name . ','; 
			};
		};
		if ($categories) {
			foreach($categories as $category) {
				$keywords .= $category->name . ','; 
			};
		};
		$description = mb_strimwidth( str_replace("\r\n", '', strip_tags($post->post_content)), 0, 240, '…');
	} else {
		$keywords = akina_option('akina_meta_keywords');
		$description = akina_option('akina_meta_description');
	};
?>
<meta name="description" content="<?php echo $description; ?>" />
<meta name="keywords" content="<?php echo $keywords; ?>" />
<?php } ?>
<?php $ww_icon = get_template_directory_uri() . '/images'; $ww_iconv = @filemtime(get_template_directory() . '/images/favicon.svg'); ?>
<link rel="icon" type="image/svg+xml" href="<?php echo $ww_icon; ?>/favicon.svg?v=<?php echo $ww_iconv; ?>"/>
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo $ww_icon; ?>/favicon-32.png?v=<?php echo $ww_iconv; ?>"/>
<link rel="icon" type="image/png" sizes="16x16" href="<?php echo $ww_icon; ?>/favicon-16.png?v=<?php echo $ww_iconv; ?>"/>
<link rel="shortcut icon" href="<?php echo $ww_icon; ?>/favicon.ico?v=<?php echo $ww_iconv; ?>"/>
<link rel="apple-touch-icon" href="<?php echo $ww_icon; ?>/apple-touch-icon.png?v=<?php echo $ww_iconv; ?>"/>
<meta name="theme-color" content="#31363b">
<meta http-equiv="x-dns-prefetch-control" content="on">
<?php wp_head(); ?>
<script type="text/javascript">
if (!!window.ActiveXObject || "ActiveXObject" in window) { //is IE?
  alert('朋友，IE浏览器未适配哦~\n如果是 360、QQ 等双核浏览器，请关闭 IE 模式！');
}
</script>
<?php if(akina_option('google_analytics_id', '')):?>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo akina_option('google_analytics_id', ''); ?>"></script>
<script>
window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','<?php echo akina_option('google_analytics_id', ''); ?>');
</script>
<?php endif; ?>
</head>
<body <?php body_class(); ?>>
	<section id="main-container">
		<?php 
		if(!akina_option('head_focus')){ 
		$filter = akina_option('focus_img_filter');
		?>
		<div class="headertop <?php echo $filter; ?>">
			<?php get_template_part('layouts/imgbox'); ?>
		</div>	
		<?php } ?>
		<div id="page" class="site wrapper">
			<header class="site-header no-select" role="banner">
				<div class="site-top">
					<div class="site-branding">
						<?php if (akina_option('akina_logo')){ ?>
						<div class="site-title">
							<a href="<?php bloginfo('url');?>" ><img src="<?php echo akina_option('akina_logo'); ?>"></a>
						</div>
						<?php }else{ ?>
						<?php /* REBASE EDIT 1: old-site moe-mashiro name label (源: prod header.php). */ ?>
						<span class="site-title">
							<span class="logolink moe-mashiro">
								<a href="<?php bloginfo('url');?>" alt="Fioritura">
									<span class="fioritura-logofont">Fioritura</span><span class="shironeko"> Fioritura</span>
								</a>
							</span>
						</span>
						<?php } ?><!-- logo end -->
					</div><!-- .site-branding -->
					<?php /* REBASE EDIT 2: header_user_menu() removed -> no front-end login button / none.png. */ ?>
					<?php if(akina_option('top_search') == 'yes') { ?>
					<div class="searchbox"><i class="iconfont js-toggle-search iconsearch icon-search"></i></div>
					<?php } ?>
					<div class="lower"><?php if(!akina_option('shownav')){ ?>
						<div id="show-nav" class="showNav">
							<div class="line line1"></div>
							<div class="line line2"></div>
							<div class="line line3"></div>
						</div><?php } ?>
						<nav><?php wp_nav_menu( array( 'depth' => 2, 'theme_location' => 'primary', 'container' => false ) ); ?></nav><!-- #site-navigation -->
					</div>	
					<?php if (is_front_page() || is_home()) { ?>
					<div class="ww-bg-dice" role="button" tabindex="0" aria-label="换个封面 / Shuffle cover" title="换个封面 / Shuffle cover"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><g stroke="currentColor" stroke-width="0.9" stroke-linejoin="round"><path d="M12 3.6 L19.2 7.8 L12 12 L4.8 7.8 Z" fill="currentColor" fill-opacity="0.9"/><path d="M4.8 7.8 L4.8 15.4 L12 19.7 L12 12 Z" fill="currentColor" fill-opacity="0.58"/><path d="M19.2 7.8 L19.2 15.4 L12 19.7 L12 12 Z" fill="currentColor" fill-opacity="0.76"/></g><g fill="#fff"><circle cx="12" cy="7.7" r="1"/><circle cx="7" cy="11.5" r="0.85"/><circle cx="9.3" cy="15" r="0.85"/></g><g fill="#fff"><circle cx="14.7" cy="13.2" r="0.9"/><circle cx="16.9" cy="12.1" r="0.9"/></g><path d="M14.7 14.9 Q15.85 15.85 16.95 14.6" fill="none" stroke="#fff" stroke-width="0.9" stroke-linecap="round"/></svg></div>
					<?php } ?>
				</div>
			</header><!-- #masthead -->
			<?php if (get_post_meta(get_the_ID(), 'cover_type', true) == 'hls') {
                the_video_headPattern_hls();
            } elseif (get_post_meta(get_the_ID(), 'cover_type', true) == 'normal') { 
                the_video_headPattern_normal();
            }else {
                the_headPattern();
            } ?>
		    <div id="content" class="site-content">

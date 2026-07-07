<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Sakura
 */

?>
	</div><!-- #content -->
	<?php 
		if(akina_option('general_disqus_plugin_support')){
			get_template_part('layouts/duoshuo');
		}else{
			comments_template('', true); 
		}
	?>
	</div><!-- #page Pjax container-->
	<footer id="colophon" class="site-footer" role="contentinfo">
		<div class="site-info" theme-info="Fioritura v<?php echo FIORITURA_VERSION; ?>">
			<div class="footertext">
				<p style="color: #666666;"><?php echo akina_option('footer_info', ''); ?></p>
			</div>
			<div class="footer-device">
			<?php
			/* Stage 2G-03C-FOOTER-ONLY: centered signature — runtime (since the earliest published
			   post, 2016-09-24 17:05:25 GMT), pageviews (ww_site_pageviews option), owner credit
			   (繁体 Fioritura). Rendered ONLY on non-home pages (footer-front.php has no #colophon, so the
			   home never shows this). No external font/image/JS resources. */
			$ww_start   = 1474736725; // earliest published post (GMT) — runtime origin
			$ww_elapsed = max(0, time() - $ww_start);
			$ww_d = floor($ww_elapsed / 86400);
			$ww_h = floor(($ww_elapsed % 86400) / 3600);
			$ww_m = floor(($ww_elapsed % 3600) / 60);
			$ww_s = $ww_elapsed % 60;
			$ww_views = (int) get_option('ww_site_pageviews', 0);
			?>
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
		</div><!-- .site-info -->
	</footer><!-- #colophon -->
	<div class="openNav no-select">
		<div class="iconflat no-select">	 
			<div class="icon"></div>
		</div>
		<div class="site-branding">
			<?php if (akina_option('akina_logo')){ ?>
			<div class="site-title"><a href="<?php bloginfo('url');?>" ><img src="<?php echo akina_option('akina_logo'); ?>"></a></div>
			<?php }else{ ?>
				<?php /* 2F-HOME-ONLY Fix C: mobile top-bar (.openNav) logo uses the same
				   moe-mashiro style as desktop. Source: prod footer.php .openNav. */ ?>
			<span class="site-title">
				<span class="logolink moe-mashiro">
					<a href="<?php bloginfo('url');?>" alt="Fioritura"><span class="fioritura-logofont"><?php bloginfo('name'); ?></span></a>
				</span>
			</span>
			<?php } ?>
		</div>
	</div><!-- m-nav-bar -->
	</section><!-- #section -->
	<!-- m-nav-center -->
	<div id="mo-nav">
		<div class="m-avatar">
			<?php $ava = akina_option('focus_logo') ? akina_option('focus_logo') : get_template_directory_uri().'/images/avatar.jpg'; ?>
			<img src="<?php echo $ava ?>">
		</div>
		<div class="m-search">
			<form class="m-search-form" method="get" action="<?php echo home_url(); ?>" role="search">
				<input class="m-search-input" type="search" name="s" placeholder="搜索 ｜ Search…" required>
			</form>
		</div>
		<?php wp_nav_menu( array( 'depth' => 2, 'theme_location' => 'primary', 'container' => false ) ); ?>
	</div><!-- m-nav-center end -->
	<a class="cd-top faa-float animated "></a>
	<button id="moblieGoTop" title="Go to top"><i class="fa fa-chevron-up" aria-hidden="true"></i></button>
	<button id="moblieDarkLight"><i class="fa fa-moon-o" aria-hidden="true"></i></button>
	<!-- search start -->
	<form class="js-search search-form search-form--modal" method="get" action="<?php echo home_url(); ?>" role="search">
		<div class="search-form__inner">
		<?php if(akina_option('live_search')){ ?>
			<div class="micro">
				<i class="iconfont icon-search"></i>
				<input id="search-input" class="text-input" type="search" name="s" placeholder="想找点什么呢? ｜ Looking for something?" required>
			</div>
			<div class="ins-section-wrapper">
                <a id="Ty" href="#"></a>
                <div class="ins-section-container" id="PostlistBox"></div>
            </div>
		<?php }else{ ?>
			<div class="micro">
				<p class="micro mb-">想找点什么呢? ｜ Looking for something?</p>
				<i class="iconfont icon-search"></i>
				<input class="text-input" type="search" name="s" placeholder="搜索 ｜ Search" required>
			</div>
		<?php } ?>
		</div>
		<div class="search_close"></div>
	</form>
	<!-- search end -->
<?php wp_footer(); ?>
<?php if(akina_option('site_statistics')){ ?>
<div class="site-statistics">
<script type="text/javascript"><?php echo akina_option('site_statistics'); ?></script>
</div>
<?php } ?>
<div class="changeSkin-gear no-select" id="open-skinMenu" role="button" tabindex="0" aria-label="切换主题 / Theme" title="切换主题 / Theme">
    <span class="ww-skin-palette"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 3.2C7 3.2 3 6.7 3 11.3c0 3.1 2.2 5.2 4.9 5.2.9 0 1.6-.2 2.3-.2.9 0 1.4.6 1.4 1.4 0 .4-.2.8-.2 1.3 0 1 .8 1.8 2 1.8C18.4 21.8 21 17.7 21 12.6 21 6.9 17 3.2 12 3.2z" fill="none" stroke="currentColor" stroke-width="1.3"/><circle cx="7.4" cy="9.4" r="1.25" fill="#e85d6e"/><circle cx="11" cy="7.1" r="1.25" fill="#f3b13b"/><circle cx="14.8" cy="7.7" r="1.25" fill="#54b58a"/><circle cx="16.7" cy="11" r="1.25" fill="#4a90d9"/></svg></span>
</div>
<div class="skin-menu no-select ww-skin-menu" role="group" aria-label="主题切换 Theme">
    <div class="ww-skin-group ww-skin-bg-group" role="group" aria-label="背景 Background">
        <span class="ww-skin-btn" data-group="skin" data-val="music" role="button" tabindex="0" title="音乐 Music"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 17V5l11-2v12"/><circle cx="6" cy="17" r="3"/><circle cx="17" cy="15" r="3"/></svg></span>
        <span class="ww-skin-btn" data-group="skin" data-val="sakura" role="button" tabindex="0" title="樱花 Blossom"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="6.2" r="2.4"/><circle cx="17.6" cy="10.2" r="2.4"/><circle cx="15.4" cy="16.9" r="2.4"/><circle cx="8.6" cy="16.9" r="2.4"/><circle cx="6.4" cy="10.2" r="2.4"/><circle cx="12" cy="12" r="1.5"/></svg></span>
        <span class="ww-skin-btn" data-group="skin" data-val="dots" role="button" tabindex="0" title="波点 Dots"><svg viewBox="0 0 24 24" fill="currentColor" stroke="none"><circle cx="6.5" cy="7" r="1.7"/><circle cx="14" cy="6" r="1.7"/><circle cx="18" cy="12.5" r="1.7"/><circle cx="10.5" cy="12" r="1.7"/><circle cx="6" cy="16.5" r="1.7"/><circle cx="15.5" cy="17.5" r="1.7"/></svg></span>
        <span class="ww-skin-btn" data-group="skin" data-val="pastoral" role="button" tabindex="0" title="田园 Garden"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21v-7"/><path d="M12 14c-3.6 0-5.5-2.4-5.5-5.6C10 8.4 12 10.8 12 14z"/><path d="M12 12c0-3 2-5.2 5-5.2C17 9.8 15 12 12 12z"/></svg></span>
    </div>
    <div class="ww-skin-group ww-skin-col" role="group" aria-label="模式 Mode">
        <span class="ww-skin-btn" data-group="skin" data-val="day" role="button" tabindex="0" title="白天 Day（无背景）"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2.4"/><path d="M12 19.6V22"/><path d="M4.2 4.2 5.9 5.9"/><path d="M18.1 18.1 19.8 19.8"/><path d="M2 12h2.4"/><path d="M19.6 12H22"/><path d="M4.2 19.8 5.9 18.1"/><path d="M18.1 5.9 19.8 4.2"/></svg></span>
        <span class="ww-skin-btn" data-group="skin" data-val="night" role="button" tabindex="0" title="夜间 Night"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A8.5 8.5 0 1 1 11.2 3 6.6 6.6 0 0 0 21 12.8z"/></svg></span>
    </div>
    <div class="ww-skin-group ww-skin-col" role="group" aria-label="字体 Font">
        <span class="ww-skin-btn ww-skin-font" data-group="font" data-val="sans" role="button" tabindex="0" title="无衬线 Sans (A)">A</span>
        <span class="ww-skin-btn ww-skin-font" data-group="font" data-val="serif" role="button" tabindex="0" title="衬线 Serif (B)">B</span>
    </div>
</div>
<canvas id="night-mode-cover"></canvas>
<?php if (akina_option('sakura_widget')) : ?>
	<aside id="secondary" class="widget-area" role="complementary" style="left: -400px;">
    <div class="heading"><?php _e('Widgets') /*小工具*/ ?></div>
    <div class="sakura_widget">
	<?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('sakura_widget')) : endif; ?>
	</div>
	<div class="show-hide-wrap"><button class="show-hide"><svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 32 32"><path d="M22 16l-10.105-10.6-1.895 1.987 8.211 8.613-8.211 8.612 1.895 1.988 8.211-8.613z"></path></svg></button></div>
    </aside>
<?php endif; ?>
<?php /* 2G-06R: APlayer 浮动播放器死块已删(音乐功能已移除，aplayer_server=off) */ ?>
</body>
</html>

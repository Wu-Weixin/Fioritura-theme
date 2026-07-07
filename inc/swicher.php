<?php
function font_end_js_control() { ?>
<script>
/*Initial Variables*/
var fioritura_option = new Object();
var fioritura_global = new Object();
fioritura_option.NProgressON = <?php if ( akina_option('nprogress_on') ){ echo 'true'; } else { echo 'false'; } ?>;
fioritura_option.email_domain = "<?php echo akina_option('email_domain', ''); ?>";
fioritura_option.email_name = "<?php echo akina_option('email_name', ''); ?>";
fioritura_option.cookie_version_control = "<?php echo akina_option('cookie_version', ''); ?>";
fioritura_option.qzone_autocomplete = false;
fioritura_option.site_name = "<?php echo akina_option('site_name', ''); ?>";
fioritura_option.author_name = "<?php echo akina_option('author_name', ''); ?>";
fioritura_option.template_url = "<?php echo get_template_directory_uri(); ?>";
fioritura_option.site_url = "<?php echo site_url(); ?>";
fioritura_option.qq_api_url = "<?php echo rest_url('fioritura/v1/qqinfo/json'); ?>"; 
// fioritura_option.qq_avatar_api_url = "https://api.2heng.xin/qqinfo/";
fioritura_option.live_search = <?php if ( akina_option('live_search') ){ echo 'true'; } else { echo 'false'; } ?>;

<?php if( akina_option('sakura_skin_bg' )){ $bg_arry=explode(",", akina_option('sakura_skin_bg' ));?>
fioritura_option.skin_bg0 = "<?php echo $bg_arry[0] ?>";
fioritura_option.skin_bg1 = "<?php echo $bg_arry[1] ?>";
fioritura_option.skin_bg2 = "<?php echo $bg_arry[2] ?>";
fioritura_option.skin_bg3 = "<?php echo $bg_arry[3] ?>";
fioritura_option.skin_bg4 = "<?php echo $bg_arry[4] ?>";
fioritura_option.skin_bg5 = "<?php echo $bg_arry[5] ?>";
fioritura_option.skin_bg6 = "<?php echo $bg_arry[6] ?>";
fioritura_option.skin_bg7 = "<?php echo $bg_arry[7] ?>";
<?php }else {?>
fioritura_option.skin_bg0 = "none";
fioritura_option.skin_bg1 = "https://cdn.jsdelivr.net/gh/spirit1431007/cdn@1.6/img/sakura.png";
fioritura_option.skin_bg2 = "https://cdn.jsdelivr.net/gh/spirit1431007/cdn@1.6/img/plaid2dbf8.jpg";
fioritura_option.skin_bg3 = "https://cdn.jsdelivr.net/gh/spirit1431007/cdn@1.6/img/star02.png";
fioritura_option.skin_bg4 = "https://cdn.jsdelivr.net/gh/spirit1431007/cdn@1.6/img/kyotoanimation.png";
fioritura_option.skin_bg5 = "https://cdn.jsdelivr.net/gh/spirit1431007/cdn@1.6/img/dot_orange.gif";
fioritura_option.skin_bg6 = "https://api.mashiro.top/bing/";
fioritura_option.skin_bg7 = "https://cdn.jsdelivr.net/gh/moezx/cdn@3.1.2/other-sites/api-index/images/me.png";
<?php } ?>

fioritura_option.darkmode = <?php if ( akina_option('darkmode') ){ echo 'true'; } else { echo 'false'; } ?>;

<?php if( is_home() ){ ?>
fioritura_option.land_at_home = true;
<?php }else {?>
fioritura_option.land_at_home = false;
<?php } ?>

<?php if(akina_option('image_viewer') == 0){ ?>
fioritura_option.baguetteBoxON = false;
<?php }else {?>
fioritura_option.baguetteBoxON = true;
<?php } ?>

<?php if(akina_option('clipboard_copyright') == 0){ ?>
fioritura_option.clipboardCopyright = false;
<?php }else {?>
fioritura_option.clipboardCopyright = true;
<?php } ?>

<?php if(akina_option('entry_content_theme') == "fioritura"){ ?>
fioritura_option.entry_content_theme_src = "<?php echo get_template_directory_uri() ?>/cdn/theme/sakura.css?<?php echo FIORITURA_VERSION.akina_option('cookie_version', ''); ?>";
<?php }elseif(akina_option('entry_content_theme') == "github") {?>
fioritura_option.entry_content_theme_src = "<?php echo get_template_directory_uri() ?>/cdn/theme/github.css?<?php echo FIORITURA_VERSION.akina_option('cookie_version', ''); ?>";
<?php } ?>
fioritura_option.entry_content_theme = "<?php echo akina_option('entry_content_theme'); ?>";

<?php if(akina_option('jsdelivr_cdn_test')){ ?>
fioritura_option.jsdelivr_css_src = "<?php echo get_template_directory_uri() ?>/cdn/css/lib.css?<?php echo FIORITURA_VERSION.akina_option('cookie_version', ''); ?>";
<?php } else { ?>
fioritura_option.jsdelivr_css_src = "https://cdn.jsdelivr.net/gh/mashirozx/Sakura@<?php echo FIORITURA_VERSION; ?>/cdn/css/lib.min.css";
<?php } ?>
<?php /* 2G-06R: APlayer meting_api_url 死块已删(音乐已移除) */ ?>

fioritura_option.cover_api = "<?php echo rest_url('fioritura/v1/image/cover'); ?>";

fioritura_option.windowheight = /Mobile|Android|webOS|iPhone|iPod|BlackBerry/i.test(navigator.userAgent) ? 'fixed' : 'auto';
/*End of Initial Variables*/
</script>
<?php }
add_action('wp_head', 'font_end_js_control');

<?php

//https://api.mashiro.top/cover

?>
<figure id="centerbg" class="centerbg">
<?php if ( !akina_option('focus_infos') ){ ?>
	<div class="focusinfo">
        <?php if (akina_option('focus_logo_text')):?>
        <?php /* 2F-HOME-ONLY-REPAIR-B Fix C: old-site hero markup (prod imgbox.php) =
           empty title + typing cursor, NO static text, NO static glitch class.
           hero-typing.js types the title from data-text then adds glitch =>
           the two sequenced effects with NO reset/flash. */ ?>
        <h1 class="center-text Ubuntu-font" data-text="<?php echo akina_option('focus_logo_text', ''); ?>"><span class="typing">|</span></h1>
   		<?php elseif (akina_option('focus_logo')):?>
	     <div class="header-tou"><a href="<?php bloginfo('url');?>" ><img src="<?php echo akina_option('focus_logo', ''); ?>"></a></div>
	  	<?php else :?>
         <div class="header-tou" ><a href="<?php bloginfo('url');?>"><img src="<?php bloginfo('template_url'); ?>/images/avatar.jpg"></a></div>	
      	<?php endif; ?>
		<div class="header-info">
            <p><?php echo akina_option('admin_des', 'Hi~'); ?></p>
            <div class="ww-social">
                <a href="#" title="QQ"><img src="/wp-content/themes/Fioritura/assets/img/social/qq.webp" alt="QQ" width="42" height="42"></a>
                <a href="#" target="_blank" rel="noopener nofollow" title="微博 Weibo"><img src="/wp-content/themes/Fioritura/assets/img/social/weibo.webp" alt="Weibo" width="42" height="42"></a>
                <a href="#" target="_blank" rel="noopener nofollow" title="Facebook"><img src="/wp-content/themes/Fioritura/assets/img/social/fb.webp" alt="Facebook" width="42" height="42"></a>
                <a href="#" target="_blank" rel="noopener nofollow" title="GitHub"><img src="/wp-content/themes/Fioritura/assets/img/social/github.webp" alt="GitHub" width="42" height="42"></a>
                <a href="#" target="_blank" rel="noopener nofollow" title="Steam"><img src="/wp-content/themes/Fioritura/assets/img/social/st.webp" alt="Steam" width="42" height="42"></a>
            </div>
        </div>
        
	</div>
	<?php } ?>
</figure>
<?php
echo bgvideo(); //BGVideo 

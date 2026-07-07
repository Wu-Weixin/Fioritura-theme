<?php
/**
 * Template part for displaying posts (post-list).
 * Sakura-child (Clean Rebase) OVERRIDE — removes the .overlay hover icon and the .post-more
 * (3-dots) at the SOURCE, so they never appear in the server HTML (no runtime JS/CSS hacks).
 * Whole-card click is a separate progressive enhancement (ww-postlist-link.js).
 *
 * @package Akina (child override)
 */
?>
	<article class="post post-list" itemscope="" itemtype="http://schema.org/BlogPosting">
	<div class="post-entry">
	  <div class="feature">
		<?php if ( has_post_thumbnail() ) { ?>
			<a href="<?php the_permalink();?>"><?php the_post_thumbnail(); ?></a>
			<?php } else {?>
			<a href="<?php the_permalink();?>"><img src="<?php bloginfo('template_url'); ?>/images/random/d-<?php echo rand(1,10)?>.jpg" /></a>
			<?php } ?>
		</div>
		<h1 class="entry-title"><a href="<?php the_permalink();?>"><?php the_title();?></a></h1>
		<div class="p-time">
		<?php if(is_sticky()) : ?>
			<i class="iconfont hotpost icon-hot"></i>
		<?php endif ?>
		<i class="iconfont icon-time"></i><?php echo poi_time_since(strtotime($post->post_date_gmt)); ?>
		</div>
		<?php the_excerpt(); ?>
		<footer class="entry-footer">
		<div class="info-meta">
			<div class="comnum">
				<span><i class="iconfont icon-mark"></i><?php comments_popup_link('0', '1 '.__("Comment","fioritura"), '% '.__("Comments","fioritura")); ?></span>
			</div>
			<div class="views">
				<span><i class="iconfont icon-attention"></i><?php echo get_post_views(get_the_ID()).' '._n('Hit','Hits',get_post_views(get_the_ID()),'fioritura'); ?></span>
			</div>
		</div>
		</footer><!-- .entry-footer -->
	</div>
	<hr>
	</article><!-- #post-## -->

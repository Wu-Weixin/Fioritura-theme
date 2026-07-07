<?php
/**
 * Template part for displaying a message that posts cannot be found.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Akina
 */

?>

<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title">没有找到任何东西 ｜ Nothing Found</h1>
	</header><!-- .page-header -->

	<div class="page-content">
		<?php
		if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>

			<p><?php printf( '准备好发布第一篇文章了吗？<a href="%1$s">点击这里开始</a> ｜ Ready to post your first article? <a href="%1$s">Click here to start</a>.', esc_url( admin_url( 'post-new.php' ) ) ); ?></p>

		<?php elseif ( is_search() ) : ?>
           <div class="sorry">
			<p>没有找到你想要的，看看其他的吧。｜ Didn't find it? Take a look at these.</p>
			<div class="sorry-inner">
			<ul class="search-no-reasults">
				<?php 
				$result = $wpdb->get_results("SELECT ID,post_title FROM $wpdb->posts where post_status='publish' and post_type='post' ORDER BY ID DESC LIMIT 0 , 20");
				foreach ($result as $post) {
				setup_postdata($post);
				$postid = $post->ID;
				$title = $post->post_title;
				?>
				<li><a href="<?php echo get_permalink($postid); ?>" title="<?php echo $title ?>"><?php echo $title ?></a> </li>
				<?php } ?>
			</ul>
			</div>
			</div>
			
			<?php else : ?>

			<p>我们似乎没找到你想要的东西，或许可以搜索一下试试。｜ We couldn't find what you're looking for — maybe try a search?</p>
			<?php

		endif; ?>
	</div><!-- .page-content -->
</section><!-- .no-results -->

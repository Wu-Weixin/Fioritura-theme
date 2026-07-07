<?php
/**
 * Template Name: Friends
 *
 * Stage 2G-03B/03C minimal clone of the message-board page (/link/, page 354).
 *   - 2G-03B: restores the 念两句诗 poem at its ORIGINAL position (top of #primary > #main, OUTSIDE
 *     .entry-content) via ww_mb_poem_html().
 *   - 2G-03C: restores the 友情链接 list + 留言板 separator (ww_link_friends_html(); friends hardcoded
 *     from prod page-friends.php, LOCAL parent touxiang avatars), placed just above the comments.
 * NO remote jinrishici poem API, NO get_sidebar, NO full page-friends.php copy. Comments come from
 * get_footer()'s comments_template (parent comments.php). Page 354 post_content is empty.
 *
 * @package Akina
 */
if (!defined('ABSPATH')) { exit; }
get_header(); ?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">

			<?php if (function_exists('ww_mb_poem_html')) { echo ww_mb_poem_html(); } ?>

			<?php
			while ( have_posts() ) : the_post();
				// page 354 内容为空(诗/友链另行注入)—— 内容非空才渲染文章,免得留下空白条;the_post 已置好 postdata 供评论。
				if ( trim( get_the_content() ) !== '' ) { get_template_part( 'tpl/content', 'page' ); }
			endwhile;
			?>

			<?php if (function_exists('ww_link_friends_html')) { echo ww_link_friends_html(); } ?>

		</main><!-- #main -->
	</div><!-- #primary -->

<?php
get_footer();

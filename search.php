<?php
/**
 * Search results — split into 「页面 Pages」and 「文章 Articles」sections.
 * Pages use a clean left-accent-bar card (tpl/content-searchpage.php); articles keep the washi-note card.
 * @package Fioritura
 */
get_header();

// 页面单独一栏:查所有匹配页面(排除测验内部步骤页 答题832/得分835/评价837)
$ww_pages = new WP_Query(array(
	'post_type'      => 'page',
	's'              => get_search_query(),
	'post__not_in'   => array(832, 835, 837),
	'posts_per_page' => -1,
	'no_found_rows'  => true,
	'orderby'        => 'title',
	'order'          => 'ASC',
));
$ww_has_pages    = $ww_pages->have_posts();
$ww_has_articles = have_posts(); // 主查询已被 pre_get_posts 限定为 post_type=post
?>
		<section id="primary" class="content-area">
		<main id="main" class="site-main" role="main">
		<?php if ( $ww_has_pages || $ww_has_articles ) : ?>
			<?php if ( akina_option('patternimg') || ! get_random_bg_url() ) { ?>
			<header class="page-header">
				<h1 class="page-title"><?php printf( __( 'search result: %s', 'fioritura' ), '<span>' . get_search_query() . '</span>' ); ?></h1>
			</header>
			<?php } ?>

			<?php if ( $ww_has_pages ) : ?>
			<div class="ww-search-section ww-search-pages">
				<h2 class="ww-search-sec-title">页面 <span class="en">Pages</span></h2>
				<?php while ( $ww_pages->have_posts() ) : $ww_pages->the_post();
					get_template_part( 'tpl/content', 'searchpage' );
				endwhile; ?>
			</div>
			<?php wp_reset_postdata(); endif; ?>

			<?php if ( $ww_has_articles ) : ?>
			<div class="ww-search-section ww-search-articles">
				<h2 class="ww-search-sec-title">文章 <span class="en">Articles</span></h2>
				<?php while ( have_posts() ) : the_post();
					get_template_part( 'tpl/content', get_post_format() );
				endwhile; ?>
				<?php the_posts_navigation( array(
					'prev_text' => '较旧文章 · Older',
					'next_text' => '较新文章 · Newer',
				) ); ?>
			</div>
			<?php endif; ?>

		<?php else : ?>
			<div class="search-box">
				<form class="s-search">
					<i class="iconfont icon-search"></i>
					<input class="text-input" type="search" name="s" placeholder="<?php _e('Search...', 'fioritura') ?>" required>
				</form>
			</div>
			<?php get_template_part( 'tpl/content', 'none' ); ?>
		<?php endif; ?>

		<style>
		.nav-previous, .nav-next { padding: 20px 0; text-align: center; margin: 40px 0 80px; display: inline-block; font-family: miranafont,"Hiragino Sans GB","Microsoft YaHei",STXihei,SimSun,sans-serif; }
		.nav-previous, .nav-next a { padding: 13px 35px; border: 1px solid #D6D6D6; border-radius: 50px; color: #ADADAD; }
		.nav-previous, .nav-next span { color: #989898; font-size: 15px; }
		.nav-previous, .nav-next a:hover { border: 1px solid #A0DAD0; color: #A0DAD0; }
		</style>
		</main>
	</section>
<?php
get_footer();

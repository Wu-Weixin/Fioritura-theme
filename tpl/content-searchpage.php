<?php
/**
 * Search result card for PAGES — compact horizontal card with a per-page line icon + left accent bar.
 * Rebuilt so pages no longer inherit the article feature-image / min-height layout (no giant empty cards).
 * @package Fioritura
 */
$ww_slug = get_post_field( 'post_name', get_the_ID() );
$ww_a = 'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"';
$ww_icons = array(
	'biography' => '<svg '.$ww_a.'><circle cx="12" cy="8" r="3.6"/><path d="M5 20c0-3.9 3.1-6 7-6s7 2.1 7 6"/></svg>',
	'contact'   => '<svg '.$ww_a.'><rect x="3" y="5" width="18" height="14" rx="2.2"/><path d="M4 7l8 5.5L20 7"/></svg>',
	'link'      => '<svg '.$ww_a.'><path d="M20 11.5a7.5 7.5 0 0 1-10.9 6.7L4 20l1.8-4.9A7.5 7.5 0 1 1 20 11.5z"/></svg>',
	'test'      => '<svg '.$ww_a.'><path d="M4 13v-1a8 8 0 0 1 16 0v1"/><rect x="3" y="12.5" width="4" height="6.5" rx="1.6"/><rect x="17" y="12.5" width="4" height="6.5" rx="1.6"/></svg>',
	'musgpr'    => '<svg '.$ww_a.'><path d="M12 3.5l1.7 4.3 4.3 1.7-4.3 1.7L12 15.5l-1.7-4.3L6 9.5l4.3-1.7z"/><path d="M18.5 15l.9 2 2 .9-2 .9-.9 2-.9-2-2-.9 2-.9z"/></svg>',
);
$ww_icon = isset($ww_icons[$ww_slug]) ? $ww_icons[$ww_slug]
	: '<svg '.$ww_a.'><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="M9 13h6M9 17h5"/></svg>';
$ww_sum = wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_excerpt() ) ), 24, '…' );
?>
	<article class="post post-list post-list--page" itemscope="" itemtype="http://schema.org/WebPage">
		<a class="ww-pagecard" href="<?php the_permalink(); ?>">
			<span class="ww-pagecard-ico"><?php echo $ww_icon; ?></span>
			<span class="ww-pagecard-body">
				<span class="ww-pagecard-title"><?php the_title(); ?></span>
				<?php if ( $ww_sum !== '' ) : ?><span class="ww-pagecard-desc"><?php echo esc_html( $ww_sum ); ?></span><?php endif; ?>
			</span>
			<span class="ww-pagecard-tag">页面 · Page</span>
		</a>
	</article>

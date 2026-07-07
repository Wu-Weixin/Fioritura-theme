<?php
/**
 * NEXT / PREVIOUS POSTS —— 只在【当前文章所属分类】内跳转(in_same_term + taxonomy=category)。
 * 本分类内没有上/下篇时,对应盒子不渲染;两者都没有则整块不出,避免空盒排版问题。
 */
if ( akina_option('post_nepre') == 'yes' ) {
	$ww_prev = get_previous_post( true, '', 'category' ); // 同分类更旧的一篇
	$ww_next = get_next_post( true, '', 'category' );     // 同分类更新的一篇
	if ( $ww_prev || $ww_next ) {
		$ww_cls    = ( $ww_prev && $ww_next ) ? 'half' : 'full';
		$ww_loader = '/wp-content/themes/Fioritura/images/svg/loader/vinyl-loader.svg';
?>
<section class="post-squares nextprev">
<?php if ( $ww_prev ) { ?>
	<div class="post-nepre <?php echo $ww_cls; ?> previous">
		<?php previous_post_link('%link','<div class="background lazyload" style="background-image:url(' . $ww_loader . ');" data-src="' . get_prev_thumbnail_url() . '"></div><span class="label">Previous Post</span><div class="info"><h3>%title</h3><hr></div>', true, '', 'category') ?>
	</div>
<?php } ?>
<?php if ( $ww_next ) { ?>
	<div class="post-nepre <?php echo $ww_cls; ?> next">
		<?php next_post_link('%link','<div class="background lazyload" style="background-image:url(' . $ww_loader . ');" data-src="' . get_next_thumbnail_url() . '"></div><span class="label">Next Post</span><div class="info"><h3>%title</h3><hr></div>', true, '', 'category') ?>
	</div>
<?php } ?>
</section>
<?php
	}
}
?>

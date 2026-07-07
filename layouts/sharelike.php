<?php
	/**
	 * sharelike — 分享按钮已从根上移除(站主要求:老式彩色社交分享鸡肋)。
	 * 仅保留「点赞」,且恒显(去掉 post_like 选项门)。后端 specs_zan()/'ding' 不变。
	 */
?>
<div class="post-like">
	<a href="javascript:;" data-action="ding" data-id="<?php the_ID(); ?>" class="specsZan <?php if ( isset($_COOKIE['specs_zan_' . get_the_ID()]) ) echo 'done'; ?>">
		<i class="iconfont icon-like"></i> <span class="count"><?php $ww_zan = get_post_meta(get_the_ID(), 'specs_zan', true); echo $ww_zan ? intval($ww_zan) : '0'; ?></span>
	</a>
</div>

<?php
/**
 * 用于显示找不到内容的post字段
 *
 * Learn more: {@link https://codex.wordpress.org/Template_Hierarchy}
 *
 * @package WordPress
 * @subpackage Nagi
 * @since Nagi 1.0.0
 * @date 2026-12-31
 * @version 1.0.0
 */
?>

<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php echo( '没找到内容'); ?></h1>
	</header><!-- .page-header -->

	<div class="page-content">

		<p><?php echo( '没找到，尝试搜索吧' ); ?></p>
		<?php get_search_form(); ?>

	</div><!-- .page-content -->
</section><!-- .no-results -->

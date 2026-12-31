<?php
/**
 * 用于显示404页面
 *
 * @package WordPress
 * @subpackage Nagi
 * @since Nagi 1.0.0
 * @version 1.0.0
 * @date 2026-12-31
 */

get_header(); ?>

	<div id="primary" class="content-area">
		<main id="main" class="site-main" role="main">

			<section class="error-404 not-found">
				<header class="page-header">
					<h1 class="page-title"><?php echo( '无内容' ); ?></h1>
				</header><!-- .page-header -->

				<div class="page-content">
					<p><?php echo( '什么都没有。试试搜索吧。' ); ?></p>

					<?php get_search_form(); ?>
				</div><!-- .page-content -->
			</section><!-- .error-404 -->

		</main><!-- .site-main -->
	</div><!-- .content-area -->

<?php get_footer(); ?>

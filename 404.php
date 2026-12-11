<?php
/**
 * 404 template.
 *
 * @package Purity
 */

get_header();
?>
<div class="content-container">
	<div class="content-area">
		<header class="entry-header">
			<h1 class="entry-title"><?php esc_html_e( 'This page doesn\'t seem to exist.', 'purity' ); ?></h1>
		</header>
		<div class="entry-content">
			<p><?php esc_html_e( 'It looks like the link pointing here was faulty. Maybe try searching?', 'purity' ); ?></p>
			<?php get_search_form(); ?>
		</div>
	</div>
</div>
<?php
get_footer();

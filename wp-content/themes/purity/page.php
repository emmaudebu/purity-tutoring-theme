<?php
/**
 * Default page template (matches the former Astra page layout).
 *
 * Pages that were built with Elementor have their own template in
 * page-templates/; see purity_page_template() in inc/setup.php.
 *
 * @package Purity
 */

get_header();
?>
<div class="content-container">
	<div class="content-area">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>
				<div class="entry-content">
					<?php
					the_content();
					wp_link_pages();
					?>
				</div>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</div>
<?php
get_footer();

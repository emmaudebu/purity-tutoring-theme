<?php
/**
 * Fallback template for posts, archives and search.
 *
 * @package Purity
 */

get_header();
?>
<div class="content-container">
	<div class="content-area">
		<?php if ( is_archive() || is_search() || is_home() ) : ?>
			<header class="entry-header">
				<h1 class="entry-title">
					<?php
					if ( is_search() ) {
						/* translators: %s: search query. */
						printf( esc_html__( 'Search results for: %s', 'purity' ), esc_html( get_search_query() ) );
					} elseif ( is_archive() ) {
						echo wp_kses_post( get_the_archive_title() );
					} else {
						single_post_title();
					}
					?>
				</h1>
			</header>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
					<header class="entry-header">
						<?php
						if ( is_singular() ) {
							the_title( '<h1 class="entry-title">', '</h1>' );
						} else {
							the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' );
						}
						?>
					</header>
					<div class="entry-content">
						<?php is_singular() ? the_content() : the_excerpt(); ?>
					</div>
				</article>
				<?php
				if ( is_singular() && ( comments_open() || get_comments_number() ) ) {
					comments_template();
				}
			endwhile;
			the_posts_pagination();
			?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found.', 'purity' ); ?></p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();

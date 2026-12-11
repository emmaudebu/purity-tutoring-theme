<?php
/**
 * "Add a review" page (rebuilt from Elementor page #343).
 *
 * @package Purity
 */

get_header();
?>

<div class="content-container">
	<section class="band">
		<div class="band__inner">
			<div class="shortcode"><?php echo do_shortcode( '[submit_review_form]' ); ?></div>
		</div>
	</section>
</div>

<?php
get_footer();

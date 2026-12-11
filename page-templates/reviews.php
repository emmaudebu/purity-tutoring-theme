<?php
/**
 * Reviews page (rebuilt from Elementor page #930).
 *
 * @package Purity
 */

get_header();
?>

<section class="review-hero band--overlay" style="--overlay:url(<?php echo esc_url( purity_media( 204 ) ); ?>);--overlay-opacity:.25">
	<div class="band__inner review-hero__inner">
		<div class="review-hero__intro reveal">
			<h1 class="review-hero__heading">Our Students Reviews</h1>
			<p class="review-hero__lead">Join the hundreds of healthcare professionals who have transformed their careers with Purity Tutoring. Our personalized approach delivers consistent success.</p>
		</div>
		<div class="review-hero__action reveal"><a class="e-btn review-hero__btn" href="<?php echo purity_url( '/add-a-reviews/' ); ?>">Write your review here</a></div>
	</div>
</section>

<section class="band reviews-google">
	<div class="band__inner">
		<div class="shortcode"><?php echo do_shortcode( '[purity_google_reviews]' ); ?></div>
	</div>
</section>

<section class="band reviews-site">
	<div class="band__inner">
		<div class="shortcode"><?php echo do_shortcode( '[display_site_reviews carousel="no" columns="3" rows="3"]' ); ?></div>
	</div>
</section>

<?php
get_footer();

<?php
/**
 * Testimonials page (rebuilt from Elementor page #385).
 *
 * @package Purity
 */

get_header();
?>

<section class="review-hero band--overlay" style="--overlay:url(<?php echo esc_url( purity_media( 204 ) ); ?>);--overlay-opacity:.25">
	<div class="band__inner review-hero__inner">
		<div class="review-hero__badge reveal"><span class="badge"><i class="far fa-check-circle" aria-hidden="true"></i> Proven Results</span></div>
		<h1 class="e-title review-hero__title reveal">Empowering <span>Nurses </span>to Achieve <br>Board Certification</h1>
		<div class="e-text e-text--spaced review-hero__text reveal"><p>Join the hundreds of healthcare professionals who have transformed their careers with Purity Tutoring. Our personalized approach delivers consistent success.</p></div>
	</div>
</section>

<section class="band testimonials-list">
	<div class="band__inner">
		<div class="shortcode"><?php echo do_shortcode( '[student_testimonials columns="4" rows="10" show_button="no"]' ); ?></div>
	</div>
</section>

<?php
get_footer();

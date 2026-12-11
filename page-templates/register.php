<?php
/**
 * Booking / enrollment page (rebuilt from Elementor page #1279).
 *
 * @package Purity
 */

get_header();
?>

<section class="band register-band band--overlay" style="--overlay:url(<?php echo esc_url( purity_media( 199 ) ); ?>);--overlay-opacity:.16">
	<div class="band__inner">
		<div class="shortcode"><?php echo do_shortcode( '[purity_tutoring_booking_form]' ); ?></div>
	</div>
</section>

<?php
get_footer();

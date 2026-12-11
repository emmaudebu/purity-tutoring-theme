<?php
/**
 * Student survey page (rebuilt from Elementor page #418).
 *
 * @package Purity
 */

get_header();
?>

<section class="survey-band band--overlay" style="--overlay:url(<?php echo esc_url( purity_media( 22 ) ); ?>);--overlay-opacity:.08">
	<div class="band__inner survey-band__inner">
		<div class="shortcode"><?php echo do_shortcode( '[student_survey_form]' ); ?></div>
	</div>
</section>

<?php
get_footer();

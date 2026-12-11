<?php
/**
 * "Schedule a one-on-one call" instructor card on a navy band.
 *
 * @package Purity
 */

$message = 'Hello Dr. Kemi, I hope you’re doing well. I’m reaching out to get more details about scheduling a consultation with you. Could you kindly share your available dates, consultation options, and any important information I should know before booking?  Looking forward to your response. Thank you!';
?>
<section class="instructor-band">
	<div class="instructor-band__inner">
		<div class="instructor-card reveal">
			<div class="instructor-card__info">
				<img class="instructor-card__photo" src="<?php echo esc_url( purity_media( 520 ) ); ?>" alt="Dr. Adekemi Akinlawon" width="80" height="120">
				<div class="instructor-card__details">
					<h3>Dr. Adekemi Akinlawon</h3>
					<p>DNP, PMHNP-BC, MSc (Mental Health), PMHN-BC, RN</p>
					<span class="instructor-card__badge"><i class="fas fa-clock" aria-hidden="true"></i> Available for 1:1 Sessions</span>
				</div>
			</div>
			<a class="instructor-card__button" href="<?php echo esc_url( 'https://api.whatsapp.com/send?phone=12813729148&text=' . rawurlencode( $message ) ); ?>">
				<i class="fas fa-calendar-alt" aria-hidden="true"></i> Schedule One-on-One Call
			</a>
		</div>
	</div>
</section>

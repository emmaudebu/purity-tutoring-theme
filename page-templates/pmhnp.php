<?php
/**
 * NP Review page (rebuilt from Elementor page #635).
 *
 * @package Purity
 */

get_header();

$whatsapp = 'https://api.whatsapp.com/send?phone=12813729148&text=' . rawurlencode( 'Hello Dr. Kemi, I am interested in the NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP ) program. Please provide me with information about the course, upcoming classes, fees, duration, and registration process. Thank you.' );
?>

<section class="np-hero band--overlay" style="--overlay:url(<?php echo esc_url( purity_media( 200 ) ); ?>)">
	<div class="band__inner np-hero__inner">
		<div class="np-hero__body reveal">
			<div class="np-hero__badge"><span class="badge">About purity tutoring</span></div>
			<h1 class="e-title np-hero__title">Nurse Practitioner Certification <span>Reviews</span></h1>
			<div class="e-text np-hero__text">
				<p>Strengthen your clinical expertise and prepare for certification success with our intensive, expert-led NP review programs covering <strong>FNP, AGACNP, PMHNP, and AGPCNP</strong>. Designed for working nursing professionals, our comprehensive courses provide focused instruction, practical exam preparation, and flexible learning to help you excel in your chosen specialty.</p>
			</div>
			<div class="np-hero__actions">
				<a class="e-btn np-hero__btn" href="<?php echo purity_url( '/purity-class' ); ?>">Secure Your Spot <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
				<a class="e-btn np-hero__btn np-hero__btn--ghost" href="https://advancednpcertificationreviews.com/">Read more the course</a>
			</div>
		</div>
		<div class="np-hero__media reveal" style="<?php echo esc_attr( purity_bg( 117 ) ); ?>;--logo:url(<?php echo esc_url( purity_media( 21 ) ); ?>)"></div>
	</div>
</section>

<section class="np-intro">
	<div class="band__inner np-intro__inner">
		<h2 class="e-title np-intro__title reveal">Program Highlights</h2>
		<div class="e-text np-intro__text reveal"><p>A comprehensive, structured approach to mastering the NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP ) board exam.</p></div>
	</div>
</section>

<section class="band np-highlights">
	<div class="band__inner np-highlights__row np-highlights__row--first">
		<div class="highlight-card highlight-card--wide reveal">
			<span class="highlight-card__icon" style="--fg:#fffe02;--bg:#0c066d"><i class="far fa-calendar-alt" aria-hidden="true"></i></span>
			<h3 class="highlight-card__title">4-Week Intensive Syllabus</h3>
			<p class="highlight-card__text">A focused, accelerated curriculum covering all domains of the NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP ) exam. Optimize your study time with high-yield content.</p>
		</div>
		<div class="highlight-card highlight-card--narrow reveal">
			<span class="highlight-card__icon" style="--fg:#fff;--bg:#0c066d"><i class="far fa-question-circle" aria-hidden="true"></i></span>
			<h3 class="highlight-card__title">Extensive Q-Banks</h3>
			<p class="highlight-card__text">Practice with thousands of realistic questions.</p>
		</div>
	</div>
</section>
<section class="band np-highlights">
	<div class="band__inner np-highlights__row np-highlights__row--second">
		<div class="highlight-card highlight-card--dark reveal">
			<span class="highlight-card__icon highlight-card__icon--solid" style="--fg:#050652;--bg:#fffe02"><i class="fas fa-chalkboard-teacher" aria-hidden="true"></i></span>
			<h3 class="highlight-card__title">1-on-1 Sessions</h3>
			<p class="highlight-card__text">Personalized guidance to target your weak areas.</p>
		</div>
		<div class="np-highlights__image reveal" style="<?php echo esc_attr( purity_bg( 742 ) ); ?>"></div>
	</div>
</section>

<section class="np-mentor">
	<div class="band__inner np-mentor__inner">
		<div class="np-mentor__card reveal">
			<div class="np-mentor__photo">
				<?php echo wp_get_attachment_image( 1637, 'large', false, array( 'alt' => 'Dr. Kemi Akinlawon' ) ); ?>
			</div>
			<div class="np-mentor__body">
				<div class="e-text np-mentor__text">
					<h3><span>Meet Dr. Kemi</span></h3>
					<p><strong>PMHNP-BC Expert</strong></p>
					<p>With extensive clinical experience in psychiatric mental health and years of dedicated teaching, Dr. Kemi brings unparalleled expertise to this review. Her methodology focuses on clinical application, not just rote memorization.</p>
				</div>
				<div class="star-rating" role="img" aria-label="Rated 6.5 out of 7">
					<?php for ( $i = 1; $i <= 7; $i++ ) : ?>
						<span class="star-rating__star" style="--fill:<?php echo esc_attr( max( 0, min( 1, 6.5 - $i + 1 ) ) * 100 ); ?>%"><i class="fas fa-star" aria-hidden="true"></i></span>
					<?php endfor; ?>
				</div>
			</div>
		</div>
		<div class="np-mentor__schedule reveal">
			<div class="icon-box icon-box--inline np-schedule__head">
				<span class="icon-box__icon" style="--icon-color:#000774"><i class="far fa-clock" aria-hidden="true"></i></span>
				<div>
					<h3 class="icon-box__title">Course Schedule</h3>
					<p class="icon-box__text">Designed to fit the demanding schedules of nursing professionals.</p>
				</div>
			</div>
			<div class="np-schedule__slot">
				<p><strong>Core Content Sessions</strong></p>
				<p>10:00 AM – 1:00 PM EST</p>
			</div>
			<div class="np-schedule__slot">
				<p><strong>Question Breakdown</strong></p>
				<p>Time TBD (Focus Sessions)</p>
			</div>
			<a class="e-btn e-btn--block np-schedule__btn" href="<?php echo esc_url( $whatsapp ); ?>">Secure Your Spot Now <i class="fas fa-user-check" aria-hidden="true"></i></a>
		</div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'class'   => 'np-cta',
		'overlay' => 199,
		'title'   => 'Ready to Pass Your certification review exams ?',
		'text'    => 'Join hundreds of successful students. Book your free consultation today.',
		'spacer'  => true,
		'button'  => 'Book a consultation',
		'url'     => purity_url( '/register' ), // Was /booking, which 404s.
	)
);

get_footer();

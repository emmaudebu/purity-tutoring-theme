<?php
/**
 * NCLEX Review page (rebuilt from Elementor page #804).
 *
 * @package Purity
 */

get_header();

$nclex_chat = purity_whatsapp( 'Hello Dr kemi, I am interested in your NCLEX review program. I would like more information about the available classes, schedule, course duration, fees, and registration process. ' );
$lmr_chat   = purity_whatsapp( 'Hello Dr Kemi, I am interested in your last-minute review program for NCLEX. I would like more information about the available classes, schedule, course duration, fees, and registration process. Thank you.' );

$tracks = array(
	array(
		'badge'    => 'Core Program',
		'title'    => '8-Week Comprehensive Revie',
		'text'     => 'A deep dive into core nursing concepts designed for new graduates or repeat test-takers needing a thorough foundational reset.',
		'points'   => array( 'Detailed concept mapping', 'Live Q&A and rationales', 'Full-length practice assessments', 'Pre-recorded classes' ),
		'duration' => '6-8 Weeks',
		'url'      => $nclex_chat,
	),
	array(
		'badge'    => 'Accelerated',
		'title'    => 'Last Minute Review (LMR)',
		'text'     => 'Intensive, high-yield crash course focusing on the most tested concepts and test-taking strategies right before your exam date.',
		'points'   => array( 'Priority high-yield topics', 'NGN (Next Gen) strategies', 'Pre-recorded classes', 'Exam day readiness' ),
		'duration' => '8 days',
		'url'      => $lmr_chat,
	),
);

$modules = array(
	array( 'Fundamentals  & Meds Surg', 'Core physiological adaptation, basic care and comfort, reduction of risk potential, and comprehensive systems review (Cardiovascular, Respiratory, Renal, etc.).' ),
	array( 'Pharmacology', 'Pharmacological and parenteral therapies, medication calculation, side effects, and nursing interventions for major drug classes.' ),
	array( 'Maternal & Pediatrics', 'Health promotion and maintenance, antepartum, intrapartum, postpartum care, newborn care, and pediatric developmental stages and disorders.' ),
	array( 'Mental Health & Leadership', 'Psychosocial integrity, therapeutic communication, management of care, prioritization, and delegation principles.' ),
);
?>

<section class="nclex-hero band--overlay" style="--overlay:url(<?php echo esc_url( purity_media( 22 ) ); ?>);--overlay-opacity:.14">
	<div class="band__inner nclex-hero__inner">
		<div class="nclex-hero__badge reveal"><span class="badge"><i class="far fa-dot-circle" aria-hidden="true"></i> Board Certification Prep</span></div>
		<h1 class="e-title nclex-hero__title reveal">NCLEX-RN®/PN®<br> <span>Comprehensive Review</span></h1>
		<div class="e-text nclex-hero__text reveal"><p>Achieve academic excellence and master the clinical judgment skills needed to pass your <br>boards on the first attempt with our proven, structured curriculum</p></div>
		<div class="nclex-hero__actions reveal">
			<a class="e-btn" href="<?php echo esc_url( $nclex_chat ); ?>">Join the next cohort</a>
			<a class="e-btn e-btn--outline" href="<?php echo purity_url( '/register' ); ?>">Contact us</a>
		</div>
	</div>
</section>

<section class="band nclex-tracks">
	<div class="band__inner nclex-tracks__inner">
		<?php foreach ( $tracks as $track ) : ?>
			<div class="track-card reveal">
				<div><span class="badge track-card__badge"><?php echo esc_html( $track['badge'] ); ?></span></div>
				<div class="e-text track-card__text">
					<h3><?php echo esc_html( $track['title'] ); ?></h3>
					<p><?php echo esc_html( $track['text'] ); ?></p>
				</div>
				<ul class="icon-list check-list track-card__list">
					<?php foreach ( $track['points'] as $point ) : ?>
						<li><i class="fas fa-check-circle" aria-hidden="true"></i><span><?php echo esc_html( $point ); ?></span></li>
					<?php endforeach; ?>
				</ul>
				<div class="track-card__footer">
					<span class="e-btn track-card__meta"><i class="far fa-clock" aria-hidden="true"></i> <?php echo esc_html( $track['duration'] ); ?></span>
					<a class="e-btn track-card__meta" href="<?php echo esc_url( $track['url'] ); ?>">Enroll <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="nclex-schedule">
	<div class="band__inner nclex-schedule__inner">
		<div class="nclex-schedule__media reveal">
			<div class="nclex-schedule__poster" style="<?php echo esc_attr( purity_bg( 1331 ) ); ?>"></div>
		</div>
		<div class="nclex-schedule__body reveal">
			<div class="section-intro">
				<h3 class="section-intro__title">Live Class Schedule</h3>
				<p class="section-intro__text">We offer flexible tracks to accommodate your work and life schedule. All sessions are conducted live with interactive Q&amp;A.</p>
			</div>
			<div class="nclex-schedule__cohorts">
				<div class="cohort-card">
					<h2 class="e-title cohort-card__title">Morning Cohort</h2>
					<div class="e-text cohort-card__text"><p><strong>Monday – Thursday</strong></p><p>10:00 AM <span>to 1:00 PM</span></p></div>
				</div>
				<div class="cohort-card cohort-card--evening">
					<h2 class="e-title cohort-card__title">Evening Cohort</h2>
					<div class="e-text cohort-card__text"><p><strong>Monday – Thursday</strong></p><p>7:00 PM <span>to 9:00 PM</span></p></div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="nclex-modules">
	<div class="band__inner nclex-modules__inner">
		<div class="nclex-modules__body reveal">
			<div class="section-intro">
				<h3 class="section-intro__title">Curriculum Modules</h3>
				<p class="section-intro__text">We offer flexible tracks to accommodate your work and life schedule. All sessions are conducted live with interactive Q&amp;A.</p>
			</div>
			<div class="accordion" data-single>
				<?php foreach ( $modules as $i => $module ) : ?>
					<details class="accordion__item"<?php echo 0 === $i ? ' open' : ''; ?>>
						<summary class="accordion__title">
							<span class="accordion__icon" aria-hidden="true"><i class="fas fa-plus"></i><i class="fas fa-minus"></i></span>
							<span><?php echo esc_html( $module[0] ); ?></span>
						</summary>
						<div class="accordion__panel"><div class="e-text"><p><?php echo esc_html( $module[1] ); ?></p></div></div>
					</details>
				<?php endforeach; ?>
			</div>
			<a class="e-btn e-btn--block nclex-modules__btn" href="<?php echo esc_url( $nclex_chat ); ?>">Join the next cohort</a>
		</div>
		<div class="nclex-modules__media reveal" style="<?php echo esc_attr( purity_bg( 877 ) ); ?>"></div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'class'   => 'nclex-cta',
		'overlay' => 199,
		'title'   => 'Ready to secure your license?',
		'text'    => 'Join our next cohort and get the personalized guidance you need to pass.',
		'button'  => 'Register now to join',
		'url'     => purity_url( '/register' ),
	)
);

get_footer();

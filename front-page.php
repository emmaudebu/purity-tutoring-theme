<?php
/**
 * Home page (rebuilt from Elementor page #12).
 *
 * @package Purity
 */

get_header();

$programs = array(
	array( 205, 'Last Minute Review Session', 'Intensive final preparation sessions to reinforce key concepts before your exam.' ),
	array( 206, 'Pharmacology Synopsis Session', 'Master essential pharmaceutical concepts with our comprehensive pharmacology review.' ),
	array( 207, 'Quick Pop Ups Session', 'Short, focused review sessions targeting key nursing concepts and common test topics.' ),
	array( 207, 'Express Rationales Classes', 'Intensive final preparation sessions to reinforce key concepts before your exam.' ),
	array( 209, 'Private Evening Classes', 'Flexible evening sessions providing personalized attention and focused study time.' ),
	array( 211, 'My NCLEX Need Quizzes (MNN)', 'Practice with targeted quizzes designed to test and strengthen your nursing knowledge.' ),
);

$socials = array(
	array( 'fab fa-linkedin', '#050585', 'Linkedin', 'Purity Tutoring Services' ),
	array( 'fab fa-youtube', '#d31010', 'Youtube', 'Purity Tutoring Services' ),
	array( 'fab fa-instagram', '#d31010', 'Instagram', '@purity_tutoringservices' ),
	array( 'fab fa-square-x-twitter', '#d31010', 'Twitter', '@purity_tutoringservices' ),
);
?>

<section class="home-hero" style="<?php echo esc_attr( purity_bg( 306 ) ); ?>">
	<div class="home-hero__inner">
		<div class="home-hero__content">
			<span class="home-hero__eyebrow reveal">Professional. Personalized. Review.</span>
			<h1 class="home-hero__title reveal">To Think Like a Nurse <span>Learn from a Nurse</span></h1>
			<p class="home-hero__lead reveal"><strong>Comprehensive training, real-world insights. Begin your career with us.</strong></p>
			<div class="home-hero__actions reveal">
				<a class="e-btn home-hero__btn" href="<?php echo purity_url( '/purity-class/' ); ?>">View our classes <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
				<a class="e-btn e-btn--outline home-hero__btn home-hero__btn--ghost" href="<?php echo purity_url( '/register' ); ?>">Book Consultation</a>
			</div>
		</div>
	</div>
</section>

<section class="band home-welcome">
	<div class="band__inner home-welcome__inner">
		<div class="home-welcome__photo reveal" style="<?php echo esc_attr( purity_bg( 1637 ) ); ?>">
			<div class="home-welcome__badge reveal">
				<h3>Dr. Kemi Akinlawon</h3>
				<p>Board Certified</p>
			</div>
		</div>
		<div class="home-welcome__body reveal">
			<h2 class="e-title home-welcome__title">Welcome to Purity Tutoring Services</h2>
			<div class="e-text home-welcome__text">
				<p>Purity Tutorial Services LLC, USA is a registered Private Professional Nursing/NCLEX Tutorial Training center, offering a wide range of online and classroom training for schools and private individuals willing to write the Nursing Professional exam anywhere in the world.</p>
			</div>
			<div class="program-box reveal">
				<div class="icon-box icon-box--inline">
					<span class="icon-box__icon" style="--icon-color:#0d238a"><i class="fas fa-shield-alt" aria-hidden="true"></i></span>
					<div>
						<h3 class="icon-box__title">NCLEX-RN®/PN® Review</h3>
						<p class="icon-box__text">Comprehensive NCLEX preparation program designed to help you succeed in your nursing licensure examination.</p>
					</div>
				</div>
				<div><a class="e-btn program-box__link" href="#">Join NCLEX-RN/PN Review <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
			</div>
			<div class="program-box reveal">
				<div class="icon-box icon-box--inline">
					<span class="icon-box__icon icon-box__icon--stacked" style="--icon-color:#0b8320"><i class="fas fa-brain" aria-hidden="true"></i></span>
					<div>
						<h3 class="icon-box__title">NP Certification Review  FNP | AGACNP | PMHNP | AGPCNP</h3>
						<p class="icon-box__text">Specialized training and expert-led preparation for Family Nurse Practitioner (FNP), Adult-Gerontology Acute Care Nurse Practitioner (AGACNP), Psychiatric-Mental Health Nurse Practitioner (PMHNP), and Adult-Gerontology Primary Care Nurse Practitioner (AGPCNP) certification exams.</p>
					</div>
				</div>
				<div><a class="e-btn program-box__link" href="<?php echo purity_url( '/pmhnp/' ); ?>">NP Certification Review  FNP | AGACNP | PMHNP | AGPCNP <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
			</div>
		</div>
	</div>
</section>

<section class="home-enroll">
	<div class="band__inner home-enroll__inner">
		<div class="home-enroll__badge reveal"><span class="badge">ENROLLMENT OPEN</span></div>
		<div class="reveal"><?php echo do_shortcode( '[class_registration_cards]' ); ?></div>
	</div>
</section>

<section class="home-programs">
	<div class="band__inner home-programs__inner">
		<h2 class="e-title section-title reveal">Our Comprehensive Review Programs</h2>
		<div class="e-text home-programs__intro reveal">
			<p>Explore our specialized review classes designed to help you succeed in your nursing journey</p>
		</div>
		<?php foreach ( array_chunk( $programs, 3 ) as $row ) : ?>
			<div class="home-programs__row reveal">
				<?php foreach ( $row as $program ) : ?>
					<div class="program-card">
						<span class="program-card__icon"><img src="<?php echo esc_url( purity_media( $program[0] ) ); ?>" alt="" width="20" height="20"></span>
						<h2 class="e-title program-card__title"><?php echo esc_html( $program[1] ); ?></h2>
						<div class="e-text program-card__text"><p><?php echo esc_html( $program[2] ); ?></p></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="home-np">
	<div class="band__inner home-np__inner">
		<div class="home-np__image reveal" style="<?php echo esc_attr( purity_bg( 1343 ) ); ?>"></div>
		<div class="home-np__body">
			<h2 class="e-title home-np__title reveal">We also offer NP Certification Review  FNP | AGACNP | PMHNP | AGPCNP</h2>
			<div class="e-text home-np__text reveal">
				<div><span>Prepare with confidence for your </span><strong>Nurse Practitioner (NP) certification exams</strong><span> through our intensive </span><strong>4-Week NP Review Programs</strong><span> covering </span><strong>FNP, AGACNP, PMHNP, and AGPCNP</strong><span>. These focused review programs are designed to help you strengthen your clinical knowledge, identify areas for improvement, and build the confidence needed for exam day.</span></div>
				<div><p>Through expert-led instruction, structured review sessions, comprehensive study materials, and dedicated practice question sessions, you'll master essential concepts across your chosen specialty in a focused and practical learning environment.</p></div>
			</div>
			<div class="reveal">
				<a class="e-btn home-np__btn" href="<?php echo purity_whatsapp( 'Hello purity, I am interested in the NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP ) program. Please provide me with information about the course, upcoming classes, fees, duration, and registration process. Thank you.' ); ?>">Register now</a>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/instructor-contact' ); ?>

<section class="home-youtube">
	<div class="band__inner home-youtube__inner">
		<div class="home-youtube__badge"><span class="badge">FREE EDUCATIONAL CONTENT</span></div>
		<h2 class="e-title section-title">Our YouTube Channels &amp; Video Lectures</h2>
		<div class="e-text e-text--spaced home-youtube__intro">
			<p>Subscribe to our YouTube channels for high-yield nursing breakdowns, pharmacology overviews, and NCLEX test-taking strategies.</p>
		</div>
		<div class="home-youtube__feed"><?php echo do_shortcode( '[purity_youtube_feed]' ); ?></div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'class'   => 'home-cta',
		'overlay' => 199,
		'title'   => 'Ready to Pass Your certification review exams ?',
		'text'    => 'Join hundreds of successful students. Book your free consultation today.',
		'spacer'  => true,
		'button'  => 'View our classes',
		'url'     => purity_url( '/purity-class/' ),
	)
);
?>

<section class="home-reviews">
	<h2 class="e-title section-title home-reviews__title">Our Students Reviews</h2>
	<p class="home-reviews__lead"><span>Discover Our Student Community </span><span>See what they think about our Purity Tutoring Services.</span></p>
	<a class="e-btn home-reviews__btn reveal" href="<?php echo purity_url( '/add-a-reviews/' ); ?>">Write your review here</a>
	<div class="home-reviews__carousel"><?php echo do_shortcode( '[display_site_reviews]' ); ?></div>
	<div class="home-reviews__testimonials"><?php echo do_shortcode( '[student_testimonials]' ); ?></div>
</section>

<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'class'   => 'home-survey',
		'overlay' => 202,
		'title'   => 'Student Performance & Experience Survey',
		'text'    => 'Your feedback helps us improve our tutoring program and better support future NCLEX-RN candidates.',
		'button'  => 'Help us to do better',
		'url'     => purity_url( '/survey' ),
	)
);
?>

<section class="band home-follow">
	<div class="band__inner">
		<h2 class="e-title home-follow__title reveal">Follow us on</h2>
	</div>
</section>
<section class="home-socials">
	<div class="band__inner home-socials__inner reveal">
		<?php foreach ( $socials as $social ) : ?>
			<div class="social-card">
				<span class="social-card__icon" style="color:<?php echo esc_attr( $social[1] ); ?>"><i class="<?php echo esc_attr( $social[0] ); ?>" aria-hidden="true"></i></span>
				<h3 class="social-card__title"><?php echo esc_html( $social[2] ); ?></h3>
				<p class="social-card__text"><?php echo esc_html( $social[3] ); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<section class="home-journey band--overlay" style="--overlay:url(<?php echo esc_url( purity_media( 199 ) ); ?>);--overlay-opacity:.04">
	<div class="band__inner home-journey__inner">
		<div class="home-journey__intro reveal">
			<h2 class="e-title home-journey__title">Ready to Start Your Journey?</h2>
			<div class="e-text home-journey__text">
				<p>Take the first step towards your nursing career. Fill out the form, and our team will get in touch to guide you through the best review program for your needs.</p>
			</div>
			<ul class="icon-list home-journey__list">
				<li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Personalized study plans</span></li>
				<li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Expert nurse educators</span></li>
				<li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Proven success strategies</span></li>
				<li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Pre-recorded classes</span></li>
			</ul>
		</div>
		<div class="home-journey__form reveal">
			<?php echo do_shortcode( '[purity_enquiry_form]' ); ?>
		</div>
	</div>
</section>

<?php
get_footer();

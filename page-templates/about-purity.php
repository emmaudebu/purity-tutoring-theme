<?php
/**
 * About page (rebuilt from Elementor page #517).
 *
 * @package Purity
 */

get_header();

$reasons = array(
	array( 'fas fa-user-nurse', 'Personalized Attention', 'Small cohort sizes ensure you receive individualized feedback and customized study plans tailored to your learning style.' ),
	array( 'far fa-hourglass', 'Proven Strategies', 'Learn highly effective test-taking techniques designed specifically to decode complex nursing board questions.' ),
	array( 'far fa-hourglass', 'Private Evening Classes', 'Flexible evening sessions providing personalized attention and focused study time.' ),
	array( 'fas fa-comments', 'Continuous Support', 'Access to our dedicated community forums and Q&A sessions to keep you motivated and on track between sessions.' ),
	array( 'fas fa-book', 'High-Yield Materials', 'Exclusive access to condensed, targeted study guides and practice banks that focus on what you actually need to know.' ),
);
?>

<section class="about-intro">
	<div class="band__inner about-intro__inner">
		<div class="about-intro__body reveal">
			<div class="about-intro__badge"><span class="badge">About purity tutoring</span></div>
			<div class="e-text about-intro__text">
				<p>A registered Private Professional Nursing/NCLEX Tutorial Training Center, dedicated to nurturing the next generation of healthcare professionals through comprehensive education and personalized support. Our mission is to empower aspiring nurses and healthcare professionals to achieve their academic and career goals by providing top-tier training, tailored guidance, and an unwavering commitment to excellence.</p>
				<p>At our center, we believe that every student’s journey is unique, which is why we offer a highly individualized approach to learning. Whether you’re preparing for your NCLEX-RN®, NCLEX-PN®, or other nursing certification exams, our expertly designed courses ensure a thorough understanding of core concepts, critical thinking skills, and test-taking strategies needed for success.</p>
			</div>
			<div class="about-intro__action"><a class="e-btn about-intro__btn" href="<?php echo purity_url( '/purity-class/' ); ?>">Discover our Programs</a></div>
		</div>
		<div class="about-intro__media reveal">
			<div class="bg-slideshow" aria-hidden="true">
				<span class="bg-slideshow__slide" style="<?php echo esc_attr( purity_bg( 306 ) ); ?>"></span>
				<span class="bg-slideshow__slide" style="<?php echo esc_attr( purity_bg( 47 ) ); ?>"></span>
			</div>
		</div>
	</div>
</section>

<section class="about-values">
	<div class="band__inner about-values__inner">
		<div class="value-card reveal">
			<span class="framed-icon" style="--icon-color:#1e1d66"><i class="fas fa-eye" aria-hidden="true"></i></span>
			<h2 class="e-title value-card__title">Our Vision</h2>
			<div class="e-text e-text--spaced value-card__text"><p>To be the premier destination for nursing professionals seeking to master complex concepts, pass board exams with confidence, and elevate the standard of patient care globally.</p></div>
		</div>
		<div class="value-card reveal">
			<span class="framed-icon" style="--icon-color:#1e1d66"><i class="far fa-heart" aria-hidden="true"></i></span>
			<h2 class="e-title value-card__title">Our Mission</h2>
			<div class="e-text e-text--spaced value-card__text"><p>We provide tailored, high-yield academic support that demystifies nursing exams. Through expert tutoring and proven strategies, we empower students to achieve academic precision.</p></div>
		</div>
	</div>
</section>

<section class="about-founder">
	<div class="band__inner about-founder__inner">
		<div class="about-founder__eyebrow reveal"><span class="badge">Founder's Philosophy</span></div>
		<h2 class="e-title about-founder__quote reveal">"Complex concepts require simple, targeted strategies."</h2>
		<div class="about-founder__row">
			<div class="about-founder__photo-card reveal">
				<div class="about-founder__photo" style="<?php echo esc_attr( purity_bg( 1637 ) ); ?>"></div>
				<div class="about-founder__name"><h3>Dr. Adekemi Akinlawon</h3></div>
			</div>
			<div class="about-founder__body reveal">
				<div class="e-text about-founder__text">
					<p>Dr. Kemi believes that passing nursing boards isn't just about memorization—it's about understanding the core physiological principles and applying them to clinical scenarios.</p>
					<p>Her methodology breaks down dense medical literature into digestible, high-yield chunks, focusing heavily on critical thinking and test-taking strategies specific to the NCLEX and NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP ) exams.</p>
				</div>
				<ul class="icon-list check-list check-list--light">
					<li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Personalized study plans</span></li>
					<li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Expert nurse educators</span></li>
					<li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Proven success strategies</span></li>
					<li><i class="fas fa-check-circle" aria-hidden="true"></i><span>Pre-recorded classes</span></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<section class="about-why">
	<div class="band__inner about-why__inner">
		<div class="about-why__head reveal">
			<div class="about-why__intro">
				<h2 class="e-title about-why__title">Why Choose Purity?</h2>
				<div class="e-text about-why__text"><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut elit tellus, luctus nec ullamcorper mattis, pulvinar dapibus leo.</p></div>
			</div>
			<div class="about-why__action">
				<a class="e-btn about-why__btn" href="<?php echo purity_url( '/purity-class/' ); ?>">Join Our Next Cohort</a>
			</div>
		</div>
		<div class="about-why__grid">
			<?php foreach ( array( array_slice( $reasons, 0, 3 ), array_slice( $reasons, 3 ) ) as $row ) : ?>
				<div class="about-why__row reveal">
					<?php foreach ( $row as $reason ) : ?>
						<div class="reason-card">
							<span class="framed-icon" style="--icon-color:#061385"><i class="<?php echo esc_attr( $reason[0] ); ?>" aria-hidden="true"></i></span>
							<h2 class="e-title reason-card__title"><?php echo esc_html( $reason[1] ); ?></h2>
							<div class="e-text reason-card__text"><p><?php echo esc_html( $reason[2] ); ?></p></div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'class'   => 'about-cta',
		'overlay' => 199,
		'title'   => 'Ready to Pass Your certification review exams ?',
		'text'    => 'Join hundreds of successful students. Book your free consultation today.',
		'spacer'  => true,
		'button'  => 'Enroll now',
		'url'     => purity_url( '/purity-class/' ),
	)
);

get_footer();

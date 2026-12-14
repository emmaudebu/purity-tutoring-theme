<?php
/**
 * Classes catalog page (rebuilt from Elementor page #1001).
 *
 * @package Purity
 */

get_header();

$nclex_chat = purity_whatsapp( 'Hello Dr kemi, I am interested in your NCLEX review program. I would like more information about the available classes, schedule, course duration, fees, and registration process. ' );

$programs = array(
	array(
		'image'    => 1331,
		'bg'       => '#042f6a',
		'height'   => 521,
		'anchor'   => 'nclex',
		'tags'     => array(
			array( 'NCLEX-RN / PN', 'blue' ),
			array( 'Dual Time Slot Retention Model', 'green' ),
			array( '8 Weeks Cycle', 'violet' ),
		),
		'title'    => 'NCLEX-RN / PN Comprehensive 8-Weeks Review',
		'text'     => 'Full core-concept immersion covering cardiovascular, pharmacology, endocrine, maternal-child, and critical care. Features our signature dual-slot system (morning &amp; evening sessions) engineered specifically for working nurses to repeat lectures for verified knowledge retention, paired with Sunday MNN question breakdowns.',
		'schedule' => array(
			array( 'far fa-calendar-alt', 'Monday & Tuesday', '10:00 AM – 1:00 PM CST (Morning) 7:00 PM – 9:00 PM CST (Evening)' ),
			array( 'far fa-question-circle', 'Wednesday & Sunday', 'Wed: Test Bank Analysis (10am & 7pm) Sun MNN Q&A: 6:00 PM – 10:00 PM CST' ),
		),
		'points'   => array( 'Target Candidate: Aspiring RN and PN candidates seeking structured clinical mastery.', 'Next-Generation NCLEX Case Study & Clinical Judgment Measurement Model (CJMM).' ),
		'url'      => $nclex_chat,
	),
	array(
		'image'    => 867,
		'bg'       => '#042f6a',
		'height'   => 446,
		'anchor'   => 'lmr',
		'tags'     => array(
			array( 'NCLEX RN / PN Rapid Review', 'blue' ),
			array( '8 Days Intensive', 'blue' ),
			array( 'High-Yield Retention', 'red' ),
		),
		'title'    => 'Last Minute Review (LMR) 6 to 8 Days High-Yield Sprint',
		'text'     => 'The ultimate exam-readiness crash course. Fast-track high-yield question banks, Next-Gen SATA mastery, critical decision trees, and exam-day pacing formula. Designed specifically to eliminate test anxiety, resolve 50/50 dilemmas, and fortify critical safe nursing judgment before exam day.',
		'schedule' => array(
			array( 'fas fa-signal', 'High-Yield Synthesis', 'Zero fluff, 100% testable rules and laboratory threshold charts' ),
			array( 'fas fa-sync', 'Pacing & Endurance', 'Computer adaptive test (CAT) pacing and mental resilience drills' ),
		),
		'points'   => array( 'Target: Candidates testing in 1–3 weeks needing urgent conceptual reinforcement.', 'Includes proprietary LMR Rapid Rationale Flashcard set and formula guides.' ),
		'url'      => purity_whatsapp( 'Hello Dr Kemi, I am interested in your last-minute review program for NCLEX. I would like more information about the available classes, schedule, course duration, fees, and registration process. Thank you.' ),
	),
	array(
		'image'    => 'assets/img/np-review-flyer.jpg',
		'bg'       => '#034d28',
		'height'   => 446,
		'anchor'   => 'pmp',
		'tags'     => array(
			array( 'NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP )', 'blue' ),
			array( '4 Weeks Intensive', 'blue' ),
			array( 'Direct Clinical Mentorship', 'mint' ),
		),
		'title'    => 'NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP ) Board Certification 4-Weeks Review',
		'text'     => 'High-yield Psychiatric-Mental Health Nurse Practitioner board review. Complete systematic analysis of psychopharmacology, DSM-5-TR diagnostic criteria, psychotherapy modalities, legal &amp; ethical guidelines, and psychiatric emergency management led directly by Dr. Kemi Akinlawon.',
		'schedule' => array(
			array( 'far fa-clock', 'Mon, Tue & Wednesday', '10:00 AM – 1:00 PM CST Live Interactive Lecture Series' ),
			array( 'far fa-comments', 'Sunday Clinical Q&A', '2:00 PM – 5:00 PM CST Live Case Analysis & Rationales' ),
		),
		'points'   => array( 'Target Candidate: NP graduates (FNP, AGACNP, PMHNP, AGPCNP) preparing for ANCC certification and licensure.', 'Deep dive into psychotropics receptor affinities, neurobiology, and black-box warnings.' ),
		'url'      => 'https://api.whatsapp.com/send?phone=12813729148&text=' . rawurlencode( 'Hello Dr. Kemi, I am interested in the NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP ) program. Please provide me with information about the course, upcoming classes, fees, duration, and registration process. Thank you.' ),
	),
);

$modules = array(
	array( 'fas fa-briefcase-medical', 'Module A • 3-Hour Intensive', 'Pharmacology Synopsis Session', 'Master essential drug classifications, mechanisms, adverse effects, and nursing interventions with Dr. Kemi\'s clinical memory anchors and high-yield antidotes chart.', array( 'Cardiovascular & psychotropic drugs', 'Dosage calculations & toxicities', 'Black box warnings & priority labs' ) ),
	array( 'fas fa-capsules', 'Module B • Fast-Track Drill', 'Quick Pop Ups Session', 'Short, focused high-impact sessions targeting trickiest test topics, delegation algorithms, infection control isolation rules, and priority triage setting.', array( 'Prioritization (Who do you see first?)', 'Airborne vs. Droplet precaution memorization', 'Rapid 45-minute sprint reviews' ) ),
	array( 'fas fa-chalkboard-teacher', 'Module C • Critical Thinking', 'Express Rationales Classes', 'Accelerated rationale dissection analyzing why wrong options are incorrect, spotting distractor traps, and decoding exam question stems accurately.', array( 'Strategic distractor elimination techniques', 'Case study clinical reasoning paths', 'Live question dissection alongside Dr. Kemi' ) ),
	array( 'fas fa-user-friends', 'Module D • Private Mentorship', 'Private 1-on-1 Evening Tutoring', 'Tailored personal coaching with Dr. Kemi for targeted weakness remediation, repeat exam test-taker diagnostics, and customized study plans.', array( 'Individualized Candidate Performance Profile', 'Flexible scheduling for working shifts', 'Test anxiety management & confidence coaching' ) ),
	array( 'far fa-question-circle', 'Module E • Sunday Live Bank', 'My NCLEX Need Quizzes (MNN)', 'Live interactive question breakdowns and weekly quiz testing. Experience real-time polling, rationales debates, and clinical judgment scoring.', array( 'Sunday evening 6:00 PM – 10:00 PM CST', 'High-yield SATA & Case Matrix questions', 'Dynamic peer-learning group dynamic' ) ),
	array( 'far fa-hospital', 'Partnership • Hospital & College', 'Institutional Readiness Contracts', 'Customized review packages for nursing schools, hospital nurse residency programs, and healthcare systems targeting elevated cohort pass metrics.', array( 'Tailored syllabi matching your curriculum', 'Cohort analytics and readiness dashboards', 'On-site or virtual delivery options' ) ),
);

$features = array(
	array( 'fas fa-video', '#110879', '#e6f3ff', 'Live Interactive Zoom & In-Person Sessions', 'Engage directly with Dr. Kemi Akinlawon in real time. Ask urgent questions and dissect questions collaboratively.' ),
	array( 'fas fa-backward', '#110879', '#e6f3ff', '24/7 Recorded Replay Library', 'Never miss a lecture due to a hospital shift. All sessions are archived immediately in high resolution with timestamps.' ),
	array( 'fas fa-users', '#087908', '#e7ffe6', 'Vibrant WhatsApp Study Cohort Community', 'Connect daily with peers, share mnemonics, solve practice stems, and stay encouraged until you get your license.' ),
);

$consult = 'https://api.whatsapp.com/send?phone=12813729148&text=' . rawurlencode( 'Hello Dr. Kemi, I hope you’re doing well. I’m reaching out to get more details about scheduling a consultation with you. Could you kindly share your available dates, consultation options, and any important information I should know before booking?  Looking forward to your response. Thank you!' );
?>

<div class="classes-page">

<section class="band classes-topbar">
	<div class="band__inner classes-topbar__inner">
		<ul class="icon-list classes-topbar__claims">
			<li><i class="fas fa-check-circle" aria-hidden="true"></i><span><strong>ANCC &amp; NCSBN Aligned Curricula: </strong>Next-Gen NCLEX (NGN) Case Study &amp; Clinical Judgment Model Integrated</span></li>
		</ul>
		<ul class="icon-list classes-topbar__facts">
			<li><i class="far fa-check-circle" aria-hidden="true"></i><span>98.4% First-Time Pass Rate</span></li>
			<li><i class="fas fa-phone-square-alt" aria-hidden="true"></i><span>(281) 372-9148</span></li>
		</ul>
	</div>
</section>

<section class="classes-hero band--overlay" style="--overlay:url(<?php echo esc_url( purity_media( 199 ) ); ?>);--overlay-opacity:.5">
	<div class="band__inner classes-hero__inner">
		<div class="classes-hero__body reveal">
			<div><span class="badge classes-hero__badge"><i class="far fa-dot-circle" aria-hidden="true"></i> Clinical Board Preparation Catalog</span></div>
			<h1 class="e-title classes-hero__title">Our Nursing &amp; Board Review Classes</h1>
			<div class="e-text classes-hero__text"><p>Expert-led, high-yield preparation courses designed by <strong>Dr. Adekemi Akinlawon (DNP, PMHNP-BC, RN)</strong> to ensure first-time pass success on NCLEX-RN/PN and NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP ) Board examinations.</p></div>
			<nav class="classes-hero__jump" aria-label="<?php esc_attr_e( 'Jump to a class', 'purity' ); ?>">
				<a class="e-btn" href="#nclex">NCLEX-RN / PN</a>
				<a class="e-btn" href="#pmp">NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP )</a>
				<a class="e-btn" href="#lmr">Last Minute Review</a>
				<a class="e-btn" href="#quick">Intensive Sprints &amp; Quick Reviews</a>
			</nav>
		</div>
		<div class="classes-hero__aside"></div>
	</div>
</section>

<section class="band classes-flagship-head">
	<div class="band__inner">
		<div class="e-text classes-flagship-head__eyebrow"><h3><strong>Cohort Immersion</strong></h3></div>
		<div class="e-text classes-flagship-head__title"><h2><strong>Flagship Review Programs</strong></h2></div>
	</div>
</section>

<?php foreach ( $programs as $i => $program ) : ?>
	<section class="classes-program classes-program--<?php echo (int) $i + 1; ?>">
		<div class="band__inner classes-program__inner">
			<div class="classes-program__poster reveal" style="<?php echo esc_attr( purity_bg( $program['image'] ) ); ?>background-color:<?php echo esc_attr( $program['bg'] ); ?>;--poster-h:<?php echo (int) $program['height']; ?>px"></div>
			<div class="classes-program__body reveal">
				<div class="classes-program__tags">
					<?php foreach ( $program['tags'] as $tag ) : ?>
						<span class="tag tag--<?php echo esc_attr( $tag[1] ); ?>"><?php echo esc_html( $tag[0] ); ?></span>
					<?php endforeach; ?>
				</div>
				<h2 class="e-title classes-program__title"><?php echo esc_html( $program['title'] ); ?></h2>
				<div class="e-text classes-program__text"><p><?php echo wp_kses_post( $program['text'] ); ?></p></div>
				<div id="<?php echo esc_attr( $program['anchor'] ); ?>" class="classes-anchor"></div>
				<div class="classes-program__schedule">
					<?php foreach ( $program['schedule'] as $slot ) : ?>
						<div class="icon-box classes-slot">
							<span class="icon-box__icon"><i class="<?php echo esc_attr( $slot[0] ); ?>" aria-hidden="true"></i></span>
							<div>
								<h3 class="icon-box__title"><?php echo esc_html( $slot[1] ); ?></h3>
								<p class="icon-box__text"><?php echo esc_html( $slot[2] ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<ul class="icon-list check-list classes-program__points">
					<?php foreach ( $program['points'] as $point ) : ?>
						<li><i class="fas fa-check-circle" aria-hidden="true"></i><span><?php echo esc_html( $point ); ?></span></li>
					<?php endforeach; ?>
				</ul>
				<div><a class="e-btn classes-enroll" href="<?php echo esc_url( $program['url'] ); ?>"><i class="far fa-clock" aria-hidden="true"></i> Enroll to join the cohort</a></div>
			</div>
		</div>
	</section>
<?php endforeach; ?>

<section class="band classes-modules-head">
	<div class="band__inner">
		<h5 class="e-title classes-modules-head__eyebrow">Targeted Mastery</h5>
		<h2 class="e-title classes-modules-head__title">Specialized &amp; Focused Review Sessions</h2>
		<div class="e-text classes-modules-head__text"><p>Fill discrete conceptual gaps with targeted modular sessions, drill-down question banks, and dedicated 1-on-1 mentorship.</p></div>
		<div id="quick" class="classes-anchor"></div>
	</div>
</section>

<?php foreach ( array_chunk( $modules, 3 ) as $row ) : ?>
	<section class="band classes-modules">
		<div class="band__inner classes-modules__row reveal">
			<?php foreach ( $row as $module ) : ?>
				<div class="module-card">
					<div class="module-card__head">
						<span class="module-card__icon"><i class="<?php echo esc_attr( $module[0] ); ?>" aria-hidden="true"></i></span>
						<h3 class="module-card__label"><?php echo esc_html( $module[1] ); ?></h3>
					</div>
					<h2 class="e-title module-card__title"><?php echo esc_html( $module[2] ); ?></h2>
					<div class="e-text module-card__text"><p><?php echo esc_html( $module[3] ); ?></p></div>
					<ul class="icon-list module-card__list">
						<?php foreach ( $module[4] as $item ) : ?>
							<li><i class="fas fa-check" aria-hidden="true"></i><span><?php echo esc_html( $item ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endforeach; ?>

<section class="classes-experience">
	<div class="band__inner classes-experience__inner">
		<div class="classes-experience__image reveal" style="<?php echo esc_attr( purity_bg( 264 ) ); ?>"></div>
		<div class="classes-experience__body reveal">
			<div><span class="tag tag--blue tag--upper">Pedagogical Excellence</span></div>
			<h2 class="e-title classes-experience__title">The Classroom &amp; Digital Experience</h2>
			<div class="e-text classes-experience__text"><p>Whether participating in person or via live online video seminars, Purity Tutoring creates a supportive, clinically authentic environment built for active memory retention.</p></div>
			<?php foreach ( $features as $feature ) : ?>
				<div class="feature-card">
					<div class="icon-box classes-slot">
						<span class="feature-card__icon" style="color:<?php echo esc_attr( $feature[1] ); ?>;background:<?php echo esc_attr( $feature[2] ); ?>"><i class="<?php echo esc_attr( $feature[0] ); ?>" aria-hidden="true"></i></span>
						<div>
							<h3 class="icon-box__title"><?php echo esc_html( $feature[3] ); ?></h3>
							<p class="icon-box__text"><?php echo esc_html( $feature[4] ); ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="classes-stats">
	<div class="band__inner classes-stats__inner">
		<div class="stat">
			<div class="stat__number" style="color:#fcae00"><span data-count="98.4">0</span>%</div>
			<div class="stat__label">Overall Pass Rate</div>
		</div>
		<div class="stat">
			<div class="stat__number"><span data-count="2500">0</span>+</div>
			<div class="stat__label">Nurses Licensed</div>
		</div>
		<div class="stat stat--text">
			<h3 class="stat__number">8 &amp; 4 Wks</h3>
			<p class="stat__label">Structured Cycles</p>
		</div>
		<div class="stat">
			<div class="stat__number"><span data-count="100">0</span>%</div>
			<div class="stat__label">DNP-Led Instruction</div>
		</div>
	</div>
</section>

<section class="classes-help">
	<div class="band__inner classes-help__inner">
		<div class="classes-help__card">
			<div class="classes-help__body">
				<div><span class="tag tag--lime tag--upper classes-help__tag">Unsure which cohort suits your timeline?</span></div>
				<h2 class="e-title classes-help__title">Need Help Choosing the Right Class?</h2>
				<div class="e-text classes-help__text"><p>Speak directly with Dr. Adekemi Akinlawon to review your previous test attempts, readiness score, and current work shift constraints to determine the exact review blueprint for you.</p></div>
				<ul class="icon-list classes-help__line">
					<li><i class="fas fa-phone-square-alt" aria-hidden="true"></i><span>Direct Line: (281) 372-9148</span></li>
				</ul>
			</div>
			<div class="classes-help__actions">
				<a class="e-btn classes-help__btn" href="<?php echo esc_url( $consult ); ?>"><i class="fab fa-whatsapp" aria-hidden="true"></i> Chat on WhatsApp with Dr. Kemi</a>
				<a class="e-btn classes-help__btn classes-help__btn--navy" href="<?php echo purity_url( '/purity-class/' ); ?>"><i class="far fa-calendar-alt" aria-hidden="true"></i> Book Consultation</a>
			</div>
		</div>
	</div>
</section>

</div>

<?php
get_footer();

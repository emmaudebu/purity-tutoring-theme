<?php
/**
 * Site footer (rebuilt from the former Elementor footer template #1266).
 *
 * @package Purity
 */
?>
</main>

<footer class="site-footer">
	<div class="site-footer__main" style="--overlay:url(<?php echo esc_url( purity_media( 200 ) ); ?>)">
		<div class="site-footer__inner">
			<div class="site-footer__col site-footer__col--brand">
				<a class="site-footer__logo" href="<?php echo purity_url( '/' ); ?>">
					<?php echo wp_get_attachment_image( 21, 'large', false, array( 'alt' => '' ) ); ?>
				</a>
				<p class="site-footer__about">Academic excellence for healthcare professionals. Specializing in NCLEX and NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP ) board certification prep.</p>
				<ul class="social-icons" aria-label="<?php esc_attr_e( 'Social media', 'purity' ); ?>">
					<li><a class="social-icons__link" aria-label="Facebook"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
					<li><a class="social-icons__link" aria-label="X-twitter"><i class="fab fa-x-twitter" aria-hidden="true"></i></a></li>
					<li><a class="social-icons__link" aria-label="Youtube"><i class="fab fa-youtube" aria-hidden="true"></i></a></li>
					<li><a class="social-icons__link social-icons__link--instagram" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
				</ul>
			</div>

			<div class="site-footer__col">
				<h2 class="site-footer__title">Quick Links</h2>
				<ul class="site-footer__links">
					<li><a href="<?php echo purity_url( '/' ); ?>">HOME</a></li>
					<li><a href="<?php echo purity_url( '/about-purity/' ); ?>">ABOUT US</a></li>
					<li><a href="<?php echo purity_url( '/nclex-tutorial/' ); ?>">NCLEX-RN®/PN® REVIEW</a></li>
					<li><a href="https://advancednpcertificationreviews.com/">NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP )</a></li>
					<li><a href="<?php echo purity_url( '/testimonials/' ); ?>">TESTIMONIALS</a></li>
				</ul>
			</div>

			<div class="site-footer__col">
				<h2 class="site-footer__title">Need help?</h2>
				<div class="site-footer__contact">
					<p><strong>Need help?</strong><br><span class="site-footer__accent">Contact Us</span><br>+1 (281) 372-9148</p>
					<p>855 E 224th street , Bronx , Newyork, 10466 , USA</p>
					<p><span class="site-footer__accent">Need live support?</span><br>puritytutoringservices@gmail.com</p>
				</div>
			</div>
		</div>
	</div>
	<div class="site-footer__bar">
		<p class="site-footer__copyright"><a href="https://amplecr8tive.com/">Copyright © <?php echo esc_html( wp_date( 'Y' ) ); ?> | Powered by Ample Agency</a></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

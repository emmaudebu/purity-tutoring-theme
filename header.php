<?php
/**
 * Site header.
 *
 * @package Purity
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'purity' ); ?></a>

<header class="site-header" id="masthead">
	<div class="site-header__inner">
		<div class="site-header__brand">
			<?php purity_logo(); ?>
		</div>

		<nav class="site-nav" id="site-navigation" aria-label="<?php esc_attr_e( 'Primary Site Navigation', 'purity' ); ?>">
			<?php
			$purity_menu = array(
				'menu_id'     => 'primary-menu',
				'menu_class'  => 'site-nav__menu',
				'container'   => false,
				'depth'       => 2,
				'fallback_cb' => false,
			);
			if ( has_nav_menu( 'primary' ) ) {
				$purity_menu['theme_location'] = 'primary';
			} else {
				$purity_menu['menu'] = 'main-menu'; // The site's existing menu.
			}
			wp_nav_menu( $purity_menu );
			?>
		</nav>

		<div class="site-header__actions">
			<a class="header-cta" href="<?php echo purity_url( '/register' ); ?>"><?php esc_html_e( 'Book Consultation', 'purity' ); ?></a>
			<button class="menu-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Main Menu', 'purity' ); ?></span>
				<svg class="menu-toggle__open" width="20" height="20" viewBox="0 0 24 28" aria-hidden="true"><path fill="currentColor" d="M24 21v2c0 .547-.453 1-1 1H1c-.547 0-1-.453-1-1v-2c0-.547.453-1 1-1h22c.547 0 1 .453 1 1zm0-8v2c0 .547-.453 1-1 1H1c-.547 0-1-.453-1-1v-2c0-.547.453-1 1-1h22c.547 0 1 .453 1 1zm0-8v2c0 .547-.453 1-1 1H1c-.547 0-1-.453-1-1V5c0-.547.453-1 1-1h22c.547 0 1 .453 1 1z"/></svg>
				<svg class="menu-toggle__close" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M5.293 6.707l5.293 5.293-5.293 5.293c-0.391 0.391-0.391 1.024 0 1.414s1.024 0.391 1.414 0l5.293-5.293 5.293 5.293c0.391 0.391 1.024 0.391 1.414 0s0.391-1.024 0-1.414l-5.293-5.293 5.293-5.293c0.391-0.391 0.391-1.024 0-1.414s-1.024-0.391-1.414 0l-5.293 5.293-5.293-5.293c-0.391-0.391-1.024-0.391-1.414 0s-0.391 1.024 0 1.414z"/></svg>
			</button>
		</div>
	</div>
</header>

<main id="content" class="site-content">

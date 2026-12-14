<?php
/**
 * Purity Tutoring theme bootstrap.
 *
 * @package Purity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PURITY_VERSION', '1.0.0' );
define( 'PURITY_DIR', trailingslashit( get_template_directory() ) );
define( 'PURITY_URI', trailingslashit( get_template_directory_uri() ) );

require PURITY_DIR . 'inc/setup.php';
require PURITY_DIR . 'inc/assets.php';
require PURITY_DIR . 'inc/template-tags.php';

/*
 * Feature modules. Each one used to be a standalone plugin; the check skips a
 * module while its original plugin is still active so classes and functions
 * are never declared twice. Deactivate the plugin to hand over to the theme.
 */
$purity_modules = array(
	'class-registration-cards/class-registration-cards.php' => defined( 'CRC_PLUGIN_DIR' ),
	'purity-tutoring-form/purity-tutoring-form.php'          => defined( 'PTF_PLUGIN_DIR' ),
	'smart-whatsapp-enquiries/smart-whatsapp-enquiries.php'  => defined( 'SWE_PLUGIN_DIR' ),
	'student-testimonials/student-testimonials.php'          => defined( 'ST_TESTIMONIALS_PATH' ),
	'site-reviews/site-reviews.php'                          => function_exists( 'custom_site_reviews_cpt' ),
	'seo-sync/seo-sync.php'                                  => function_exists( 'purity_sync_live_seo_v2' ) || function_exists( 'purity_sync_live_seo' ),
	'enquiry-form/enquiry-form.php'                          => false,
	'google-reviews/google-reviews.php'                      => false,
	'youtube-feed/youtube-feed.php'                          => false,
	'github-deploy/github-deploy.php'                        => false,
);

$purity_skipped = array();
foreach ( $purity_modules as $purity_module => $purity_plugin_active ) {
	if ( $purity_plugin_active ) {
		$purity_skipped[] = dirname( $purity_module );
		continue;
	}
	require PURITY_DIR . 'inc/modules/' . $purity_module;
}

if ( $purity_skipped ) {
	add_action(
		'admin_notices',
		function () use ( $purity_skipped ) {
			if ( ! current_user_can( 'activate_plugins' ) ) {
				return;
			}
			printf(
				'<div class="notice notice-warning"><p><strong>Purity theme:</strong> %s</p></div>',
				esc_html(
					sprintf(
						/* translators: %s: comma-separated module names. */
						__( 'These features are built into the theme but their old plugins are still active, so the plugin versions are being used: %s. Deactivate those plugins to switch to the theme versions.', 'purity' ),
						implode( ', ', $purity_skipped )
					)
				)
			);
		}
	);
}
unset( $purity_modules, $purity_module, $purity_plugin_active );

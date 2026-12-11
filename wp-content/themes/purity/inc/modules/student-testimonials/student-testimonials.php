<?php
/**
 * Student Testimonials module (formerly the student-testimonials plugin).
 * Displays student success stories and testimonials.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ST_TESTIMONIALS_VERSION', '1.0.0' );
define( 'ST_TESTIMONIALS_PATH', trailingslashit( __DIR__ ) );
define( 'ST_TESTIMONIALS_URL', get_template_directory_uri() . '/inc/modules/student-testimonials/' );

class ST_Testimonials {
	private static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->includes();
		$this->init();
	}

	private function includes() {
		require_once ST_TESTIMONIALS_PATH . 'includes/class-settings.php';
		require_once ST_TESTIMONIALS_PATH . 'includes/class-post-type.php';
		require_once ST_TESTIMONIALS_PATH . 'includes/class-taxonomy.php';
		require_once ST_TESTIMONIALS_PATH . 'includes/class-meta-boxes.php';
		require_once ST_TESTIMONIALS_PATH . 'includes/class-shortcode.php';
		require_once ST_TESTIMONIALS_PATH . 'includes/class-assets.php';
		require_once ST_TESTIMONIALS_PATH . 'includes/class-bulk-upload.php';
		require_once ST_TESTIMONIALS_PATH . 'includes/class-student-survey.php';
	}

	private function init() {
		new ST_Testimonials_Settings();
		new ST_Testimonials_Post_Type();
		new ST_Testimonials_Taxonomy();
		new ST_Testimonials_Meta_Boxes();
		new ST_Testimonials_Shortcode();
		new ST_Testimonials_Assets();
		new ST_Testimonials_Bulk_Upload();
		new ST_Student_Survey();
	}
}

function st_testimonials_init() {
	ST_Testimonials::get_instance();
}
st_testimonials_init();

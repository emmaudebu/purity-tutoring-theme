<?php
/**
 * Front-end styles and scripts.
 *
 * @package Purity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function purity_asset_version( $relative ) {
	$file = PURITY_DIR . $relative;
	return file_exists( $file ) ? PURITY_VERSION . '.' . filemtime( $file ) : PURITY_VERSION;
}

function purity_enqueue_assets() {
	wp_enqueue_style(
		'purity-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Roboto+Slab:wght@400&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css', array(), null );
	wp_enqueue_style( 'purity-main', PURITY_URI . 'assets/css/main.css', array(), purity_asset_version( 'assets/css/main.css' ) );

	// Optional per-page stylesheet: assets/css/pages/{page-slug}.css.
	if ( is_front_page() ) {
		$slug = 'home';
	} elseif ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
	} else {
		$slug = '';
	}
	if ( $slug && file_exists( PURITY_DIR . "assets/css/pages/{$slug}.css" ) ) {
		wp_enqueue_style( "purity-page-{$slug}", PURITY_URI . "assets/css/pages/{$slug}.css", array( 'purity-main' ), purity_asset_version( "assets/css/pages/{$slug}.css" ) );
	}

	wp_enqueue_script( 'purity-main', PURITY_URI . 'assets/js/main.js', array(), purity_asset_version( 'assets/js/main.js' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'purity_enqueue_assets' );

function purity_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'purity_resource_hints', 10, 2 );

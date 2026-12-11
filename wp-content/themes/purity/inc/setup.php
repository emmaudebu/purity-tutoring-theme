<?php
/**
 * Theme supports, menus and activation housekeeping.
 *
 * @package Purity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function purity_setup() {
	load_theme_textdomain( 'purity', PURITY_DIR . 'languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 62,
			'width'       => 162,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'purity' ),
		)
	);
}
add_action( 'after_setup_theme', 'purity_setup' );

/**
 * Menu locations and the logo are stored per theme, so carry them over from
 * Astra (the previous theme) the first time this theme is switched on.
 */
function purity_inherit_previous_theme_settings() {
	$astra = get_option( 'theme_mods_astra' );

	if ( ! get_theme_mod( 'custom_logo' ) ) {
		$logo = is_array( $astra ) && ! empty( $astra['custom_logo'] ) ? (int) $astra['custom_logo'] : 0;
		if ( $logo ) {
			set_theme_mod( 'custom_logo', $logo );
		}
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$menu = wp_get_nav_menu_object( 'main-menu' );
		if ( ! $menu && is_array( $astra ) && ! empty( $astra['nav_menu_locations']['primary'] ) ) {
			$menu = wp_get_nav_menu_object( (int) $astra['nav_menu_locations']['primary'] );
		}
		if ( $menu ) {
			$locations['primary'] = $menu->term_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'purity_inherit_previous_theme_settings' );

/**
 * Pages formerly built in Elementor have a hand-coded template named after the
 * page slug in page-templates/ (e.g. page-templates/about-purity.php). Put it
 * first in the hierarchy; other pages fall through to page.php.
 */
function purity_page_template( $templates ) {
	$page = get_queried_object();
	if ( $page instanceof WP_Post && $page->post_name ) {
		array_unshift( $templates, 'page-templates/' . $page->post_name . '.php' );
	}
	return $templates;
}
add_filter( 'page_template_hierarchy', 'purity_page_template' );

function purity_body_classes( $classes ) {
	if ( is_page() ) {
		$classes[] = 'page-' . get_post_field( 'post_name', get_queried_object_id() );
	}
	return $classes;
}
add_filter( 'body_class', 'purity_body_classes' );

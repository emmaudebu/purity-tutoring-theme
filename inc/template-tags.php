<?php
/**
 * Small template helpers.
 *
 * @package Purity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of a media-library attachment. Pages reference images by attachment ID
 * so they keep working when the site moves between domains. A path such as
 * 'assets/img/flyer.jpg' points at an image shipped with the theme instead.
 */
function purity_media( $attachment_id ) {
	if ( ! is_numeric( $attachment_id ) ) {
		return PURITY_URI . ltrim( $attachment_id, '/' );
	}
	$url = wp_get_attachment_url( $attachment_id );
	return $url ? $url : '';
}

/** Echo-safe CSS background-image declaration for an attachment. */
function purity_bg( $attachment_id ) {
	$url = purity_media( $attachment_id );
	return $url ? 'background-image:url(' . esc_url( $url ) . ');' : '';
}

/** Site logo: the Customizer logo, falling back to the original PTS logo upload. */
function purity_logo( $class = 'site-logo' ) {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( ! $logo_id ) {
		$logo_id = 22;
	}
	$img = wp_get_attachment_image(
		$logo_id,
		'full',
		false,
		array(
			'class'   => $class,
			'alt'     => get_bloginfo( 'name' ),
			'loading' => 'eager',
		)
	);
	printf(
		'<a href="%1$s" class="custom-logo-link" rel="home"%2$s>%3$s</a>',
		esc_url( home_url( '/' ) ),
		is_front_page() ? ' aria-current="page"' : '',
		$img // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by wp_get_attachment_image().
	);
}

/** Path to a page link, resolved against the current site. */
function purity_url( $path = '/' ) {
	return esc_url( home_url( $path ) );
}

/** WhatsApp click-to-chat link with a pre-filled message. */
function purity_whatsapp( $message, $phone = '12813729148' ) {
	return esc_url( 'https://wa.me/' . $phone . '?text=' . rawurlencode( $message ) );
}

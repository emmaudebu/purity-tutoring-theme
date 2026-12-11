<?php
/**
 * Navy call-to-action band.
 *
 * Args: class, overlay (attachment ID), title, text, button, url, spacer (bool,
 * keeps the extra blank line the original text block had under the text).
 *
 * @package Purity
 */

$args = wp_parse_args(
	$args,
	array(
		'class'   => '',
		'overlay' => 0,
		'title'   => '',
		'text'    => '',
		'button'  => '',
		'url'     => '#',
		'spacer'  => false,
	)
);
$style = $args['overlay'] ? '--overlay:url(' . esc_url( purity_media( $args['overlay'] ) ) . ')' : '';
?>
<section class="band cta-band<?php echo $args['overlay'] ? ' band--overlay' : ''; ?> <?php echo esc_attr( $args['class'] ); ?>" style="<?php echo esc_attr( $style ); ?>">
	<div class="band__inner">
		<h2 class="e-title cta-band__title reveal"><?php echo esc_html( $args['title'] ); ?></h2>
		<div class="e-text cta-band__text<?php echo $args['spacer'] ? ' e-text--spaced' : ''; ?> reveal"><p><?php echo esc_html( $args['text'] ); ?></p></div>
		<?php if ( $args['button'] ) : ?>
			<div class="cta-band__actions reveal"><a class="e-btn" href="<?php echo esc_url( $args['url'] ); ?>"><?php echo esc_html( $args['button'] ); ?></a></div>
		<?php endif; ?>
	</div>
</section>

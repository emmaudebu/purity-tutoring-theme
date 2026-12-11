<?php
/**
 * YouTube feed module — replaces the "Feeds for YouTube Pro" plugin
 * (streamtube-pro-developer) with a dependency-free grid built from the
 * channel's public RSS feed. No API key needed.
 *
 * Shortcode: [purity_youtube_feed] — and [youtube-feed] when the old plugin is
 * inactive, so existing content keeps rendering.
 *
 * @package Purity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PURITY_YT_URL', PURITY_URI . 'inc/modules/youtube-feed/' );

class Purity_YouTube_Feed {

	const CHANNEL = 'UCKaaUOLCInxYNZqNxZ1HOjA';

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_shortcode( 'purity_youtube_feed', array( $this, 'render' ) );
		if ( ! shortcode_exists( 'youtube-feed' ) ) {
			add_shortcode( 'youtube-feed', array( $this, 'render' ) );
		}
	}

	public function register_assets() {
		wp_register_style( 'purity-youtube-feed', PURITY_YT_URL . 'youtube-feed.css', array(), purity_asset_version( 'inc/modules/youtube-feed/youtube-feed.css' ) );
		wp_register_script( 'purity-youtube-feed', PURITY_YT_URL . 'youtube-feed.js', array(), purity_asset_version( 'inc/modules/youtube-feed/youtube-feed.js' ), true );
	}

	/**
	 * Latest channel videos: [ [ 'id' => ..., 'title' => ... ], ... ].
	 * Cached for an hour; the last good result is kept as a backup in case
	 * YouTube is unreachable, and the old plugin's saved videos seed it.
	 */
	public static function videos( $channel = self::CHANNEL ) {
		$key    = 'purity_yt_' . md5( $channel );
		$videos = get_transient( $key );
		if ( is_array( $videos ) ) {
			return $videos;
		}

		$videos   = array();
		$response = wp_remote_get( 'https://www.youtube.com/feeds/videos.xml?channel_id=' . rawurlencode( $channel ), array( 'timeout' => 10 ) );
		if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) && function_exists( 'simplexml_load_string' ) ) {
			$xml = simplexml_load_string( wp_remote_retrieve_body( $response ) );
			if ( $xml ) {
				foreach ( $xml->entry as $entry ) {
					$yt = $entry->children( 'http://www.youtube.com/xml/schemas/2015' );
					if ( ! empty( $yt->videoId ) ) {
						$videos[] = array(
							'id'    => (string) $yt->videoId,
							'title' => (string) $entry->title,
						);
					}
				}
			}
		}

		if ( $videos ) {
			update_option( $key . '_backup', $videos, false );
			set_transient( $key, $videos, HOUR_IN_SECONDS );
			return $videos;
		}

		$videos = get_option( $key . '_backup' );
		if ( ! $videos ) {
			$videos = self::legacy_videos( $channel );
		}
		// Retry the live feed in 10 minutes rather than an hour.
		set_transient( $key, (array) $videos, 10 * MINUTE_IN_SECONDS );
		return (array) $videos;
	}

	/** Videos the old Feeds for YouTube plugin saved as `sby_videos` posts. */
	private static function legacy_videos( $channel ) {
		global $wpdb;
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT p.post_title, vid.meta_value AS video_id FROM {$wpdb->posts} p
				 INNER JOIN {$wpdb->postmeta} vid ON vid.post_id = p.ID AND vid.meta_key = 'sby_video_id'
				 INNER JOIN {$wpdb->postmeta} ch ON ch.post_id = p.ID AND ch.meta_key = 'sby_channel_id' AND ch.meta_value = %s
				 WHERE p.post_type = 'sby_videos' ORDER BY p.post_date DESC LIMIT 15",
				$channel
			)
		);
		$videos = array();
		foreach ( $rows as $row ) {
			$videos[] = array(
				'id'    => $row->video_id,
				'title' => html_entity_decode( $row->post_title, ENT_QUOTES, 'UTF-8' ),
			);
		}
		return $videos;
	}

	public function render( $atts = array() ) {
		$atts   = shortcode_atts(
			array(
				'channel'   => self::CHANNEL,
				'num'       => 6,
				'nummobile' => 6,
			),
			$atts,
			'purity_youtube_feed'
		);
		$videos = self::videos( $atts['channel'] );
		if ( ! $videos ) {
			return '';
		}

		wp_enqueue_style( 'purity-youtube-feed' );
		wp_enqueue_script( 'purity-youtube-feed' );

		$channel_url = 'https://www.youtube.com/channel/' . rawurlencode( $atts['channel'] ) . '/';

		ob_start();
		?>
		<div class="ytfeed" data-num="<?php echo (int) $atts['num']; ?>" data-num-mobile="<?php echo (int) $atts['nummobile']; ?>">
			<div class="ytfeed__grid">
				<?php foreach ( $videos as $i => $video ) : ?>
					<div class="ytfeed__item<?php echo $i >= (int) $atts['num'] ? ' is-hidden' : ''; ?>">
						<div class="ytfeed__card">
							<a class="ytfeed__thumb" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $video['id'] ); ?>" data-video="<?php echo esc_attr( $video['id'] ); ?>" style="background-image:url(<?php echo esc_url( 'https://i.ytimg.com/vi/' . $video['id'] . '/hqdefault.jpg' ); ?>)">
								<span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %s: video title */ __( 'Play video: %s', 'purity' ), $video['title'] ) ); ?></span>
								<span class="ytfeed__hover" aria-hidden="true"></span>
								<svg class="ytfeed__play" viewBox="0 0 68 48" width="57" height="40" aria-hidden="true"><path fill="currentColor" d="M66.52 7.74c-.78-2.93-2.49-5.41-5.42-6.19C55.79.13 34 0 34 0S12.21.13 6.9 1.55C3.97 2.33 2.27 4.81 1.48 7.74.06 13.05 0 24 0 24s.06 10.95 1.48 16.26c.78 2.93 2.49 5.41 5.42 6.19C12.21 47.87 34 48 34 48s21.79-.13 27.1-1.55c2.93-.78 4.64-3.26 5.42-6.19C67.94 34.95 68 24 68 24s-.06-10.95-1.48-16.26z"/><path fill="#fff" d="M45 24 27 14v20"/></svg>
							</a>
							<p class="ytfeed__title"><?php echo esc_html( $video['title'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="ytfeed__footer">
				<button type="button" class="ytfeed__btn ytfeed__btn--more"><?php esc_html_e( 'Load More...', 'purity' ); ?></button>
				<a class="ytfeed__btn ytfeed__btn--subscribe" href="<?php echo esc_url( $channel_url ); ?>" target="_blank" rel="noopener noreferrer">
					<svg viewBox="0 0 576 512" width="15" height="15" aria-hidden="true"><path fill="currentColor" d="M549.7 124.1c-6.3-23.7-24.8-42.3-48.3-48.6C458.8 64 288 64 288 64S117.2 64 74.6 75.5c-23.5 6.3-42 24.9-48.3 48.6C14.9 167 14.9 256.4 14.9 256.4s0 89.4 11.4 132.3c6.3 23.6 24.8 41.5 48.3 47.8C117.2 448 288 448 288 448s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8 11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zM232.2 337.6V175.2l142.7 81.2-142.7 81.2z"/></svg>
					<span><?php esc_html_e( 'Subscribe', 'purity' ); ?></span>
				</a>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
}

new Purity_YouTube_Feed();

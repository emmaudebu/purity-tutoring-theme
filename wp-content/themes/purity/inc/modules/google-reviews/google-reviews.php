<?php
/**
 * Google reviews module — replaces the Trustindex "Widgets for Google Reviews"
 * slider. Reviews are stored as a private "Google Reviews" post type (title =
 * reviewer, content = review text) and imported once from the Trustindex table.
 *
 * Shortcodes: [purity_google_reviews] — and [trustindex] when the Trustindex
 * plugin is inactive, so existing content keeps rendering.
 *
 * @package Purity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PURITY_GREVIEWS_URL', PURITY_URI . 'inc/modules/google-reviews/' );

class Purity_Google_Reviews {

	const POST_TYPE = 'purity_google_review';

	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'init', array( $this, 'maybe_import' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_shortcode( 'purity_google_reviews', array( $this, 'render' ) );
		if ( ! shortcode_exists( 'trustindex' ) ) {
			add_shortcode( 'trustindex', array( $this, 'render' ) );
		}
		add_action( 'add_meta_boxes_' . self::POST_TYPE, array( $this, 'add_meta_box' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( $this, 'save_meta' ) );
	}

	public function register_post_type() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'        => array(
					'name'          => __( 'Google Reviews', 'purity' ),
					'singular_name' => __( 'Google Review', 'purity' ),
					'add_new_item'  => __( 'Add Google Review', 'purity' ),
					'edit_item'     => __( 'Edit Google Review', 'purity' ),
					'not_found'     => __( 'No Google reviews found.', 'purity' ),
				),
				'public'        => false,
				'show_ui'       => true,
				'menu_icon'     => 'dashicons-star-filled',
				'menu_position' => 27,
				'supports'      => array( 'title', 'editor' ),
			)
		);
	}

	/** One-time copy of the reviews Trustindex downloaded into its own table. */
	public function maybe_import() {
		if ( get_option( 'purity_google_reviews_imported' ) ) {
			return;
		}
		global $wpdb;
		$table = $wpdb->prefix . 'trustindex_google_reviews';
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
			update_option( 'purity_google_reviews_imported', 'no-source' );
			return;
		}

		$rows = $wpdb->get_results( "SELECT * FROM {$table} WHERE hidden = 0 ORDER BY date DESC, id ASC" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- table name is built from the prefix.
		foreach ( $rows as $i => $row ) {
			$post_id = wp_insert_post(
				array(
					'post_type'    => self::POST_TYPE,
					'post_status'  => 'publish',
					'post_title'   => $row->user,
					'post_content' => $row->text,
					'post_date'    => $row->date . ' 12:00:00',
					'menu_order'   => $i,
				)
			);
			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, '_review_rating', (float) $row->rating );
				update_post_meta( $post_id, '_review_photo', esc_url_raw( $row->user_photo ) );
				update_post_meta( $post_id, '_review_source_id', $row->reviewId );
				if ( $row->reply ) {
					update_post_meta( $post_id, '_review_reply', $row->reply );
				}
			}
		}
		update_option( 'purity_google_reviews_imported', time() );
	}

	public function register_assets() {
		wp_register_style( 'purity-poppins', 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap', array(), null );
		wp_register_style( 'purity-google-reviews', PURITY_GREVIEWS_URL . 'google-reviews.css', array( 'purity-poppins' ), purity_asset_version( 'inc/modules/google-reviews/google-reviews.css' ) );
		wp_register_script( 'purity-google-reviews', PURITY_GREVIEWS_URL . 'google-reviews.js', array(), purity_asset_version( 'inc/modules/google-reviews/google-reviews.js' ), true );
	}

	private function star_svg() {
		return '<svg class="greviews__star" viewBox="0 0 17 16" width="17" height="17" aria-hidden="true"><path fill="#f6bb06" d="M8.5 0l2.6 5.3 5.9.8-4.3 4.1 1 5.8-5.2-2.7L3.3 16l1-5.8L0 6.1l5.9-.8z"/></svg>';
	}

	private function google_svg() {
		return '<svg viewBox="0 0 48 48" width="20" height="20" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 8 3.1l5.7-5.7C34 6.1 29.3 4 24 4 13 4 4 13 4 24s9 20 20 20 20-9 20-20c0-1.3-.1-2.6-.4-3.9z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 8 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"/></svg>';
	}

	private function verified_svg() {
		return '<svg class="greviews__verified" viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path fill="#1a73e8" d="M23 12l-2.4-2.8.3-3.7-3.6-.8-1.9-3.2L12 2.9 8.6 1.5 6.7 4.7l-3.6.8.3 3.7L1 12l2.4 2.8-.3 3.7 3.6.8 1.9 3.2 3.4-1.4 3.4 1.4 1.9-3.2 3.6-.8-.3-3.7z"/><path fill="#fff" d="M10.1 16.6l-3.7-3.7 1.4-1.4 2.3 2.3 6.1-6.1 1.4 1.4z"/></svg>';
	}

	public function render( $atts = array() ) {
		$atts    = shortcode_atts( array( 'limit' => 20 ), $atts, 'purity_google_reviews' );
		$reviews = get_posts(
			array(
				'post_type'      => self::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => (int) $atts['limit'],
				'orderby'        => array(
					'date'       => 'DESC',
					'menu_order' => 'ASC',
				),
			)
		);
		if ( ! $reviews ) {
			return '';
		}

		wp_enqueue_style( 'purity-google-reviews' );
		wp_enqueue_script( 'purity-google-reviews' );

		ob_start();
		?>
		<div class="greviews" data-autoplay="6000">
			<div class="greviews__viewport">
				<div class="greviews__track">
					<?php
					foreach ( $reviews as $review ) :
						$rating = (float) get_post_meta( $review->ID, '_review_rating', true );
						$rating = $rating ? $rating : 5;
						$photo  = get_post_meta( $review->ID, '_review_photo', true );
						$text   = trim( wp_strip_all_tags( $review->post_content ) );
						?>
						<div class="greviews__item">
							<div class="greviews__card">
								<div class="greviews__header">
									<span class="greviews__platform" title="<?php esc_attr_e( 'Posted on Google', 'purity' ); ?>"><?php echo $this->google_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<?php if ( $photo ) : ?>
										<img class="greviews__photo" src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: %s: reviewer name */ __( '%s profile picture', 'purity' ), $review->post_title ) ); ?>" width="40" height="40" loading="lazy" referrerpolicy="no-referrer">
									<?php else : ?>
										<span class="greviews__photo greviews__photo--initial"><?php echo esc_html( mb_strtoupper( mb_substr( $review->post_title, 0, 1 ) ) ); ?></span>
									<?php endif; ?>
									<div class="greviews__name"><?php echo esc_html( $review->post_title ); ?></div>
								</div>
								<span class="greviews__stars" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: rating */ __( 'Rated %s out of 5', 'purity' ), $rating ) ); ?>">
									<?php echo str_repeat( $this->star_svg(), (int) round( $rating ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php echo $this->verified_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
								<div class="greviews__text"><?php echo nl2br( esc_html( $text ) ); ?></div>
								<button type="button" class="greviews__more" hidden><?php esc_html_e( 'Read more', 'purity' ); ?></button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<button type="button" class="greviews__nav greviews__nav--prev" aria-label="<?php esc_attr_e( 'Previous review', 'purity' ); ?>"></button>
			<button type="button" class="greviews__nav greviews__nav--next" aria-label="<?php esc_attr_e( 'Next review', 'purity' ); ?>"></button>
		</div>
		<?php
		return ob_get_clean();
	}

	public function add_meta_box() {
		add_meta_box(
			'purity-google-review',
			__( 'Review details', 'purity' ),
			function ( $post ) {
				wp_nonce_field( 'purity_google_review', '_greview_nonce' );
				$rating = get_post_meta( $post->ID, '_review_rating', true );
				$photo  = get_post_meta( $post->ID, '_review_photo', true );
				?>
				<p><label><?php esc_html_e( 'Rating (1–5)', 'purity' ); ?><br>
					<input type="number" name="review_rating" min="1" max="5" step="1" value="<?php echo esc_attr( $rating ? $rating : 5 ); ?>"></label></p>
				<p><label><?php esc_html_e( 'Reviewer photo URL', 'purity' ); ?><br>
					<input type="url" name="review_photo" class="widefat" value="<?php echo esc_attr( $photo ); ?>"></label></p>
				<p class="description"><?php esc_html_e( 'Title = reviewer name, content = review text, publish date = review date.', 'purity' ); ?></p>
				<?php
			},
			self::POST_TYPE,
			'side'
		);
	}

	public function save_meta( $post_id ) {
		if ( ! isset( $_POST['_greview_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_greview_nonce'] ), 'purity_google_review' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( isset( $_POST['review_rating'] ) ) {
			update_post_meta( $post_id, '_review_rating', max( 1, min( 5, (int) $_POST['review_rating'] ) ) );
		}
		if ( isset( $_POST['review_photo'] ) ) {
			update_post_meta( $post_id, '_review_photo', esc_url_raw( wp_unslash( $_POST['review_photo'] ) ) );
		}
	}
}

new Purity_Google_Reviews();

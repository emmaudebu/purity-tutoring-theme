<?php
/**
 * Enquiry form module — replaces the Elementor Pro "ENQUIRIES" form on the
 * home page (plus the country-code phone field from Extensions for Elementor Form).
 *
 * Shortcode: [purity_enquiry_form]
 * Submissions are emailed (same recipients/subjects as the Elementor form)
 * and stored as private "Enquiries" posts in wp-admin.
 *
 * @package Purity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PURITY_ENQUIRY_URL', PURITY_URI . 'inc/modules/enquiry-form/' );

class Purity_Enquiry_Form {

	const POST_TYPE = 'purity_enquiry';
	const ACTION    = 'purity_enquiry';

	/** Program choices shown in the "Select Program" dropdown. */
	public static function programs() {
		return apply_filters( 'purity_enquiry_programs', array( 'NCLEX-RN', 'NP REVIEW ( FNP, AGACNP, PMHNP , AGPCNP )', 'Other inquires' ) );
	}

	/**
	 * Notification emails, matching the two "Email" actions of the old form.
	 * Filter `purity_enquiry_emails` to change recipients.
	 */
	public static function emails() {
		return apply_filters(
			'purity_enquiry_emails',
			array(
				array(
					'to'       => 'puritytutoringservices@gmail.com',
					'subject'  => 'New Inquiry from purity tutoring service ',
					'reply_to' => '',
				),
				array(
					'to'       => 'Emmanueludebu@gmail.com',
					'subject'  => 'New message from ""',
					'reply_to' => 'Emmanueludebu@gmail.com',
				),
			)
		);
	}

	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_shortcode( 'purity_enquiry_form', array( $this, 'render' ) );
		add_action( 'wp_ajax_' . self::ACTION, array( $this, 'handle' ) );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, array( $this, 'handle' ) );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( $this, 'admin_columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( $this, 'admin_column' ), 10, 2 );
		add_action( 'add_meta_boxes_' . self::POST_TYPE, array( $this, 'add_meta_box' ) );
	}

	public function register_post_type() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'          => array(
					'name'          => __( 'Enquiries', 'purity' ),
					'singular_name' => __( 'Enquiry', 'purity' ),
					'edit_item'     => __( 'View Enquiry', 'purity' ),
					'search_items'  => __( 'Search Enquiries', 'purity' ),
					'not_found'     => __( 'No enquiries yet.', 'purity' ),
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 26,
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
			)
		);
	}

	public function register_assets() {
		$vendor = PURITY_ENQUIRY_URL . 'vendor/intl-tel-input/';
		wp_register_style( 'intl-tel-input', $vendor . 'css/intlTelInput.min.css', array(), '23.0.7' );
		wp_register_script( 'intl-tel-input', $vendor . 'js/intlTelInput.min.js', array(), '23.0.7', true );
		wp_register_style( 'purity-enquiry', PURITY_ENQUIRY_URL . 'enquiry-form.css', array( 'intl-tel-input' ), purity_asset_version( 'inc/modules/enquiry-form/enquiry-form.css' ) );
		wp_register_script( 'purity-enquiry', PURITY_ENQUIRY_URL . 'enquiry-form.js', array( 'intl-tel-input' ), purity_asset_version( 'inc/modules/enquiry-form/enquiry-form.js' ), true );
		wp_localize_script(
			'purity-enquiry',
			'purityEnquiry',
			array(
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'utilsUrl' => $vendor . 'js/utils.js',
				'messages' => array(
					'success'  => __( 'Your submission was successful.', 'purity' ),
					'error'    => __( 'Your submission failed because of an error.', 'purity' ),
					'server'   => __( 'Your submission failed because of a server error.', 'purity' ),
					'invalid'  => __( 'Your submission failed because the form is invalid.', 'purity' ),
					'required' => __( 'This field is required.', 'purity' ),
				),
			)
		);
	}

	public function render() {
		wp_enqueue_style( 'purity-enquiry' );
		wp_enqueue_script( 'purity-enquiry' );

		ob_start();
		?>
		<form class="enquiry-form" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" novalidate>
			<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
			<?php wp_nonce_field( self::ACTION, '_enquiry_nonce' ); ?>
			<div class="enquiry-form__hp" aria-hidden="true">
				<label>Leave this field empty <input type="text" name="company" tabindex="-1" autocomplete="off"></label>
			</div>

			<div class="enquiry-form__field">
				<label for="enquiry-name">Name</label>
				<input type="text" id="enquiry-name" name="name" placeholder="Name" autocomplete="name">
			</div>
			<div class="enquiry-form__field">
				<label for="enquiry-email">Email</label>
				<input type="email" id="enquiry-email" name="email" placeholder="Email" autocomplete="email" required>
			</div>
			<div class="enquiry-form__field">
				<label for="enquiry-phone">Phone number</label>
				<input type="tel" id="enquiry-phone" name="phone" autocomplete="tel" required>
			</div>
			<div class="enquiry-form__field">
				<label for="enquiry-program">Select Program</label>
				<div class="enquiry-form__select">
					<select id="enquiry-program" name="program">
						<?php foreach ( self::programs() as $program ) : ?>
							<option value="<?php echo esc_attr( $program ); ?>"><?php echo esc_html( $program ); ?></option>
						<?php endforeach; ?>
					</select>
					<svg aria-hidden="true" viewBox="0 0 571.4 571.4" width="11" height="11"><path fill="currentColor" d="M571 393Q571 407 561 418L311 668Q300 679 286 679T261 668L11 418Q0 407 0 393T11 368 36 357H536Q550 357 561 368T571 393Z" transform="translate(0 -200)"/></svg>
				</div>
			</div>
			<div class="enquiry-form__field">
				<label for="enquiry-message">Message (Optional)</label>
				<textarea id="enquiry-message" name="message" rows="4" placeholder="How can we help you?"></textarea>
			</div>
			<div class="enquiry-form__field enquiry-form__field--submit">
				<button type="submit" class="enquiry-form__submit"><span>Submit inquiry</span></button>
			</div>
			<div class="enquiry-form__message" role="status" aria-live="polite" hidden></div>
		</form>
		<?php
		return ob_get_clean();
	}

	public function handle() {
		$messages = array(
			'invalid' => __( 'Your submission failed because the form is invalid.', 'purity' ),
			'server'  => __( 'Your submission failed because of a server error.', 'purity' ),
		);

		if ( ! check_ajax_referer( self::ACTION, '_enquiry_nonce', false ) ) {
			wp_send_json_error( array( 'message' => $messages['invalid'] ), 403 );
		}

		// Honeypot: bots fill every field. Pretend success so they move on.
		if ( ! empty( $_POST['company'] ) ) {
			wp_send_json_success();
		}

		$data = array(
			'Name'           => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
			'Email'          => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
			'Phone number'   => sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ),
			'Select Program' => sanitize_text_field( wp_unslash( $_POST['program'] ?? '' ) ),
			'Message'        => sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) ),
		);

		$errors = array();
		if ( ! is_email( $data['Email'] ) ) {
			$errors['email'] = __( 'This field is required.', 'purity' );
		}
		if ( '' === $data['Phone number'] || ! preg_match( '/^[0-9+\-().\s]{6,}$/', $data['Phone number'] ) ) {
			$errors['phone'] = __( 'This field is required.', 'purity' );
		}
		if ( ! in_array( $data['Select Program'], self::programs(), true ) ) {
			$data['Select Program'] = '';
		}
		if ( $errors ) {
			wp_send_json_error(
				array(
					'message' => $messages['invalid'],
					'fields'  => $errors,
				),
				422
			);
		}

		$post_id = wp_insert_post(
			array(
				'post_type'   => self::POST_TYPE,
				'post_status' => 'private',
				'post_title'  => $data['Name'] ? $data['Name'] : $data['Email'],
			),
			true
		);
		if ( ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_enquiry_fields', $data );
			update_post_meta( $post_id, '_enquiry_page', esc_url_raw( wp_get_referer() ) );
		}

		$body = '';
		foreach ( $data as $label => $value ) {
			$body .= $label . ': ' . $value . "\n";
		}
		$body .= "\n---\n";
		$body .= 'Date: ' . wp_date( get_option( 'date_format' ) ) . "\n";
		$body .= 'Time: ' . wp_date( get_option( 'time_format' ) ) . "\n";

		$sent = false;
		foreach ( self::emails() as $email ) {
			$headers = array();
			if ( ! empty( $email['reply_to'] ) ) {
				$headers[] = 'Reply-To: ' . $email['reply_to'];
			} elseif ( $data['Email'] ) {
				$headers[] = 'Reply-To: ' . ( $data['Name'] ? $data['Name'] . ' <' . $data['Email'] . '>' : $data['Email'] );
			}
			$sent = wp_mail( $email['to'], $email['subject'], $body, $headers ) || $sent;
		}

		if ( is_wp_error( $post_id ) && ! $sent ) {
			wp_send_json_error( array( 'message' => $messages['server'] ), 500 );
		}

		do_action( 'purity_enquiry_submitted', $data, $post_id );
		wp_send_json_success( array( 'message' => __( 'Your submission was successful.', 'purity' ) ) );
	}

	public function admin_columns( $columns ) {
		return array(
			'cb'      => $columns['cb'],
			'title'   => __( 'Name', 'purity' ),
			'email'   => __( 'Email', 'purity' ),
			'phone'   => __( 'Phone', 'purity' ),
			'program' => __( 'Program', 'purity' ),
			'date'    => $columns['date'],
		);
	}

	public function admin_column( $column, $post_id ) {
		$fields = (array) get_post_meta( $post_id, '_enquiry_fields', true );
		$map    = array(
			'email'   => 'Email',
			'phone'   => 'Phone number',
			'program' => 'Select Program',
		);
		if ( isset( $map[ $column ] ) ) {
			echo esc_html( $fields[ $map[ $column ] ] ?? '' );
		}
	}

	public function add_meta_box() {
		add_meta_box(
			'purity-enquiry-fields',
			__( 'Submission', 'purity' ),
			function ( $post ) {
				$fields = (array) get_post_meta( $post->ID, '_enquiry_fields', true );
				echo '<table class="widefat striped"><tbody>';
				foreach ( $fields as $label => $value ) {
					printf( '<tr><th style="width:160px">%s</th><td>%s</td></tr>', esc_html( $label ), nl2br( esc_html( $value ) ) );
				}
				$page = get_post_meta( $post->ID, '_enquiry_page', true );
				if ( $page ) {
					printf( '<tr><th>%1$s</th><td><a href="%2$s">%2$s</a></td></tr>', esc_html__( 'Page', 'purity' ), esc_url( $page ) );
				}
				echo '</tbody></table>';
			},
			self::POST_TYPE,
			'normal',
			'high'
		);
	}
}

new Purity_Enquiry_Form();

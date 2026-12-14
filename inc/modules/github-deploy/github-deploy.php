<?php
/**
 * GitHub deploy module — replaces WP Pusher. Installs this theme straight from
 * its GitHub repository, public or private.
 *
 * Settings and "Deploy now": wp-admin → Appearance → Theme Deploy.
 * Private repositories need a fine-grained personal access token with read-only
 * "Contents" access. Define PURITY_DEPLOY_TOKEN in wp-config.php to keep it out
 * of the database. Push-to-deploy: add the webhook shown on the settings page
 * to the GitHub repository.
 *
 * @package Purity
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Purity_GitHub_Deploy {

	const OPTION = 'purity_deploy';
	const STATUS = 'purity_deploy_status';
	const LOCK   = 'purity_deploy_lock';
	const CRON   = 'purity_deploy_run';
	const PAGE   = 'purity-deploy';

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_post_purity_deploy_save', array( $this, 'save' ) );
		add_action( 'admin_post_purity_deploy_now', array( $this, 'deploy_now' ) );
		add_action( 'rest_api_init', array( $this, 'register_route' ) );
		add_action( self::CRON, array( $this, 'run_queued' ) );
	}

	/** Saved settings, with the wp-config.php token taking precedence. */
	public static function settings() {
		$settings = wp_parse_args(
			get_option( self::OPTION, array() ),
			array(
				'repo'   => 'emmaudebu/purity-tutoring-theme',
				'branch' => 'main',
				'token'  => '',
				'secret' => '',
			)
		);
		if ( defined( 'PURITY_DEPLOY_TOKEN' ) && PURITY_DEPLOY_TOKEN ) {
			$settings['token'] = PURITY_DEPLOY_TOKEN;
		}
		return $settings;
	}

	private static function update_settings( $changes ) {
		$saved = wp_parse_args( $changes, get_option( self::OPTION, array() ) );
		update_option( self::OPTION, $saved, false );
	}

	/** Webhook secret, created the first time it's needed. */
	private static function secret() {
		$settings = self::settings();
		if ( '' === $settings['secret'] ) {
			$settings['secret'] = wp_generate_password( 40, false );
			self::update_settings( array( 'secret' => $settings['secret'] ) );
		}
		return $settings['secret'];
	}

	/** A git checkout is a development copy: deploying over it would wipe the repo. */
	private static function is_dev_copy() {
		return is_dir( get_template_directory() . '/.git' );
	}

	/* ---------------------------------------------------------------------
	 * GitHub
	 * ------------------------------------------------------------------- */

	private function api_headers( $settings ) {
		$headers = array(
			'Accept'               => 'application/vnd.github+json',
			'User-Agent'           => 'purity-theme-deploy',
			'X-GitHub-Api-Version' => '2022-11-28',
		);
		if ( '' !== $settings['token'] ) {
			$headers['Authorization'] = 'Bearer ' . $settings['token'];
		}
		return $headers;
	}

	private function api_error( $response, $settings ) {
		if ( is_wp_error( $response ) ) {
			return $response;
		}
		switch ( wp_remote_retrieve_response_code( $response ) ) {
			case 401:
				$message = __( 'GitHub rejected the access token. It may have expired or been revoked; create a new one.', 'purity' );
				break;
			case 403:
			case 429:
				$message = __( 'GitHub refused the request (rate limit reached, or the token lacks "Contents: read-only" access). Try again later or check the token.', 'purity' );
				break;
			case 404:
				$message = '' === $settings['token']
					? __( 'Repository or branch not found. If the repository is private, add an access token.', 'purity' )
					: __( 'Repository or branch not found, or the token has no access to this repository.', 'purity' );
				break;
			default:
				/* translators: %d: HTTP status code. */
				$message = sprintf( __( 'GitHub returned an unexpected response (HTTP %d).', 'purity' ), wp_remote_retrieve_response_code( $response ) );
		}
		return new WP_Error( 'purity_deploy_github', $message );
	}

	/** Latest commit SHA on the deploy branch. */
	public function remote_sha( $settings ) {
		$response = wp_remote_get(
			sprintf( 'https://api.github.com/repos/%s/commits/%s', $settings['repo'], $settings['branch'] ),
			array(
				'timeout' => 15,
				'headers' => $this->api_headers( $settings ),
			)
		);
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return $this->api_error( $response, $settings );
		}
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( empty( $body['sha'] ) ) {
			return new WP_Error( 'purity_deploy_github', __( 'GitHub did not return a commit for the branch.', 'purity' ) );
		}
		return $body['sha'];
	}

	/* ---------------------------------------------------------------------
	 * Deploying
	 * ------------------------------------------------------------------- */

	/**
	 * Download the branch and install it over the active theme.
	 *
	 * @return string|WP_Error Deployed commit SHA.
	 */
	public function deploy() {
		if ( get_transient( self::LOCK ) ) {
			return new WP_Error( 'purity_deploy_locked', __( 'A deploy is already running. Try again in a minute.', 'purity' ) );
		}
		set_transient( self::LOCK, 1, 5 * MINUTE_IN_SECONDS );
		$result = $this->install_latest();
		delete_transient( self::LOCK );

		$status                 = get_option( self::STATUS, array() );
		$status['last_attempt'] = time();
		$status['last_error']   = is_wp_error( $result ) ? $result->get_error_message() : '';
		if ( ! is_wp_error( $result ) ) {
			$status['sha']         = $result;
			$status['deployed_at'] = time();
		}
		update_option( self::STATUS, $status, false );

		return $result;
	}

	private function install_latest() {
		if ( self::is_dev_copy() ) {
			return new WP_Error( 'purity_deploy_dev', __( 'This theme folder is a git checkout (a development copy), so deploying is disabled here to avoid overwriting it.', 'purity' ) );
		}
		if ( defined( 'DISALLOW_FILE_MODS' ) && DISALLOW_FILE_MODS ) {
			return new WP_Error( 'purity_deploy_file_mods', __( 'DISALLOW_FILE_MODS is set in wp-config.php, so WordPress may not change theme files.', 'purity' ) );
		}

		$settings = self::settings();
		$sha      = $this->remote_sha( $settings );
		if ( is_wp_error( $sha ) ) {
			return $sha;
		}

		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 300 );
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/misc.php';
		require_once ABSPATH . 'wp-admin/includes/theme.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

		// Download ourselves so the token can be sent; GitHub redirects to a signed codeload URL.
		$zip      = wp_tempnam( 'purity-deploy.zip' );
		$response = wp_remote_get(
			sprintf( 'https://api.github.com/repos/%s/zipball/%s', $settings['repo'], $sha ),
			array(
				'timeout'  => 120,
				'stream'   => true,
				'filename' => $zip,
				'headers'  => $this->api_headers( $settings ),
			)
		);
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			wp_delete_file( $zip );
			return $this->api_error( $response, $settings );
		}

		// GitHub zips unpack to "owner-repo-sha/"; install into the current theme folder instead.
		$folder = get_template();
		$rename = function ( $source, $remote_source ) use ( $folder ) {
			global $wp_filesystem;
			$target = trailingslashit( $remote_source ) . $folder;
			if ( untrailingslashit( $source ) === $target ) {
				return $source;
			}
			if ( ! $wp_filesystem->move( untrailingslashit( $source ), $target, true ) ) {
				return new WP_Error( 'purity_deploy_rename', __( 'Could not prepare the downloaded theme folder.', 'purity' ) );
			}
			return trailingslashit( $target );
		};

		add_filter( 'upgrader_source_selection', $rename, 1, 2 );
		$upgrader  = new Theme_Upgrader( new Automatic_Upgrader_Skin() );
		$installed = $upgrader->install( $zip, array( 'overwrite_package' => true ) );
		remove_filter( 'upgrader_source_selection', $rename, 1 );
		wp_delete_file( $zip );

		if ( is_wp_error( $installed ) ) {
			return $installed;
		}
		if ( ! $installed ) {
			if ( is_wp_error( $upgrader->skin->result ) ) {
				return $upgrader->skin->result;
			}
			$messages = array_filter( array_map( 'wp_strip_all_tags', $upgrader->skin->get_upgrade_messages() ) );
			return new WP_Error( 'purity_deploy_install', $messages ? implode( ' ', $messages ) : __( 'WordPress could not install the theme (check file permissions).', 'purity' ) );
		}

		/** Fires after the theme was deployed from GitHub, e.g. to purge a page cache. */
		do_action( 'purity_deployed', $sha );

		return $sha;
	}

	/** Cron callback for webhook deploys; retries shortly if another deploy holds the lock. */
	public function run_queued() {
		if ( get_transient( self::LOCK ) ) {
			wp_schedule_single_event( time() + MINUTE_IN_SECONDS, self::CRON );
			return;
		}
		$this->deploy();
	}

	/* ---------------------------------------------------------------------
	 * Push-to-deploy webhook
	 * ------------------------------------------------------------------- */

	public function register_route() {
		register_rest_route(
			'purity/v1',
			'/deploy',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'webhook' ),
				'permission_callback' => '__return_true', // Authenticated by GitHub's signature in the callback.
			)
		);
	}

	public function webhook( WP_REST_Request $request ) {
		$settings  = self::settings();
		$signature = (string) $request->get_header( 'x_hub_signature_256' );
		$expected  = 'sha256=' . hash_hmac( 'sha256', $request->get_body(), $settings['secret'] );
		if ( '' === $settings['secret'] || ! hash_equals( $expected, $signature ) ) {
			return new WP_Error( 'purity_deploy_signature', 'Invalid signature.', array( 'status' => 401 ) );
		}

		$event = $request->get_header( 'x_github_event' );
		if ( 'ping' === $event ) {
			return array( 'message' => 'pong' );
		}
		if ( 'push' !== $event ) {
			return array( 'message' => 'Ignored: not a push event.' );
		}

		$payload = json_decode( $request->get_body(), true );
		if ( ! is_array( $payload ) ) {
			$payload = json_decode( (string) $request->get_param( 'payload' ), true );
		}
		if ( ( $payload['ref'] ?? '' ) !== 'refs/heads/' . $settings['branch'] ) {
			return array( 'message' => 'Ignored: not the deploy branch.' );
		}

		// GitHub gives up after 10 seconds, so deploy in a background cron request.
		if ( ! wp_next_scheduled( self::CRON ) ) {
			wp_schedule_single_event( time(), self::CRON );
		}
		spawn_cron();

		return array( 'message' => 'Deploy queued.' );
	}

	/* ---------------------------------------------------------------------
	 * Admin page
	 * ------------------------------------------------------------------- */

	public function add_page() {
		add_theme_page( __( 'Theme Deploy', 'purity' ), __( 'Theme Deploy', 'purity' ), 'manage_options', self::PAGE, array( $this, 'render_page' ) );
	}

	private function back( $notice ) {
		wp_safe_redirect( add_query_arg( 'deploy_notice', $notice, admin_url( 'themes.php?page=' . self::PAGE ) ) );
		exit;
	}

	public function save() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'purity' ), 403 );
		}
		check_admin_referer( 'purity_deploy_save' );

		$repo   = trim( sanitize_text_field( wp_unslash( $_POST['repo'] ?? '' ) ), " /\t" );
		$repo   = preg_replace( '#^https?://github\.com/|\.git$#i', '', $repo );
		$branch = trim( sanitize_text_field( wp_unslash( $_POST['branch'] ?? '' ) ) );
		if ( ! preg_match( '#^[\w.-]+/[\w.-]+$#', $repo ) || ! preg_match( '#^[\w./-]+$#', $branch ) ) {
			$this->back( 'invalid' );
		}

		$changes = array(
			'repo'   => $repo,
			'branch' => $branch,
		);
		$token   = trim( sanitize_text_field( wp_unslash( $_POST['token'] ?? '' ) ) );
		if ( '' !== $token ) {
			$changes['token'] = $token;
		} elseif ( ! empty( $_POST['clear_token'] ) ) {
			$changes['token'] = '';
		}
		if ( ! empty( $_POST['new_secret'] ) ) {
			$changes['secret'] = wp_generate_password( 40, false );
		}
		self::update_settings( $changes );

		$this->back( 'saved' );
	}

	public function deploy_now() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'purity' ), 403 );
		}
		check_admin_referer( 'purity_deploy_now' );
		$this->back( is_wp_error( $this->deploy() ) ? 'failed' : 'deployed' );
	}

	private static function short_sha( $sha ) {
		return substr( (string) $sha, 0, 7 );
	}

	public function render_page() {
		$settings = self::settings();
		$secret   = self::secret();
		$status   = get_option( self::STATUS, array() );
		$remote   = $this->remote_sha( $settings );
		$commits  = 'https://github.com/' . $settings['repo'] . '/commit/';
		$notice   = sanitize_key( $_GET['deploy_notice'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$notices  = array(
			'saved'    => array( 'success', __( 'Settings saved.', 'purity' ) ),
			'deployed' => array( 'success', __( 'Theme deployed from GitHub.', 'purity' ) ),
			'failed'   => array( 'error', __( 'Deploy failed: ', 'purity' ) . ( $status['last_error'] ?? '' ) ),
			'invalid'  => array( 'error', __( 'Enter the repository as owner/name and a valid branch name.', 'purity' ) ),
		);
		$token_in_config = defined( 'PURITY_DEPLOY_TOKEN' ) && PURITY_DEPLOY_TOKEN;
		$has_token       = '' !== $settings['token'];
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Theme Deploy', 'purity' ); ?></h1>
			<p><?php esc_html_e( 'Installs this theme from GitHub. Deploys replace every theme file, so never edit theme files in the dashboard: change them in git and push.', 'purity' ); ?></p>

			<?php if ( isset( $notices[ $notice ] ) ) : ?>
				<div class="notice notice-<?php echo esc_attr( $notices[ $notice ][0] ); ?> is-dismissible"><p><?php echo esc_html( $notices[ $notice ][1] ); ?></p></div>
			<?php endif; ?>
			<?php if ( self::is_dev_copy() ) : ?>
				<div class="notice notice-warning"><p><?php esc_html_e( 'This theme folder is a git checkout, so deploying is disabled on this site. Push from git instead.', 'purity' ); ?></p></div>
			<?php endif; ?>

			<h2><?php esc_html_e( 'Status', 'purity' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Deployed commit', 'purity' ); ?></th>
					<td>
						<?php if ( ! empty( $status['sha'] ) ) : ?>
							<a href="<?php echo esc_url( $commits . $status['sha'] ); ?>" target="_blank" rel="noopener"><code><?php echo esc_html( self::short_sha( $status['sha'] ) ); ?></code></a>
							<?php
							/* translators: %s: human-readable time difference. */
							echo esc_html( sprintf( __( '%s ago', 'purity' ), human_time_diff( $status['deployed_at'] ) ) );
							?>
						<?php else : ?>
							<?php esc_html_e( 'Not deployed with this tool yet.', 'purity' ); ?>
						<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Latest on GitHub', 'purity' ); ?></th>
					<td>
						<?php if ( is_wp_error( $remote ) ) : ?>
							<span style="color:#b32d2e"><?php echo esc_html( $remote->get_error_message() ); ?></span>
						<?php else : ?>
							<a href="<?php echo esc_url( $commits . $remote ); ?>" target="_blank" rel="noopener"><code><?php echo esc_html( self::short_sha( $remote ) ); ?></code></a>
							<?php echo ( $status['sha'] ?? '' ) === $remote ? esc_html__( '(up to date)', 'purity' ) : '<strong>' . esc_html__( '(not deployed yet)', 'purity' ) . '</strong>'; ?>
						<?php endif; ?>
					</td>
				</tr>
				<?php if ( ! empty( $status['last_error'] ) ) : ?>
					<tr>
						<th scope="row"><?php esc_html_e( 'Last error', 'purity' ); ?></th>
						<td>
							<span style="color:#b32d2e"><?php echo esc_html( $status['last_error'] ); ?></span>
							<?php
							/* translators: %s: human-readable time difference. */
							echo esc_html( sprintf( __( '(%s ago)', 'purity' ), human_time_diff( $status['last_attempt'] ) ) );
							?>
						</td>
					</tr>
				<?php endif; ?>
			</table>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="purity_deploy_now">
				<?php wp_nonce_field( 'purity_deploy_now' ); ?>
				<?php submit_button( __( 'Deploy now', 'purity' ), 'primary', 'submit', false, self::is_dev_copy() ? array( 'disabled' => 'disabled' ) : array() ); ?>
			</form>

			<h2><?php esc_html_e( 'Repository', 'purity' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="purity_deploy_save">
				<?php wp_nonce_field( 'purity_deploy_save' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="deploy-repo"><?php esc_html_e( 'Repository', 'purity' ); ?></label></th>
						<td><input type="text" id="deploy-repo" name="repo" class="regular-text" value="<?php echo esc_attr( $settings['repo'] ); ?>" placeholder="owner/name"></td>
					</tr>
					<tr>
						<th scope="row"><label for="deploy-branch"><?php esc_html_e( 'Branch', 'purity' ); ?></label></th>
						<td><input type="text" id="deploy-branch" name="branch" class="regular-text" value="<?php echo esc_attr( $settings['branch'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="deploy-token"><?php esc_html_e( 'Access token', 'purity' ); ?></label></th>
						<td>
							<?php if ( $token_in_config ) : ?>
								<p><?php esc_html_e( 'Set in wp-config.php (PURITY_DEPLOY_TOKEN).', 'purity' ); ?></p>
							<?php else : ?>
								<input type="password" id="deploy-token" name="token" class="regular-text" autocomplete="new-password" placeholder="<?php echo $has_token ? esc_attr__( 'Saved. Leave blank to keep it.', 'purity' ) : 'github_pat_…'; ?>">
								<?php if ( $has_token ) : ?>
									<label><input type="checkbox" name="clear_token" value="1"> <?php esc_html_e( 'Remove saved token', 'purity' ); ?></label>
								<?php endif; ?>
								<p class="description">
									<?php esc_html_e( 'Needed only for a private repository. On GitHub: Settings → Developer settings → Fine-grained tokens → Generate new token. Under "Repository access" pick only this repository; under "Permissions" set Contents to Read-only. Note the expiry date and replace the token before it lapses.', 'purity' ); ?>
								</p>
								<p class="description"><?php esc_html_e( 'To keep it out of the database instead, add define( \'PURITY_DEPLOY_TOKEN\', \'github_pat_…\' ); to wp-config.php.', 'purity' ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Push-to-deploy', 'purity' ); ?></h2>
				<p><?php esc_html_e( 'To deploy automatically on every push, open the repository on GitHub → Settings → Webhooks → Add webhook, and enter:', 'purity' ); ?></p>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><?php esc_html_e( 'Payload URL', 'purity' ); ?></th>
						<td><input type="text" class="large-text code" readonly value="<?php echo esc_attr( rest_url( 'purity/v1/deploy' ) ); ?>" onfocus="this.select()"></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Content type', 'purity' ); ?></th>
						<td><code>application/json</code></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Secret', 'purity' ); ?></th>
						<td>
							<input type="text" class="regular-text code" readonly value="<?php echo esc_attr( $secret ); ?>" onfocus="this.select()">
							<label><input type="checkbox" name="new_secret" value="1"> <?php esc_html_e( 'Generate a new secret (update the webhook afterwards)', 'purity' ); ?></label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Events', 'purity' ); ?></th>
						<td><?php esc_html_e( 'Just the push event.', 'purity' ); ?></td>
					</tr>
				</table>

				<?php submit_button( __( 'Save settings', 'purity' ) ); ?>
			</form>
		</div>
		<?php
	}
}

new Purity_GitHub_Deploy();

<?php
/**
 * Plugin Name:       Melazhari Popup for Contact Form 7
 * Plugin URI:        https://github.com/Melazhari1/cf7-popup
 * Description:       Shows a popup with your own message after a Contact Form 7 form is submitted.
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Requires Plugins:  contact-form-7
 * Author:            Mohamed Elazhari
 * Author URI:        https://melazhari.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       melazhari-popup-for-contact-form-7
 *
 * @package CF7_Popup
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CF7_POPUP_VERSION', '1.1.0' );

/**
 * Popup settings, output and translation.
 */
class CF7_Popup {

	const OPTION     = 'cf7_popup_settings';
	const GROUP      = 'cf7_popup_group';
	const PAGE       = 'cf7-popups';
	const CAPABILITY = 'manage_options';

	/**
	 * Fields that can be translated with WPML or Polylang.
	 */
	const TEXT_FIELDS = array( 'title', 'error_title', 'btn_text', 'success', 'error' );

	/**
	 * Hook suffix of the settings page.
	 *
	 * @var string
	 */
	private $hook_suffix = '';

	/**
	 * Register the hooks.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_init', array( $this, 'register_polylang_strings' ) );
		add_action( 'add_option_' . self::OPTION, array( $this, 'register_wpml_strings' ), 10, 2 );
		add_action( 'update_option_' . self::OPTION, array( $this, 'register_wpml_strings' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'wp_footer', array( $this, 'render_popup' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'add_action_link' ) );
	}

	/**
	 * Get the saved settings, keyed by form ID.
	 *
	 * @return array[]
	 */
	private function get_settings() {
		$settings = get_option( self::OPTION, array() );
		return is_array( $settings ) ? array_filter( $settings, 'is_array' ) : array();
	}

	/**
	 * Get the settings of the forms that use a popup.
	 *
	 * @return array[]
	 */
	private function get_enabled_settings() {
		return array_filter(
			$this->get_settings(),
			static function ( $form_settings ) {
				return ! empty( $form_settings['enabled'] );
			}
		);
	}

	/**
	 * Add the settings page to the admin menu.
	 */
	public function add_admin_menu() {
		$this->hook_suffix = (string) add_menu_page(
			__( 'Melazhari Popup for Contact Form 7', 'melazhari-popup-for-contact-form-7' ),
			__( 'Form Popup', 'melazhari-popup-for-contact-form-7' ),
			self::CAPABILITY,
			self::PAGE,
			array( $this, 'render_settings_page' ),
			'dashicons-format-chat'
		);
	}

	/**
	 * Add a Settings link in the Plugins screen.
	 *
	 * @param string[] $links Existing links.
	 * @return string[]
	 */
	public function add_action_link( $links ) {
		$link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=' . self::PAGE ) ),
			esc_html__( 'Settings', 'melazhari-popup-for-contact-form-7' )
		);
		array_unshift( $links, $link );
		return $links;
	}

	/**
	 * Register the option and its sanitization.
	 */
	public function register_settings() {
		register_setting(
			self::GROUP,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
				'default'           => array(),
			)
		);
	}

	/**
	 * Sanitize the settings.
	 *
	 * @param mixed $settings Raw value.
	 * @return array[]
	 */
	public function sanitize_settings( $settings ) {
		$sanitized = array();

		if ( ! is_array( $settings ) ) {
			return $sanitized;
		}

		foreach ( $settings as $form_id => $form_settings ) {
			$form_id = absint( $form_id );
			if ( ! $form_id || ! is_array( $form_settings ) ) {
				continue;
			}
			$sanitized[ $form_id ] = array(
				'enabled'     => empty( $form_settings['enabled'] ) ? 0 : 1,
				'title'       => isset( $form_settings['title'] ) ? sanitize_text_field( $form_settings['title'] ) : '',
				'error_title' => isset( $form_settings['error_title'] ) ? sanitize_text_field( $form_settings['error_title'] ) : '',
				'btn_text'    => isset( $form_settings['btn_text'] ) ? sanitize_text_field( $form_settings['btn_text'] ) : '',
				'success'     => isset( $form_settings['success'] ) ? wp_kses_post( $form_settings['success'] ) : '',
				'error'       => isset( $form_settings['error'] ) ? wp_kses_post( $form_settings['error'] ) : '',
			);
		}

		return $sanitized;
	}

	/**
	 * Call a function for every text that can be translated.
	 *
	 * @param array[]  $settings Settings keyed by form ID.
	 * @param callable $callback Receives the string name and its value.
	 */
	private function each_string( $settings, $callback ) {
		foreach ( $settings as $form_id => $form_settings ) {
			foreach ( self::TEXT_FIELDS as $field ) {
				if ( ! empty( $form_settings[ $field ] ) ) {
					$callback( "cf7_popup_{$form_id}_{$field}", $form_settings[ $field ] );
				}
			}
		}
	}

	/**
	 * Register the texts with WPML, which stores them.
	 *
	 * @param mixed $unused Old value or option name, depending on the hook.
	 * @param mixed $value  New value.
	 */
	public function register_wpml_strings( $unused, $value ) {
		if ( ! is_array( $value ) ) {
			return;
		}
		$this->each_string(
			$value,
			static function ( $name, $text ) {
				// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML hook.
				do_action( 'wpml_register_single_string', 'CF7 Popup', $name, $text );
			}
		);
	}

	/**
	 * Register the texts with Polylang, which needs it on every admin request.
	 */
	public function register_polylang_strings() {
		if ( ! function_exists( 'pll_register_string' ) ) {
			return;
		}
		$this->each_string(
			$this->get_settings(),
			static function ( $name, $text ) {
				pll_register_string( $name, $text, 'CF7 Popup', true );
			}
		);
	}

	/**
	 * Translate a text with WPML or, failing that, Polylang.
	 *
	 * @param string $name String name.
	 * @param string $text Original text.
	 * @return string
	 */
	private function translate( $name, $text ) {
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML hook.
		$translated = apply_filters( 'wpml_translate_single_string', $text, 'CF7 Popup', $name );

		if ( $translated === $text && function_exists( 'pll__' ) ) {
			$translated = pll__( $text );
		}

		return (string) $translated;
	}

	/**
	 * Load the settings page assets.
	 *
	 * @param string $hook_suffix Current admin page.
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		if ( $hook_suffix !== $this->hook_suffix ) {
			return;
		}

		wp_enqueue_style( 'cf7-popup-admin', plugins_url( 'assets/css/admin-style.css', __FILE__ ), array(), CF7_POPUP_VERSION );
		wp_enqueue_script( 'cf7-popup-admin', plugins_url( 'assets/js/admin-script.js', __FILE__ ), array(), CF7_POPUP_VERSION, true );
		wp_localize_script(
			'cf7-popup-admin',
			'cf7PopupAdmin',
			array(
				'active'   => __( 'Active', 'melazhari-popup-for-contact-form-7' ),
				'inactive' => __( 'Inactive', 'melazhari-popup-for-contact-form-7' ),
			)
		);
	}

	/**
	 * Load the popup assets, only when at least one form uses a popup.
	 */
	public function enqueue_assets() {
		$settings = $this->get_enabled_settings();

		if ( ! $settings ) {
			return;
		}

		$popups = array();
		foreach ( $settings as $form_id => $form_settings ) {
			foreach ( self::TEXT_FIELDS as $field ) {
				$text = isset( $form_settings[ $field ] ) ? $form_settings[ $field ] : '';
				if ( '' !== $text ) {
					$text = $this->translate( "cf7_popup_{$form_id}_{$field}", $text );
				}
				$popups[ $form_id ][ $field ] = in_array( $field, array( 'success', 'error' ), true ) ? wp_kses_post( $text ) : $text;
			}
			if ( '' === $popups[ $form_id ]['error_title'] ) {
				$popups[ $form_id ]['error_title'] = $popups[ $form_id ]['title'];
			}
			if ( '' === $popups[ $form_id ]['btn_text'] ) {
				$popups[ $form_id ]['btn_text'] = __( 'OK', 'melazhari-popup-for-contact-form-7' );
			}
		}

		wp_enqueue_style( 'cf7-popup', plugins_url( 'assets/css/style.css', __FILE__ ), array(), CF7_POPUP_VERSION );
		wp_enqueue_script( 'cf7-popup', plugins_url( 'assets/js/script.js', __FILE__ ), array(), CF7_POPUP_VERSION, true );
		wp_localize_script( 'cf7-popup', 'cf7PopupSettings', $popups );
	}

	/**
	 * Print the popup markup, hidden until a form is submitted.
	 */
	public function render_popup() {
		if ( ! wp_script_is( 'cf7-popup', 'enqueued' ) && ! wp_script_is( 'cf7-popup', 'done' ) ) {
			return;
		}
		?>
		<div id="cf7-popup-overlay" hidden>
			<div id="cf7-popup-content" role="dialog" aria-modal="true" aria-describedby="cf7-popup-message" tabindex="-1">
				<button type="button" id="cf7-popup-close" aria-label="<?php esc_attr_e( 'Close', 'melazhari-popup-for-contact-form-7' ); ?>">&times;</button>
				<div id="cf7-popup-icon" aria-hidden="true">
					<svg viewBox="0 0 80 80" width="80" height="80" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" focusable="false">
						<circle cx="40" cy="40" r="36" stroke-opacity="0.25" />
						<path class="cf7-popup-check" pathLength="1" d="M24 41l11 11 21-23" />
						<path class="cf7-popup-cross" pathLength="1" d="M28 28l24 24M52 28L28 52" />
					</svg>
				</div>
				<h2 id="cf7-popup-title"></h2>
				<div id="cf7-popup-message"></div>
				<button type="button" id="cf7-popup-btn"></button>
			</div>
		</div>
		<?php
	}

	/**
	 * Print one text field of a form card.
	 *
	 * @param int    $form_id     Form ID.
	 * @param string $field       Field key.
	 * @param string $label       Label.
	 * @param string $value       Current value.
	 * @param string $placeholder Placeholder.
	 * @param bool   $is_message  Whether the field is a message that accepts HTML.
	 */
	private function render_field( $form_id, $field, $label, $value, $placeholder, $is_message = false ) {
		$id   = "cf7p-{$form_id}-{$field}";
		$name = self::OPTION . "[{$form_id}][{$field}]";
		?>
		<div class="cf7p-field">
			<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
			<?php if ( $is_message ) : ?>
				<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="3" placeholder="<?php echo esc_attr( $placeholder ); ?>" aria-describedby="<?php echo esc_attr( $id ); ?>-hint"><?php echo esc_textarea( $value ); ?></textarea>
				<p class="description" id="<?php echo esc_attr( $id ); ?>-hint"><?php esc_html_e( 'HTML allowed. Leave empty to keep the Contact Form 7 message.', 'melazhari-popup-for-contact-form-7' ); ?></p>
			<?php else : ?>
				<input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Print the settings page.
	 */
	public function render_settings_page() {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		$forms    = get_posts(
			array(
				'post_type'      => 'wpcf7_contact_form',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		$settings = $this->get_settings();
		$defaults = array(
			'enabled'     => 0,
			'title'       => '',
			'error_title' => '',
			'btn_text'    => '',
			'success'     => '',
			'error'       => '',
		);
		?>
		<div class="wrap cf7p-wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<hr class="wp-header-end">
			<?php settings_errors(); ?>
			<p class="cf7p-intro"><?php esc_html_e( 'Choose which Contact Form 7 forms show a popup after they are submitted, and what it says.', 'melazhari-popup-for-contact-form-7' ); ?></p>

			<?php if ( ! $forms ) : ?>
				<div class="cf7p-empty">
					<span class="dashicons dashicons-email-alt" aria-hidden="true"></span>
					<h2><?php esc_html_e( 'No forms found', 'melazhari-popup-for-contact-form-7' ); ?></h2>
					<p><?php esc_html_e( 'Create a form in Contact Form 7, then come back to give it a popup.', 'melazhari-popup-for-contact-form-7' ); ?></p>
				</div>
			<?php else : ?>
				<form action="options.php" method="post">
					<?php settings_fields( self::GROUP ); ?>

					<?php
					foreach ( $forms as $form ) :
						$id      = $form->ID;
						$values  = wp_parse_args( isset( $settings[ $id ] ) ? $settings[ $id ] : array(), $defaults );
						$enabled = ! empty( $values['enabled'] );
						?>
						<section class="cf7p-card">
							<header class="cf7p-card-header">
								<h2 class="cf7p-card-title"><?php echo esc_html( $form->post_title ); ?></h2>
								<span class="cf7p-card-id">
									<?php
									/* translators: %d: form ID. */
									echo esc_html( sprintf( __( 'ID: %d', 'melazhari-popup-for-contact-form-7' ), $id ) );
									?>
								</span>
								<label class="cf7p-toggle">
									<span class="cf7p-badge<?php echo $enabled ? ' is-active' : ''; ?>"><?php echo $enabled ? esc_html__( 'Active', 'melazhari-popup-for-contact-form-7' ) : esc_html__( 'Inactive', 'melazhari-popup-for-contact-form-7' ); ?></span>
									<span class="screen-reader-text">
										<?php
										/* translators: %s: form title. */
										echo esc_html( sprintf( __( 'Show a popup for %s', 'melazhari-popup-for-contact-form-7' ), $form->post_title ) );
										?>
									</span>
									<input type="checkbox" role="switch" class="cf7p-switch" name="<?php echo esc_attr( self::OPTION . "[{$id}][enabled]" ); ?>" value="1" <?php checked( $enabled ); ?>>
								</label>
							</header>
							<div class="cf7p-card-body"<?php echo $enabled ? '' : ' hidden'; ?>>
								<?php
								$this->render_field( $id, 'title', __( 'Success title', 'melazhari-popup-for-contact-form-7' ), $values['title'], __( 'Ex: Thank you!', 'melazhari-popup-for-contact-form-7' ) );
								$this->render_field( $id, 'error_title', __( 'Error title', 'melazhari-popup-for-contact-form-7' ), $values['error_title'], __( 'Same as the success title', 'melazhari-popup-for-contact-form-7' ) );
								$this->render_field( $id, 'success', __( 'Success message', 'melazhari-popup-for-contact-form-7' ), $values['success'], __( 'Your message has been sent successfully.', 'melazhari-popup-for-contact-form-7' ), true );
								$this->render_field( $id, 'error', __( 'Error message', 'melazhari-popup-for-contact-form-7' ), $values['error'], __( 'An error occurred. Please try again.', 'melazhari-popup-for-contact-form-7' ), true );
								$this->render_field( $id, 'btn_text', __( 'Button text', 'melazhari-popup-for-contact-form-7' ), $values['btn_text'], __( 'OK', 'melazhari-popup-for-contact-form-7' ) );
								?>
							</div>
						</section>
					<?php endforeach; ?>

					<?php submit_button( __( 'Save changes', 'melazhari-popup-for-contact-form-7' ) ); ?>
				</form>
			<?php endif; ?>

			<p class="cf7p-credit">
				<?php
				printf(
					/* translators: %s: link to the author's website. */
					esc_html__( 'This plugin is made by %s.', 'melazhari-popup-for-contact-form-7' ),
					'<a href="https://melazhari.com" target="_blank" rel="noopener">Mohamed Elazhari</a>'
				);
				?>
			</p>
		</div>
		<?php
	}
}

new CF7_Popup();

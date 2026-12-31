<?php
/**
 * Settings page for Exit Links Manager plugin.
 *
 * @package Exit_Links_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings class for Exit Links Manager.
 */
class Exit_Links_Manager_Settings {

	/**
	 * Option name. Also used as the settings group and page slug.
	 */
	const OPTION = 'exit_links_manager_settings';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_filter( 'plugin_action_links_' . EXIT_LINKS_MANAGER_PLUGIN_BASENAME, array( $this, 'add_settings_link' ) );
	}

	/**
	 * Get the default warning page texts.
	 *
	 * @return array Default texts, keyed by setting name.
	 */
	private static function get_default_texts() {
		return array(
			'page_title'     => __( 'You are leaving our website', 'exit-links-manager' ),
			'warning_text'   => __( 'This is an external website. We are not responsible for the content, privacy policies, or practices of external sites.', 'exit-links-manager' ),
			'continue_label' => __( 'Continue to External Site', 'exit-links-manager' ),
			'back_label'     => __( 'Go Back', 'exit-links-manager' ),
		);
	}

	/**
	 * Get a saved setting exactly as stored.
	 *
	 * @param string $key Setting name.
	 * @return string The saved value, or an empty string.
	 */
	private static function get_saved( $key ) {
		$settings = get_option( self::OPTION );

		return is_array( $settings ) && isset( $settings[ $key ] ) ? $settings[ $key ] : '';
	}

	/**
	 * Get a warning page text, falling back to the translated default when it is empty.
	 *
	 * @param string $key Setting name.
	 * @return string The text to display.
	 */
	public static function get_text( $key ) {
		$saved = self::get_saved( $key );

		return '' !== $saved ? $saved : self::get_default_texts()[ $key ];
	}

	/**
	 * Get the domains that skip the warning page.
	 *
	 * @return string[] List of domains.
	 */
	public static function get_trusted_domains() {
		return array_values( array_filter( explode( "\n", self::get_saved( 'trusted_domains' ) ) ) );
	}

	/**
	 * Add the page under the Settings menu.
	 */
	public function add_settings_page() {
		add_options_page(
			__( 'Exit Links Manager', 'exit-links-manager' ),
			__( 'Exit Links Manager', 'exit-links-manager' ),
			'manage_options',
			self::OPTION,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Add a Settings link on the Plugins screen.
	 *
	 * @param array $links Existing action links.
	 * @return array Modified action links.
	 */
	public function add_settings_link( $links ) {
		array_unshift(
			$links,
			sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'options-general.php?page=' . self::OPTION ) ), esc_html__( 'Settings', 'exit-links-manager' ) )
		);

		return $links;
	}

	/**
	 * Register the setting and its fields.
	 */
	public function register_settings() {
		register_setting(
			self::OPTION,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize' ),
			)
		);

		add_settings_section(
			'warning_page',
			__( 'Warning page', 'exit-links-manager' ),
			function () {
				echo '<p>' . esc_html__( 'Leave a field empty to use the default text shown in it.', 'exit-links-manager' ) . '</p>';
			},
			self::OPTION
		);
		add_settings_section( 'links', __( 'Links', 'exit-links-manager' ), '__return_false', self::OPTION );

		$defaults = self::get_default_texts();

		$this->add_field( 'page_title', __( 'Page title', 'exit-links-manager' ), 'warning_page', $defaults['page_title'] );
		$this->add_field( 'warning_text', __( 'Warning text', 'exit-links-manager' ), 'warning_page', $defaults['warning_text'], 4 );
		$this->add_field( 'continue_label', __( 'Continue button label', 'exit-links-manager' ), 'warning_page', $defaults['continue_label'] );
		$this->add_field( 'back_label', __( 'Go back button label', 'exit-links-manager' ), 'warning_page', $defaults['back_label'] );
		$this->add_field(
			'trusted_domains',
			__( 'Trusted domains', 'exit-links-manager' ),
			'links',
			'example.com',
			6,
			__( 'Links to these domains open without the warning. Enter one domain per line. Subdomains are included, so example.com also covers shop.example.com.', 'exit-links-manager' )
		);
	}

	/**
	 * Add one field to the settings page.
	 *
	 * @param string $key         Setting name.
	 * @param string $label       Field label.
	 * @param string $section     Section ID.
	 * @param string $placeholder Placeholder text.
	 * @param int    $rows        Number of textarea rows, or 0 for a single-line input.
	 * @param string $description Help text shown below the field.
	 */
	private function add_field( $key, $label, $section, $placeholder, $rows = 0, $description = '' ) {
		$id = 'exit-links-manager-' . $key;

		add_settings_field(
			$id,
			$label,
			array( $this, 'render_field' ),
			self::OPTION,
			$section,
			array(
				'label_for'   => $id,
				'key'         => $key,
				'placeholder' => $placeholder,
				'rows'        => $rows,
				'description' => $description,
			)
		);
	}

	/**
	 * Render one field.
	 *
	 * @param array $args Field arguments set in add_field().
	 */
	public function render_field( $args ) {
		$name  = self::OPTION . '[' . $args['key'] . ']';
		$value = self::get_saved( $args['key'] );

		if ( $args['rows'] ) {
			printf(
				'<textarea class="large-text" id="%s" name="%s" rows="%d" placeholder="%s">%s</textarea>',
				esc_attr( $args['label_for'] ),
				esc_attr( $name ),
				absint( $args['rows'] ),
				esc_attr( $args['placeholder'] ),
				esc_textarea( $value )
			);
		} else {
			printf(
				'<input type="text" class="regular-text" id="%s" name="%s" placeholder="%s" value="%s">',
				esc_attr( $args['label_for'] ),
				esc_attr( $name ),
				esc_attr( $args['placeholder'] ),
				esc_attr( $value )
			);
		}

		if ( $args['description'] ) {
			echo '<p class="description">' . esc_html( $args['description'] ) . '</p>';
		}
	}

	/**
	 * Sanitize the submitted settings.
	 *
	 * @param mixed $input Submitted values.
	 * @return array Sanitized values.
	 */
	public function sanitize( $input ) {
		$input = is_array( $input ) ? array_filter( $input, 'is_string' ) : array();
		$clean = array();

		foreach ( array( 'page_title', 'continue_label', 'back_label' ) as $key ) {
			$clean[ $key ] = sanitize_text_field( $input[ $key ] ?? '' );
		}

		$clean['warning_text'] = sanitize_textarea_field( $input['warning_text'] ?? '' );

		$domains = array();
		$invalid = array();

		foreach ( preg_split( '/[\s,]+/', $input['trusted_domains'] ?? '', -1, PREG_SPLIT_NO_EMPTY ) as $entry ) {
			$domain = $this->normalize_domain( $entry );

			if ( $domain ) {
				$domains[] = $domain;
			} else {
				$invalid[] = sanitize_text_field( $entry );
			}
		}

		$clean['trusted_domains'] = implode( "\n", array_unique( $domains ) );

		if ( $invalid ) {
			add_settings_error(
				self::OPTION,
				'invalid_domains',
				/* translators: %s: comma-separated list of the entries that were rejected. */
				esc_html( sprintf( __( 'These trusted domains are not valid and were not saved: %s', 'exit-links-manager' ), implode( ', ', $invalid ) ) )
			);
		}

		return $clean;
	}

	/**
	 * Reduce a domain or full URL to a bare hostname without "www.".
	 *
	 * @param string $entry Domain or URL typed by the user.
	 * @return string The hostname, or an empty string if it is not valid.
	 */
	private function normalize_domain( $entry ) {
		$url  = preg_match( '#^(https?:)?//#i', $entry ) ? $entry : 'https://' . $entry;
		$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );

		// Browsers report international domains in their ASCII form.
		if ( function_exists( 'idn_to_ascii' ) && preg_match( '/[^\x00-\x7F]/', $host ) ) {
			$host = (string) idn_to_ascii( $host );
		}

		$host = preg_replace( '/^www\./', '', $host );

		// Require at least two labels so that "com" cannot trust every .com site.
		return str_contains( $host, '.' ) && filter_var( $host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME ) ? $host : '';
	}

	/**
	 * Render the settings page.
	 */
	public function render_page() {
		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( self::OPTION );
				do_settings_sections( self::OPTION );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}

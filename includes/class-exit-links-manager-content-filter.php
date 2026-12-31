<?php
/**
 * Content filter functionality for Exit Links Manager plugin.
 *
 * @package Exit_Links_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Content filter class for Exit Links Manager.
 */
class Exit_Links_Manager_Content_Filter {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->init_hooks();
	}

	/**
	 * Initialize hooks.
	 */
	private function init_hooks() {
		add_action( 'init', array( $this, 'add_rewrite_rule' ) );
		add_filter( 'query_vars', array( $this, 'add_query_vars' ) );
		add_action( 'template_redirect', array( $this, 'handle_leaving_page' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_styles' ) );
		add_action( 'init', array( $this, 'maybe_flush_rewrite_rules' ), 1 );
		add_filter( 'get_pages', array( $this, 'hide_leaving_page' ) );
	}

	/**
	 * Enqueue frontend styles and scripts.
	 */
	public function enqueue_frontend_styles() {
		wp_enqueue_style(
			'exit-links-manager-styles',
			EXIT_LINKS_MANAGER_PLUGIN_URL . 'assets/css/frontend.css',
			array(),
			EXIT_LINKS_MANAGER_VERSION
		);

		// Do not enqueue the link-interception script on the leaving page itself;
		// doing so causes the "Continue" button to trigger another redirect loop.
		if ( get_query_var( 'leaving_page' ) ) {
			return;
		}

		wp_enqueue_script(
			'exit-links-manager-script',
			EXIT_LINKS_MANAGER_PLUGIN_URL . 'assets/js/frontend.js',
			array(),
			EXIT_LINKS_MANAGER_VERSION,
			true
		);

		// Localize script with site URL.
		wp_localize_script(
			'exit-links-manager-script',
			'exitLinksManager',
			array(
				'siteUrl'        => home_url(),
				'leavingUrl'     => get_option( 'permalink_structure' ) ? home_url( '/leaving' ) : home_url( '/?leaving_page=1' ),
				'trustedDomains' => Exit_Links_Manager_Settings::get_trusted_domains(),
			)
		);
	}


	/**
	 * Maybe flush rewrite rules if needed.
	 */
	public function maybe_flush_rewrite_rules() {
		if ( get_transient( 'exit_links_manager_flush_rewrite_rules' ) ) {
			flush_rewrite_rules( true );
			delete_transient( 'exit_links_manager_flush_rewrite_rules' );
		}
	}

	/**
	 * Add rewrite rule for leaving page.
	 */
	public function add_rewrite_rule() {
		add_rewrite_rule( '^leaving/?$', 'index.php?leaving_page=1', 'top' );
	}

	/**
	 * Add query vars for leaving page.
	 *
	 * @param array $vars Existing query vars.
	 * @return array Modified query vars.
	 */
	public function add_query_vars( $vars ) {
		$vars[] = 'leaving_page';
		return $vars;
	}

	/**
	 * Hide the leaving page from automatic page lists and menus on the front end.
	 *
	 * The page only works with a destination URL, so a menu link to it leads to an error.
	 *
	 * @param WP_Post[] $pages Pages to list.
	 * @return WP_Post[] Pages without the leaving page.
	 */
	public function hide_leaving_page( $pages ) {
		if ( is_admin() ) {
			return $pages;
		}

		return array_values(
			array_filter(
				$pages,
				function ( $page ) {
					return 'leaving' !== $page->post_name || $page->post_parent;
				}
			)
		);
	}

	/**
	 * Handle the leaving page template.
	 */
	public function handle_leaving_page() {
		if ( get_query_var( 'leaving_page' ) ) {
			if ( empty( $_GET['url'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public page, no state change.
				wp_die( esc_html__( 'No URL provided.', 'exit-links-manager' ) );
			}

			$external_url = self::get_requested_url();
			if ( ! $external_url ) {
				wp_die( esc_html__( 'Invalid URL provided.', 'exit-links-manager' ) );
			}

			add_filter(
				'document_title_parts',
				function ( $parts ) {
					$parts['title'] = Exit_Links_Manager_Settings::get_text( 'page_title' );
					return $parts;
				}
			);

			$this->load_page_template();
			exit;
		}
	}

	/**
	 * Get the external URL requested on the leaving page.
	 *
	 * @return string The validated URL, or an empty string if it is missing or invalid.
	 */
	public static function get_requested_url() {
		// PHP has already URL-decoded the parameter; decoding it again would corrupt the destination.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public page, no state change.
		$url = isset( $_GET['url'] ) && is_string( $_GET['url'] ) ? esc_url_raw( wp_unslash( $_GET['url'] ), array( 'http', 'https' ) ) : '';

		if ( str_starts_with( $url, '//' ) ) {
			$url = 'https:' . $url;
		}

		return filter_var( $url, FILTER_VALIDATE_URL ) ? $url : '';
	}

	/**
	 * Render a block theme's header or footer template part.
	 *
	 * @param string $area Template part slug, "header" or "footer".
	 * @return string The rendered HTML, or an empty string if the theme does not have the part.
	 */
	public static function render_template_part( $area ) {
		if ( ! get_block_template( get_stylesheet() . '//' . $area, 'wp_template_part' ) ) {
			return '';
		}

		return do_blocks( sprintf( '<!-- wp:template-part {"slug":"%1$s","tagName":"%1$s"} /-->', $area ) );
	}

	/**
	 * Load the page template for the leaving page.
	 */
	private function load_page_template() {
		global $post;

		$leaving_page = get_page_by_path( 'leaving' );

		// Re-create the page if it has been deleted.
		if ( ! $leaving_page ) {
			Exit_Links_Manager::get_instance()->create_leaving_page();
			$leaving_page = get_page_by_path( 'leaving' );
		}

		if ( ! $leaving_page ) {
			wp_die( esc_html__( 'Leaving page not found.', 'exit-links-manager' ) );
		}

		$post = $leaving_page;
		setup_postdata( $post );

		$template_path = EXIT_LINKS_MANAGER_PLUGIN_DIR . 'templates/go-page.php';

		if ( file_exists( $template_path ) && is_readable( $template_path ) ) {
			include $template_path;
		} else {
			wp_die( esc_html__( 'Template file not found or not readable.', 'exit-links-manager' ) );
		}
	}
}

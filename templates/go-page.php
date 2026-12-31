<?php

/**
 * Template for the leaving page.
 *
 * @package Exit_Links_Manager
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$elm_external_url = Exit_Links_Manager_Content_Filter::get_requested_url();

if ( ! $elm_external_url ) {
	wp_die( esc_html__( 'Invalid URL provided.', 'exit-links-manager' ) );
}

$elm_parsed_url      = wp_parse_url( $elm_external_url );
$elm_external_domain = isset( $elm_parsed_url['host'] ) ? $elm_parsed_url['host'] : $elm_external_url;

$elm_is_block_theme = wp_is_block_theme();

if ( $elm_is_block_theme ) {
	// Block themes have no header.php. Render their template parts before wp_head() so that the block styles are included.
	$elm_header = Exit_Links_Manager_Content_Filter::render_template_part( 'header' );
	$elm_footer = Exit_Links_Manager_Content_Filter::render_template_part( 'footer' );
	?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo esc_html( wp_get_document_title() ); ?></title>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
<div class="wp-site-blocks">
	<?php
	echo $elm_header; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered blocks.
} else {
	get_header();
}
?>

<div class="go-page-container">
	<div class="warning-icon">⚠️</div>
	<h1><?php echo esc_html( Exit_Links_Manager_Settings::get_text( 'page_title' ) ); ?></h1>

	<p><?php esc_html_e( 'You are about to visit:', 'exit-links-manager' ); ?></p>
	<p class="domain"><?php echo esc_html( $elm_external_domain ); ?></p>

	<div class="warning-message">
		<p><?php echo nl2br( esc_html( Exit_Links_Manager_Settings::get_text( 'warning_text' ) ) ); ?></p>
	</div>

	<div>
		<a href="<?php echo esc_url( $elm_external_url ); ?>" class="continue-button" id="continue-btn"
			rel="noopener noreferrer nofollow" data-exit-links-processed="true" onclick="window.opener = null;">
			<?php echo esc_html( Exit_Links_Manager_Settings::get_text( 'continue_label' ) ); ?>
		</a>
		<button type="button" class="cancel-button" onclick="window.close(); window.history.back();">
			<?php echo esc_html( Exit_Links_Manager_Settings::get_text( 'back_label' ) ); ?>
		</button>
	</div>

	<div class="site-info">
		<p><?php echo esc_html( get_bloginfo( 'name' ) ); ?> - <?php esc_html_e( 'External Link Redirect', 'exit-links-manager' ); ?></p>
	</div>
</div>

<?php
if ( $elm_is_block_theme ) {
	echo $elm_footer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered blocks.
	?>
</div>
	<?php wp_footer(); ?>
</body>
</html>
	<?php
} else {
	get_footer();
}

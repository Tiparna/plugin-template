<?php declare( strict_types=1 );
/**
 * Prints the example notice.
 *
 * It renders on each request, so every visitor reads it in their own language.
 *
 * @since   1.0.0
 * @version 1.0.0
 *
 * @package Tiparna\PluginTemplate
 */

defined( 'ABSPATH' ) || exit;

?>
<p <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress escapes every attribute it returns. ?>><?php esc_html_e( 'An example notice from Tiparna Plugin Template.', 'tiparna-plugin-template' ); ?></p>

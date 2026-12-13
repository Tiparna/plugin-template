<?php declare( strict_types=1 );
/**
 * Loads the plugin's safeguards, registers its updater and, once the site meets its floors, loads its autoloader and functions, showing a notice where its bootstrap package or built scripts are missing.
 *
 * Plugin Name:          DWS Plugin Template
 * Plugin URI:           https://github.com/ahegyes/wordpress-plugin-template
 * Description:          WordPress plugins on the wp-framework packages start here, from one tested anatomy, so all are built alike and a fix found in one applies to all.
 * Version:              1.0.0
 * Requires at least:    7.2
 * Tested up to:         7.2
 * Requires PHP:         8.5
 * Requires Plugins:     woocommerce
 * WC requires at least: 11.3
 * WC tested up to:      11.3
 * Author:               Contributors
 * Author URI:           https://github.com/ahegyes
 * License:              GPL-3.0-or-later
 * License URI:          https://www.gnu.org/licenses/gpl-3.0.html
 * Update URI:           https://github.com/ahegyes/wordpress-plugin-template
 * Text Domain:          dws-plugin-template
 * Domain Path:          /languages
 *
 * @since   1.0.0
 * @version 1.0.0
 *
 * @package DeepWebSolutions\PluginTemplate
 */

defined( 'ABSPATH' ) || exit;

/**
 * The path of the plugin's main file.
 *
 * @api
 *
 * @since   1.0.0
 * @version 1.0.0
 */
define( 'DWS_TPL_FILE', __FILE__ );

require_once __DIR__ . '/Safeguards.php'; // Before the floor gate, so the restrictions hold on any runtime that parses the plugin.
DeepWebSolutions\PluginTemplate\Safeguards::register();

$dws_tpl_bootstrap = __DIR__ . '/vendor-prefixed/ahegyes/wp-framework-bootstrap/load.php';
if ( ! is_readable( $dws_tpl_bootstrap ) || ! is_readable( __DIR__ . '/blocks/build/blocks-manifest.php' ) || ! is_readable( __DIR__ . '/assets/build/editor.asset.php' ) ) { // The floor gate lives in the bootstrap package, and a checkout that skipped the script build lacks its blocks and scripts, so nothing built may load.
	add_action(
		'all_admin_notices',
		static function (): void {
			if ( current_user_can( 'activate_plugins' ) ) {
				printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html__( 'DWS Plugin Template is missing some of its files, so its features stay off until the plugin is reinstalled.', 'dws-plugin-template' ) );
			}
		}
	);
	return;
}

require_once $dws_tpl_bootstrap;
DeepWebSolutions\PluginTemplate\Scoped\DeepWebSolutions\Framework\Bootstrap\Updater::register( __FILE__ ); // Before the floor gate, so a release that lowers the floors still reaches a site below them.
if ( ! DeepWebSolutions\PluginTemplate\Scoped\DeepWebSolutions\Framework\Bootstrap\Requirements::check_floors( __FILE__ ) ) {
	return;
}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/functions.php';

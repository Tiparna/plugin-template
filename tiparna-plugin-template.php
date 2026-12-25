<?php declare( strict_types=1 );
/**
 * Registers the plugin's updater and, once the site meets its floors, loads its autoloader and functions, boots it on plugins_loaded, declares its WooCommerce feature compatibility and unschedules its jobs on deactivation, showing a notice where its bootstrap package or built scripts are missing.
 *
 * Plugin Name:          Tiparna Plugin Template
 * Plugin URI:           https://github.com/tiparna/plugin-template
 * Description:          WordPress plugins on the framework packages start here, from one tested anatomy, so all are built alike and a fix found in one applies to all.
 * Version:              1.0.0
 * Requires at least:    7.2
 * Tested up to:         7.2
 * Requires PHP:         8.5
 * Requires Plugins:     woocommerce
 * WC requires at least: 11.4
 * WC tested up to:      11.4
 * Author:               Tiparna
 * Author URI:           https://github.com/tiparna
 * License:              GPL-3.0-or-later
 * License URI:          https://www.gnu.org/licenses/gpl-3.0.html
 * Update URI:           https://github.com/tiparna/plugin-template
 * Text Domain:          tiparna-plugin-template
 * Domain Path:          /languages
 *
 * @since   1.0.0
 * @version 1.0.0
 *
 * @package Tiparna\PluginTemplate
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
define( 'TIPARNA_TPL_FILE', __FILE__ );

$tiparna_tpl_bootstrap = __DIR__ . '/vendor-prefixed/tiparna/framework-bootstrap/load.php';
if ( ! is_readable( $tiparna_tpl_bootstrap ) || ! is_readable( __DIR__ . '/blocks/build/blocks-manifest.php' ) || ! is_readable( __DIR__ . '/assets/build/editor.asset.php' ) ) { // The floor gate lives in the bootstrap package, and a checkout that skipped the script build lacks its blocks and scripts, so nothing built may load.
	add_action(
		'all_admin_notices',
		static function (): void {
			if ( current_user_can( 'activate_plugins' ) ) {
				printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html__( 'Tiparna Plugin Template is missing some of its files, so its features stay off until the plugin is reinstalled.', 'tiparna-plugin-template' ) );
			}
		}
	);
	return;
}

require_once $tiparna_tpl_bootstrap;
Tiparna\PluginTemplate\Scoped\Tiparna\Framework\Bootstrap\Updater::register( __FILE__ ); // Before the floor gate, so a release that lowers the floors still reaches a site below them.
if ( ! Tiparna\PluginTemplate\Scoped\Tiparna\Framework\Bootstrap\Requirements::check_floors( __FILE__ ) ) {
	return;
}

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/functions.php';

add_action(
	'plugins_loaded',
	static function (): void {
		tiparna_tpl_plugin()->boot();
	},
	15
);
add_action(
	'before_woocommerce_init',
	static function (): void {
		if ( class_exists( Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) { // WooCommerce fires the hook in releases older than the class, below the floor the boot checks later.
			Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, false ); // The flag is false until the plugin's order code is verified on both order storages.
		}
	}
);
register_deactivation_hook(
	__FILE__,
	static function (): void {
		tiparna_tpl_plugin()->deactivate();
	}
);

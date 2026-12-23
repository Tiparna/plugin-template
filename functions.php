<?php declare( strict_types=1 );
/**
 * Loads the files in includes/, defines the plugin's accessor, boots the plugin on plugins_loaded, declares its WooCommerce feature compatibility and unschedules its jobs on deactivation.
 *
 * @since   1.0.0
 * @version 1.0.0
 *
 * @package Tiparna\PluginTemplate
 */

use Automattic\WooCommerce\Utilities\FeaturesUtil;
use Tiparna\PluginTemplate\Plugin;

defined( 'ABSPATH' ) || exit;

$tiparna_tpl_includes = glob( __DIR__ . '/includes/*.php' );
if ( false === $tiparna_tpl_includes ) {
	throw new RuntimeException( 'The includes directory could not be read.' );
}

sort( $tiparna_tpl_includes );
foreach ( $tiparna_tpl_includes as $tiparna_tpl_include ) {
	if ( ! str_starts_with( basename( $tiparna_tpl_include ), '_' ) ) { // An underscore prefix keeps a file from loading.
		require_once $tiparna_tpl_include;
	}
}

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
		if ( class_exists( FeaturesUtil::class ) ) { // WooCommerce fires the hook in releases older than the class, below the floor the boot checks later.
			FeaturesUtil::declare_compatibility( 'custom_order_tables', TIPARNA_TPL_FILE, false ); // The flag is false until the plugin's order code is verified on both order storages.
		}
	}
);
register_deactivation_hook(
	TIPARNA_TPL_FILE,
	static function (): void {
		tiparna_tpl_plugin()->deactivate();
	}
);

/**
 * Returns the plugin's composition root, built on first use.
 *
 * Only the function is contract, not the composition root it returns.
 *
 * @api
 *
 * @since   1.0.0
 * @version 1.0.0
 *
 * @return  Plugin
 */
function tiparna_tpl_plugin(): Plugin {
	static $plugin = null;
	if ( ! $plugin instanceof Plugin ) {
		$plugin = new Plugin();
	}

	return $plugin;
}

<?php declare( strict_types=1 );

namespace Tiparna\PluginTemplate\Greeting;

use Tiparna\PluginTemplate\Options;
use Tiparna\PluginTemplate\Plugin;
use Tiparna\PluginTemplate\Scoped\Tiparna\Framework\Settings\Forms;

\defined( 'ABSPATH' ) || exit;

/**
 * Declares the greeting's settings fields, which the plugin's settings tab shows.
 *
 * @since   1.0.0
 * @version 1.0.0
 *
 * @phpstan-import-type Field from Forms
 */
final class GreetingSettings {
	// region MAGIC METHODS

	/**
	 * Constructor.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 */
	protected function __construct() {}

	// endregion

	// region METHODS

	/**
	 * Returns the greeting's settings fields, under a title of their own.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 *
	 * @return  list<Field>
	 */
	public static function get_settings_fields(): array {
		return array(
			array(
				'type'  => 'title',
				'id'    => Plugin::PREFIX . '_greeting_options',
				'title' => __( 'Greeting', 'tiparna-plugin-template' ),
				'desc'  => __( 'Greets returning customers on their account dashboard.', 'tiparna-plugin-template' ),
			),
			Options::prepare_field(
				array(
					'type'  => 'checkbox',
					'id'    => 'tiparna_tpl_greeting_enabled',
					'title' => __( 'Show the greeting', 'tiparna-plugin-template' ),
					'desc'  => __( 'Greet returning customers', 'tiparna-plugin-template' ),
				)
			),
			Options::prepare_field(
				array(
					'type'        => 'text',
					'id'          => 'tiparna_tpl_greeting',
					'title'       => __( 'Message', 'tiparna-plugin-template' ),
					'desc'        => __( 'Leave empty to show the default greeting in each customer\'s language.', 'tiparna-plugin-template' ),
					'placeholder' => AccountDashboardGreeting::get_default_message(), // A default would be saved in the admin's language with the first save of the tab.
				)
			),
			Options::prepare_field(
				array(
					'type'  => 'number',
					'id'    => 'tiparna_tpl_greeting_orders',
					'title' => __( 'Orders before the greeting', 'tiparna-plugin-template' ),
					'desc'  => __( 'Customers see the greeting once this many of their orders are paid.', 'tiparna-plugin-template' ),
				)
			),
			array(
				'type' => 'sectionend',
				'id'   => Plugin::PREFIX . '_greeting_options',
			),
		);
	}

	// endregion
}

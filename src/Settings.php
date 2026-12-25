<?php declare( strict_types=1 );

namespace Tiparna\PluginTemplate;

use Tiparna\PluginTemplate\Greeting\GreetingSettings;
use Tiparna\PluginTemplate\Scoped\Tiparna\Framework\Core\ComponentInterface;
use Tiparna\PluginTemplate\Scoped\Tiparna\Framework\WooCommerce\Setting\SettingsTab;
use Tiparna\PluginTemplate\Scoped\Tiparna\Framework\WooCommerce\Setting\SettingsTabDefinitionInterface;

\defined( 'ABSPATH' ) || exit;

/**
 * Adds the plugin's WooCommerce settings tab.
 *
 * @since   1.0.0
 * @version 1.0.0
 */
final class Settings implements ComponentInterface, SettingsTabDefinitionInterface {
	// region INHERITED METHODS

	/**
	 * {@inheritDoc}
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 */
	#[\Override]
	public function register_hooks(): void {
		new SettingsTab( Plugin::PREFIX, $this )->register_hooks();
	}

	/**
	 * {@inheritDoc}
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 */
	#[\Override]
	public function get_settings_tab( string $tab_id ): array {
		return array(
			'label'    => __( 'Tiparna Plugin Template', 'tiparna-plugin-template' ),
			'sections' => array( '' => __( 'General', 'tiparna-plugin-template' ) ),
		);
	}

	/**
	 * {@inheritDoc}
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 */
	#[\Override]
	public function get_section_fields( string $tab_id, string $section_id ): array {
		return array(
			...GreetingSettings::get_settings_fields(),
			array(
				'type'  => 'title',
				'id'    => Plugin::PREFIX . '_data_options',
				'title' => __( 'Data', 'tiparna-plugin-template' ),
			),
			array(
				'type'    => 'checkbox',
				'id'      => Options::DELETE_DATA,
				'title'   => __( 'Remove all data on uninstallation', 'tiparna-plugin-template' ),
				'desc'    => __( 'Delete the plugin\'s data when it is uninstalled, so it must be configured again if it is installed later', 'tiparna-plugin-template' ),
				'default' => Options::DEFAULTS[ Options::DELETE_DATA ],
			),
			array(
				'type' => 'sectionend',
				'id'   => Plugin::PREFIX . '_data_options',
			),
		);
	}

	// endregion
}

<?php declare( strict_types=1 );

namespace DeepWebSolutions\PluginTemplate\Greeting;

use DeepWebSolutions\PluginTemplate\Options;
use DeepWebSolutions\PluginTemplate\Scoped\Tiparna\Framework\Core\CompositeComponentInterface;
use DeepWebSolutions\PluginTemplate\Scoped\Tiparna\Framework\Core\ConditionalComponentInterface;

\defined( 'ABSPATH' ) || exit;

/**
 * Groups the greeting's components, which load only on sites that switch the greeting on.
 *
 * @since   1.0.0
 * @version 1.0.0
 */
final class GreetingFeature implements CompositeComponentInterface, ConditionalComponentInterface {
	// region INHERITED METHODS

	/**
	 * {@inheritDoc}
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 */
	#[\Override]
	public static function should_load(): bool {
		return Options::get_bool( Options::GREETING_ENABLED );
	}

	/**
	 * {@inheritDoc}
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 */
	#[\Override]
	public static function get_child_component_classes(): array {
		return array( AccountDashboardGreeting::class );
	}

	/**
	 * {@inheritDoc}
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 */
	#[\Override]
	public function register_hooks(): void {}

	// endregion
}

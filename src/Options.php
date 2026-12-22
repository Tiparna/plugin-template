<?php declare( strict_types=1 );

namespace Tiparna\PluginTemplate;

\defined( 'ABSPATH' ) || exit;

/**
 * Names the plugin's stored settings and their defaults, and reads each setting as its type, guarding the stored value.
 *
 * @since   1.0.0
 * @version 1.0.0
 */
final class Options {
	// region FIELDS AND CONSTANTS

	/**
	 * The option that holds 'yes' where the site consents to uninstall removing the plugin's data.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 *
	 * @var     string
	 */
	public const string DELETE_DATA = 'tiparna_tpl_delete_data';

	/**
	 * The option that holds the greeting.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 *
	 * @var     string
	 */
	public const string GREETING = 'tiparna_tpl_greeting';

	/**
	 * The option that holds 'yes' where the site greets returning customers on their account dashboard.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 *
	 * @var     string
	 */
	public const string GREETING_ENABLED = 'tiparna_tpl_greeting_enabled';

	/**
	 * The option that holds the number of orders a customer places before the greeting shows.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 *
	 * @var     string
	 */
	public const string GREETING_ORDERS = 'tiparna_tpl_greeting_orders';

	/**
	 * The default of each option, in the form the option stores it.
	 *
	 * An empty string stands in for a translated default, which the component that shows the option supplies.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 *
	 * @var     array<string, string>
	 */
	public const array DEFAULTS = array(
		self::DELETE_DATA      => 'no',
		self::GREETING         => '',
		self::GREETING_ENABLED => 'no',
		self::GREETING_ORDERS  => '1',
	);

	// endregion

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
	 * Returns an option as a boolean, which reads checkbox values such as 'yes' and 'no'.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 *
	 * @param   string $key The option's key.
	 *
	 * @return  bool
	 */
	public static function get_bool( string $key ): bool {
		$default = self::get_default( $key );
		return \filter_var( get_option( $key, $default ), \FILTER_VALIDATE_BOOL, \FILTER_NULL_ON_FAILURE ) ?? \filter_var( $default, \FILTER_VALIDATE_BOOL );
	}

	/**
	 * Returns an option as an integer.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 *
	 * @param   string $key The option's key.
	 *
	 * @return  int
	 */
	public static function get_int( string $key ): int {
		$default = self::get_default( $key );
		return \filter_var( get_option( $key, $default ), \FILTER_VALIDATE_INT, \FILTER_NULL_ON_FAILURE ) ?? \filter_var( $default, \FILTER_VALIDATE_INT, \FILTER_NULL_ON_FAILURE ) ?? 0;
	}

	/**
	 * Returns an option as a string, or its default, or an empty string, where no string is stored.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 *
	 * @param   string $key The option's key.
	 *
	 * @return  string
	 */
	public static function get_string( string $key ): string {
		$default = self::get_default( $key );
		$stored  = get_option( $key, $default );
		return \is_string( $stored ) ? $stored : ( \is_string( $default ) ? $default : '' );
	}

	// endregion

	// region HELPERS

	/**
	 * Returns the option's default, or null for an option without one.
	 *
	 * @since   1.0.0
	 * @version 1.0.0
	 *
	 * @param   string $key The option's key.
	 *
	 * @return  mixed
	 */
	protected static function get_default( string $key ): mixed {
		return self::DEFAULTS[ $key ] ?? null;
	}

	// endregion
}

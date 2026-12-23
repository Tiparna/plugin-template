<?php declare( strict_types=1 );

namespace Tiparna\PluginTemplate\Tests\Integration;

use PHPUnit\Framework\Attributes\After;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tiparna\PluginTemplate\Greeting\AccountDashboardGreeting;
use Tiparna\PluginTemplate\Options;
use Tiparna\PluginTemplate\Plugin;
use Tiparna\PluginTemplate\Scoped\Tiparna\Framework\WooCommerce\Setting\SettingsTab;
use Tiparna\PluginTemplate\Settings;
use Tiparna\PluginTemplate\Tests\Support\RestoresOptionsTrait;

#[CoversClass( Settings::class )]
final class SettingsTest extends TestCase {
	use RestoresOptionsTrait;

	protected const array OPTIONS = array( Options::GREETING_ENABLED, Options::GREETING, Options::GREETING_ORDERS, Options::DELETE_DATA );

	protected static SettingsTab $tab;

	#[\Override]
	public static function setUpBeforeClass(): void {
		require_once WC_ABSPATH . 'includes/admin/settings/class-wc-settings-page.php';
		require_once WC_ABSPATH . 'includes/admin/class-wc-admin-settings.php';

		// WooCommerce builds its settings pages once per request, so the class shares one build of the tab.
		foreach ( apply_filters( 'woocommerce_get_settings_pages', array() ) as $page ) {
			if ( $page instanceof SettingsTab && Plugin::PREFIX === $page->get_id() ) {
				self::$tab = $page;
			}
		}
	}

	public static function invalid_order_counts(): array {
		return array(
			'zero'    => array( '0', 'Enter a number of at least 1.' ),
			'decimal' => array( '2.5', 'Enter a number in steps of 1 from 1.' ),
		);
	}

	#[After]
	protected function forget_the_rejections(): void {
		new \ReflectionProperty( \WC_Admin_Settings::class, 'errors' )->setValue( null, array() );
	}

	public function test_the_tab_shows_the_greeting_and_data_fields_with_their_defaults(): void {
		foreach ( self::OPTIONS as $key ) {
			delete_option( $key );
		}

		$form = $this->render();

		self::assertSame( 'Tiparna Plugin Template', self::$tab->get_label() );
		self::assertFalse( $form->getElementById( Options::GREETING_ENABLED )?->hasAttribute( 'checked' ) );
		self::assertSame( '', $form->getElementById( Options::GREETING )?->getAttribute( 'value' ) );
		self::assertSame( AccountDashboardGreeting::get_default_message(), $form->getElementById( Options::GREETING )?->getAttribute( 'placeholder' ) );
		self::assertSame( '1', $form->getElementById( Options::GREETING_ORDERS )?->getAttribute( 'value' ) );
		self::assertSame( '1', $form->getElementById( Options::GREETING_ORDERS )?->getAttribute( 'min' ) );
		self::assertSame( '1', $form->getElementById( Options::GREETING_ORDERS )?->getAttribute( 'placeholder' ) );
		self::assertFalse( $form->getElementById( Options::DELETE_DATA )?->hasAttribute( 'checked' ) );
	}

	// WooCommerce stores each field's default whenever its own version changes, so a default other than the seeded one would win or lose by which write runs first.
	public function test_each_field_defaults_to_the_value_the_migrations_seed(): void {
		$fields = \array_filter( self::$tab->get_settings_for_section( '' ), static fn ( array $field ): bool => ! \in_array( $field['type'], array( 'title', 'sectionend' ), true ) );

		self::assertNotSame( array(), $fields );
		foreach ( $fields as $field ) {
			self::assertArrayHasKey( $field['id'], Options::DEFAULTS );
			self::assertSame( Options::DEFAULTS[ $field['id'] ], $field['default'] ?? null, "The field {$field['id']} defaults to another value than Options::DEFAULTS holds." );
		}
	}

	public function test_a_save_that_leaves_the_message_untouched_stores_no_translated_text(): void {
		delete_option( Options::GREETING );

		$this->save( array( Options::GREETING => $this->render()->getElementById( Options::GREETING )?->getAttribute( 'value' ) ) );

		self::assertSame( '', get_option( Options::GREETING ) );
	}

	public function test_the_uninstall_consent_round_trips_through_woocommerces_save(): void {
		$this->save( array( Options::DELETE_DATA => '1' ) );

		self::assertSame( 'yes', get_option( Options::DELETE_DATA ) );
		self::assertTrue( Options::get_bool( Options::DELETE_DATA ) );
		self::assertTrue( $this->render()->getElementById( Options::DELETE_DATA )?->hasAttribute( 'checked' ) );

		$this->save( array() );

		self::assertSame( 'no', get_option( Options::DELETE_DATA ) );
		self::assertFalse( Options::get_bool( Options::DELETE_DATA ) );
	}

	#[DataProvider( 'invalid_order_counts' )]
	public function test_an_order_count_that_is_not_a_whole_number_of_at_least_one_keeps_the_stored_count( string $posted, string $reason ): void {
		update_option( Options::GREETING_ORDERS, '4' );

		$this->save( array( Options::GREETING_ORDERS => $posted ) );

		self::assertSame( '4', get_option( Options::GREETING_ORDERS ) );
		self::assertSame( array( "Orders before the greeting was not saved and keeps its previous value. The other changes were saved. $reason" ), $this->errors() );
	}

	public function test_an_emptied_order_count_reads_as_the_default_its_placeholder_shows(): void {
		update_option( Options::GREETING_ORDERS, '4' );

		$this->save( array( Options::GREETING_ORDERS => '' ) );
		$control = $this->render()->getElementById( Options::GREETING_ORDERS );

		self::assertSame( '', get_option( Options::GREETING_ORDERS ) );
		self::assertSame( 1, Options::get_int( Options::GREETING_ORDERS ) );
		self::assertSame( array(), $this->errors() );
		self::assertSame( '', $control?->getAttribute( 'value' ) );
		self::assertSame( '1', $control?->getAttribute( 'placeholder' ) );
	}

	protected function render(): \Dom\HTMLDocument {
		\ob_start();
		\WC_Admin_Settings::output_fields( self::$tab->get_settings_for_section( '' ) );

		return \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><html><body>' . \ob_get_clean() . '</body></html>', \LIBXML_NOERROR );
	}

	protected function errors(): array {
		\ob_start();
		\WC_Admin_Settings::show_messages();
		$document = \Dom\HTMLDocument::createFromString( '<!DOCTYPE html><html><body>' . \ob_get_clean() . '</body></html>', \LIBXML_NOERROR );

		return \array_map( static fn ( \Dom\Element $error ): string => $error->textContent, \iterator_to_array( $document->querySelectorAll( '.error' ) ) ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- A DOM property.
	}

	// WooCommerce's form always posts its save button, so a save that changes nothing still runs.
	protected function save( array $posted ): void {
		\WC_Admin_Settings::save_fields( self::$tab->get_settings_for_section( '' ), $posted + array( 'save' => 'Save changes' ) );
		wp_cache_flush();
	}
}

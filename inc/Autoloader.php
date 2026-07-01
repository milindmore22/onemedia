<?php
/**
 * Autoloader for PHP classes inside plugin.
 *
 * Wraps the Composer autoloader to provide graceful failure if it is missing.
 *
 * @package OneMedia
 */

declare( strict_types = 1 );

namespace OneMedia;

if ( ! class_exists( 'OneMedia\Framework\AutoloaderTrait' ) ) {
	require_once ONEMEDIA_DIR . 'framework/AutoloaderTrait.php';
}

/**
 * Class - Autoloader
 */
final class Autoloader {
	use Framework\AutoloaderTrait;

	/**
	 * Attempts to autoload the Composer dependencies.
	 */
	public static function autoload(): bool {
		// If we're not *supposed* to autoload anything, then return true.
		if ( defined( 'ONEMEDIA_AUTOLOAD' ) && false === ONEMEDIA_AUTOLOAD ) {
			return true;
		}

		$autoloader = ONEMEDIA_DIR . 'vendor/autoload.php';

		return self::require_autoloader( $autoloader );
	}

	/**
	 * The error message to display when the autoloader is missing.
	 */
	private static function get_autoloader_error_message(): string {
		return sprintf(
			/* translators: %s: The plugin name. */
			__( '%s: The Composer autoloader was not found. If you installed the plugin from the GitHub source code, make sure to run `composer install`.', 'onemedia' ),
			esc_html( 'OneMedia' )
		);
	}
}

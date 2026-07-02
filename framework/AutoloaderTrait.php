<?php
/**
 * Autoloader Trait for WordPress plugins.
 *
 * Wraps the Composer autoloader to provide graceful failure if it is missing.
 *
 * @package OneMedia;
 */

declare( strict_types = 1 );

namespace OneMedia\Framework;

/**
 * Class - AutoloaderTrait
 */
trait AutoloaderTrait {
	/**
	 * The Error message to display when the autoloader errors.
	 *
	 * We stick it in a function, so it's available to `missing_autoloader_notice()` without prop drilling into the hook.
	 */
	abstract private static function get_autoloader_error_message(): string;

	/**
	 * Track loaded status.
	 *
	 * @var bool
	 */
	private static bool $is_loaded = false;

	/**
	 * Track loaded files.
	 *
	 * @var array<string, bool>
	 */
	private static array $loaded_files = [];

	/**
	 * Attempts to load the autoloader file, if it exists.
	 *
	 * @param string $autoloader_file The path to the autoloader file.
	 *
	 * @return bool Whether the autoloader was successfully loaded.
	 */
	private static function require_autoloader( string $autoloader_file ): bool {
		if ( ! self::$is_loaded ) {
			self::$loaded_files = [];
		}

		if ( isset( self::$loaded_files[ $autoloader_file ] ) ) {
			return self::$loaded_files[ $autoloader_file ];
		}

		if ( ! is_readable( $autoloader_file ) ) {
			self::missing_autoloader_notice();
			return false;
		}

		self::$loaded_files[ $autoloader_file ] = (bool) require_once $autoloader_file; // phpcs:ignore WordPressVIPMinimum.Files.IncludingFile.UsingVariable -- Autoloader is a Composer file.
		if ( self::$loaded_files[ $autoloader_file ] ) {
			self::$is_loaded = true;
		}

		return self::$loaded_files[ $autoloader_file ];
	}

	/**
	 * Displays a notice if the autoloader is missing.
	 */
	private static function missing_autoloader_notice(): void {
		$hooks = [
			'admin_notices',
			'network_admin_notices',
		];

		foreach ( $hooks as $hook ) {
			add_action(
				$hook,
				static function (): void {
					$error_message = self::get_autoloader_error_message();
					_doing_it_wrong( self::class, esc_html( $error_message ), '0.0.1' );

					// Display the error notice in the admin.
					wp_admin_notice(
						esc_html( $error_message ),
						[
							'type'    => 'error',
							'dismiss' => false,
						]
					);
				}
			);
		}
	}
}

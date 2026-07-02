<?php
/**
 * Enqueue assets for OneMedia.
 *
 * @package OneMedia
 */

declare( strict_types = 1 );

namespace OneMedia\Modules\Core;

use OneMedia\Framework\AssetLoaderTrait;
use OneMedia\Framework\Contracts\Interfaces\Registrable;
use OneMedia\Modules\MediaSharing\Attachment;
use OneMedia\Modules\Settings\Settings;
use OneMedia\Utils;

/**
 * Class Assets
 */
final class Assets implements Registrable {
	use AssetLoaderTrait;

	/**
	 * The relative path to the built assets directory.
	 * No preceding or trailing slashes.
	 */
	private const ASSETS_DIR = 'build';

	/**
	 * Prefix for all asset handles.
	 */
	private const PREFIX = 'onemedia-';

	/**
	 * Asset handles
	 */
	public const ADMIN_STYLES_HANDLE             = self::PREFIX . 'admin';
	public const SETTINGS_SCRIPT_HANDLE          = self::PREFIX . 'settings';
	public const ONBOARDING_SCRIPT_HANDLE        = self::PREFIX . 'onboarding';
	public const MEDIA_SHARING_SCRIPT_HANDLE     = self::PREFIX . 'media-sharing';
	public const MAIN_STYLE_HANDLE               = self::PREFIX . 'main';
	public const MEDIA_FRAME_SCRIPT_HANDLE       = self::PREFIX . 'media-frame';
	public const MEDIA_SYNC_FILTER_SCRIPT_HANDLE = self::PREFIX . 'media-sync-filter';
	public const MEDIA_TAXONOMY_STYLE_HANDLE     = self::PREFIX . 'media-taxonomy';

	/**
	 * Localized data for scripts.
	 *
	 * @var array<string,mixed>
	 */
	private static array $localized_data;

	/**
	 * Prepare localized data.
	 *
	 * @return array<string, mixed> Localized data passed to JavaScript.
	 */
	public static function get_localized_data(): array {
		if ( empty( self::$localized_data ) ) {
			self::$localized_data = [
				'restUrl'             => esc_url( home_url( '/wp-json' ) ),
				'restNonce'           => wp_create_nonce( 'wp_rest' ),
				'apiKey'              => Settings::get_api_key(),
				'settingsLink'        => esc_url( admin_url( 'admin.php?page=onemedia-settings' ) ),
				'siteType'            => Settings::get_site_type(),
				'siteName'            => get_bloginfo( 'name' ),
				'ajaxUrl'             => admin_url( 'admin-ajax.php' ),
				'uploadNonce'         => wp_create_nonce( 'onemedia_upload_media' ),
				'allowedMimeTypesMap' => Utils::get_supported_mime_types(),
				'mediaSyncNonce'      => wp_create_nonce( 'onemedia_check_sync_status' ),
				'allLabel'            => __( 'All media', 'onemedia' ),
				'syncLabel'           => __( 'Synced', 'onemedia' ),
				'notSyncLabel'        => __( 'Not Synced', 'onemedia' ),
				'filterLabel'         => __( 'Sync Status', 'onemedia' ),
				'syncStatus'          => Attachment::SYNC_STATUS_POSTMETA_KEY,
			];
		}

		return self::$localized_data;
	}

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->plugin_dir = (string) ONEMEDIA_DIR;
		$this->plugin_url = (string) ONEMEDIA_URL;
		$this->assets_dir = self::ASSETS_DIR;
	}

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'admin_enqueue_scripts', [ $this, 'register_assets' ], 20 );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_scripts' ] );

		// Add defer attribute to certain plugin bundles to improve admin load performance.
		add_filter( 'script_loader_tag', [ $this, 'defer_scripts' ], 10, 2 );
	}

	/**
	 * Register admin assets to WordPress.
	 *
	 * Assets are registered once centrally, and enqueued in the modules that need them.
	 */
	public function register_assets(): void {
		// Register scripts related to media sharing page.
		$this->register_script( self::MEDIA_SHARING_SCRIPT_HANDLE, 'media-sharing' );
		$this->register_style( self::MAIN_STYLE_HANDLE, 'main' );
		$this->register_script( self::MEDIA_FRAME_SCRIPT_HANDLE, 'media-frame' );

		// Register scripts related to media library.
		$this->register_script( self::MEDIA_SYNC_FILTER_SCRIPT_HANDLE, 'media-sync-filter' );
		$this->register_style( self::MEDIA_TAXONOMY_STYLE_HANDLE, 'media-taxonomy', );

		$this->register_script( self::SETTINGS_SCRIPT_HANDLE, 'settings' );
		$this->register_style( self::SETTINGS_SCRIPT_HANDLE, 'settings', [ 'wp-components' ] );

		$this->register_script( self::ONBOARDING_SCRIPT_HANDLE, 'onboarding' );
		$this->register_style( self::ONBOARDING_SCRIPT_HANDLE, 'onboarding', [ 'wp-components' ] );

		$this->register_style( self::ADMIN_STYLES_HANDLE, 'admin', [ 'wp-components' ] );
	}

	/**
	 * Add scripts and styles to the page.
	 */
	public function enqueue_scripts(): void {
		// @todo Only enqueue on OneMedia admin pages.
		wp_enqueue_style( self::ADMIN_STYLES_HANDLE );
	}

	/**
	 * Add defer attribute to certain plugin bundle scripts to improve loading performance.
	 *
	 * @param string $tag    The script tag.
	 * @param string $handle The script handle.
	 *
	 * @return string Modified script tag.
	 */
	public function defer_scripts( string $tag, string $handle ): string {
		$defer_handles = [
			self::SETTINGS_SCRIPT_HANDLE,
		];

		// Bail if we don't need to defer.
		if ( ! in_array( $handle, $defer_handles, true ) || false !== strpos( $tag, ' defer' ) ) {
			return $tag;
		}

		return str_replace( ' src', ' defer src', $tag );
	}
}

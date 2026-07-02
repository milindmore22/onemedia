<?php
/**
 * Handles efficient plugin template loading (and overloading).
 *
 * @package OneMedia
 */

declare( strict_types = 1 );

namespace OneMedia\Core;

use OneMedia\Framework\Contracts\Traits\Singleton;
use OneMedia\Framework\TemplateLoaderTrait;

/**
 * Class Templates
 */
final class Templates {
	use Singleton;
	use TemplateLoaderTrait {
		TemplateLoaderTrait::get_template_part as trait_get_template_part;
	}

	/**
	 * The hook prefix for all filters and actions in this trait.
	 */
	private const HOOK_PREFIX = 'onemedia';

	/**
	 * The relative template dir.
	 */
	private const TEMPLATE_DIR = 'templates';

	/**
	 * The theme dir for template overrides
	 */
	private const TEMPLATE_THEME_DIR = 'onemedia';

	/**
	 * {@inheritDoc}
	 */
	protected function __construct() {
		$this->hook_prefix        = self::HOOK_PREFIX;
		$this->template_theme_dir = self::TEMPLATE_THEME_DIR;
		$this->template_dir       = ONEMEDIA_DIR . self::TEMPLATE_DIR;
	}

	/**
	 * Retrieve or output a template part.
	 *
	 * Wrapper around the trait method to provide a static interface across the plugin.
	 *
	 * @see TemplateLoaderTrait::get_template_part() for details and usage.
	 *
	 * @param string               $slug The slug name for the generic template.
	 * @param string|null          $name The name of the specialized template.
	 * @param array<string, mixed> $args Optional. Arguments to pass to the template.
	 * @param bool                 $load Whether to load the template immediately or just return the path.
	 * @return string|false The template path if found, or false if not found.
	 */
	public static function get_template_part( string $slug, ?string $name = null, array $args = [], bool $load = true ): string|false {
		return self::get_instance()->trait_get_template_part( $slug, $name, $args, $load );
	}

	/**
	 * Return template content as a string.
	 *
	 * @param string               $slug Template path.
	 * @param string|null          $name Optional. Template variation name.
	 * @param array<string, mixed> $args Optional. Data to pass to the template.
	 * @return string Template markup.
	 */
	public static function get_template_content( string $slug, ?string $name = null, array $args = [] ): string {
		ob_start();
		self::get_template_part( $slug, $name, $args, true );
		return ob_get_clean() ?: '';
	}
}

<?php

/**
 * Class Icons
 *
 * Font Awesome icons of the menu as inline SVG: the Font Awesome stylesheet and web fonts
 * are not needed on the site. The paths come from vendors/fontawesome/svg-icons.json
 * (built by vendors/fontawesome/build-svg-icons.py); the icons used by the menus are kept
 * in a small option, so the large file is read only for an icon that is not cached yet.
 *
 * @package    WowPlugin
 * @subpackage Publish
 * @author     Dmytro Lobov <dev@wow-company.com>, Wow-Company
 * @copyright  2024 Dmytro Lobov
 * @license    GPL-2.0+
 */

namespace FloatMenuLite\Publish;

use FloatMenuLite\WOWP_Plugin;

defined( 'ABSPATH' ) || exit;

class Icons {

	private const FAMILIES = [
		'fa'         => 'solid',
		'fas'        => 'solid',
		'fa-solid'   => 'solid',
		'far'        => 'regular',
		'fa-regular' => 'regular',
		'fab'        => 'brands',
		'fa-brands'  => 'brands',
	];

	// Icons kept in the cache; a larger cache is started again with the icons of the current page.
	private const LIMIT = 200;

	private static ?array $map = null;
	private static ?array $cache = null;
	private static array $used = [];
	private static bool $changed = false;

	public static function enabled(): bool {
		return (bool) apply_filters( WOWP_Plugin::PREFIX . '_svg_icons', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound
	}

	/**
	 * Inline SVG for Font Awesome classes ('fas fa-house'), or '' when the icon is not known.
	 */
	public static function svg( string $classes ): string {
		$key = strtolower( trim( preg_replace( '/\s+/', ' ', $classes ) ) );

		if ( $key === '' || ! self::enabled() ) {
			return '';
		}

		$cache              = self::cache();
		self::$used[ $key ] = true;
		if ( array_key_exists( $key, $cache['icons'] ) ) {
			return $cache['icons'][ $key ];
		}

		$svg                          = self::build( $key );
		self::$cache['icons'][ $key ] = $svg;
		self::save_later();

		return $svg;
	}

	/**
	 * Classes of the icon that are not of Font Awesome ('fas fa-house my-icon' - 'my-icon'): kept on the wrapper of the SVG.
	 */
	public static function extra_classes( string $classes ): string {
		$tokens = preg_split( '/\s+/', trim( $classes ), - 1, PREG_SPLIT_NO_EMPTY );
		$extra  = array_filter( $tokens, static function ( $token ) {
			$token = strtolower( $token );

			return ! isset( self::FAMILIES[ $token ] ) && strpos( $token, 'fa-' ) !== 0;
		} );

		return implode( ' ', $extra );
	}

	/**
	 * The cache is saved once, at the end of the request. The live preview does not change it:
	 * every class typed in the editor would be kept.
	 */
	private static function save_later(): void {
		if ( self::$changed || Maker::$preview ) {
			return;
		}

		self::$changed = true;
		add_action( 'shutdown', [ __CLASS__, 'save' ] );
	}

	public static function save(): void {
		$cache = self::$cache;
		if ( ! is_array( $cache ) ) {
			return;
		}

		if ( count( $cache['icons'] ) > self::LIMIT ) {
			$cache['icons'] = array_intersect_key( $cache['icons'], self::$used );
		}

		// Not autoloaded: it is read only on the pages with a menu.
		update_option( self::option(), $cache, false );
	}

	/**
	 * Whether the Font Awesome stylesheet is still needed for the menu.
	 */
	public static function needs_font( array $param ): bool {
		// The site loads Font Awesome itself.
		if ( ! empty( $param['fontawesome'] ) ) {
			return false;
		}

		if ( ! self::enabled() ) {
			return true;
		}

		$menu  = $param['menu_1'] ?? [];
		$count = ! empty( $menu['item_type'] ) && is_array( $menu['item_type'] ) ? count( $menu['item_type'] ) : 0;

		for ( $i = 0; $i < $count; $i ++ ) {
			$type = $menu['icon_type'][ $i ] ?? 'icon';

			if ( $type === 'icon' && ! empty( $menu['item_icon'][ $i ] ) && self::svg( $menu['item_icon'][ $i ] ) === '' ) {
				return true;
			}

			if ( $type === 'class' && self::is_font_awesome( $menu['icon_class'][ $i ] ?? '' ) && self::svg( $menu['icon_class'][ $i ] ) === '' ) {
				return true;
			}

			// Font Awesome markup in the text of a popup or of the extra text.
			foreach ( [ 'popupcontent', 'item_text' ] as $field ) {
				if ( ! empty( $menu[ $field ][ $i ] ) && preg_match( '/class\s*=\s*["\'][^"\']*\bfa[srb]?\b|\bfa-[a-z]/i', (string) $menu[ $field ][ $i ] ) ) {
					return true;
				}
			}
		}

		return false;
	}

	public static function is_font_awesome( string $classes ): bool {
		return (bool) preg_match( '/(^|\s)(fa|fas|far|fab|fa-solid|fa-regular|fa-brands)(\s|$)/i', $classes );
	}

	private static function build( string $classes ): string {
		$tokens = explode( ' ', $classes );
		$family = '';
		$name   = '';

		foreach ( $tokens as $token ) {
			if ( isset( self::FAMILIES[ $token ] ) ) {
				$family = self::FAMILIES[ $token ];
				continue;
			}

			// Animations, sizes, rotation etc. of Font Awesome itself: keep the font.
			if ( preg_match( '/^fa-(spin|spin-pulse|spin-reverse|pulse|beat|beat-fade|fade|bounce|flip|shake|rotate-\d+|rotate-by|flip-horizontal|flip-vertical|flip-both|xs|sm|lg|xl|2xs|2xl|\d+x|fw|width-auto|width-fixed|border|inverse|stack|stack-1x|stack-2x|pull-left|pull-right|pull-start|pull-end|li|ul|sharp|duotone|thin|light)$/', $token ) ) {
				return '';
			}

			if ( $name === '' && strpos( $token, 'fa-' ) === 0 ) {
				$name = substr( $token, 3 );
			}
		}

		$map = self::map();
		if ( $name === '' || empty( $map['names'][ $name ] ) ) {
			return '';
		}

		$code     = $map['names'][ $name ];
		$families = array_unique( array_filter( [ $family, 'solid', 'regular', 'brands' ] ) );

		foreach ( $families as $item ) {
			if ( isset( $map[ $item ][ $code ] ) ) {
				[ $width, $path ] = $map[ $item ][ $code ];

				// height="1em": the right size also without the stylesheet (e.g. an old cached one).
				return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . absint( $width ) . ' 512" height="1em" aria-hidden="true" focusable="false"><path fill="currentColor" d="' . esc_attr( $path ) . '"/></svg>';
			}
		}

		return '';
	}

	private static function map(): array {
		if ( self::$map === null ) {
			$file      = WOWP_Plugin::dir() . 'vendors/fontawesome/svg-icons.json';
			$data      = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			self::$map = is_array( $data ) ? $data : [];
		}

		return self::$map;
	}

	private static function cache(): array {
		if ( self::$cache === null ) {
			$cache   = get_option( self::option() );
			$version = self::version();

			self::$cache = is_array( $cache ) && ( $cache['version'] ?? '' ) === $version && is_array( $cache['icons'] ?? null )
				? $cache
				: [ 'version' => $version, 'icons' => [] ];
		}

		return self::$cache;
	}

	private static function option(): string {
		return WOWP_Plugin::PREFIX . '_svg_icons';
	}

	// The cache is rebuilt after an update of the plugin or of the icons file.
	// The size of the file, not its time: the same on all servers of a site.
	private static function version(): string {
		$file = WOWP_Plugin::dir() . 'vendors/fontawesome/svg-icons.json';

		return WOWP_Plugin::info( 'version' ) . '-' . ( is_readable( $file ) ? filesize( $file ) : 0 );
	}
}

<?php

/**
 * Class WOWP_Admin
 *
 * The main admin class responsible for initializing the admin functionality of the plugin.
 *
 * @package    FloatMenuLite
 * @subpackage Admin
 * @author     Dmytro Lobov <dev@wow-company.com>, Wow-Company
 * @copyright  2024 Dmytro Lobov
 * @license    GPL-2.0+
 */

namespace FloatMenuLite;

use FloatMenuLite\Admin\AdminActions;
use FloatMenuLite\Admin\Dashboard;
use FloatMenuLite\Admin\Demo;
use FloatMenuLite\Admin\Preview;
use FloatMenuLite\Admin\Settings;

defined( 'ABSPATH' ) || exit;

class WOWP_Admin {
	public function __construct() {
		Dashboard::init();
		AdminActions::init();
		Demo::init();
		Preview::init();

		add_action( 'wp_ajax_' . WOWP_Plugin::PREFIX . '_ajax_settings', [ Settings::class, 'save_item' ] );
		add_action( WOWP_Plugin::PREFIX . '_admin_header_links', [ $this, 'plugin_links' ] );
		add_action( WOWP_Plugin::PREFIX . '_admin_header_links', [ $this, 'extensions_promo' ], 20 );
		add_filter( WOWP_Plugin::PREFIX . '_save_settings', [ $this, 'save_settings' ] );
		add_action( WOWP_Plugin::PREFIX . '_admin_load_assets', [ $this, 'load_assets' ] );
	}

	public function plugin_links(): void {
		// The links of the plugin: help first, the rating last. A link without a URL in the plugin header is not shown.
		$links = [
			'docs'    => __( 'Documentation', 'float-menu' ),
			'change'  => __( 'Changelog', 'float-menu' ),
			'support' => __( 'Support', 'float-menu' ),
			'rating'  => __( 'Rate us', 'float-menu' ),
		];

		echo '<div class="wpie-links">';

		foreach ( $links as $slug => $title ) {
			$link = WOWP_Plugin::info( $slug );
			if ( empty( $link ) ) {
				continue;
			}

			$star = $slug === 'rating' ? '<span class="wowp-link-star" aria-hidden="true">★</span>' : '';
			echo '<a href="' . esc_url( $link ) . '" class="wowp-link-' . esc_attr( $slug ) . '" target="_blank" rel="noopener">' . $star . esc_html( $title ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $star is a fixed string.
			     . '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'float-menu' ) . '</span></a>';
		}

		echo '</div>';
	}

	/**
	 * Our SEO extensions on the right of the header. The links lead to the store of the browser in use:
	 * Firefox Add-ons in Firefox, the Chrome Web Store in the others.
	 */
	public function extensions_promo(): void {
		$is_firefox = ! empty( $GLOBALS['is_gecko'] ); // Set by WordPress from the user agent: Firefox.
		$store      = $is_firefox ? 'firefox' : 'chrome';
		$label      = $is_firefox ? __( 'SEO extensions for Firefox', 'float-menu' ) : __( 'SEO extensions for Chrome', 'float-menu' );
		$img_url    = WOWP_Plugin::url() . 'includes/assets/img/';

		// The visits from this header are counted by the stores.
		$utm = [
			'utm_source'   => 'wp-plugin',
			'utm_medium'   => 'admin',
			'utm_campaign' => WOWP_Plugin::SLUG,
		];

		$extensions = [
			[
				'name'    => 'Soft SEO',
				'icon'    => 'SoftSEO.png',
				'desc'    => __( 'SEO audit of any page', 'float-menu' ),
				'chrome'  => 'https://chromewebstore.google.com/detail/soft-seo/dfilfogoaanmpjjlifgkbjlolclpbgcf',
				'firefox' => 'https://addons.mozilla.org/firefox/addon/soft-seo/',
			],
			[
				'name'    => 'Soft SEO Lab',
				'icon'    => 'SoftSEOLab.png',
				'desc'    => __( 'Keyword and competitor research', 'float-menu' ),
				'chrome'  => 'https://chromewebstore.google.com/detail/soft-seo-lab/dfpcgfeomeidjnmfocaffbogpeknloij',
				'firefox' => 'https://addons.mozilla.org/firefox/addon/soft-seo-lab/',
			],
		];

		// phpcs:disable PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage
		?>
        <div class="wpie-extensions">
            <span class="wpie-extensions__label"><?php echo esc_html( $label ); ?></span>
			<?php foreach ( $extensions as $extension ) : ?>
                <a class="wpie-extensions__item" href="<?php echo esc_url( add_query_arg( $utm, $extension[ $store ] ) ); ?>" target="_blank" rel="noopener">
                    <img src="<?php echo esc_url( $img_url . $extension['icon'] ); ?>" width="32" height="32" alt="">
                    <span class="wpie-extensions__text">
                        <span class="wpie-extensions__name"><?php echo esc_html( $extension['name'] ); ?></span>
                        <span class="wpie-extensions__desc"><?php echo esc_html( $extension['desc'] ); ?></span>
                    </span>
                    <span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'float-menu' ); ?></span>
                </a>
			<?php endforeach; ?>
        </div>
		<?php
		// phpcs:enable
	}

	public function save_settings( $request ) {

		$param = ! empty( $request ) ? map_deep( wp_unslash( $request ), 'sanitize_text_field' ) : [];

		if ( isset( $request['menu_1']['item_text'] ) ) {
			$param['menu_1']['item_text'] = map_deep( wp_unslash( $request['menu_1']['item_text'] ), array(
				$this,
				'sanitize_text'
			) );
		}

		if ( isset( $request['menu_1']['popupcontent'] ) ) {
			$param['menu_1']['popupcontent'] = map_deep( wp_unslash( $request['menu_1']['popupcontent'] ), array(
				$this,
				'sanitize_text'
			) );
		}

		if ( isset( $request['menu_1']['item_link'] ) ) {
			$param['menu_1']['item_link'] = map_deep( wp_unslash( $request['menu_1']['item_link'] ), array($this, 'sanitize_link') );
		}

		if ( isset( $request['link'] ) ) {
			$param['link'] = $this->sanitize_link( wp_unslash( $request['link'] ) );
		}

		return $param;
	}

	public function sanitize_text( $text ): string {
		return wp_kses_post( wp_unslash( $text ) );
	}

	public function sanitize_tooltip( $text ): string {
		return sanitize_text_field( wp_unslash( $text ) );
	}

	public function sanitize_link( $link ) {
		if ( wp_http_validate_url( $link ) ) {
			return esc_url_raw( $link );
		}
		return sanitize_text_field(  $link  );
	}


	public function load_assets(): void {

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
		wp_enqueue_script( 'jquery-ui-sortable' );
		wp_enqueue_editor();
		wp_enqueue_media();

		$handle     = WOWP_Plugin::SLUG;
		$version    = WOWP_Plugin::info( 'version' );
		$url_assets = WOWP_Plugin::url() . 'vendors/';

		$url_fontawesome = $url_assets . 'fontawesome/css/all.min.css';
		wp_enqueue_style( $handle . '-fontawesome', $url_fontawesome, null, '7.1' );

		$fonticonpicker_js = $url_assets . 'fonticonpicker/js/jquery.fonticonpicker.js';
		wp_enqueue_script( $handle . '-fonticonpicker', $fonticonpicker_js, array( 'jquery' ), $version, true );

		$fonticonpicker_css = $url_assets . 'fonticonpicker/css/base/jquery.fonticonpicker.css';
		wp_enqueue_style( $handle . '-fonticonpicker', $fonticonpicker_css, null, $version );

		$fonticonpicker_dark_css = $url_assets . 'fonticonpicker/css/themes/dark-grey-theme/jquery.fonticonpicker.darkgrey.css';
		wp_enqueue_style( $handle . '-fonticonpicker-darkgrey', $fonticonpicker_dark_css, null, $version );

	}

}
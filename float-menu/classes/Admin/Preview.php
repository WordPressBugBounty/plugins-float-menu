<?php

/**
 * Class Preview
 *
 * Live preview of the menu in the editor: renders the menu from the current (unsaved) settings.
 *
 * @package    WowPlugin
 * @subpackage Admin
 * @author     Dmytro Lobov <dev@wow-company.com>, Wow-Company
 * @copyright  2024 Dmytro Lobov
 * @license    GPL-2.0+
 */

namespace FloatMenuLite\Admin;

defined( 'ABSPATH' ) || exit;

use FloatMenuLite\Publish\Maker;
use FloatMenuLite\WOWP_Plugin;

class Preview {

	public static function init(): void {
		add_action( 'wp_ajax_' . WOWP_Plugin::PREFIX . '_preview', [ __CLASS__, 'render' ] );
	}

	public static function render(): void {
		$request = json_decode( file_get_contents( 'php://input' ), true );

		if ( ! is_array( $request ) || ! isset( $request['security'] ) || ! wp_verify_nonce( $request['security'], WOWP_Plugin::PREFIX . '_settings' ) ) {
			wp_send_json_error( [ 'message' => 'Invalid nonce' ], 400 );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => 'Forbidden' ], 403 );
		}

		$info  = isset( $request['info'] ) && is_array( $request['info'] ) ? $request['info'] : [];
		$param = isset( $info['param'] ) && is_array( $info['param'] ) ? $info['param'] : [];

		// The same sanitizing as on save.
		$param = apply_filters( WOWP_Plugin::PREFIX . '_save_settings', $param ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound
		$id    = ! empty( $info['tool_id'] ) ? absint( $info['tool_id'] ) : 0;

		Maker::$preview = true;
		$html           = ( new Maker( $id, $param ) )->init();
		Maker::$preview = false;

		wp_send_json_success( [ 'html' => $html ] );
	}

	/**
	 * Settings for the preview script in the editor.
	 */
	public static function script_data(): array {
		// The same files as on the site (public/class-wowp-public.php).
		$min    = '.min';
		$assets = apply_filters( WOWP_Plugin::PREFIX . '_frontend_assets', WOWP_Plugin::url() . 'public/assets/' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound

		return [
			'action' => WOWP_Plugin::PREFIX . '_preview',
			'css'    => [
				WOWP_Plugin::url() . 'vendors/fontawesome/css/all.min.css?ver=7.1',
				$assets . 'css/style' . $min . '.css?ver=' . rawurlencode( WOWP_Plugin::asset_version( $assets . 'css/style' . $min . '.css' ) ),
			],
			'js'     => [
				$assets . 'js/floatMenu' . $min . '.js?ver=' . rawurlencode( WOWP_Plugin::asset_version( $assets . 'js/floatMenu' . $min . '.js' ) ),
			],
			'i18n'   => [
				'title'    => __( 'Live Preview', 'float-menu' ),
				'show'     => __( 'Preview', 'float-menu' ),
				'hide'     => __( 'Hide preview', 'float-menu' ),
				'desktop'  => __( 'Desktop', 'float-menu' ),
				'mobile'   => __( 'Mobile', 'float-menu' ),
				'refresh'  => __( 'Refresh', 'float-menu' ),
				'note'     => __( 'All items are shown. Display rules apply on the site only.', 'float-menu' ),
				'disabled' => __( 'Links and actions are disabled in the preview.', 'float-menu' ),
				'error'    => __( 'The preview could not be updated.', 'float-menu' ),
				'empty'    => __( 'Add an item to see the menu.', 'float-menu' ),
			],
		];
	}
}

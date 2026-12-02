<?php

use FloatMenuLite\WOWP_Plugin;

defined( 'ABSPATH' ) || exit;

$args = [
	'rules' => [
		'title' => __( 'Display Rules', 'float-menu' ),
		'icon'  => 'wpie_icon-roadmap',
		'desc'  => __( 'Everywhere: on all pages of the site. Shortcode: only where the shortcode is placed. Rules by page types, posts, categories, tags, WooCommerce pages, visitors and schedule are available in Float Menu Pro.', 'float-menu' ),
		[
			'show' => [
				'type'  => 'select',
				'title' => __( 'Display', 'float-menu' ),
				'val'   => 'everywhere',
				'atts'  => [
					'general_start' => __( 'General', 'float-menu' ),
					'shortcode'     => __( 'Shortcode', 'float-menu' ),
					'everywhere'    => __( 'Everywhere', 'float-menu' ),
					'general_end'   => __( 'General', 'float-menu' ),
				],
			],
		],
	],

	'responsive' => [
		'title' => __( 'Devices & Screen Size', 'float-menu' ),
		'icon'  => 'wpie_icon-laptop-mobile',
		'desc'  => __( 'The screen width is checked in the browser, so it works with page caching.', 'float-menu' ),
		[
			'mobile' => [
				'type'  => 'number',
				'title' => [
					'label'   => __( 'Hide below', 'float-menu' ),
					'name'    => 'mobile_on',
					'toggle'  => true,
					'tooltip' => __( 'The menu is hidden on screens up to this width.', 'float-menu' ),
				],
				'val'   => 480,
				'addon' => 'px',
			],

			'desktop' => [
				'type'  => 'number',
				'title' => [
					'label'   => __( 'Hide above', 'float-menu' ),
					'name'    => 'desktop_on',
					'toggle'  => true,
					'tooltip' => __( 'The menu is hidden on screens from this width.', 'float-menu' ),
				],
				'val'   => 1024,
				'addon' => 'px'
			],
		],
	],

	'other' => [
		'title' => __( 'Assets', 'float-menu' ),
		'icon'  => 'wpie_icon-gear',
		[
			'fontawesome' => [
				'type'    => 'checkbox',
				'title'   => __( 'Font Awesome', 'float-menu' ),
				'val'     => 0,
				'label'   => __( "Don't load", 'float-menu' ),
				'tooltip' => __( 'Icons are inline SVG; the Font Awesome stylesheet is loaded only when a menu still needs it. Switch this on if your theme already loads Font Awesome.', 'float-menu' ),
			],
		],
	],

];

$args = apply_filters( WOWP_Plugin::PREFIX . '_rules_options', $args );

$data = [
	'args' => $args,
	'opt'  => [],
];

foreach ( $args as $i => $group ) {

	if ( is_array( $group ) ) {

		foreach ( $group as $k => $v ) {

			if ( is_array( $v ) ) {
				foreach ( $v as $key => $val ) {
					$data['opt'][ $key ] = $val;
				}
			}
		}
	}
}

return $data;

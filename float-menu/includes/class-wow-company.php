<?php
/**
 * Class Wow_Company
 *
 * The 'Wow Plugins' menu and its page with the plugins, themes, Mac apps, browser extensions and websites of Wow-Company.
 * Every plugin of Wow-Company has a copy of this class: the first one loaded is used,
 * so the copies are kept the same in all plugins.
 *
 * @package    WowPlugin
 * @subpackage General
 * @author     Dmytro Lobov <dev@wow-company.com>, Wow-Company
 * @copyright  2024 Dmytro Lobov
 * @license    GPL-2.0+
 */


defined( 'ABSPATH' ) || exit;

final class Wow_Company {

	private const SLUG = 'wow-company';

	public function __construct() {
		add_action( 'admin_menu', [ $this, 'add_menu' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'assets' ] );
	}

	public function add_menu(): void {
		$page_title = __( 'WordPress plugins from Wow-Company', 'float-menu' );

		add_menu_page( $page_title, __( 'Wow Plugins', 'float-menu' ), 'manage_options', self::SLUG, [ $this, 'welcome_page' ], self::icon() );
		add_submenu_page( self::SLUG, $page_title, __( 'All Products', 'float-menu' ), 'manage_options', self::SLUG );
	}

	public function welcome_page(): void {
		require_once plugin_dir_path( __FILE__ ) . 'page-welcome.php';
	}

	public function assets( $hook ): void {
		// A line in the menu between the page of Wow-Company and the plugins.
		wp_register_style( 'wow-company-menu', false, [], '1.1' );
		wp_enqueue_style( 'wow-company-menu' );
		wp_add_inline_style( 'wow-company-menu', '#adminmenu #toplevel_page_wow-company .wp-submenu li.wp-first-item{margin-bottom:6px;padding-bottom:6px;border-bottom:1px solid rgba(240,246,252,.18)}' );

		if ( $hook === 'toplevel_page_' . self::SLUG ) {
			$file = plugin_dir_path( __FILE__ ) . 'assets/css/style.css';
			wp_enqueue_style( 'wow-company-page', plugin_dir_url( __FILE__ ) . 'assets/css/style.css', [], is_readable( $file ) ? (string) filemtime( $file ) : '1.1' );
		}
	}

	private static function icon(): string {
		return 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTEycHgiIGhlaWdodD0iNTEycHgiIHZpZXdCb3g9IjAgMCA1MTIgNTEyIiB2ZXJzaW9uPSIxLjEiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiPgogICAgPHRpdGxlPldvdy1Mb2dvIDIgQ29weTwvdGl0bGU+CiAgICA8ZGVmcz4KICAgICAgICA8bGluZWFyR3JhZGllbnQgeDE9IjYuNDQ1NTMzNjMlIiB5MT0iODQuMTM4MTg4MSUiIHgyPSIxMDAlIiB5Mj0iMTguMjM1MzQyMiUiIGlkPSJsaW5lYXJHcmFkaWVudC0xIj4KICAgICAgICAgICAgPHN0b3Agc3RvcC1jb2xvcj0iI0U4NkUyQyIgb2Zmc2V0PSIwJSI+PC9zdG9wPgogICAgICAgICAgICA8c3RvcCBzdG9wLWNvbG9yPSIjRTg2RTJDIiBvZmZzZXQ9IjEwMCUiPjwvc3RvcD4KICAgICAgICA8L2xpbmVhckdyYWRpZW50PgogICAgPC9kZWZzPgogICAgPGcgaWQ9Ildvdy1Mb2dvLTItQ29weSIgc3Ryb2tlPSJub25lIiBzdHJva2Utd2lkdGg9IjEiIGZpbGw9Im5vbmUiIGZpbGwtcnVsZT0iZXZlbm9kZCIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIj4KICAgICAgICA8cGF0aCBkPSJNMjU2LDQ4MSBDMzgwLjI2NDA2OSw0ODEgNDgxLDM4MC4yNjQwNjkgNDgxLDI1NiBDNDgxLDEzMS43MzU5MzEgMzgwLjI2NDA2OSwzMSAyNTYsMzEgQzEzMS43MzU5MzEsMzEgMzEsMTMxLjczNTkzMSAzMSwyNTYgQzMxLDM4MC4yNjQwNjkgMTMxLjczNTkzMSw0ODEgMjU2LDQ4MSBaIiBpZD0iT3ZhbCIgc3Ryb2tlPSIjRTg2RTJDIiBzdHJva2Utd2lkdGg9IjQyIiBmaWxsLW9wYWNpdHk9IjAiIGZpbGw9IiNGMEY2RkMiIHN0cm9rZS1kYXNoYXJyYXk9IjEyNzUuNzUsOTk5OTkiIHRyYW5zZm9ybT0idHJhbnNsYXRlKDI1Ni4wMDAwMDAsIDI1Ni4wMDAwMDApIHJvdGF0ZSgtMTM3LjAwMDAwMCkgdHJhbnNsYXRlKC0yNTYuMDAwMDAwLCAtMjU2LjAwMDAwMCkgIj48L3BhdGg+CiAgICAgICAgPGcgaWQ9Ikdyb3VwIiB0cmFuc2Zvcm09InRyYW5zbGF0ZSgxMDUuNDU1MDg2LCA4My44NDk0NTIpIiBzdHJva2U9InVybCgjbGluZWFyR3JhZGllbnQtMSkiIHN0cm9rZS13aWR0aD0iNDgiPgogICAgICAgICAgICA8cGF0aCBkPSJNMC40MzMwMTI3MDIsMTI4LjUxNDE1NyBMMTAwLjQzMzAxMywzMDEuNzE5MjM4IE0xMDAuNDMzMDEzLDEyOC41MTQxNTcgTDIwMC40MzMwMTMsMzAxLjcxOTIzOCBNMzc3LjU0NDkxNCwwLjE1MDU0NzUwMyBMMjAyLjI1NTcwNywzMDEuNzgwNDg5IiBpZD0iQ29tYmluZWQtU2hhcGUiPjwvcGF0aD4KICAgICAgICA8L2c+CiAgICA8L2c+Cjwvc3ZnPg==';

	}

}

new Wow_Company;

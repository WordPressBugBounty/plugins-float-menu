<?php

namespace FloatMenuLite\Admin;

defined( 'ABSPATH' ) || exit;

use FloatMenuLite\Update\UpdateDB;
use FloatMenuLite\WOWP_Plugin;

class Demo {

	public static function init() {
		add_action( WOWP_Plugin::PREFIX . '_admin_after_button', [ __CLASS__, 'demo_button' ] );
		add_action( 'wp_ajax_' . WOWP_Plugin::PREFIX . '_upload_demo', [ __CLASS__, 'upload_demo' ] );
		add_action( 'wp_ajax_' . WOWP_Plugin::PREFIX . '_templates_preview', [ __CLASS__, 'templates_preview' ] );
	}

	/**
	 * Templates: file name => name, category, short description, demo page.
	 * 'device' => 'mobile' shows the preview on a phone screen. The templates with '_pro' need Float Menu Pro:
	 * their previews are rendered by the Pro version (admin/demo/pro-previews.json).
	 */
	public static function templates(): array {
		return [
			'Simple-Floating-Menu' => [
				'name'     => __( 'Simple Floating Menu', 'float-menu' ),
				'category' => 'contact',
				'desc'     => __( 'Home, email and phone in a compact bar.', 'float-menu' ),
				'link'     => 'https://lite.wow-estore.com/float-menu/',
			],
			'Social-Media-Menu' => [
				'name'     => __( 'Social Media Menu', 'float-menu' ),
				'category' => 'social',
				'desc'     => __( 'Links to your social profiles.', 'float-menu' ),
				'link'     => 'https://lite.wow-estore.com/float-menu/',
			],
			'Navigation-Menu' => [
				'name'     => __( 'Navigation Menu', 'float-menu' ),
				'category' => 'navigation',
				'desc'     => __( 'Links to the main pages of the site.', 'float-menu' ),
				'link'     => 'https://lite.wow-estore.com/float-menu/',
			],
			'Quick-Actions-Menu' => [
				'name'     => __( 'Quick Actions Menu', 'float-menu' ),
				'category' => 'tools',
				'desc'     => __( 'Quick links to the pages your visitors need most.', 'float-menu' ),
				'link'     => 'https://lite.wow-estore.com/float-menu/',
				'in'       => 1,
			],
			'Ask-AI_pro' => [
				'name'     => __( 'Ask AI: Summarize the Page', 'float-menu' ),
				'category' => 'tools',
				'desc'     => __( 'Visitors summarize the page in ChatGPT, Claude, Gemini or Perplexity.', 'float-menu' ),
				'link'     => '',
			],
			'article-tools_pro' => [
				'name'     => __( 'Article Tools', 'float-menu' ),
				'category' => 'tools',
				'desc'     => __( 'Summarize with AI, share, copy the link, print and back to top.', 'float-menu' ),
				'link'     => '',
			],
			'local-business_pro' => [
				'name'     => __( 'Local Business Contact', 'float-menu' ),
				'category' => 'contact',
				'desc'     => __( 'Call (on phones, during opening hours), WhatsApp, email and directions.', 'float-menu' ),
				'link'     => '',
			],
			'mobile-bottom-bar_pro' => [
				'name'     => __( 'Mobile Bottom Bar', 'float-menu' ),
				'category' => 'navigation',
				'desc'     => __( 'An app-like bar at the bottom of phones: Home, Shop, Cart, Account, Call.', 'float-menu' ),
				'link'     => '',
				'device'   => 'mobile',
			],
			'shop-actions_pro' => [
				'name'     => __( 'Shop Quick Actions', 'float-menu' ),
				'category' => 'shop',
				'desc'     => __( 'Cart, account, wishlist, product search and support.', 'float-menu' ),
				'link'     => '',
			],
			'weekend-promo_pro' => [
				'name'     => __( 'Weekend Promo', 'float-menu' ),
				'category' => 'shop',
				'desc'     => __( 'A discount button with a popup, shown on weekends only.', 'float-menu' ),
				'link'     => '',
			],
			'share-modern_pro' => [
				'name'     => __( 'Share', 'float-menu' ),
				'category' => 'social',
				'desc'     => __( 'The share menu of the device, X, LinkedIn, Bluesky, Threads, WhatsApp and email.', 'float-menu' ),
				'link'     => '',
			],
			'Contact_pro' => [
				'name'     => __( 'Contact', 'float-menu' ),
				'category' => 'contact',
				'desc'     => __( 'Email, phone and a note with the opening hours.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/contact/',
			],
			'Messaging_pro' => [
				'name'     => __( 'Messaging', 'float-menu' ),
				'category' => 'social',
				'desc'     => __( 'Share the page in WhatsApp, Telegram, Line, Teams or by email.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/share/',
			],
			'Save-Content_pro' => [
				'name'     => __( 'Save Content', 'float-menu' ),
				'category' => 'social',
				'desc'     => __( 'Save the page to Instapaper, Flipboard or Evernote.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/share/',
			],
			'horizontal-menu_pro' => [
				'name'     => __( 'Horizontal Menu', 'float-menu' ),
				'category' => 'navigation',
				'desc'     => __( 'A horizontal bar with text under the icons.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/horizontal-menu/',
			],
			'Scrolling_pro' => [
				'name'     => __( 'Scrolling', 'float-menu' ),
				'category' => 'navigation',
				'desc'     => __( 'Jump to the sections of a long page, to the top or to the bottom.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/scrolling/',
			],
			'Actions_pro' => [
				'name'     => __( 'Actions', 'float-menu' ),
				'category' => 'tools',
				'desc'     => __( 'Print, download, popup, email, phone and search.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/actions/',
			],
			'Translate_pro' => [
				'name'     => __( 'Translate', 'float-menu' ),
				'category' => 'tools',
				'desc'     => __( 'Translate the page into other languages with Google Translate.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/translate-page/',
			],
			'Show-After-Position_pro' => [
				'name'     => __( 'Show / Hide on Scroll', 'float-menu' ),
				'category' => 'styles',
				'desc'     => __( 'The menu appears after the page is scrolled. It can also hide on scroll: Settings > Show on Scroll & Timer.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/show-after-position/',
			],
			'Icon-with-Text_pro' => [
				'name'     => __( 'Icon with Text', 'float-menu' ),
				'category' => 'styles',
				'desc'     => __( 'Icons with a caption under them.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/icon-with-text/',
			],
			'Icon-animation_pro' => [
				'name'     => __( 'Icon Animations', 'float-menu' ),
				'category' => 'styles',
				'desc'     => __( 'Animated icons that draw attention.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/icon-animations/',
			],
			'menu-with-radius_pro' => [
				'name'     => __( 'Menu with Custom Radius', 'float-menu' ),
				'category' => 'styles',
				'desc'     => __( 'Custom corner radius for icons and labels.', 'float-menu' ),
				'link'     => 'https://demo.wow-estore.com/float-menu-pro/custom-border-radius/',
			],
		];
	}

	public static function categories(): array {
		return [
			'contact'    => __( 'Contact', 'float-menu' ),
			'social'     => __( 'Social & Share', 'float-menu' ),
			'navigation' => __( 'Navigation', 'float-menu' ),
			'tools'      => __( 'Tools & AI', 'float-menu' ),
			'shop'       => __( 'Shop', 'float-menu' ),
			'styles'     => __( 'Styles & Effects', 'float-menu' ),
		];
	}

	private static function template_path( string $file ): string {
		return WOWP_Plugin::dir() . 'admin/demo/' . sanitize_key( $file ) . '.json';
	}

	private static function is_available( string $file ): bool {
		return strpos( $file, '_pro' ) === false;
	}

	/**
	 * Previews of the Pro templates, rendered by Float Menu Pro.
	 */
	private static function pro_previews(): array {
		$file = WOWP_Plugin::dir() . 'admin/demo/pro-previews.json';
		$data = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		return is_array( $data ) ? $data : [];
	}

	public static function demo_button(): void {
		$demo = self::templates();


		?>

        <button type="button" class="button" data-wpie-templates>
			<?php esc_html_e( 'Templates', 'float-menu' ); ?>
        </button>

        <dialog id="demoUpload" class="wpie-dialog wpie-templates" aria-labelledby="wpie-templates-title"
                data-creating="<?php esc_attr_e( 'Creating…', 'float-menu' ); ?>"
                data-error="<?php esc_attr_e( 'The menu could not be created. Please try again.', 'float-menu' ); ?>"
                data-load-error="<?php esc_attr_e( 'The previews could not be loaded.', 'float-menu' ); ?>">
            <div class="wpie-templates__head">
                <div>
                    <h2 id="wpie-templates-title"><?php esc_html_e( 'Start from a template', 'float-menu' ); ?></h2>
                    <p><?php esc_html_e( 'A new menu is created from the template in test mode: only administrators see it until you set it to Live. Templates marked Pro need Float Menu Pro.', 'float-menu' ); ?></p>
                </div>
                <button type="button" class="wpie-dialog-close" data-wpie-templates-close
                        aria-label="<?php esc_attr_e( 'Close', 'float-menu' ); ?>">
                    <span class="wpie-icon wpie_icon-xmark" aria-hidden="true"></span>
                </button>
			<?php
			$categories = self::categories();
			$counts     = array_count_values( array_column( $demo, 'category' ) );
			?>
            <div class="wpie-templates__filters" role="group" aria-label="<?php esc_attr_e( 'Categories', 'float-menu' ); ?>">
                <button type="button" class="wpie-templates__filter" data-category="" aria-pressed="true">
					<?php esc_html_e( 'All', 'float-menu' ); ?> <span><?php echo absint( count( $demo ) ); ?></span>
                </button>
				<?php foreach ( $categories as $category => $category_name ) :
					if ( empty( $counts[ $category ] ) ) {
						continue;
					}
					?>
                    <button type="button" class="wpie-templates__filter" data-category="<?php echo esc_attr( $category ); ?>" aria-pressed="false">
						<?php echo esc_html( $category_name ); ?> <span><?php echo absint( $counts[ $category ] ); ?></span>
                    </button>
				<?php endforeach; ?>
            </div>
            </div>
            <p class="wpie-templates__status" role="status"></p>
            <div class="wpie-templates__grid">
				<?php foreach ( $demo as $file => $item ) :
					$file = strtolower( $file );
					?>
                    <article class="wpie-template" data-template="<?php echo esc_attr( $file ); ?>"
                             data-category="<?php echo esc_attr( $item['category'] ?? '' ); ?>"
                             data-device="<?php echo esc_attr( $item['device'] ?? 'desktop' ); ?>">
                        <div class="wpie-template__preview" aria-hidden="true"></div>
                        <div class="wpie-template__body">
                            <h3 class="wpie-template__name">
								<?php echo esc_html( trim( $item['name'] ) ); ?>
								<?php if ( ! self::is_available( $file ) ) : ?>
                                    <span class="wpie-template__badge"><?php esc_html_e( 'Pro', 'float-menu' ); ?></span>
								<?php endif; ?>
                            </h3>
							<?php if ( ! empty( $item['desc'] ) ) : ?>
                                <p class="wpie-template__desc"><?php echo esc_html( $item['desc'] ); ?></p>
							<?php endif; ?>
                            <div class="wpie-template__actions">
								<?php if ( self::is_available( $file ) ) : ?>
                                    <button type="button" class="button button-primary" data-menu="<?php echo esc_attr( $file ); ?>">
										<?php esc_html_e( 'Use template', 'float-menu' ); ?>
                                    </button>
								<?php else : ?>
                                    <a href="<?php echo esc_url( WOWP_Plugin::info( 'pro' ) ); ?>" class="button" target="_blank">
										<?php esc_html_e( 'Available in Pro', 'float-menu' ); ?>
                                    </a>
								<?php endif; ?>
								<?php if ( ! empty( $item['link'] ) ) : ?>
                                    <a href="<?php echo esc_url( $item['link'] ); ?>" class="wpie-template__demo" target="_blank" rel="noopener">
										<?php esc_html_e( 'Live demo', 'float-menu' ); ?>
                                        <span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'float-menu' ); ?></span>
                                    </a>
								<?php endif; ?>
                            </div>
                        </div>
                    </article>
				<?php endforeach; ?>
            </div>
        </dialog>

		<?php
	}

	public static function upload_demo(): void {
		$menu      = sanitize_key( $_POST['menu'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified below.
		$demo_path = self::template_path( $menu );
		$new_id    = 0;


		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );
		}

		if ( ! isset( $_POST['security'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['security'] ) ), WOWP_Plugin::PREFIX . '_settings' ) ) {
			wp_send_json_error( [ 'message' => 'Invalid nonce' ], 400 );
		}

		// The templates of Float Menu Pro are shown in the gallery, but cannot be used in the free version.
		if ( ! self::is_available( $menu ) ) {
			wp_send_json_error( [ 'message' => 'Available in Float Menu Pro' ], 403 );
		}

		if ( file_exists( $demo_path ) ) {
			$settings = wp_json_file_decode( $demo_path );
			$columns  = DBManager::get_columns();

			foreach ( $settings as $key => $val ) {
				$data    = [];
				$formats = [];

				foreach ( $columns as $column ) {
					$name = $column->Field;

					$data[ $name ] = ! empty( $val->$name ) ? $val->$name : '';

					if ( $name === 'id' || $name === 'status' || $name === 'mode' ) {
						$formats[] = '%d';
					} else {
						$formats[] = '%s';
					}
				}

				$index = array_search( 'id', array_keys( $data ), true );
				unset( $data['id'], $formats[ $index ] );
				$inserted = DBManager::insert( $data, array_values( $formats ) );
				if ( empty( $new_id ) && ! empty( $inserted ) ) {
					$new_id = absint( $inserted );
				}
			}
		}

		wp_send_json_success( [
			'path' => $demo_path,
			'id'   => $new_id,
			'edit' => $new_id ? admin_url( 'admin.php?page=' . WOWP_Plugin::SLUG . '&tab=settings&action=update&id=' . $new_id ) : '',
		] );
	}

	/**
	 * Live previews for the templates gallery: the menu of every template, rendered like on the site.
	 */
	public static function templates_preview(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => 'Permission denied' ], 403 );
		}

		if ( ! isset( $_POST['security'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['security'] ) ), WOWP_Plugin::PREFIX . '_settings' ) ) {
			wp_send_json_error( [ 'message' => 'Invalid nonce' ], 400 );
		}

		$previews = [];
		$number   = 0;
		$pro      = self::pro_previews();

		\FloatMenuLite\Publish\Maker::$preview = true;

		foreach ( array_keys( self::templates() ) as $file ) {
			$file = strtolower( $file );
			if ( ! self::is_available( $file ) ) {
				if ( ! empty( $pro[ $file ] ) && is_string( $pro[ $file ] ) ) {
					$previews[ $file ] = $pro[ $file ];
				}
				continue;
			}

			$path = self::template_path( $file );
			if ( ! file_exists( $path ) ) {
				continue;
			}

			$data  = wp_json_file_decode( $path );
			$param = ! empty( $data[0]->param ) && is_string( $data[0]->param ) ? unserialize( $data[0]->param, [ 'allowed_classes' => false ] ) : []; // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.serialize_unserialize -- bundled template files.
			if ( ! is_array( $param ) ) {
				continue;
			}

			$number ++;
			$previews[ $file ] = ( new \FloatMenuLite\Publish\Maker( 900000 + $number, $param ) )->init();
		}

		\FloatMenuLite\Publish\Maker::$preview = false;

		wp_send_json_success( [ 'templates' => $previews ] );
	}

}
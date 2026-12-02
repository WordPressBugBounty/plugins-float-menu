<?php
/**
 * Page Name: Upgrade to Pro
 *
 */

defined( 'ABSPATH' ) || exit;

use FloatMenuLite\WOWP_Plugin;

/*
 * Free vs Pro, by sections. A row: [ feature, free, pro, new in Pro 8.0 ].
 * true - included, false - not included, a string - what is included.
 */
$compare = [
	__( 'Editor', 'float-menu' )                  => [
		[ __( 'Live preview (desktop and mobile)', 'float-menu' ), true, true ],
		[ __( 'Templates with live previews', 'float-menu' ), '4', '22', true ],
		[ __( 'Status: Live, Test (administrators only), Off', 'float-menu' ), true, true ],
	],
	__( 'Menu Items', 'float-menu' )              => [
		[ __( 'Links, login, logout, registration, password recovery', 'float-menu' ), true, true ],
		[ __( 'Submenus', 'float-menu' ), false, true ],
		[ __( 'Ask AI: summarize the page in ChatGPT, Claude, Gemini, Perplexity and more', 'float-menu' ), false, true, true ],
		[ __( 'Share to 45 services, Bluesky and Threads included, and the share menu of the device', 'float-menu' ), false, true ],
		[ __( 'Translate the page', 'float-menu' ), false, true ],
		[ __( 'Popups', 'float-menu' ), false, true ],
		[ __( 'Search, email, phone', 'float-menu' ), false, true ],
		[ __( 'Scroll, smooth scroll, print, download, copy URL, bookmark', 'float-menu' ), false, true ],
		[ __( 'Next / previous post, media and browser navigation', 'float-menu' ), false, true ],
	],
	__( 'Icons & Design', 'float-menu' )          => [
		[ __( 'Font Awesome icons (inline SVG) and text', 'float-menu' ), true, true ],
		[ __( 'Image icons, emoji, icon classes', 'float-menu' ), false, true ],
		[ __( 'Icon animations, rotate, flip', 'float-menu' ), false, true ],
		[ __( 'Positions, shapes, sizes, horizontal menu', 'float-menu' ), true, true ],
		[ __( 'Menu colors and colors of each item', 'float-menu' ), true, true ],
		[ __( 'Label effects', 'float-menu' ), __( 'None, Fade', 'float-menu' ), __( 'Plus 5 slide effects', 'float-menu' ) ],
		[ __( 'Hold open, extra text, label fonts, custom border radius', 'float-menu' ), false, true ],
	],
	__( 'Display Rules & Targeting', 'float-menu' ) => [
		[ __( 'Everywhere, shortcode, screen size', 'float-menu' ), true, true ],
		[ __( 'Page types, posts, pages, categories, tags, custom post types and taxonomies', 'float-menu' ), false, true ],
		[ __( 'WooCommerce pages: shop, cart, checkout, my account', 'float-menu' ), false, true, true ],
		[ __( 'Traffic source: search engines, social networks, AI assistants, specific sites', 'float-menu' ), false, true, true ],
		[ __( 'New or returning visitors, page views, cookie, page URL', 'float-menu' ), false, true, true ],
		[ __( 'User roles, language, devices, browsers', 'float-menu' ), false, true ],
		[ __( 'Schedule, show on scroll, timer', 'float-menu' ), false, true ],
		[ __( 'Visibility of each item: device, users, days and hours', 'float-menu' ), false, true, true ],
		[ __( 'Works with page caching', 'float-menu' ), __( 'Screen size', 'float-menu' ), __( 'All visitor rules', 'float-menu' ) ],
	],
	__( 'Analytics & Support', 'float-menu' )     => [
		[ __( 'Click statistics', 'float-menu' ), false, true, true ],
		[ __( 'Google Analytics events', 'float-menu' ), false, true ],
		[ __( 'Support', 'float-menu' ), __( 'WordPress.org forum', 'float-menu' ), __( 'Priority support', 'float-menu' ) ],
	],
];

$compare_cell = static function ( $value ): string {
	if ( $value === true ) {
		return '<span class="dashicons dashicons-yes" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Included', 'float-menu' ) . '</span>';
	}
	if ( $value === false ) {
		return '<span class="dashicons dashicons-minus" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Not included', 'float-menu' ) . '</span>';
	}

	return esc_html( $value );
};

?>

    <div class="wpie-block-tool is-white">

        <div class="wowp-pro-upgrade">
            <div>
                <h3><?php esc_html_e( 'Unlock PRO Features', 'float-menu' ); ?></h3>
                <p><?php esc_html_e( 'Upgrade to Float Menu Pro: AI buttons, click statistics, submenus, 18 more templates, sharing to 45 services and display rules for every case.', 'float-menu' ); ?></p>
                <div class="buttons">
                    <a href="<?php echo esc_url( WOWP_Plugin::info( 'pro' ) ); ?>" target="_blank"
                       class="button button-primary"><?php esc_html_e( 'Get Float Menu Pro', 'float-menu' ); ?></a>
                    <a href="<?php echo esc_url( WOWP_Plugin::info( 'demo' ) ); ?>" target="_blank" class="button-link"><?php esc_html_e( 'Try Demo', 'float-menu' ); ?>
                        <span aria-hidden="true">→</span></a>
                </div>
            </div>
            <dl class="wowp-pro__profits">
                <div class="wowp-pro__profit">
                    <dt><span class="wpie-icon wpie_icon-money-time" aria-hidden="true"></span><?php esc_html_e( 'No Yearly Fees', 'float-menu' ); ?></dt>
                    <dd><?php esc_html_e( 'One-time payment. Use it forever.', 'float-menu' ); ?></dd>
                </div>
                <div class="wowp-pro__profit">
                    <dt><span class="wpie-icon wpie_icon-refund" aria-hidden="true"></span><?php esc_html_e( '14-Day Money-Back Guarantee', 'float-menu' ); ?></dt>
                    <dd><?php esc_html_e( 'Try it risk-free. Get a full refund if you are not satisfied.', 'float-menu' ); ?></dd>
                </div>
                <div class="wowp-pro__profit">
                    <dt><span class="wpie-icon wpie_icon-cloud-data-sync" aria-hidden="true"></span><?php esc_html_e( 'Lifetime Free Updates', 'float-menu' ); ?></dt>
                    <dd><?php esc_html_e( 'Always stay up to date for no extra cost.', 'float-menu' ); ?></dd>
                </div>
                <div class="wowp-pro__profit">
                    <dt><span class="wpie-icon wpie_icon-customer-support" aria-hidden="true"></span><?php esc_html_e( 'Priority Support', 'float-menu' ); ?></dt>
                    <dd><?php esc_html_e( 'Fast, friendly, and expert help whenever you need it.', 'float-menu' ); ?></dd>
                </div>
            </dl>

        </div>

        <div class="wowp-pro-compare">
            <h3 class="wowp-pro-compare__title"><?php esc_html_e( 'Free vs Pro', 'float-menu' ); ?></h3>
            <div class="wowp-pro-compare__scroll">
                <table class="wowp-pro-compare__table">
                    <thead>
                    <tr>
                        <th scope="col"><?php esc_html_e( 'Feature', 'float-menu' ); ?></th>
                        <th scope="col"><?php esc_html_e( 'Free', 'float-menu' ); ?></th>
                        <th scope="col" class="is-pro"><?php esc_html_e( 'Pro', 'float-menu' ); ?></th>
                    </tr>
                    </thead>
					<?php foreach ( $compare as $section => $rows ) : ?>
                        <tbody>
                        <tr class="wowp-pro-compare__section">
                            <th scope="colgroup" colspan="3"><?php echo esc_html( $section ); ?></th>
                        </tr>
						<?php foreach ( $rows as $row ) : ?>
                            <tr>
                                <th scope="row">
									<?php echo esc_html( $row[0] ); ?>
									<?php if ( ! empty( $row[3] ) ) : ?>
                                        <span class="wpie-template__badge"><?php esc_html_e( 'New', 'float-menu' ); ?></span>
									<?php endif; ?>
                                </th>
                                <td><?php echo $compare_cell( $row[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $compare_cell. ?></td>
                                <td class="is-pro"><?php echo $compare_cell( $row[2] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in $compare_cell. ?></td>
                            </tr>
						<?php endforeach; ?>
                        </tbody>
					<?php endforeach; ?>
                </table>
            </div>
            <p class="wowp-pro-compare__note">
				<?php esc_html_e( 'New: added in Float Menu Pro 8.0.', 'float-menu' ); ?>
            </p>
            <p class="wowp-pro-compare__cta">
                <a href="<?php echo esc_url( WOWP_Plugin::info( 'pro' ) ); ?>" target="_blank" class="button button-primary"><?php esc_html_e( 'Get Float Menu Pro', 'float-menu' ); ?></a>
                <a href="<?php echo esc_url( WOWP_Plugin::info( 'demo' ) ); ?>" target="_blank" class="button-link"><?php esc_html_e( 'Try Demo', 'float-menu' ); ?>
                    <span aria-hidden="true">→</span></a>
            </p>
        </div>

    </div>
<?php

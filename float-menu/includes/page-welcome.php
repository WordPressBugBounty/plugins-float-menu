<?php
/**
 * The page of the 'Wow Plugins' menu: plugins, themes, Mac apps, browser extensions and websites of Wow-Company.
 * The same file is in every plugin of Wow-Company (see class-wow-company.php).
 */

defined( 'ABSPATH' ) || exit;

$wow_img_url = plugin_dir_url( __FILE__ ) . 'assets/img/';

// Links to the Mac apps and the browser extensions: the visits from this page are counted by the stores.
$wow_apps_utm = [
	'utm_source'   => 'wp-plugin',
	'utm_medium'   => 'admin',
	'utm_campaign' => 'wow-company',
];

$wow_sections = [
	'plugins'    => [
		'title' => __( 'WordPress plugins', 'float-menu' ),
		'items' => [
			[
				'title' => 'Float Menu',
				'icon'  => 'float-menu.png',
				'desc'  => __( 'Floating menus of any complexity, with live preview and templates.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/float-menu/',
				'pro'   => 'https://wow-estore.com/item/float-menu-pro/',
			],
			[
				'title' => 'Modal Window',
				'icon'  => 'modal-windows.png',
				'desc'  => __( 'Create and set up modal windows and popups in a few clicks.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/modal-window/',
				'pro'   => 'https://wow-estore.com/item/wow-modal-windows-pro/',
			],
			[
				'title' => 'Sticky Buttons',
				'icon'  => 'sticky-buttons.png',
				'desc'  => __( 'Floating buttons that stay in view and lead to pages and actions.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/sticky-buttons/',
				'pro'   => 'https://wow-estore.com/item/sticky-buttons-pro/',
			],
			[
				'title' => 'WP Coder',
				'icon'  => 'wp-coder.png',
				'desc'  => __( 'Add your own HTML, CSS and JavaScript to pages, posts and the whole site.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/wp-coder/',
				'pro'   => 'https://wpcoder.pro/',
			],
			[
				'title' => 'Hover Effects',
				'icon'  => 'hover-effects.png',
				'desc'  => __( 'Hover effects for images, buttons and other elements, without code.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/hover-effects/',
			],
			[
				'title' => 'Side Menu',
				'icon'  => 'side-menu.png',
				'desc'  => __( 'Compact side navigation panels with attractive designs.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/side-menu-lite/',
				'pro'   => 'https://wow-estore.com/item/side-menu-pro/',
			],
			[
				'title' => 'Popup Box',
				'icon'  => 'popup-box.png',
				'desc'  => __( 'Popups with any content, triggers and display rules.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/popup-box/',
				'pro'   => 'https://wow-estore.com/item/popup-box-pro/',
			],
			[
				'title' => 'Button Generator',
				'icon'  => 'button-generator.png',
				'desc'  => __( 'Stylish responsive buttons with CSS effects and badges.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/button-generation/',
				'pro'   => 'https://wow-estore.com/item/button-generator-pro/',
			],
			[
				'title' => 'Floating Button',
				'icon'  => 'floting-button.png',
				'desc'  => __( 'Sticky floating buttons that perform any action on your site.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/floating-button/',
				'pro'   => 'https://wow-estore.com/item/floating-button-pro/',
			],
			[
				'title' => 'Bubble Menu',
				'icon'  => 'bubble-menu.png',
				'desc'  => __( 'A bright bubble menu for your WordPress site.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/bubble-menu/',
				'pro'   => 'https://wow-estore.com/item/bubble-menu-pro/',
			],
			[
				'title' => 'Calculator Builder',
				'icon'  => 'calchub.png',
				'desc'  => __( 'Build online calculators for your site.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/calculator-builder/',
				'pro'   => 'https://calchub.xyz/downloads/calculator-builder-add-on/',
			],
			[
				'title' => 'Counter Box',
				'icon'  => 'counter-box.png',
				'desc'  => __( 'Countdowns, counters and timers with a live preview.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/counter-box/',
				'pro'   => 'https://wow-estore.com/item/counter-box-pro/',
			],
			[
				'title' => 'HTML Editor for Contact Form 7',
				'icon'  => 'HTML-Editor-CF7.png',
				'desc'  => __( 'An HTML editor with code highlighting for Contact Form 7.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/cf7-coder/',
			],
			[
				'title' => 'Herd Effects',
				'icon'  => 'herd-effects.jpg',
				'desc'  => __( 'Social proof popups and real-time notifications that motivate visitors to act.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/mwp-herd-effect/',
				'pro'   => 'https://wow-estore.com/item/wow-herd-effects-pro/',
			],
			[
				'title' => 'Buttons',
				'icon'  => 'buttons.png',
				'desc'  => __( 'Standard, floating, social sharing and print buttons.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/buttons/',
				'pro'   => 'https://wow-estore.com/item/buttons-pro/',
			],
			[
				'title' => 'Flexi Menu',
				'icon'  => 'flexi-menu.svg',
				'desc'  => __( 'Floating, vertical, dropdown and right-click menus.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/flexi-menu/',
				'pro'   => 'https://wow-estore.com/item/flexi-menu-pro/',
			],
			[
				'title' => 'Markdown Comment',
				'icon'  => 'markdown-comment.png',
				'desc'  => __( 'Markdown formatting in comments.', 'float-menu' ),
				'free'  => 'https://wordpress.org/plugins/markdown-comment/',
			],
			[
				'title' => 'Viral Subscription',
				'icon'  => 'viral-subscription.jpg',
				'desc'  => __( 'Subscription forms with a viral effect.', 'float-menu' ),
				'pro'   => 'https://codecanyon.net/item/viral-subscription-wordpress-plugin-for-creating-a-viral-optin-form/29897766',
			],
			[
				'title' => 'Docsy',
				'icon'  => 'docsy.png',
				'desc'  => __( 'Online documentation for your products, services and projects.', 'float-menu' ),
				'pro'   => 'https://codecanyon.net/item/docsy-wordpress-plugin-for-online-documentation/37768067',
			],
		],
	],
	'themes'     => [
		'title' => __( 'WordPress themes', 'float-menu' ),
		'items' => [
			[
				'title' => 'IKnowledgeBase',
				'icon'  => 'IknowledgeBase.png',
				'desc'  => __( 'A knowledge base theme for WordPress.', 'float-menu' ),
				'free'  => 'https://wordpress.org/themes/iknowledgebase/',
				'pro'   => 'https://wow-estore.com/item/iknowledgebase-pro/',
			],
			[
				'title' => 'Iknow',
				'icon'  => 'iknow.svg',
				'desc'  => __( 'A lightweight, minimalist and mobile-friendly theme.', 'float-menu' ),
				'free'  => 'https://wordpress.org/themes/iknow/',
			],
			[
				'title' => 'KnowledgeCenter',
				'icon'  => 'KnowledgeCenter.jpg',
				'desc'  => __( 'A knowledge base, help desk, wiki or product documentation site.', 'float-menu' ),
				'free'  => 'https://wordpress.org/themes/knowledgecenter/',
				'pro'   => 'https://wow-estore.com/item/knowledgecenter-pro/',
			],
			[
				'title' => 'Monobase',
				'icon'  => 'monobase.svg',
				'desc'  => __( 'A fast, minimalist theme focused on typography and readability.', 'float-menu' ),
				'free'  => 'https://wordpress.org/themes/monobase/',
				'pro'   => 'https://wow-estore.com/item/monobase-pro/',
			],
			[
				'title' => 'Doxy',
				'icon'  => 'doxy.png',
				'desc'  => __( 'A theme for knowledge bases, help desks and documentation.', 'float-menu' ),
				'pro'   => 'https://wow-estore.com/item/doxy-wordpress-theme/',
			],
		],
	],
	'mac-apps'   => [
		'title' => __( 'Mac apps for site owners', 'float-menu' ),
		'desc'  => __( 'Native macOS utilities for auditing, monitoring and optimizing your sites. They run on your Mac, not on your server.', 'float-menu' ),
		'more'  => 'https://www.glaze.app/@mononinja',
		'items' => [
			[
				'title' => 'WordPress Recon',
				'icon'  => 'WordPress-Recon.png',
				'desc'  => __( 'See what your WordPress site reveals: version, theme, plugins and other public fingerprints.', 'float-menu' ),
				'app'   => 'https://www.glaze.app/app/wordpress-recon-zBgB3y',
			],
			[
				'title' => 'SEOInspector',
				'icon'  => 'SEOInspector.png',
				'desc'  => __( 'SEO checks: meta tags, structured data, Open Graph, backlinks, LLM mentions and more.', 'float-menu' ),
				'app'   => 'https://www.glaze.app/app/seoinspector-FwJNp5',
			],
			[
				'title' => 'SiteLens',
				'icon'  => 'SiteLens.png',
				'desc'  => __( 'Everything a URL can tell: headers, redirects, certificates, DNS and the technology stack.', 'float-menu' ),
				'app'   => 'https://www.glaze.app/app/sitelens-Dw8vob',
			],
			[
				'title' => 'LinkChecker',
				'icon'  => 'LinkChecker.png',
				'desc'  => __( 'Find broken links, missing images and redirect chains before your visitors do.', 'float-menu' ),
				'app'   => 'https://www.glaze.app/app/linkchecker-qVMVv9',
			],
			[
				'title' => 'Imagery',
				'icon'  => 'Imagery.png',
				'desc'  => __( 'Compress images and compare the result side by side.', 'float-menu' ),
				'app'   => 'https://www.glaze.app/app/imagery-6MoowR',
			],
			[
				'title' => 'SitePulse',
				'icon'  => 'SitePulse.png',
				'desc'  => __( 'Uptime monitoring with a notification the moment a site stops responding.', 'float-menu' ),
				'app'   => 'https://www.glaze.app/app/sitepulse-CGEXg6',
			],
			[
				'title' => 'GeoLens',
				'icon'  => 'GeoLens.png',
				'desc'  => __( 'See your site as visitors from any country see it: content, redirects and prices.', 'float-menu' ),
				'app'   => 'https://www.glaze.app/app/geolens-p9eAgc',
			],
		],
	],
	'extensions' => [
		'title' => __( 'Browser extensions', 'float-menu' ),
		'desc'  => __( 'SEO tools for Chrome and Firefox: audit the page you are on, or research keywords and competitors without leaving the browser.', 'float-menu' ),
		'items' => [
			[
				'title'   => 'Soft SEO',
				'icon'    => 'SoftSEO.png',
				'desc'    => __( 'An SEO and technical audit of the page you are on: 51 checks, each issue with a fix. Nothing leaves your browser unless you ask.', 'float-menu' ),
				'chrome'  => 'https://chromewebstore.google.com/detail/soft-seo/dfilfogoaanmpjjlifgkbjlolclpbgcf',
				'firefox' => 'https://addons.mozilla.org/firefox/addon/soft-seo/',
			],
			[
				'title'   => 'Soft SEO Lab',
				'icon'    => 'SoftSEOLab.png',
				'desc'    => __( 'Keyword, SERP, competitor, backlink, rank and AI-mention research on your own DataForSEO account.', 'float-menu' ),
				'chrome'  => 'https://chromewebstore.google.com/detail/soft-seo-lab/dfpcgfeomeidjnmfocaffbogpeknloij',
				'firefox' => 'https://addons.mozilla.org/firefox/addon/soft-seo-lab/',
			],
		],
	],
	'websites'   => [
		'title' => __( 'Websites', 'float-menu' ),
		'items' => [
			[
				'title' => 'CalcHub',
				'icon'  => 'calchub.png',
				'desc'  => __( 'Find the right online calculator: finance, health, math and more.', 'float-menu' ),
				'site'  => 'https://calchub.xyz/',
			],
			[
				'title' => 'WPCalc',
				'icon'  => 'wpcalc.png',
				'desc'  => __( 'Online calculators and converters for everyday tasks.', 'float-menu' ),
				'site'  => 'https://wpcalc.com/en/',
			],
		],
	],
];

$wow_new_tab = '<span class="screen-reader-text">' . esc_html__( '(opens in a new tab)', 'float-menu' ) . '</span>';

// phpcs:disable PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage
?>

    <div class="wrap wow-company">

        <header class="wow-company__header">
            <img class="wow-company__logo" src="<?php echo esc_url( $wow_img_url . 'Wow-Company.png' ); ?>" width="56" height="56" alt="">
            <h1 class="wow-company__title">Wow-Company</h1>
            <p class="wow-company__intro">
				<?php esc_html_e( 'WordPress plugins, themes, Mac apps and browser extensions for site owners. It started as a hobby and turned into a daily job.', 'float-menu' ); ?>
            </p>
            <nav class="wow-company__nav" aria-label="<?php esc_attr_e( 'Sections', 'float-menu' ); ?>">
				<?php foreach ( $wow_sections as $wow_key => $wow_section ) : ?>
                    <a href="#wow-<?php echo esc_attr( $wow_key ); ?>">
						<?php echo esc_html( $wow_section['title'] ); ?>
                        <span><?php echo absint( count( $wow_section['items'] ) ); ?></span>
                    </a>
				<?php endforeach; ?>
            </nav>
        </header>

		<?php foreach ( $wow_sections as $wow_key => $wow_section ) : ?>
            <section class="wow-company__section" id="wow-<?php echo esc_attr( $wow_key ); ?>" aria-labelledby="wow-<?php echo esc_attr( $wow_key ); ?>-title">
                <h2 class="wow-company__section-title" id="wow-<?php echo esc_attr( $wow_key ); ?>-title"><?php echo esc_html( $wow_section['title'] ); ?></h2>
				<?php if ( ! empty( $wow_section['desc'] ) ) : ?>
                    <p class="wow-company__section-desc"><?php echo esc_html( $wow_section['desc'] ); ?></p>
				<?php endif; ?>

                <div class="wow-company__cards">
					<?php foreach ( $wow_section['items'] as $wow_item ) : ?>
                        <article class="wow-card">
                            <div class="wow-card__head">
                                <img class="wow-card__icon" src="<?php echo esc_url( $wow_img_url . $wow_item['icon'] ); ?>" width="48" height="48" alt="" loading="lazy">
                                <h3 class="wow-card__title"><?php echo esc_html( $wow_item['title'] ); ?></h3>
                            </div>
                            <p class="wow-card__desc"><?php echo esc_html( $wow_item['desc'] ); ?></p>
                            <div class="wow-card__links">
								<?php if ( ! empty( $wow_item['free'] ) ) : ?>
                                    <a href="<?php echo esc_url( $wow_item['free'] ); ?>" target="_blank" rel="noopener">
										<?php esc_html_e( 'WordPress.org', 'float-menu' ); ?><?php echo $wow_new_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
                                    </a>
								<?php endif; ?>
								<?php if ( ! empty( $wow_item['pro'] ) ) : ?>
                                    <a href="<?php echo esc_url( $wow_item['pro'] ); ?>" target="_blank" rel="noopener" class="is-pro">
										<?php esc_html_e( 'Pro version', 'float-menu' ); ?><?php echo $wow_new_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
                                    </a>
								<?php endif; ?>
								<?php if ( ! empty( $wow_item['app'] ) ) : ?>
                                    <a href="<?php echo esc_url( add_query_arg( $wow_apps_utm, $wow_item['app'] ) ); ?>" target="_blank" rel="noopener">
										<?php esc_html_e( 'View app', 'float-menu' ); ?><?php echo $wow_new_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
                                    </a>
                                    <span class="wow-card__badge"><?php esc_html_e( 'macOS', 'float-menu' ); ?></span>
								<?php endif; ?>
								<?php if ( ! empty( $wow_item['chrome'] ) ) : ?>
                                    <a href="<?php echo esc_url( add_query_arg( $wow_apps_utm, $wow_item['chrome'] ) ); ?>" target="_blank" rel="noopener">
										<?php esc_html_e( 'Chrome', 'float-menu' ); ?><?php echo $wow_new_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
                                    </a>
								<?php endif; ?>
								<?php if ( ! empty( $wow_item['firefox'] ) ) : ?>
                                    <a href="<?php echo esc_url( add_query_arg( $wow_apps_utm, $wow_item['firefox'] ) ); ?>" target="_blank" rel="noopener">
										<?php esc_html_e( 'Firefox', 'float-menu' ); ?><?php echo $wow_new_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
                                    </a>
								<?php endif; ?>
								<?php if ( ! empty( $wow_item['site'] ) ) : ?>
                                    <a href="<?php echo esc_url( $wow_item['site'] ); ?>" target="_blank" rel="noopener">
										<?php esc_html_e( 'Visit site', 'float-menu' ); ?><?php echo $wow_new_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
                                    </a>
								<?php endif; ?>
                            </div>
                        </article>
					<?php endforeach; ?>
                </div>

				<?php if ( ! empty( $wow_section['more'] ) ) : ?>
                    <p class="wow-company__more">
                        <a href="<?php echo esc_url( add_query_arg( $wow_apps_utm, $wow_section['more'] ) ); ?>" target="_blank" rel="noopener">
							<?php esc_html_e( 'See all apps', 'float-menu' ); ?><?php echo $wow_new_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
                        </a>
                    </p>
				<?php endif; ?>
            </section>
		<?php endforeach; ?>

    </div>
<?php

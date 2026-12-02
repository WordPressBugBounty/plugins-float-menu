<?php

use FloatMenuLite\Admin\DBManager;
use FloatMenuLite\Admin\Link;
use FloatMenuLite\Admin\Settings;
use FloatMenuLite\WOWP_Plugin;

defined( 'ABSPATH' ) || exit;

$link   = $options['link'] ?? '';
$tag    = $options['tag'] ?? '';
$status = ! empty( $options['status'] ) ? 'true' : 'false';
$test   = ! empty( $options['mode'] ) ? 'true' : 'false';

$shortcode = '';
if ( ! empty( $options['id'] ) ) {
	$shortcode = '[' . WOWP_Plugin::SHORTCODE . ' id="' . absint( $options['id'] ) . '"]';
}

?>

    <div class="wpie-sidebar">

        <h2 class="wpie-title"><?php esc_html_e( 'Publish', 'float-menu' ); ?></h2>
        <div class="wpie-fields__box">

<?php
			// One state instead of the 'Deactivate' and 'Test mode' checkboxes. Saved as status/mode, see Settings::save_item().
			if ( $status === 'true' ) {
				$state = 'off';
			} elseif ( $test === 'true' ) {
				$state = 'test';
			} else {
				$state = 'live';
			}
			$states = [
				'live' => [ __( 'Live', 'float-menu' ), __( 'Visible to visitors.', 'float-menu' ) ],
				'test' => [ __( 'Test', 'float-menu' ), __( 'Visible only to administrators.', 'float-menu' ) ],
				'off'  => [ __( 'Off', 'float-menu' ), __( 'Hidden for everyone.', 'float-menu' ) ],
			];
			?>
            <div class="wpie-field wpie-state-field">
                <div class="wpie-field__title" id="wpie-state-title"><?php esc_html_e( 'Status', 'float-menu' ); ?></div>
                <div class="wpie-state" role="radiogroup" aria-labelledby="wpie-state-title">
					<?php foreach ( $states as $value => $state_info ) : ?>
                        <label class="wpie-state__option is-<?php echo esc_attr( $value ); ?>">
                            <input type="radio" name="menu_state" value="<?php echo esc_attr( $value ); ?>" <?php checked( $state, $value ); ?>>
                            <span><?php echo esc_html( $state_info[0] ); ?></span>
                        </label>
					<?php endforeach; ?>
                </div>
                <p class="wpie-state__hint">
					<?php foreach ( $states as $value => $state_info ) : ?>
                        <span class="is-<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $state_info[1] ); ?></span>
					<?php endforeach; ?>
                </p>
            </div>

            <div class="wpie-field">
                <label class="wpie-field__label has-icon">
                    <span class="wpie-icon wpie_icon-tag" aria-hidden="true"></span>
                    <input list="wpie-tags" type="text" name="tag" id="tag"
                           value="<?php echo esc_attr( $tag ); ?>"
                           placeholder="<?php esc_attr_e( 'Tag', 'float-menu' ); ?>"
                           aria-label="<?php esc_attr_e( 'Tag (used to filter the list of menus)', 'float-menu' ); ?>"
                           title="<?php esc_attr_e( 'Used to filter the list of menus', 'float-menu' ); ?>">
                    <datalist id="wpie-tags">
						<?php DBManager::display_tags(); ?>
                    </datalist>
                </label>
            </div>

            <div class="wpie-field">
                <label class="wpie-field__label has-icon">
					<?php if ( ! empty( $link ) ): ?>
                        <a href="<?php echo esc_url( $link ); ?>" target="_blank">
                            <span class="has-tooltip on-right is-pointer" data-tooltip="<?php esc_attr_e( 'Open the page', 'float-menu' ); ?>"><span
                                        class="wpie-icon wpie_icon-link"></span></span>
                        </a>
					<?php else: ?>
                        <span class="wpie-icon wpie_icon-link" aria-hidden="true"></span>
					<?php endif; ?>
                    <input type="url" name="param[link]" id="link" value="<?php echo esc_url( $link ); ?>"
                           placeholder="<?php esc_attr_e( 'Page with this menu (URL)', 'float-menu' ); ?>"
                           aria-label="<?php esc_attr_e( 'Page with this menu, opened from the link icon', 'float-menu' ); ?>">
                </label>
            </div>

			<?php if ( ! empty( $shortcode ) ) : ?>
                <div class="wpie-field">
                    <label class="wpie-field__label has-icon">
                        <span class="has-tooltip on-right is-pointer can-copy" data-tooltip="Copy"><span
                                    class="dashicons dashicons-shortcode"></span></span>
                        <input type="text" id="shortcode" value="<?php echo esc_attr( $shortcode ); ?>" readonly>
                    </label>
                </div>
			<?php endif; ?>

        </div>

        <div class="wpie-actions__box">

            <div class="wpie-action__link">
				<?php if ( ! empty( $options['id'] ) ): ?>
                    <a class="wpie-link-delete"
                       href="<?php echo esc_url( Link::remove( $options['id'] ) ); ?>">
						<?php esc_html_e( 'Delete', 'float-menu' ); ?>
                    </a>
				<?php endif; ?>
            </div>

            <div class="wpie-action__btn">
                <span class="spinner"></span>
				<?php submit_button( null, 'primary', 'submit_settings', false ); ?>
            </div>
        </div>

    </div>

<?php if ( !class_exists( '\FloatMenuLite\WOWP_PRO' ) ) : ?>
    <div class="wpie-sidebar wpie-sidebar-features">
        <div class="wpie-item_heading">
            <span class="wpie-item_heading_icon">
                <span class="wpie-icon wpie_icon-rocket wpie-color-danger"></span>
            </span>
            <span class="wpie-item_heading_label">
                <?php esc_html_e( 'PRO VERSION', 'float-menu' ); ?>
            </span>
            <span class="wpie-item_heading_type"></span>
        </div>

        <div class="wpie-buttons">
            <a href="<?php echo esc_url( WOWP_Plugin::info( 'demo' ) ); ?>" target="_blank" class="wpie-button is-demo"><?php esc_html_e( 'Demo', 'float-menu' ); ?></a>
            <a href="<?php echo esc_url( WOWP_Plugin::info( 'pro' ) ); ?>" target="_blank" class="wpie-button is-pro"><?php esc_html_e( 'Get Pro', 'float-menu' ); ?></a>
        </div>
    </div>

<?php
endif;


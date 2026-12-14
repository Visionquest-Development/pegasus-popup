<?php
/**
 * Pegasus Popup: front-end output for the site-wide popup managed on the Popup Settings page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get one popup setting from the pegasus_popup_options option.
 */
function pegasus_popup_get_option( $key, $default = '' ) {
	$options = get_option( PEGASUS_POPUP_OPTION_KEY, array() );
	if ( is_array( $options ) && isset( $options[ $key ] ) && '' !== $options[ $key ] ) {
		return $options[ $key ];
	}
	return $default;
}

/**
 * Whether the popup should render on the current request.
 */
function pegasus_popup_should_display() {
	if ( is_admin() || wp_doing_ajax() || is_feed() || is_embed() ) {
		return false;
	}
	if ( 'on' !== pegasus_popup_get_option( 'enabled' ) ) {
		return false;
	}
	$show = ( 'all' === pegasus_popup_get_option( 'show_on', 'front_page' ) ) ? true : is_front_page();

	return (bool) apply_filters( 'pegasus_popup_should_display', $show );
}

/**
 * Short fingerprint of the popup content. Used in the "hide for N days" storage key,
 * so a visitor who closed an old popup still sees a new one.
 */
function pegasus_popup_content_version() {
	$options = get_option( PEGASUS_POPUP_OPTION_KEY, array() );
	return substr( md5( wp_json_encode( $options ) ), 0, 10 );
}

add_action( 'wp_enqueue_scripts', 'pegasus_popup_site_assets' );
function pegasus_popup_site_assets() {
	if ( ! pegasus_popup_should_display() ) {
		return;
	}
	$base = trailingslashit( plugin_dir_url( PEGASUS_POPUP_PLUGIN_FILE ) );
	$path = trailingslashit( plugin_dir_path( PEGASUS_POPUP_PLUGIN_FILE ) );

	wp_enqueue_style(
		'pegasus-popup-modal',
		$base . 'css/pegasus-popup-modal.css',
		array(),
		filemtime( $path . 'css/pegasus-popup-modal.css' )
	);
	wp_enqueue_script(
		'pegasus-popup-modal',
		$base . 'js/pegasus-popup-modal.js',
		array(),
		filemtime( $path . 'js/pegasus-popup-modal.js' ),
		true
	);
}

// Priority 5 so the markup is printed before footer scripts (wp_print_footer_scripts runs at 20).
add_action( 'wp_footer', 'pegasus_popup_render_site_popup', 5 );
function pegasus_popup_render_site_popup() {
	if ( ! pegasus_popup_should_display() ) {
		return;
	}

	$levels = array( 'h1', 'h2', 'h3' );

	$logo_id      = absint( pegasus_popup_get_option( 'logo_id', 0 ) );
	$logo_url     = pegasus_popup_get_option( 'logo' );
	$heading_1    = pegasus_popup_get_option( 'heading_1' );
	$heading_1_tg = pegasus_popup_get_option( 'heading_1_tag', 'h2' );
	$heading_2    = pegasus_popup_get_option( 'heading_2' );
	$heading_2_tg = pegasus_popup_get_option( 'heading_2_tag', 'h3' );
	$content      = pegasus_popup_get_option( 'content' );
	$button_text  = pegasus_popup_get_option( 'button_text' );
	$button_url   = pegasus_popup_get_option( 'button_url' );
	$new_tab      = 'on' === pegasus_popup_get_option( 'button_new_tab' );
	$coupon_label = pegasus_popup_get_option( 'coupon_label' );
	$coupon_code  = pegasus_popup_get_option( 'coupon_code' );
	$style        = 'dark' === pegasus_popup_get_option( 'style', 'light' ) ? 'dark' : 'light';
	$hide_days    = absint( pegasus_popup_get_option( 'hide_days', '7' ) );

	$heading_1_tg = in_array( $heading_1_tg, $levels, true ) ? $heading_1_tg : 'h2';
	$heading_2_tg = in_array( $heading_2_tg, $levels, true ) ? $heading_2_tg : 'h3';

	$has_logo    = $logo_id || $logo_url;
	$has_button  = '' !== $button_text && '' !== $button_url;
	$has_content = '' !== trim( wp_strip_all_tags( $content ) );

	// Nothing to show.
	if ( ! $has_logo && '' === $heading_1 && '' === $heading_2 && ! $has_content && ! $has_button && '' === $coupon_code ) {
		return;
	}

	$title_id  = 'pegasus-popup-modal-title';
	$label_att = ( '' !== $heading_1 || '' !== $heading_2 )
		? 'aria-labelledby="' . esc_attr( $title_id ) . '"'
		: 'aria-label="' . esc_attr( apply_filters( 'pegasus_popup_dialog_label', __( 'Announcement', 'pegasus-popup' ) ) ) . '"';

	$delay = absint( apply_filters( 'pegasus_popup_delay', 800 ) );
	$alt   = apply_filters( 'pegasus_popup_logo_alt', get_bloginfo( 'name' ) );
	?>
	<dialog
		id="pegasus-popup-modal"
		class="pegasus-popup-modal pegasus-popup-modal--<?php echo esc_attr( $style ); ?>"
		<?php echo $label_att; // Escaped above. ?>
		data-delay="<?php echo esc_attr( $delay ); ?>"
		data-hide-days="<?php echo esc_attr( $hide_days ); ?>"
		data-version="<?php echo esc_attr( pegasus_popup_content_version() ); ?>"
	>
		<div class="pegasus-popup-modal__inner">
			<button type="button" class="pegasus-popup-modal__close" aria-label="<?php esc_attr_e( 'Close popup', 'pegasus-popup' ); ?>">
				<span aria-hidden="true">&times;</span>
			</button>

			<?php if ( $has_logo ) : ?>
				<div class="pegasus-popup-modal__logo">
					<?php
					if ( $logo_id && wp_attachment_is_image( $logo_id ) ) {
						echo wp_get_attachment_image(
							$logo_id,
							'medium',
							false,
							array(
								'class'   => 'pegasus-popup-modal__logo-img',
								'alt'     => get_post_meta( $logo_id, '_wp_attachment_image_alt', true ) ? get_post_meta( $logo_id, '_wp_attachment_image_alt', true ) : $alt,
								'loading' => 'eager',
							)
						);
					} else {
						echo '<img class="pegasus-popup-modal__logo-img" src="' . esc_url( $logo_url ) . '" alt="' . esc_attr( $alt ) . '">';
					}
					?>
				</div>
			<?php endif; ?>

			<?php
			$title_used = false;
			foreach ( array( array( $heading_1, $heading_1_tg, 1 ), array( $heading_2, $heading_2_tg, 2 ) ) as $heading ) {
				list( $text, $tag, $num ) = $heading;
				if ( '' === $text ) {
					continue;
				}
				$id_att     = $title_used ? '' : ' id="' . esc_attr( $title_id ) . '"';
				$title_used = true;
				printf(
					'<%1$s%2$s class="pegasus-popup-modal__heading pegasus-popup-modal__heading--%3$d">%4$s</%1$s>',
					tag_escape( $tag ),
					$id_att, // Escaped above.
					(int) $num,
					esc_html( $text )
				);
			}
			?>

			<?php if ( $has_content ) : ?>
				<div class="pegasus-popup-modal__content">
					<?php echo do_shortcode( wpautop( wp_kses_post( $content ) ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( '' !== $coupon_code ) : ?>
				<div class="pegasus-popup-modal__coupon">
					<?php if ( '' !== $coupon_label ) : ?>
						<span class="pegasus-popup-modal__coupon-label"><?php echo esc_html( $coupon_label ); ?></span>
					<?php endif; ?>
					<code class="pegasus-popup-modal__coupon-code"><?php echo esc_html( $coupon_code ); ?></code>
					<button
						type="button"
						class="pegasus-popup-modal__copy"
						data-copy-text="<?php echo esc_attr( $coupon_code ); ?>"
						data-copied-label="<?php esc_attr_e( 'Copied!', 'pegasus-popup' ); ?>"
					><?php esc_html_e( 'Copy code', 'pegasus-popup' ); ?></button>
					<span class="pegasus-popup-modal__sr-status" role="status" aria-live="polite"></span>
				</div>
			<?php endif; ?>

			<?php if ( $has_button ) : ?>
				<div class="pegasus-popup-modal__actions">
					<a
						class="pegasus-popup-modal__button"
						href="<?php echo esc_url( $button_url ); ?>"
						<?php if ( $new_tab ) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
					><?php echo esc_html( $button_text ); ?><?php if ( $new_tab ) : ?><span class="pegasus-popup-modal__sr-only"> <?php esc_html_e( '(opens in a new tab)', 'pegasus-popup' ); ?></span><?php endif; ?></a>
				</div>
			<?php endif; ?>
		</div>
	</dialog>
	<?php
}

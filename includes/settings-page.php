<?php
/**
 * Pegasus Popup: backend settings page for the site-wide popup.
 *
 * Built with CMB2 (bundled with the Pegasus theme, or available as the free CMB2 plugin).
 * Settings are stored in a single option: pegasus_popup_options.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'PEGASUS_POPUP_OPTION_KEY' ) ) {
	define( 'PEGASUS_POPUP_OPTION_KEY', 'pegasus_popup_options' );
}

/**
 * Parent menu for the settings page.
 * Pegasus themes get it under "Pegasus Plugins Suite"; other themes get it under the plugin's own "Popup" menu.
 */
function pegasus_popup_settings_parent_slug() {
	if ( function_exists( 'popup_check_main_theme_name' ) && 'Not Pegasus' !== popup_check_main_theme_name() ) {
		$parent = 'pegasus-plugins-slug';
	} else {
		$parent = 'pegasus_popup_plugin_options';
	}
	return apply_filters( 'pegasus_popup_settings_parent_slug', $parent );
}

/**
 * Heading level choices shared by both heading fields.
 */
function pegasus_popup_heading_levels() {
	return array(
		'h1' => 'H1',
		'h2' => 'H2',
		'h3' => 'H3',
	);
}

/**
 * Sanitize a heading level select so only h1/h2/h3 can be saved.
 */
function pegasus_popup_sanitize_heading_level( $value ) {
	$value = strtolower( (string) $value );
	return array_key_exists( $value, pegasus_popup_heading_levels() ) ? $value : 'h2';
}

/**
 * Sanitize the WYSIWYG paragraph: allow post-safe HTML (links, bold, lists, etc.).
 */
function pegasus_popup_sanitize_wysiwyg( $value ) {
	return wp_kses_post( (string) $value );
}

/**
 * Sanitize a whole number of days (0 or more).
 */
function pegasus_popup_sanitize_days( $value ) {
	return (string) max( 0, absint( $value ) );
}

add_action( 'cmb2_admin_init', 'pegasus_popup_register_settings_page' );
function pegasus_popup_register_settings_page() {

	$cmb = new_cmb2_box( array(
		'id'           => 'pegasus_popup_settings_metabox',
		'title'        => esc_html__( 'Popup Settings', 'pegasus-popup' ),
		'object_types' => array( 'options-page' ),
		'option_key'   => PEGASUS_POPUP_OPTION_KEY,
		'parent_slug'  => pegasus_popup_settings_parent_slug(),
		'menu_title'   => esc_html__( 'Popup Settings', 'pegasus-popup' ),
		'capability'   => 'manage_options',
		'save_button'  => esc_html__( 'Save Popup Settings', 'pegasus-popup' ),
	) );

	/* ---------- Display ---------- */

	$cmb->add_field( array(
		'name' => esc_html__( 'Display', 'pegasus-popup' ),
		'id'   => 'display_title',
		'type' => 'title',
	) );

	$cmb->add_field( array(
		'name' => esc_html__( 'Enable popup', 'pegasus-popup' ),
		'desc' => esc_html__( 'Check to show the popup on the site. Uncheck to turn it off.', 'pegasus-popup' ),
		'id'   => 'enabled',
		'type' => 'checkbox',
	) );

	$cmb->add_field( array(
		'name'             => esc_html__( 'Show on', 'pegasus-popup' ),
		'id'               => 'show_on',
		'type'             => 'select',
		'show_option_none' => false,
		'default'          => 'front_page',
		'options'          => array(
			'front_page' => esc_html__( 'Homepage only', 'pegasus-popup' ),
			'all'        => esc_html__( 'Every page', 'pegasus-popup' ),
		),
	) );

	$cmb->add_field( array(
		'name'            => esc_html__( 'Hide after closing (days)', 'pegasus-popup' ),
		'desc'            => esc_html__( 'After a visitor closes the popup, hide it from them for this many days. Use 0 to show it on every visit. Changing the popup content shows it again to everyone.', 'pegasus-popup' ),
		'id'              => 'hide_days',
		'type'            => 'text_small',
		'default'         => '7',
		'attributes'      => array(
			'type' => 'number',
			'min'  => '0',
			'step' => '1',
		),
		'sanitization_cb' => 'pegasus_popup_sanitize_days',
	) );

	$cmb->add_field( array(
		'name'             => esc_html__( 'Color style', 'pegasus-popup' ),
		'id'               => 'style',
		'type'             => 'select',
		'show_option_none' => false,
		'default'          => 'light',
		'options'          => array(
			'light' => esc_html__( 'Light', 'pegasus-popup' ),
			'dark'  => esc_html__( 'Dark', 'pegasus-popup' ),
		),
	) );

	/* ---------- Content ---------- */

	$cmb->add_field( array(
		'name' => esc_html__( 'Content', 'pegasus-popup' ),
		'id'   => 'content_title',
		'type' => 'title',
	) );

	$cmb->add_field( array(
		'name'         => esc_html__( 'Logo', 'pegasus-popup' ),
		'desc'         => esc_html__( 'Shown at the very top of the popup. Leave empty for no logo.', 'pegasus-popup' ),
		'id'           => 'logo',
		'type'         => 'file',
		'options'      => array( 'url' => false ),
		'text'         => array( 'add_upload_file_text' => esc_html__( 'Choose Logo', 'pegasus-popup' ) ),
		'query_args'   => array( 'type' => array( 'image/png', 'image/jpeg', 'image/gif', 'image/webp', 'image/svg+xml' ) ),
		'preview_size' => 'medium',
	) );

	$cmb->add_field( array(
		'name' => esc_html__( 'Heading 1', 'pegasus-popup' ),
		'id'   => 'heading_1',
		'type' => 'text',
	) );

	$cmb->add_field( array(
		'name'             => esc_html__( 'Heading 1 level', 'pegasus-popup' ),
		'id'               => 'heading_1_tag',
		'type'             => 'select',
		'show_option_none' => false,
		'default'          => 'h2',
		'options'          => pegasus_popup_heading_levels(),
		'sanitization_cb'  => 'pegasus_popup_sanitize_heading_level',
	) );

	$cmb->add_field( array(
		'name' => esc_html__( 'Heading 2', 'pegasus-popup' ),
		'id'   => 'heading_2',
		'type' => 'text',
	) );

	$cmb->add_field( array(
		'name'             => esc_html__( 'Heading 2 level', 'pegasus-popup' ),
		'id'               => 'heading_2_tag',
		'type'             => 'select',
		'show_option_none' => false,
		'default'          => 'h3',
		'options'          => pegasus_popup_heading_levels(),
		'sanitization_cb'  => 'pegasus_popup_sanitize_heading_level',
	) );

	$cmb->add_field( array(
		'name'            => esc_html__( 'Paragraph', 'pegasus-popup' ),
		'desc'            => esc_html__( 'Body text. Links, bold text and lists are allowed.', 'pegasus-popup' ),
		'id'              => 'content',
		'type'            => 'wysiwyg',
		'options'         => array(
			'textarea_rows' => 8,
			'media_buttons' => false,
			'teeny'         => false,
		),
		'sanitization_cb' => 'pegasus_popup_sanitize_wysiwyg',
	) );

	/* ---------- Button ---------- */

	$cmb->add_field( array(
		'name' => esc_html__( 'Button (optional)', 'pegasus-popup' ),
		'desc' => esc_html__( 'The button only shows when both the text and the link are filled in.', 'pegasus-popup' ),
		'id'   => 'button_title',
		'type' => 'title',
	) );

	$cmb->add_field( array(
		'name' => esc_html__( 'Button text', 'pegasus-popup' ),
		'id'   => 'button_text',
		'type' => 'text',
	) );

	$cmb->add_field( array(
		'name'      => esc_html__( 'Button link', 'pegasus-popup' ),
		'id'        => 'button_url',
		'type'      => 'text_url',
		'protocols' => array( 'http', 'https', 'mailto', 'tel' ),
	) );

	$cmb->add_field( array(
		'name' => esc_html__( 'Open link in a new tab', 'pegasus-popup' ),
		'id'   => 'button_new_tab',
		'type' => 'checkbox',
	) );

	/* ---------- Coupon ---------- */

	$cmb->add_field( array(
		'name' => esc_html__( 'Coupon code (optional)', 'pegasus-popup' ),
		'desc' => esc_html__( 'When a code is entered, it shows with a "Copy code" button that copies it to the clipboard.', 'pegasus-popup' ),
		'id'   => 'coupon_title',
		'type' => 'title',
	) );

	$cmb->add_field( array(
		'name'    => esc_html__( 'Coupon label', 'pegasus-popup' ),
		'desc'    => esc_html__( 'Text shown before the code, for example "Use code".', 'pegasus-popup' ),
		'id'      => 'coupon_label',
		'type'    => 'text',
		'default' => esc_html__( 'Use code', 'pegasus-popup' ),
	) );

	$cmb->add_field( array(
		'name' => esc_html__( 'Coupon code', 'pegasus-popup' ),
		'id'   => 'coupon_code',
		'type' => 'text_medium',
	) );
}

/**
 * Let admins know the settings page needs CMB2 when neither the theme nor a plugin provides it.
 */
add_action( 'admin_notices', 'pegasus_popup_cmb2_missing_notice' );
function pegasus_popup_cmb2_missing_notice() {
	if ( function_exists( 'new_cmb2_box' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ( 'plugins' !== $screen->id && false === strpos( $screen->id, 'pegasus_popup' ) ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>' . esc_html__( 'Pegasus Popup: the Popup Settings page needs CMB2. Use the Pegasus theme or install the free CMB2 plugin.', 'pegasus-popup' ) . '</p></div>';
}

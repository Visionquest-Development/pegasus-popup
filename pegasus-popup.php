<?php
/*
Plugin Name: Pegasus Popup Plugin
Plugin URI:  https://developer.wordpress.org/plugins/the-basics/
Description: Create a modal/pop-up with a shortcode, or manage a site-wide popup (logo, headings, text, button, coupon code) from the Popup Settings page.
Version:     1.1
Author:      Jim O'Brien
Author URI:  https://visionquestdevelopment.com/
License:     GPL2
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: wporg
Domain Path: /languages
*/

/**
 * Silence is golden; exit if accessed directly
 */
	if ( ! defined( 'ABSPATH' ) ) {
		exit;
	}

	if ( ! defined( 'PEGASUS_POPUP_PLUGIN_FILE' ) ) {
		define( 'PEGASUS_POPUP_PLUGIN_FILE', __FILE__ );
	}

	// Site-wide popup managed from the Popup Settings page.
	require_once plugin_dir_path( __FILE__ ) . 'includes/settings-page.php';
	require_once plugin_dir_path( __FILE__ ) . 'includes/site-popup.php';

	function pegasus_popup_admin_table_css() {
		if ( popup_check_main_theme_name() == 'Pegasus' || popup_check_main_theme_name() == 'Pegasus Child' ) {
			//do nothing
		} else {
			//wp_register_style('popup-admin-table-css', trailingslashit(plugin_dir_url(__FILE__)) . 'css/pegasus-popup-admin-table.css', array(), null, 'all');
			ob_start();
			?>
				pre {
					background-color: #f9f9f9;
					border: 1px solid #aaa;
					page-break-inside: avoid;
					font-family: monospace;
					font-size: 15px;
					line-height: 1.6;
					margin-bottom: 1.6em;
					max-width: 100%;
					overflow: auto;
					padding: 1em 1.5em;
					display: block;
					word-wrap: break-word;
				}
				input[type="text"].code {
					width: 100%;
				}
				table.pegasus-table {
					width: 100%;
					border-collapse: collapse;
					border-color: #777 !important;
				}
				table.pegasus-table th {
					background-color: #f1f1f1;
					text-align: left;
				}
				table.pegasus-table th,
				table.pegasus-table td {
					border: 1px solid #ddd;
					padding: 8px;
				}
				table.pegasus-table tr:nth-child(even) {
					background-color: #f2f2f2;
				}
				table.pegasus-table thead tr { background-color: #282828; }
				table.pegasus-table thead tr td { padding: 10px; }
				table.pegasus-table thead tr td strong { color: white; }
				table.pegasus-table tbody tr:nth-child(0) { background-color: #cccccc; }
				table.pegasus-table tbody tr td { padding: 10px; }
				table.pegasus-table code { color: #d63384; }

			<?php
			// Get the buffered content
			$inline_css = ob_get_clean();

			wp_register_style('popup-admin-table-css', false);
			wp_enqueue_style('popup-admin-table-css');

			wp_add_inline_style('popup-admin-table-css', $inline_css);
		}
	}

	add_action('admin_enqueue_scripts', 'pegasus_popup_admin_table_css');

	function popup_check_main_theme_name() {
		$current_theme_slug = get_option('stylesheet'); // Slug of the current theme (child theme if used)
		$parent_theme_slug = get_option('template');    // Slug of the parent theme (if a child theme is used)

		//error_log( "current theme slug: " . $current_theme_slug );
		//error_log( "parent theme slug: " . $parent_theme_slug );

		if ( $current_theme_slug == 'pegasus' ) {
			return 'Pegasus';
		} elseif ( $current_theme_slug == 'pegasus-child' ) {
			return 'Pegasus Child';
		} else {
			return 'Not Pegasus';
		}
	}

	function pegasus_popup_menu_item() {
		if ( popup_check_main_theme_name() == 'Pegasus' || popup_check_main_theme_name() == 'Pegasus Child' ) {
			//do nothing
		} else {
			//echo 'This is NOT the Pegasus theme';
			add_menu_page(
				"Popup", // Page title
				"Popup", // Menu title
				"manage_options", // Capability
				"pegasus_popup_plugin_options", // Menu slug
				"pegasus_popup_plugin_settings_page", // Callback function
				null, // Icon
				89 // Position in menu
			);
		}
	}
	add_action("admin_menu", "pegasus_popup_menu_item");

	function pegasus_popup_plugin_settings_page() { ?>
		<div class="wrap pegasus-wrap">
			<h1>Popup Usage</h1>

			<div>
				<h3>Popup Usage 1:</h3>

				<pre >[popup]<?php echo htmlspecialchars('<img src="//farm9.staticflickr.com/8241/8589392310_7b6127e243_b.jpg" >'); ?>

	[/popup]</pre>

				<input
					type="text"
					readonly
					value="<?php echo esc_html('[popup] <img src="//farm9.staticflickr.com/8241/8589392310_7b6127e243_b.jpg" > [/popup]'); ?>"
					class="regular-text code"
					id="my-shortcode"
					onClick="this.select();"
				>
			</div>

			<p style="color:red;">MAKE SURE YOU DO NOT HAVE ANY RETURNS OR <?php echo htmlspecialchars('<br>'); ?>'s IN YOUR SHORTCODES, OTHERWISE IT WILL NOT WORK CORRECTLY</p>

			<div>
				<?php echo pegasus_popup_settings_table(); ?>
			</div>
		</div>
	<?php
	}

	function pegasus_popup_settings_table() {

		$data = json_decode( file_get_contents( plugin_dir_path( __FILE__ ) . 'settings.json' ), true );

		if (json_last_error() !== JSON_ERROR_NONE) {
			return '<p style="color: red;">Error: Invalid JSON provided.</p>';
		}

		// Start building the HTML
		$html = '<table border="0" cellpadding="1" class="table pegasus-table" align="left">
		<thead>
		<tr style="background-color: #282828;">
		<td <span><strong>Name</strong></span></td>
		<td <span><strong>Attribute</strong></span></td>
		<td <span><strong>Options</strong></span></td>
		<td <span><strong>Description</strong></span></td>
		<td <span><strong>Example</strong></span></td>
		</tr>
		</thead>
		<tbody>';

		// Iterate over the data to populate rows
		if (!empty($data['rows'])) {
			foreach ($data['rows'] as $section) {
				// Add section header
				$html .= '<tr >';
				$html .= '<td colspan="5">';
				$html .= '<span>';
				$html .= '<strong>' . htmlspecialchars($section['section_name']) . '</strong>';
				$html .= '</span>';
				$html .= '</td>';
				$html .= '</tr>';

				// Add rows in the section
				foreach ($section['rows'] as $row) {
					$html .= '<tr>
						<td >' . htmlspecialchars($row['name']) . '</td>
						<td >' . htmlspecialchars($row['attribute']) . '</td>
						<td >' . nl2br(htmlspecialchars($row['options'])) . '</td>
						<td >' . nl2br(htmlspecialchars($row['description'])) . '</td>
						<td ><code>' . htmlspecialchars($row['example']) . '</code></td>
					</tr>';
				}
			}
		}

		$html .= '</tbody></table>';

		// Return the generated HTML
		return $html;
	}

	function pegasus_popup_plugin_styles() {
		//wp_enqueue_style( 'masonry-css', trailingslashit( plugin_dir_url( __FILE__ ) ) . 'css/masonry.css', array(), null, 'all' );
		wp_register_style( 'magnific-popup-css', trailingslashit( plugin_dir_url( __FILE__ ) ) . 'css/magnific-popup.css', array(), '1.2.0', 'all' );
		wp_register_style( 'pegasus-popup-plugin', trailingslashit( plugin_dir_url( __FILE__ ) ) . 'css/pegasus-popup.css', array(), '1.0', 'all' );
	}
	add_action( 'wp_enqueue_scripts', 'pegasus_popup_plugin_styles' );

	/**
	* Proper way to enqueue JS
	*/
	function pegasus_popup_plugin_js() {
		//wp_enqueue_script( 'one-page-scroll-js', trailingslashit( plugin_dir_url( __FILE__ ) ) . 'js/jquery.onepage-scroll.js', array( 'jquery' ), null, true );
		//wp_enqueue_script( 'snap-scroll-js', trailingslashit( plugin_dir_url( __FILE__ ) ) . 'js/jquery.snapscroll.js', array( 'jquery' ), null, true );
		//wp_enqueue_script( 'scrollspy-js', trailingslashit( plugin_dir_url( __FILE__ ) ) . 'js/scrollspy.js', array( 'jquery' ), null, true );
		//wp_enqueue_script( 'images-loaded-js', trailingslashit( plugin_dir_url( __FILE__ ) ) . 'js/imagesLoaded.js', array( 'jquery' ), null, true );
		wp_register_script( 'magnific-popup-js', trailingslashit( plugin_dir_url( __FILE__ ) ) . 'js/magnific-popup.js', array( 'jquery' ), '1.2.0', 'all' );
		wp_register_script( 'pegasus-popup-plugin', trailingslashit( plugin_dir_url( __FILE__ ) ) . 'js/pegasus-popup-plugin.js', array( 'jquery' ), '1.0', 'all' );
	} //end function
	add_action( 'wp_enqueue_scripts', 'pegasus_popup_plugin_js' );

	/*~~~~~~~~~~~~~~~~~~~~
		popup
	~~~~~~~~~~~~~~~~~~~~~*/
	// [popup ] content [/popup]
	function pegasus_popup_func( $atts, $content = null ) {
		$a = shortcode_atts( array(
			'class' => '',
			'type' => '',
			'text' => '',
			'caption' => '',
			'image' => '',
		), $atts );

		$output = '';
		global $pegasus_popup_counter;
		$unique_id = $pegasus_popup_counter ? $pegasus_popup_counter : 0;
		//$id_chk = "{$a['id']}";
		$class_chk = "{$a['class']}";
		$type = "{$a['type']}" ? "{$a['type']}" : 'image';
		$text = "{$a['text']}" ? "{$a['text']}" : 'Learn More';
		$caption = "{$a['caption']}" ? "{$a['caption']}" : '';
		$image = "{$a['image']}" ? "{$a['image']}" : '';

		switch ( $type ) {
			case 'inline':
				$output .= '<div
					id="pegasus-popup-' . $unique_id . '"
					class="white-popup mfp-hide ' . $class_chk . '"
				>';
				$output .=   do_shortcode( $content );
				$output .= '</div>';

				$output .= '<a
					href="#pegasus-popup-' . $unique_id . '"
					class="btn popup"
					title="' . $caption . '"
				>';
				$output .= $text;
				$output .= '</a>';

				$pegasus_popup_counter++;
				break;

			case 'image': //mfp-wrap mfp-close-btn-in mfp-img-mobile mfp-ready

				$output .= '<div
					id="pegasus-popup-' . $unique_id . '"
					class="white-popup mfp-hide mfp-image-holder ' . $class_chk . '"
				>';
				$output .= '<div class="mfp-figure">';
				$output .= '<button title="Close (Esc)" type="button" class="mfp-close">×</button>';
				$output .= '<figure>';
				$output .=   wp_kses_post( do_shortcode( $content ) );
				$output .= '<figcaption><div class="mfp-bottom-bar"><div class="mfp-title">Caption. Can be aligned to any side and contain any HTML.</div><div class="mfp-counter">12</div></div></figcaption>';
				$output .= '</figure>';
				$output .= '</div>';
				$output .= '</div>';

				$output .= '<a
					href="#pegasus-popup-' . $unique_id . '"
					class="btn popup"
					title="' . $caption . '"
				>';
				$output .= $text;
				$output .= '</a>';
				$output .= '</div>';

				$pegasus_popup_counter++;
				break;

			case 'gallery':
				$output .= '<div id="pegasus-popup-' . $unique_id . '" class="white-popup mfp-hide ' . $class_chk . '" >';

				//$output .= '<div class="mfp-container mfp-image-holder mfp-s-ready"><div class="mfp-content"><div class="mfp-figure"><button title="Close (Esc)" type="button" class="mfp-close">×</button><figure>' . do_shortcode( $content ) . '<figcaption><div class="mfp-bottom-bar"><div class="mfp-title">The Uninvited Guest by Marsel Van Oosten</div><div class="mfp-counter">3 of 7</div></div></figcaption></figure></div></div><div class="mfp-preloader">Loading image #3...</div><button title="Previous (Left arrow key)" type="button" class="mfp-arrow mfp-arrow-left mfp-prevent-close"></button><button title="Next (Right arrow key)" type="button" class="mfp-arrow mfp-arrow-right mfp-prevent-close"></button></div>';
				$output .=   do_shortcode( $content );


				$output .= '</div>';

				$output .= '<a href="#pegasus-popup-' . $unique_id . '" class="btn popup" title="' . $caption . '" >' . $text . '</a>';
				$pegasus_popup_counter++;
				break;

			default:
				$output .= '<div id="pegasus-popup-' . $unique_id . '" class="white-popup mfp-hide'  . $class_chk . '" >';
				$output .=   do_shortcode( $content );
				$output .= '</div>';

				$output .= '<a href="#pegasus-popup-' . $unique_id . '" class="btn popup" title="' . $caption . '">' . $text . '</a>';
				$pegasus_popup_counter++;
				//$output .= '<div id="" class="popup" >';
				//$output .=   do_shortcode( $content );
				//$output .= '</div>';
				break;
		}

		wp_enqueue_style( 'magnific-popup-css' );
		wp_enqueue_style( 'pegasus-popup-plugin' );
		wp_enqueue_script( 'magnific-popup-js' );
		wp_enqueue_script( 'pegasus-popup-plugin' );

		return $output;
	}
	add_shortcode( 'popup', 'pegasus_popup_func' );

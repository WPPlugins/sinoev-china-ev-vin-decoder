<?php
/**
 * Plugin Name:       SinoEV China EV VIN Decoder
 * Plugin URI:        https://www.sinoev.net/vin
 * Description:       Embed a free 17-character China EV and passenger vehicle VIN decoder with offline WMI decode, typo repair, and live factory pre-check via shortcode or block.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            SinoEV (SHINENUX HONGKONG COMPANY LIMITED)
 * Author URI:        https://www.sinoev.net/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       sinoev-china-ev-vin-decoder
 */

defined( 'ABSPATH' ) || exit;

define( 'SINOEV_VIN_VERSION', '1.0.0' );
define( 'SINOEV_VIN_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SINOEV_VIN_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once SINOEV_VIN_PLUGIN_DIR . 'includes/class-sinoev-vin-core.php';
require_once SINOEV_VIN_PLUGIN_DIR . 'includes/class-sinoev-vin-rest.php';

function sinoev_vin_default_settings() {
	return array(
		'default_lang'    => 'auto',
		'default_theme'   => 'light',
		'show_powered_by' => false,
	);
}

function sinoev_vin_get_settings() {
	$saved = get_option( 'sinoev_vin_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, sinoev_vin_default_settings() );
}

function sinoev_vin_resolve_lang( $lang ) {
	$allowed = array( 'en', 'de', 'ar', 'ru', 'pl', 'uk' );
	$clean   = strtolower( substr( (string) $lang, 0, 2 ) );
	if ( in_array( $clean, $allowed, true ) ) {
		return $clean;
	}
	$locale = strtolower( substr( (string) determine_locale(), 0, 2 ) );
	return in_array( $locale, $allowed, true ) ? $locale : 'en';
}

function sinoev_vin_register_assets() {
	wp_register_style(
		'sinoev-vin-widget',
		SINOEV_VIN_PLUGIN_URL . 'assets/sinoev-vin-widget.css',
		array(),
		SINOEV_VIN_VERSION
	);
	wp_register_script(
		'sinoev-vin-widget',
		SINOEV_VIN_PLUGIN_URL . 'assets/sinoev-vin-widget.js',
		array(),
		SINOEV_VIN_VERSION,
		true
	);
	wp_localize_script(
		'sinoev-vin-widget',
		'SinoevVinConfig',
		array(
			'restUrl'    => esc_url_raw( rest_url( 'sinoev-vin/v1/check' ) ),
			'nonce'      => wp_create_nonce( 'wp_rest' ),
			'siteOrigin' => 'https://www.sinoev.net',
			'wmiMap'     => SinoEV_VIN_Core::get_wmi_map(),
		)
	);
}
add_action( 'init', 'sinoev_vin_register_assets' );

function sinoev_vin_render_widget( $atts = array() ) {
	$settings = sinoev_vin_get_settings();
	$merged   = shortcode_atts(
		array(
			'lang'  => $settings['default_lang'],
			'theme' => $settings['default_theme'],
		),
		$atts,
		'sinoev_vin_decoder'
	);

	$lang  = 'auto' === $merged['lang'] ? sinoev_vin_resolve_lang( 'auto' ) : sinoev_vin_resolve_lang( $merged['lang'] );
	$theme = 'dark' === $merged['theme'] ? 'dark' : 'light';
	$dir   = 'ar' === $lang ? 'rtl' : 'ltr';
	$show  = ! empty( $settings['show_powered_by'] ) ? '1' : '0';

	wp_enqueue_style( 'sinoev-vin-widget' );
	wp_enqueue_script( 'sinoev-vin-widget' );

	return sprintf(
		'<div class="sinoev-vin-widget sinoev-vin-theme-%s" data-sinoev-vin-widget="1" data-lang="%s" data-theme="%s" data-show-credit="%s" dir="%s"></div>',
		esc_attr( $theme ),
		esc_attr( $lang ),
		esc_attr( $theme ),
		esc_attr( $show ),
		esc_attr( $dir )
	);
}
add_shortcode( 'sinoev_vin_decoder', 'sinoev_vin_render_widget' );

function sinoev_vin_register_block() {
	if ( function_exists( 'register_block_type' ) ) {
		register_block_type(
			SINOEV_VIN_PLUGIN_DIR . 'blocks/vin-decoder',
			array(
				'render_callback' => 'sinoev_vin_render_widget',
			)
		);
	}
}
add_action( 'init', 'sinoev_vin_register_block' );

function sinoev_vin_register_rest_routes() {
	SinoEV_VIN_REST::register_routes();
}
add_action( 'rest_api_init', 'sinoev_vin_register_rest_routes' );

function sinoev_vin_register_settings_page() {
	add_options_page(
		__( 'SinoEV VIN Decoder', 'sinoev-china-ev-vin-decoder' ),
		__( 'SinoEV VIN', 'sinoev-china-ev-vin-decoder' ),
		'manage_options',
		'sinoev-china-ev-vin-decoder',
		'sinoev_vin_render_settings_page'
	);
}
add_action( 'admin_menu', 'sinoev_vin_register_settings_page' );

function sinoev_vin_sanitize_settings( $input ) {
	$allowed_langs = array( 'auto', 'en', 'uk', 'ru', 'ar', 'pl', 'de' );
	$lang          = isset( $input['default_lang'] ) ? sanitize_text_field( $input['default_lang'] ) : 'auto';
	$theme         = isset( $input['default_theme'] ) ? sanitize_text_field( $input['default_theme'] ) : 'light';
	return array(
		'default_lang'    => in_array( $lang, $allowed_langs, true ) ? $lang : 'auto',
		'default_theme'   => 'dark' === $theme ? 'dark' : 'light',
		'show_powered_by' => ! empty( $input['show_powered_by'] ),
	);
}

function sinoev_vin_register_settings() {
	register_setting(
		'sinoev_vin_settings_group',
		'sinoev_vin_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'sinoev_vin_sanitize_settings',
			'default'           => sinoev_vin_default_settings(),
		)
	);
}
add_action( 'admin_init', 'sinoev_vin_register_settings' );

function sinoev_vin_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = sinoev_vin_get_settings();
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'SinoEV China EV VIN Decoder', 'sinoev-china-ev-vin-decoder' ); ?></h1>
		<p><?php echo esc_html__( 'Use shortcode [sinoev_vin_decoder] or insert the SinoEV VIN Decoder block on any listing or article page.', 'sinoev-china-ev-vin-decoder' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'sinoev_vin_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="sinoev_vin_default_lang"><?php echo esc_html__( 'Default language', 'sinoev-china-ev-vin-decoder' ); ?></label></th>
					<td>
						<select id="sinoev_vin_default_lang" name="sinoev_vin_settings[default_lang]">
							<?php
							$langs = array(
								'auto' => __( 'Auto (site locale)', 'sinoev-china-ev-vin-decoder' ),
								'en'   => 'English',
								'uk'   => 'Ukrainian',
								'ru'   => 'Russian',
								'ar'   => 'Arabic (RTL)',
								'pl'   => 'Polish',
								'de'   => 'German',
							);
							foreach ( $langs as $code => $label ) {
								printf(
									'<option value="%s"%s>%s</option>',
									esc_attr( $code ),
									selected( $settings['default_lang'], $code, false ),
									esc_html( $label )
								);
							}
							?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="sinoev_vin_default_theme"><?php echo esc_html__( 'Default theme', 'sinoev-china-ev-vin-decoder' ); ?></label></th>
					<td>
						<select id="sinoev_vin_default_theme" name="sinoev_vin_settings[default_theme]">
							<option value="light" <?php selected( $settings['default_theme'], 'light' ); ?>><?php echo esc_html__( 'Light', 'sinoev-china-ev-vin-decoder' ); ?></option>
							<option value="dark" <?php selected( $settings['default_theme'], 'dark' ); ?>><?php echo esc_html__( 'Dark', 'sinoev-china-ev-vin-decoder' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php echo esc_html__( 'Credit link', 'sinoev-china-ev-vin-decoder' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="sinoev_vin_settings[show_powered_by]" value="1" <?php checked( ! empty( $settings['show_powered_by'] ) ); ?> />
							<?php echo esc_html__( 'Show a small "Powered by SinoEV VIN" link below the decoder widget (off by default).', 'sinoev-china-ev-vin-decoder' ); ?>
						</label>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

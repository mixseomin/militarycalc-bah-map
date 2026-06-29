<?php
/**
 * Plugin Name:       MilitaryCalc BAH Map
 * Plugin URI:        https://militarycalc.com/tools
 * Description:       Embed the free 2026 BAH-by-state map. Visitors tap their state and see their tax-free housing allowance. Shortcode and block. Loads from militarycalc.com.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.2
 * Author:            MilitaryCalc
 * Author URI:        https://militarycalc.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       militarycalc-bah-map
 *
 * This plugin embeds a widget served by militarycalc.com (an external service).
 * The plugin itself collects no data. See https://militarycalc.com/privacy and
 * https://militarycalc.com/terms.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MCBM_VERSION', '1.0.0' );
define( 'MCBM_EMBED_BASE', 'https://militarycalc.com/embed/bah-map' );

/** Settings-backed defaults shared by the shortcode and the block. */
function mcbm_defaults() {
	$o = get_option( 'mcbm_settings', array() );
	return array(
		'state'  => isset( $o['state'] ) ? $o['state'] : '',
		'grade'  => isset( $o['grade'] ) ? $o['grade'] : 'E-5',
		'deps'   => isset( $o['deps'] ) ? $o['deps'] : '1',
		'height' => isset( $o['height'] ) ? $o['height'] : 560,
	);
}

/** Paygrades the embedded widget supports. */
function mcbm_grades() {
	return array( 'E-3', 'E-4', 'E-5', 'E-6', 'E-7', 'O-1', 'O-2', 'O-3', 'O-4' );
}

/** 50 states + DC for the settings dropdown (value = 2-letter code). */
function mcbm_states() {
	return array(
		'' => '— Auto-detect the visitor —', 'AL' => 'Alabama', 'AK' => 'Alaska', 'AZ' => 'Arizona',
		'AR' => 'Arkansas', 'CA' => 'California', 'CO' => 'Colorado', 'CT' => 'Connecticut',
		'DE' => 'Delaware', 'DC' => 'District of Columbia', 'FL' => 'Florida', 'GA' => 'Georgia',
		'HI' => 'Hawaii', 'ID' => 'Idaho', 'IL' => 'Illinois', 'IN' => 'Indiana', 'IA' => 'Iowa',
		'KS' => 'Kansas', 'KY' => 'Kentucky', 'LA' => 'Louisiana', 'ME' => 'Maine', 'MD' => 'Maryland',
		'MA' => 'Massachusetts', 'MI' => 'Michigan', 'MN' => 'Minnesota', 'MS' => 'Mississippi',
		'MO' => 'Missouri', 'MT' => 'Montana', 'NE' => 'Nebraska', 'NV' => 'Nevada', 'NH' => 'New Hampshire',
		'NJ' => 'New Jersey', 'NM' => 'New Mexico', 'NY' => 'New York', 'NC' => 'North Carolina',
		'ND' => 'North Dakota', 'OH' => 'Ohio', 'OK' => 'Oklahoma', 'OR' => 'Oregon', 'PA' => 'Pennsylvania',
		'RI' => 'Rhode Island', 'SC' => 'South Carolina', 'SD' => 'South Dakota', 'TN' => 'Tennessee',
		'TX' => 'Texas', 'UT' => 'Utah', 'VT' => 'Vermont', 'VA' => 'Virginia', 'WA' => 'Washington',
		'WV' => 'West Virginia', 'WI' => 'Wisconsin', 'WY' => 'Wyoming',
	);
}

/** Build the responsive iframe from a set of (already-trusted) attributes. */
function mcbm_render( $atts ) {
	$a      = shortcode_atts( mcbm_defaults(), $atts, 'militarycalc_bah_map' );
	$height = max( 360, min( 1200, absint( $a['height'] ) ) );

	$params = array();
	if ( ! empty( $a['state'] ) ) {
		$params['state'] = sanitize_text_field( $a['state'] );
	}
	if ( ! empty( $a['grade'] ) ) {
		$params['grade'] = sanitize_text_field( $a['grade'] );
	}
	if ( '' !== (string) $a['deps'] ) {
		$params['deps'] = in_array( strtolower( (string) $a['deps'] ), array( '0', 'no', 'false' ), true ) ? '0' : '1';
	}

	$src = MCBM_EMBED_BASE;
	if ( ! empty( $params ) ) {
		$src .= '?' . http_build_query( $params );
	}

	return sprintf(
		'<iframe src="%1$s" width="100%%" height="%2$d" loading="lazy" style="border:0;display:block;max-width:100%%;border-radius:8px" title="%3$s"></iframe>',
		esc_url( $src ),
		$height,
		esc_attr__( '2026 BAH by state - MilitaryCalc', 'militarycalc-bah-map' )
	);
}
add_shortcode( 'militarycalc_bah_map', 'mcbm_render' );

/** Register the dynamic (server-rendered) block from block.json. */
function mcbm_register_block() {
	register_block_type(
		__DIR__ . '/blocks/bah-map',
		array( 'render_callback' => 'mcbm_block_render' )
	);
}
add_action( 'init', 'mcbm_register_block' );

function mcbm_block_render( $attributes ) {
	return mcbm_render(
		array(
			'state'  => isset( $attributes['state'] ) ? $attributes['state'] : '',
			'grade'  => isset( $attributes['grade'] ) ? $attributes['grade'] : '',
			'deps'   => isset( $attributes['deps'] ) ? ( $attributes['deps'] ? '1' : '0' ) : '',
			'height' => isset( $attributes['height'] ) ? $attributes['height'] : 560,
		)
	);
}

/** Editor script for the block (no build step; uses the wp.* globals). */
function mcbm_editor_assets() {
	wp_enqueue_script(
		'mcbm-block',
		plugins_url( 'blocks/bah-map/index.js', __FILE__ ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		MCBM_VERSION,
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'mcbm_editor_assets' );

/* ----------------------------------------------------------------------------
 * Settings page (Settings > BAH Map)
 * ------------------------------------------------------------------------- */
add_action(
	'admin_menu',
	function () {
		add_options_page( 'MilitaryCalc BAH Map', 'BAH Map', 'manage_options', 'mcbm', 'mcbm_settings_page' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting( 'mcbm', 'mcbm_settings', 'mcbm_sanitize' );
	}
);

function mcbm_sanitize( $in ) {
	$grades = mcbm_grades();
	$states = array_keys( mcbm_states() );
	return array(
		'state'  => ( isset( $in['state'] ) && in_array( $in['state'], $states, true ) ) ? $in['state'] : '',
		'grade'  => ( isset( $in['grade'] ) && in_array( $in['grade'], $grades, true ) ) ? $in['grade'] : 'E-5',
		'deps'   => ( isset( $in['deps'] ) && '1' === $in['deps'] ) ? '1' : '0',
		'height' => isset( $in['height'] ) ? max( 360, min( 1200, absint( $in['height'] ) ) ) : 560,
	);
}

function mcbm_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$d = mcbm_defaults();
	?>
	<div class="wrap">
		<h1>MilitaryCalc BAH Map</h1>
		<p>Add the map with the shortcode <code>[militarycalc_bah_map]</code> or the
		<strong>MilitaryCalc BAH Map</strong> block. The defaults below apply when you do not set them on the shortcode/block.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'mcbm' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="mcbm_state">Default state</label></th>
					<td>
						<select id="mcbm_state" name="mcbm_settings[state]">
							<?php foreach ( mcbm_states() as $code => $label ) : ?>
								<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $d['state'], $code ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
						<p class="description">Leave on auto-detect to show each visitor their own state.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="mcbm_grade">Default paygrade</label></th>
					<td>
						<select id="mcbm_grade" name="mcbm_settings[grade]">
							<?php foreach ( mcbm_grades() as $g ) : ?>
								<option value="<?php echo esc_attr( $g ); ?>" <?php selected( $d['grade'], $g ); ?>><?php echo esc_html( $g ); ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row">Dependents</th>
					<td><label><input type="checkbox" name="mcbm_settings[deps]" value="1" <?php checked( $d['deps'], '1' ); ?> /> With dependents</label></td>
				</tr>
				<tr>
					<th scope="row"><label for="mcbm_height">Height (px)</label></th>
					<td><input type="number" id="mcbm_height" name="mcbm_settings[height]" value="<?php echo esc_attr( $d['height'] ); ?>" min="360" max="1200" step="10" /></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<hr />
		<h2>Live preview</h2>
		<?php echo mcbm_render( array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- mcbm_render escapes its own output. ?>
		<p style="color:#666;font-size:12px">This widget is served by <a href="https://militarycalc.com" target="_blank" rel="noopener">militarycalc.com</a> (an external service). The plugin collects no data. See the
		<a href="https://militarycalc.com/privacy" target="_blank" rel="noopener">privacy policy</a> and
		<a href="https://militarycalc.com/terms" target="_blank" rel="noopener">terms</a>.</p>
	</div>
	<?php
}

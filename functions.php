<?php
// VPDL BSM theme setup and Pulse routing helpers.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_bsm_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
}
add_action( 'after_setup_theme', 'vpdl_bsm_setup' );

// Auto Site Title & Tagline (runs when theme is activated).
function vpdl_bsm_auto_site_identity() {
	update_option( 'blogname', 'VPDL Building Surveying' );
	update_option( 'blogdescription', 'Party Wall Notices, Schedules of Condition & Building Surveys · All Over UK' );
}
add_action( 'after_switch_theme', 'vpdl_bsm_auto_site_identity' );

// Auto SEO Meta Description.
function vpdl_bsm_meta_description() {
	$desc = get_bloginfo( 'description' );
	if ( empty( $desc ) || false !== stripos( $desc, 'No VAT' ) ) {
		$desc = 'Party Wall Notices, Schedules of Condition & Building Surveys · All Over UK';
	}
	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
}
add_action( 'wp_head', 'vpdl_bsm_meta_description', 1 );

function vpdl_bsm_enqueue_assets() {
	$style_path = get_stylesheet_directory() . '/style.css';
	$version    = file_exists( $style_path ) ? (string) filemtime( $style_path ) : '1.0.0';

	wp_enqueue_style(
		'vpdl-bsm-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'vpdl-bsm-style', get_stylesheet_uri(), array( 'vpdl-bsm-fonts' ), $version );
}
add_action( 'wp_enqueue_scripts', 'vpdl_bsm_enqueue_assets' );

function vpdl_bsm_brand_info() {
	return array(
		'code'       => 'BSM',
		'host'       => 'bsm.vpdl.co.uk',
		'phone'      => '+44 7806 990035',
		'whatsapp'   => 'https://wa.me/447806990035',
		'email'      => 'info@vpdl.co.uk',
		'coverage'   => 'All Over UK',
		'pulse_base' => defined( 'VPDL_PULSE_SITE_URL' ) ? untrailingslashit( VPDL_PULSE_SITE_URL ) : 'https://pulse.vpdl.co.uk',
	);
}

function vpdl_bsm_pulse_urls() {
	$brand         = vpdl_bsm_brand_info();
	$base          = $brand['pulse_base'];
	$dash          = $base . '/dashboard';
	$whatsapp_link = add_query_arg(
		'text',
		rawurlencode( 'Hi VPDL, I would like to speak to an expert about my building survey or Party Wall notice.' ),
		$brand['whatsapp']
	);

	return array(
		'expert'    => $whatsapp_link,
		'estimate'  => add_query_arg( array( 'entry' => 'estimate_60s', 'discipline' => 'bsm', 'redirect_to' => $dash ), $base . '/login' ),
		'contact'   => add_query_arg( array( 'entry' => 'contact', 'discipline' => 'bsm', 'redirect_to' => $dash ), $base . '/login' ),
		'dashboard' => add_query_arg( array( 'role' => 'customer', 'discipline' => 'bsm', 'tab' => 'estimates' ), $dash ),
	);
}
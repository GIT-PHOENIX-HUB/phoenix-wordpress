<?php
/**
 * Phoenix Electric theme bootstrap.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

define( 'PE_THEME_VERSION', '1.0.0' );
define( 'PE_THEME_DIR', get_template_directory() );
define( 'PE_THEME_URI', get_template_directory_uri() );

require PE_THEME_DIR . '/inc/facts.php';       // Business facts: one place, nothing hard-coded.
require PE_THEME_DIR . '/inc/content.php';     // Site map, services, copy.
require PE_THEME_DIR . '/inc/blocks.php';      // Block-markup builders used by the patterns.
require PE_THEME_DIR . '/inc/components.php';  // Shortcodes: header, footer, call button, guide, worksheet.
require PE_THEME_DIR . '/inc/estimate.php';    // Styles and pre-fills the existing estimate form.
require PE_THEME_DIR . '/inc/seo.php';         // Titles, descriptions, local business data.
require PE_THEME_DIR . '/inc/redirects.php';   // Old address -> new address map (404s only).
require PE_THEME_DIR . '/inc/setup.php';       // Appearance -> Phoenix Site Setup.

/**
 * Theme supports and editor styles.
 */
function pe_theme_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'style', 'script', 'search-form', 'gallery', 'caption' ) );
	add_editor_style( 'assets/css/phoenix.css' );
}
add_action( 'after_setup_theme', 'pe_theme_setup' );

/**
 * Front-end assets: one stylesheet, one deferred script, two preloaded fonts.
 */
function pe_enqueue_assets() {
	wp_enqueue_style( 'phoenix-electric', PE_THEME_URI . '/assets/css/phoenix.css', array(), PE_THEME_VERSION );
	wp_enqueue_script(
		'phoenix-electric',
		PE_THEME_URI . '/assets/js/phoenix.js',
		array(),
		PE_THEME_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'pe_enqueue_assets' );

/**
 * Head: mark JS as available before first paint, preload fonts, icons.
 */
function pe_head_early() {
	echo "<script>document.documentElement.classList.add('js');</script>\n";
	foreach ( array( 'inter-latin-var.woff2', 'cinzel-latin-var.woff2' ) as $font ) {
		printf(
			"<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n",
			esc_url( PE_THEME_URI . '/assets/fonts/' . $font )
		);
	}
	echo '<meta name="theme-color" content="#0a0a0a">' . "\n";
	if ( ! has_site_icon() ) {
		printf( "<link rel=\"icon\" type=\"image/png\" sizes=\"32x32\" href=\"%s\">\n", esc_url( PE_THEME_URI . '/assets/img/favicon-32.png' ) );
		printf( "<link rel=\"icon\" type=\"image/png\" sizes=\"512x512\" href=\"%s\">\n", esc_url( PE_THEME_URI . '/assets/img/site-icon-512.png' ) );
		printf( "<link rel=\"apple-touch-icon\" href=\"%s\">\n", esc_url( PE_THEME_URI . '/assets/img/apple-touch-icon.png' ) );
	}
}
add_action( 'wp_head', 'pe_head_early', 1 );

/**
 * Trim what the front end does not use.
 */
function pe_trim_front_end() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
}
add_action( 'init', 'pe_trim_front_end' );

/**
 * Button styles offered in the editor, matching the design system's buttons.
 */
function pe_register_block_styles() {
	$styles = array(
		'phoenix-red'     => __( 'Phoenix red', 'phoenix-electric' ),
		'phoenix-gold'    => __( 'Phoenix gold', 'phoenix-electric' ),
		'phoenix-outline' => __( 'Outline', 'phoenix-electric' ),
		'phoenix-dashed'  => __( 'Dashed gold', 'phoenix-electric' ),
	);
	foreach ( $styles as $name => $label ) {
		register_block_style( 'core/button', array( 'name' => $name, 'label' => $label ) );
	}
	register_block_style( 'core/group', array( 'name' => 'phoenix-glass', 'label' => __( 'Glass card', 'phoenix-electric' ) ) );
}
add_action( 'init', 'pe_register_block_styles' );

/**
 * Pattern categories and the patterns built from inc/content.php.
 */
function pe_register_patterns() {
	register_block_pattern_category( 'phoenix-pages', array( 'label' => __( 'Phoenix: whole pages', 'phoenix-electric' ) ) );
	register_block_pattern_category( 'phoenix-sections', array( 'label' => __( 'Phoenix: sections', 'phoenix-electric' ) ) );

	foreach ( pe_services() as $slug => $service ) {
		register_block_pattern(
			'phoenix-electric/service-' . $slug,
			array(
				'title'       => sprintf( /* translators: %s: service name */ __( 'Service page: %s', 'phoenix-electric' ), $service['title'] ),
				'description' => $service['card'],
				'categories'  => array( 'phoenix-pages' ),
				'content'     => pe_build_service_page( $slug ),
			)
		);
	}
}
add_action( 'init', 'pe_register_patterns' );

/**
 * Body classes the stylesheet keys off.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function pe_body_classes( $classes ) {
	$classes[] = 'pe-site';
	if ( pe_preview_mode() ) {
		$classes[] = 'pe-preview';
	}
	return $classes;
}
add_filter( 'body_class', 'pe_body_classes' );

<?php
/**
 * Old address -> new address redirects.
 *
 * Rules come from data/redirects.php plus any added on the setup screen. A rule
 * only fires on a "page not found", so it can never take over a real page.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

/**
 * Normalise a path for matching: lower case, no domain, no outer slashes.
 *
 * @param string $path Path or URL.
 * @return string
 */
function pe_redirect_key( $path ) {
	$path = (string) wp_parse_url( trim( $path ), PHP_URL_PATH );
	return strtolower( trim( rawurldecode( $path ), "/ \t" ) );
}

/**
 * Rules typed on the setup screen, one per line: "old-path /new-path/".
 *
 * @return string[] old key => new path
 */
function pe_redirect_extra_rules() {
	$rules = array();
	$lines = preg_split( '/\r\n|\r|\n/', (string) get_option( 'pe_redirects_extra', '' ) );
	foreach ( (array) $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line || '#' === $line[0] ) {
			continue;
		}
		$parts = preg_split( '/\s*(?:=>|->|,|\s)\s*/', $line, 2 );
		if ( 2 !== count( $parts ) ) {
			continue;
		}
		$old = pe_redirect_key( $parts[0] );
		$new = trim( $parts[1] );
		if ( '' !== $old && '' !== $new && '/' === $new[0] ) {
			$rules[ $old ] = $new;
		}
	}
	return $rules;
}

/**
 * All rules. Screen rules win over the file.
 *
 * @return string[]
 */
function pe_redirect_rules() {
	$file  = require PE_THEME_DIR . '/data/redirects.php';
	$rules = array();
	foreach ( (array) $file as $old => $new ) {
		$rules[ pe_redirect_key( $old ) ] = $new;
	}
	return apply_filters( 'pe_redirect_rules', array_merge( $rules, pe_redirect_extra_rules() ) );
}

/**
 * Send an old address to its new home, permanently, when nothing else matched.
 */
function pe_maybe_redirect() {
	if ( ! is_404() || is_admin() ) {
		return;
	}
	$request = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$key     = pe_redirect_key( $request );
	$base    = pe_redirect_key( home_url( '/' ) );
	if ( '' !== $base && 0 === strpos( $key, $base ) ) {
		$key = trim( substr( $key, strlen( $base ) ), '/' );
	}
	if ( '' === $key ) {
		return;
	}
	$rules = pe_redirect_rules();
	if ( ! isset( $rules[ $key ] ) ) {
		return;
	}
	$target = home_url( $rules[ $key ] );
	if ( pe_redirect_key( $target ) === pe_redirect_key( home_url( '/' . $key . '/' ) ) ) {
		return; // Would point at itself.
	}
	wp_safe_redirect( $target, 301, 'Phoenix Electric theme' );
	exit;
}
add_action( 'template_redirect', 'pe_maybe_redirect', 1 );

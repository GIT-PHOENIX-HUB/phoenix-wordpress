<?php
/**
 * The existing estimate form, [phoenix_estimate_form], used as-is.
 *
 * The theme does not ship a form of its own. It filters the plugin's output to:
 *   1. pre-fill the description with answers from the guide or the worksheet;
 *   2. add autocomplete / inputmode hints so phones offer the right keyboard
 *      and saved contact details;
 *   3. default the state to Colorado.
 * Styling to match the brand track is in assets/css/phoenix.css. If the plugin's
 * markup changes, each replacement simply stops matching and the form still works.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

/**
 * Filter the estimate form's HTML.
 *
 * @param string $output Shortcode output.
 * @param string $tag    Shortcode tag.
 * @return string
 */
function pe_filter_estimate_form( $output, $tag ) {
	if ( 'phoenix_estimate_form' !== $tag || ! is_string( $output ) || '' === $output ) {
		return $output;
	}

	// 2. Input hints.
	$hints = array(
		'first_name' => 'autocomplete="given-name"',
		'last_name'  => 'autocomplete="family-name"',
		'address'    => 'autocomplete="street-address"',
		'city'       => 'autocomplete="address-level2"',
		'state'      => 'autocomplete="address-level1"',
		'zip'        => 'autocomplete="postal-code" inputmode="numeric"',
		'phone'      => 'autocomplete="tel" inputmode="tel"',
		'email'      => 'autocomplete="email" inputmode="email"',
	);
	foreach ( $hints as $name => $attrs ) {
		$output = preg_replace( '/(\sname="' . preg_quote( $name, '/' ) . '")/', '$1 ' . $attrs, $output, 1 );
	}

	// 3. Default the state to Colorado when nothing is selected yet.
	if ( false === strpos( $output, 'selected=' ) ) {
		$output = preg_replace( '/<option value="CO"\s*>/', '<option value="CO" selected="selected">', $output, 1 );
	}

	// 1. Pre-fill an empty description.
	// Not after a submit: the request has been sent, so the box starts clean.
	$summary = isset( $_GET['pe_ef_flash'] ) ? '' : pe_request_summary(); // phpcs:ignore WordPress.Security.NonceVerification
	if ( '' !== $summary ) {
		$count  = 0;
		$output = preg_replace_callback(
			'/(<textarea\b[^>]*\bname="description"[^>]*>)\s*(<\/textarea>)/',
			static function ( $m ) use ( $summary ) {
				return $m[1] . esc_textarea( $summary ) . $m[2];
			},
			$output,
			1,
			$count
		);
		if ( $count ) {
			$notice = '<p class="pe-prefill" role="status">' . pe_icon( 'check', 18 ) . '<span>Your answers are already in the description below. Add anything else we should know.</span></p>';
			$output = $notice . $output;
		}
	}

	return $output;
}
add_filter( 'do_shortcode_tag', 'pe_filter_estimate_form', 10, 2 );

/**
 * [phoenix_estimate] — the form when the plugin is active, a plain notice when
 * it is not. Used by the free-estimate template so the page never shows a raw
 * shortcode.
 *
 * @return string
 */
function pe_sc_estimate() {
	if ( shortcode_exists( 'phoenix_estimate_form' ) ) {
		return do_shortcode( '[phoenix_estimate_form]' );
	}
	$out = '<div class="pe-card"><p><strong>The estimate form is not switched on.</strong> Activate the "Phoenix Electric Estimate Form" plugin and it appears here.</p>';
	return $out . '<div class="pe-actions">' . pe_call_button( 'red', 'Call' ) . '</div></div>';
}
add_shortcode( 'phoenix_estimate', 'pe_sc_estimate' );

/**
 * Keep the visitor on the form page after they submit.
 *
 * The plugin (v1.1.0) redirects to wp_get_referer(), which WordPress returns
 * as false when a form posts to its own address. The plugin then falls back to
 * the home page, so the "thank you" or the list of errors is never seen. Until
 * that is fixed in the plugin, send the redirect back to the page the form was
 * posted from.
 *
 * @param string $location Redirect target.
 * @return string
 */
function pe_fix_estimate_redirect( $location ) {
	if ( empty( $_POST['pe_ef_submit'] ) || false === strpos( $location, 'pe_ef_flash=' ) || empty( $_SERVER['REQUEST_URI'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- the plugin has verified its nonce before redirecting.
		return $location;
	}
	$token = '';
	if ( preg_match( '/[?&]pe_ef_flash=([A-Za-z0-9]+)/', $location, $m ) ) {
		$token = $m[1];
	}
	if ( '' === $token ) {
		return $location;
	}
	$path = (string) wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH );
	$home = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '' === $path || 0 !== strpos( $path, $home ) ) {
		return $location;
	}
	$scheme_host = preg_replace( '#^(https?://[^/]+).*$#', '$1', home_url( '/' ) );
	return add_query_arg( 'pe_ef_flash', $token, $scheme_host . $path ) . '#pe-ef-form';
}
add_filter( 'wp_redirect', 'pe_fix_estimate_redirect' );

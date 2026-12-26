<?php
/**
 * Business facts.
 *
 * Every fact a visitor could rely on (phone, licence line, service towns, hours)
 * lives in one option, edited at Appearance -> Phoenix Site Setup. Nothing is
 * hard-coded in templates. A fact that has not been entered shows as a labelled
 * "NEEDS SHANE" tag while preview mode is on, and is left out entirely once
 * preview mode is off, so an unconfirmed fact can never reach a visitor.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

/**
 * Fact definitions: key => label, help, input type, default.
 *
 * @return array[]
 */
function pe_fact_fields() {
	return array(
		'phone'            => array(
			'label' => 'Office phone',
			'help'  => 'The number customers should call. Shown in the header, the phone bar and every call button. Format: (720) 555-0100.',
			'type'  => 'text',
		),
		'email'            => array(
			'label' => 'Public email',
			'help'  => 'Shown on the contact page. The estimate form keeps emailing the address set in the form plugin either way.',
			'type'  => 'text',
		),
		'hours'            => array(
			'label' => 'Office hours',
			'help'  => 'One line, e.g. "Mon-Fri 7am-4pm". Used on the contact page and in search data.',
			'type'  => 'text',
		),
		'after_hours'      => array(
			'label' => 'After-hours / emergency line',
			'help'  => 'One sentence on what happens when someone calls after hours. Leave empty if there is no after-hours service.',
			'type'  => 'text',
		),
		'credentials'      => array(
			'label' => 'Credentials line',
			'help'  => 'Short facts separated by a middle dot, e.g. "Licensed · Insured". Only what is true and current.',
			'type'  => 'text',
		),
		'license'          => array(
			'label' => 'Licence line',
			'help'  => 'Exactly as it should read in the footer, e.g. "Colorado Electrical Contractor #000000".',
			'type'  => 'text',
		),
		'generac_status'   => array(
			'label' => 'Generac status',
			'help'  => 'The exact dealer wording Generac allows you to use, e.g. "Authorized Generac Dealer".',
			'type'  => 'text',
		),
		'established'      => array(
			'label' => 'In business since',
			'help'  => 'A year or short phrase. Shown on the about page only when filled.',
			'type'  => 'text',
		),
		'area_summary'     => array(
			'label'   => 'Service area, one line',
			'help'    => 'Shown under the logo and in the footer.',
			'type'    => 'text',
			'default' => 'Colorado Front Range',
		),
		'service_towns'    => array(
			'label' => 'Towns and counties served',
			'help'  => 'One per line. Drives the service-area page, the area checker and search data.',
			'type'  => 'textarea',
		),
		'address_street'   => array(
			'label' => 'Street address (optional)',
			'help'  => 'Leave empty if the office is not open to the public.',
			'type'  => 'text',
		),
		'address_city'     => array(
			'label' => 'City',
			'help'  => '',
			'type'  => 'text',
		),
		'address_region'   => array(
			'label'   => 'State',
			'help'    => '',
			'type'    => 'text',
			'default' => 'CO',
		),
		'address_postal'   => array(
			'label' => 'ZIP',
			'help'  => '',
			'type'  => 'text',
		),
		'about_story'      => array(
			'label' => 'About: the company story',
			'help'  => 'Two or three short paragraphs in Shane\'s own words. Blank line between paragraphs.',
			'type'  => 'textarea',
		),
		'reviews_url'      => array(
			'label' => 'Reviews link',
			'help'  => 'Link to the Google Business Profile (or wherever real reviews live). The theme links out; it never prints review text or star counts.',
			'type'  => 'url',
		),
		'facebook_url'     => array(
			'label' => 'Facebook page',
			'help'  => '',
			'type'  => 'url',
		),
	);
}

/**
 * All stored facts merged over defaults.
 *
 * @return string[]
 */
function pe_facts() {
	static $facts = null;
	if ( null !== $facts ) {
		return $facts;
	}
	$stored = get_option( 'pe_facts', array() );
	$stored = is_array( $stored ) ? $stored : array();
	$facts  = array();
	foreach ( pe_fact_fields() as $key => $def ) {
		$value         = isset( $stored[ $key ] ) ? (string) $stored[ $key ] : ( isset( $def['default'] ) ? $def['default'] : '' );
		$facts[ $key ] = trim( $value );
	}
	return $facts;
}

/**
 * One fact, raw (unescaped). Empty string when not entered.
 *
 * @param string $key Fact key.
 * @return string
 */
function pe_fact( $key ) {
	$facts = pe_facts();
	return isset( $facts[ $key ] ) ? $facts[ $key ] : '';
}

/**
 * Is the site in preview mode? On by default; turned off as a go-live step.
 *
 * @return bool
 */
function pe_preview_mode() {
	return '0' !== (string) get_option( 'pe_preview_mode', '1' );
}

/**
 * The labelled placeholder shown for anything that still needs Shane.
 * Renders nothing once preview mode is off.
 *
 * @param string $what Plain-words name of what is missing.
 * @return string HTML.
 */
function pe_needs( $what ) {
	if ( ! pe_preview_mode() ) {
		return '';
	}
	return '<span class="pe-needs"><span class="pe-needs__dot" aria-hidden="true"></span><span class="screen-reader-text">Placeholder: </span>Needs Shane · ' . esc_html( $what ) . '</span>';
}

/**
 * A fact as safe HTML, or its placeholder.
 *
 * @param string $key Fact key.
 * @return string
 */
function pe_fact_html( $key ) {
	$value = pe_fact( $key );
	if ( '' !== $value ) {
		return esc_html( $value );
	}
	$fields = pe_fact_fields();
	return pe_needs( isset( $fields[ $key ] ) ? strtolower( $fields[ $key ]['label'] ) : $key );
}

/**
 * tel: link target for the office phone, or '' when there is no usable number.
 *
 * @return string
 */
function pe_phone_href() {
	$digits = preg_replace( '/\D+/', '', pe_fact( 'phone' ) );
	if ( 11 === strlen( $digits ) && '1' === $digits[0] ) {
		$digits = substr( $digits, 1 );
	}
	return 10 === strlen( $digits ) ? 'tel:+1' . $digits : '';
}

/**
 * Service towns as a clean list.
 *
 * @return string[]
 */
function pe_service_towns() {
	$lines = preg_split( '/\r\n|\r|\n/', pe_fact( 'service_towns' ) );
	$lines = array_filter( array_map( 'trim', (array) $lines ) );
	return array_values( array_unique( $lines ) );
}

/**
 * Sanitize the facts option on save.
 *
 * @param mixed $input Raw option value.
 * @return string[]
 */
function pe_sanitize_facts( $input ) {
	$clean = array();
	$input = is_array( $input ) ? $input : array();
	foreach ( pe_fact_fields() as $key => $def ) {
		$raw = isset( $input[ $key ] ) && is_string( $input[ $key ] ) ? $input[ $key ] : '';
		if ( 'textarea' === $def['type'] ) {
			$clean[ $key ] = sanitize_textarea_field( $raw );
		} elseif ( 'url' === $def['type'] ) {
			$clean[ $key ] = esc_url_raw( trim( $raw ) );
		} else {
			$clean[ $key ] = sanitize_text_field( $raw );
		}
	}
	return $clean;
}

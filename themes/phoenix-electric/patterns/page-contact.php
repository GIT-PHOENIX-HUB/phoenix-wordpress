<?php
/**
 * Title: Contact page
 * Slug: phoenix-electric/page-contact
 * Categories: phoenix-pages
 * Description: Contact: phone, email and hours from the setup screen, and the ways to start a request.
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'Contact',
		'title'   => 'Contact Phoenix Electric',
		'lede'    => 'Call the office, or send a request and we will come back to you.',
		'call'    => false,
	)
);

$right  = pe_b_group(
	pe_b_p( 'Start a request', 'pe-zone pe-zone--gold' ) .
	pe_b_heading( 'Tell us about the job', 2, 'pe-card__title' ) .
	pe_b_p( 'The estimate form is the quickest way to get the details to the right person.' ) .
	pe_b_buttons(
		array(
			array( 'text' => 'Request a free estimate', 'path' => '/free-estimate/', 'style' => 'red' ),
			array( 'text' => 'What do I need?', 'path' => '/what-do-i-need/', 'style' => 'dashed' ),
		)
	),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);
$right .= pe_b_group(
	pe_b_p( 'Emergency', 'pe-zone pe-zone--red' ) .
	pe_b_p( 'Smoke, fire, or anyone hurt: call 911. A downed or sagging power line: stay well away and call your utility. For anything else urgent, call us rather than writing.' ),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);

echo pe_b_section(
	pe_b_group( pe_b_shortcode( '[phoenix_contact_card]' ) . pe_b_group( $right, array( 'class' => 'pe-stack' ) ), array( 'class' => 'pe-split pe-split--even' ) )
);

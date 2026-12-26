<?php
/**
 * Title: About page
 * Slug: phoenix-electric/page-about
 * Categories: phoenix-pages
 * Description: About: the company story (from the setup screen), how we work, credentials.
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'About',
		'title'   => 'About Phoenix Electric',
		'lede'    => 'A residential and commercial electrical contractor on the Colorado Front Range.',
		'buttons' => array( array( 'text' => 'Request a free estimate', 'path' => '/free-estimate/', 'style' => 'red' ) ),
	)
);

$story  = pe_b_group(
	pe_b_shortcode( '[phoenix_logo]' ),
	array( 'class' => 'pe-about__logo' )
);
$story .= pe_b_group(
	pe_b_p( 'Our story', 'pe-zone pe-zone--gold' ) .
	pe_b_heading( 'Who we are', 2, 'pe-title' ) .
	pe_b_shortcode( '[phoenix_since]' ) .
	pe_b_shortcode( '[phoenix_about_story]' ) .
	pe_b_shortcode( '[phoenix_credentials]' ),
	array( 'class' => 'pe-about__text' )
);
echo pe_b_section( pe_b_group( $story, array( 'class' => 'pe-split pe-split--about' ) ) );

$ways = array(
	array( 'Plain words', 'We tell you what we found and what it takes, without the jargon.' ),
	array( 'Done to code', 'Permits where the job needs them. Inspections passed. Work we would be glad to have in our own homes.' ),
	array( 'No surprises', 'A price before the work. If something changes, you hear it first.' ),
	array( 'Respect for the place', 'It is your home or your business. We protect it while we work and clean up when we are done.' ),
);
$cards = '';
foreach ( $ways as $item ) {
	$cards .= pe_b_group(
		pe_b_heading( esc_html( $item[0] ), 3, 'pe-card__title' ) . pe_b_p( esc_html( $item[1] ) ),
		array( 'class' => 'pe-card is-style-phoenix-glass' )
	);
}
echo pe_b_section( pe_b_intro( 'How we work', 'What you can expect from us', '', 'red' ) . pe_b_group( $cards, array( 'class' => 'pe-grid pe-grid--4' ) ) );

echo pe_b_section(
	pe_b_shortcode( '[phoenix_photo_slots count="3" labels="The crew|A Phoenix truck|Shane on a job"]' ),
	array( 'class' => 'pe-section--gallery' )
);

echo pe_b_cta();

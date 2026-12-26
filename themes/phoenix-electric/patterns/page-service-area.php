<?php
/**
 * Title: Service area page
 * Slug: phoenix-electric/page-service-area
 * Categories: phoenix-pages
 * Description: Service area: the towns list from the setup screen, with a type-to-check box.
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'Where we work',
		'title'   => 'Service area',
		'lede'    => 'Phoenix Electric works on the Colorado Front Range. Check your town below, or just ask.',
		'buttons' => array( array( 'text' => 'Request a free estimate', 'path' => '/free-estimate/', 'style' => 'red' ) ),
	)
);

echo pe_b_section( pe_b_shortcode( '[phoenix_area]' ), array( 'narrow' => true ) );

$cards  = pe_b_group(
	pe_b_heading( 'Close, but not listed?', 3, 'pe-card__title' ) . pe_b_p( 'Ask. Whether we can come depends on the job as much as the distance.' ),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);
$cards .= pe_b_group(
	pe_b_heading( 'Builders', 3, 'pe-card__title' ) . pe_b_p( 'Licensing is by jurisdiction. Tell us where the project is and we will confirm before we bid.' ),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);
echo pe_b_section( pe_b_group( $cards, array( 'class' => 'pe-grid pe-grid--2' ) ), array( 'narrow' => true ) );

echo pe_b_cta( 'Tell us where the job is', 'Put the address on the estimate form and we will tell you whether we cover it.' );

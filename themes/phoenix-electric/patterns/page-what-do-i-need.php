<?php
/**
 * Title: What do I need? (guide) page
 * Slug: phoenix-electric/page-what-do-i-need
 * Categories: phoenix-pages
 * Description: The guided path: a few questions, a recommendation, then the estimate form with the answers filled in.
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'A short guide',
		'title'   => 'What do I need?',
		'lede'    => 'Answer three or four questions. We point you to the right service and carry your answers into the estimate form.',
		'call'    => false,
	)
);

echo pe_b_section( pe_b_shortcode( '[phoenix_guide]' ), array( 'narrow' => true, 'class' => 'pe-section--tool' ) );

echo pe_b_section(
	pe_b_group(
		pe_b_heading( 'Rather talk it through?', 2, 'pe-title' ) .
		pe_b_p( 'Call the office. A two-minute conversation often gets there faster.', 'pe-lede' ) .
		pe_b_group( pe_b_shortcode( '[phoenix_call style="gold"]' ), array( 'class' => 'pe-actions pe-actions--center' ) ),
		array( 'class' => 'pe-center' )
	),
	array( 'narrow' => true )
);

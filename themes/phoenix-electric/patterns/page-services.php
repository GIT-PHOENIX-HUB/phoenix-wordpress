<?php
/**
 * Title: Services page
 * Slug: phoenix-electric/page-services
 * Categories: phoenix-pages
 * Description: Services overview: every service as a card, how a job goes, and the guide.
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'Residential · Commercial',
		'title'   => 'Electrical services',
		'lede'    => 'Pick the one that sounds like your job. Each page says when to call, what the work covers and what to expect.',
		'buttons' => array(
			array( 'text' => 'Request a free estimate', 'path' => '/free-estimate/', 'style' => 'red' ),
			array( 'text' => 'What do I need?', 'path' => '/what-do-i-need/', 'style' => 'dashed' ),
		),
	)
);

echo pe_b_section( pe_b_shortcode( '[phoenix_services extras="1"]' ), array( 'class' => 'pe-section--services' ) );
echo pe_b_steps();
echo pe_b_cta( 'Do not see your job?', 'Describe it in your own words. If it carries current, we probably do it.' );

<?php
/**
 * Title: Page not found
 * Slug: phoenix-electric/page-404
 * Categories: phoenix-pages
 * Description: The not-found page, with the ways back in.
 * Inserter: false
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'Page not found',
		'title'   => 'That page is not here',
		'lede'    => 'It may have moved when the site was rebuilt. These will get you where you were going.',
		'buttons' => array(
			array( 'text' => 'Home', 'path' => '/', 'style' => 'red' ),
			array( 'text' => 'Services', 'path' => '/services/', 'style' => 'outline' ),
			array( 'text' => 'Free estimate', 'path' => '/free-estimate/', 'style' => 'gold' ),
		),
	)
);
echo pe_b_section( pe_b_shortcode( '[phoenix_services extras="1" compact="1"]' ) );

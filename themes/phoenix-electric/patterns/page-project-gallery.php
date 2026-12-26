<?php
/**
 * Title: Project gallery page
 * Slug: phoenix-electric/page-project-gallery
 * Categories: phoenix-pages
 * Description: Gallery page. Ships with labelled empty frames; add a Gallery block with real photos.
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'Our work',
		'title'   => 'Project gallery',
		'lede'    => 'Finished work, photographed as we left it.',
		'buttons' => array( array( 'text' => 'Request a free estimate', 'path' => '/free-estimate/', 'style' => 'red' ) ),
	)
);

echo pe_b_section(
	pe_b_shortcode( '[phoenix_photo_slots count="9" labels="Panel upgrade|Service upgrade|Generator install|Generator install|EV charger|Kitchen lighting|Exterior lighting|New construction rough-in|Commercial"]' ) .
	pe_b_shortcode( '[phoenix_gallery_help]' ),
	array( 'class' => 'pe-section--gallery' )
);

echo pe_b_cta( 'Want yours to look like this?', 'Tell us about the job.' );

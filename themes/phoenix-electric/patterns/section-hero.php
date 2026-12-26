<?php
/**
 * Title: Page hero
 * Slug: phoenix-electric/section-hero
 * Categories: phoenix-sections
 * Description: Eyebrow, page title, one-line lede, estimate and call buttons over the phoenix watermark.
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'Eyebrow',
		'title'   => 'Page title',
		'lede'    => 'One plain sentence about what this page is for.',
		'buttons' => array( array( 'text' => 'Request a free estimate', 'path' => '/free-estimate/', 'style' => 'red' ) ),
	)
);

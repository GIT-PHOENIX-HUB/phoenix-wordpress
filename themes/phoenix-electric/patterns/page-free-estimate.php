<?php
/**
 * Title: Free estimate page
 * Slug: phoenix-electric/page-free-estimate
 * Categories: phoenix-pages
 * Description: The existing estimate form, with what happens next beside it.
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'Free estimate',
		'title'   => 'Request a free estimate',
		'lede'    => 'Tell us what you need and where. A few lines are enough to start.',
		'call'    => false,
	)
);

$form = pe_b_group( pe_b_shortcode( '[phoenix_estimate]' ), array( 'class' => 'pe-card pe-card--form is-style-phoenix-glass', 'anchor' => 'estimate' ) );

$next  = pe_b_group(
	pe_b_p( 'What happens next', 'pe-zone pe-zone--gold' ) .
	pe_b_list(
		array(
			'Your request reaches the office.',
			'We get back to you to ask anything we need and to arrange a time to look.',
			'You get an estimate before any work starts.',
		),
		'pe-numbered',
		true
	),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);
$next .= pe_b_group(
	pe_b_p( 'Urgent?', 'pe-zone pe-zone--red' ) .
	pe_b_p( 'Do not wait on a form. If there is smoke, fire or anyone is hurt, call 911. Otherwise call us.' ) .
	pe_b_shortcode( '[phoenix_call style="red"]' ),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);
$next .= pe_b_group(
	pe_b_p( 'Not sure what to ask for?', 'pe-zone pe-zone--green' ) .
	pe_b_p( 'Three questions and we fill in the description for you.' ) .
	pe_b_buttons( array( array( 'text' => 'What do I need?', 'path' => '/what-do-i-need/', 'style' => 'dashed' ) ) ),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);

echo pe_b_section(
	pe_b_group( $form . pe_b_group( $next, array( 'class' => 'pe-stack' ) ), array( 'class' => 'pe-split pe-split--form' ) ),
	array( 'class' => 'pe-section--form' )
);

<?php
/**
 * Title: New construction (builders) page
 * Slug: phoenix-electric/page-new-construction
 * Categories: phoenix-pages
 * Description: For builders: what we commit to, the stages of the job, what to send for a bid, FAQs.
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'For builders',
		'title'   => 'New construction electrical',
		'lede'    => 'You need an electrician who bids from the plans, shows up when the schedule says, and passes inspection. That is the job.',
		'buttons' => array(
			array( 'text' => 'Ask for a bid', 'path' => '/free-estimate/?pe_need=build', 'style' => 'red' ),
		),
	)
);

$commit = array(
	array( 'Bids from your plans', 'A written scope priced from the drawings, so you can compare like with like.' ),
	array( 'A schedule you can build around', 'Tell us the rough-in and trim dates. We plan crews to them and tell you early if something upstream moves ours.' ),
	array( 'Inspections handled', 'We call them in, meet the inspector where needed, and close out corrections.' ),
	array( 'Changes in writing', 'Priced before the work is done. Nobody is surprised at the end.' ),
);
$cards = '';
foreach ( $commit as $item ) {
	$cards .= pe_b_group(
		pe_b_heading( esc_html( $item[0] ), 3, 'pe-card__title' ) . pe_b_p( esc_html( $item[1] ) ),
		array( 'class' => 'pe-card is-style-phoenix-glass' )
	);
}
echo pe_b_section( pe_b_intro( 'What builders get', 'Four things we hold ourselves to', '', 'gold' ) . pe_b_group( $cards, array( 'class' => 'pe-grid pe-grid--4' ) ) );

$stages = array(
	'<strong>Temporary power.</strong> So the other trades can work.',
	'<strong>Underground and slab.</strong> Conduit and boxes that have to go in before concrete.',
	'<strong>Rough-in.</strong> Boxes, cable, panels and low-voltage runs while the framing is open.',
	'<strong>Rough inspection.</strong> Before insulation and drywall.',
	'<strong>Trim.</strong> Devices, fixtures, appliances and equipment connected and tested.',
	'<strong>Final inspection and walk-through.</strong> Panel labelled, everything working, corrections closed.',
);
$send   = array(
	'The plans, with electrical sheets if there are any',
	'A fixture and appliance schedule, or allowances',
	'The jurisdiction and the utility',
	'Target dates for rough-in and trim',
	'Anything unusual: generator, EV, solar-ready, low voltage',
);
$cols  = pe_b_group(
	pe_b_p( 'Start to finish', 'pe-zone pe-zone--red' ) . pe_b_heading( 'The stages of the job', 2, 'pe-title' ) . pe_b_list( $stages, 'pe-numbered', true ),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);
$cols .= pe_b_group(
	pe_b_p( 'For a tight bid', 'pe-zone pe-zone--gold' ) . pe_b_heading( 'What to have ready', 2, 'pe-title' ) . pe_b_list( array_map( 'esc_html', $send ), 'pe-checklist' ) .
	pe_b_p( 'Tell us about the project on the estimate form. We reply with where to send the plans.', 'pe-note' ) .
	pe_b_shortcode( '[phoenix_needs what="jurisdictions where Phoenix holds a licence"]' ) .
	pe_b_shortcode( '[phoenix_needs what="builder references or project list, if you want one shown"]' ),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);
echo pe_b_section( pe_b_group( $cols, array( 'class' => 'pe-grid pe-grid--2' ) ) );

echo pe_b_faq( pe_builder_faqs(), 'Builder questions' );
echo pe_b_cta( 'Have plans ready?', 'Tell us the jurisdiction, the size of the job and your dates.' );

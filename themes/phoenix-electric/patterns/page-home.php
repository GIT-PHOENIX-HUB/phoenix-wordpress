<?php
/**
 * Title: Home page
 * Slug: phoenix-electric/page-home
 * Categories: phoenix-pages
 * Description: Hero with the phoenix watermark and start-here card, the three kinds of visitor, services, how a job goes, generators, service area.
 * Inserter: true
 *
 * @package PhoenixElectric
 */

// Hero.
$copy  = pe_b_p( 'Phoenix Electric', 'pe-eyebrow' );
$copy .= pe_b_heading( 'Electrical work for Colorado homes, builders and businesses', 1, 'pe-hero__title' );
$copy .= pe_b_p( 'Service calls, panel upgrades, EV chargers, Generac generators, and wiring for new construction. Tell us what is going on and we will tell you plainly what it takes.', 'pe-lede' );
$copy .= pe_b_group(
	pe_b_buttons( array( array( 'text' => 'Request a free estimate', 'path' => '/free-estimate/', 'style' => 'red' ) ) ) . pe_b_shortcode( '[phoenix_call style="gold"]' ),
	array( 'class' => 'pe-actions' )
);
$copy .= pe_b_shortcode( '[phoenix_credentials]' );

$grid = pe_b_group( $copy, array( 'class' => 'pe-hero__copy' ) ) . pe_b_shortcode( '[phoenix_start_card]' );
echo pe_b_group(
	pe_b_shortcode( '[phoenix_watermark strong="1"]' ) . pe_b_group( $grid, array( 'class' => 'pe-wrap pe-hero__grid' ) ),
	array( 'class' => 'pe-hero pe-hero--home', 'tag' => 'section', 'align' => 'full' )
);

// No power strip.
$strip  = pe_b_group(
	pe_b_heading( 'No power right now?', 2, 'pe-strip__title' ) .
	pe_b_p( 'Look outside. If the neighbours are dark too, report it to your utility. If it is only your building, or only part of it, call us.' ),
	array( 'class' => 'pe-strip__text' )
);
$strip .= pe_b_group(
	pe_b_shortcode( '[phoenix_call style="red"]' ) .
	pe_b_buttons( array( array( 'text' => 'What to check first', 'path' => '/services/troubleshooting-repair/', 'style' => 'outline' ) ) ),
	array( 'class' => 'pe-actions' )
);
echo pe_b_section( pe_b_group( $strip, array( 'class' => 'pe-strip' ) ), array( 'class' => 'pe-section--strip' ) );

// Three kinds of visitor.
$doors = array(
	array(
		'dot'   => 'red',
		'zone'  => 'Homeowners',
		'title' => 'Something is wrong, or something is changing',
		'text'  => 'A fault that needs finding. A panel that is out of room. A charger, a remodel, an inspection list.',
		'items' => array( 'Troubleshooting and repair', 'Panel and service upgrades', 'EV chargers, lighting, remodels' ),
		'btn'   => array( 'text' => 'See all services', 'path' => '/services/', 'style' => 'outline' ),
	),
	array(
		'dot'   => 'gold',
		'zone'  => 'Backup power',
		'title' => 'You want the lights to stay on',
		'text'  => 'A Generac standby generator, sized to the house, installed with its permits, and kept in service.',
		'items' => array( 'How sizing actually works', 'A rough load worksheet you can send us', 'Maintenance for the generator you already own' ),
		'btn'   => array( 'text' => 'Generac generators', 'path' => '/generac-generators/', 'style' => 'gold' ),
	),
	array(
		'dot'   => 'green',
		'zone'  => 'Builders',
		'title' => 'You are choosing an electrician for a build',
		'text'  => 'Bids from your plans, crews that hold the schedule, inspections handled, and changes priced in writing.',
		'items' => array( 'Temporary power through final', 'Rough and final inspections', 'One point of contact' ),
		'btn'   => array( 'text' => 'New construction', 'path' => '/new-construction/', 'style' => 'outline' ),
	),
);
$cards = '';
foreach ( $doors as $door ) {
	$cards .= pe_b_group(
		pe_b_p( esc_html( $door['zone'] ), 'pe-zone pe-zone--' . $door['dot'] ) .
		pe_b_heading( esc_html( $door['title'] ), 3, 'pe-card__title' ) .
		pe_b_p( esc_html( $door['text'] ) ) .
		pe_b_list( array_map( 'esc_html', $door['items'] ), 'pe-checklist' ) .
		pe_b_buttons( array( $door['btn'] ) ),
		array( 'class' => 'pe-card pe-card--door is-style-phoenix-glass' )
	);
}
echo pe_b_section(
	pe_b_intro( 'Who we work for', 'Three reasons people call', '', 'gold' ) . pe_b_group( $cards, array( 'class' => 'pe-grid pe-grid--3' ) ),
	array( 'class' => 'pe-section--doors' )
);

// Services.
echo pe_b_section(
	pe_b_intro( 'What we do', 'Services', esc_html( 'Residential and commercial. If it carries current, ask.' ), 'red' ) . pe_b_shortcode( '[phoenix_services extras="1"]' ),
	array( 'class' => 'pe-section--services' )
);

// How a job goes.
echo pe_b_steps();

// Guide.
$guide  = pe_b_group(
	pe_b_p( 'Not sure what to ask for?', 'pe-zone pe-zone--gold' ) .
	pe_b_heading( 'Three questions, then the right page', 2, 'pe-title' ) .
	pe_b_p( 'Tell us what is going on, how urgent it is, and what kind of property it is. We point you to the right service and carry your answers into the estimate form, so you do not type them twice.', 'pe-lede' ) .
	pe_b_buttons( array( array( 'text' => 'What do I need?', 'path' => '/what-do-i-need/', 'style' => 'gold' ) ) ),
	array( 'class' => 'pe-split__text' )
);
$guide .= pe_b_group(
	pe_b_list(
		array(
			'<strong>What is going on?</strong> Ten plain choices, from a tripping breaker to a new build.',
			'<strong>How urgent?</strong> Emergency, this week, or flexible.',
			'<strong>What kind of property?</strong> Residential or commercial.',
		),
		'pe-numbered',
		true
	),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);
echo pe_b_section( pe_b_group( $guide, array( 'class' => 'pe-split' ) ), array( 'class' => 'pe-section--guide' ) );

// Service area.
$area = pe_b_p( 'Where we work', 'pe-zone pe-zone--green' ) .
	pe_b_heading( 'Colorado Front Range', 2, 'pe-title' ) .
	pe_b_p( 'Put the address in your estimate request and we will tell you straight away whether we cover it.', 'pe-lede' ) .
	pe_b_buttons( array( array( 'text' => 'Service area', 'path' => '/service-area/', 'style' => 'outline' ) ) );
echo pe_b_section( pe_b_group( $area, array( 'class' => 'pe-center' ) ), array( 'class' => 'pe-section--area', 'narrow' => true ) );

echo pe_b_cta();

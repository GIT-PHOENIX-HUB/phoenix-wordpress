<?php
/**
 * Title: Generac generators page
 * Slug: phoenix-electric/page-generac-generators
 * Categories: phoenix-pages
 * Description: Standby generators: how they work, the load worksheet, installation steps, maintenance, FAQs.
 *
 * @package PhoenixElectric
 */

echo pe_b_hero(
	array(
		'eyebrow' => 'Backup power',
		'title'   => 'Generac home standby generators',
		'lede'    => 'When the utility drops out, a standby generator starts on its own and carries the house until power comes back. We size it, install it and keep it in service.',
		'buttons' => array(
			array( 'text' => 'Request a generator estimate', 'path' => '/free-estimate/?pe_need=generator', 'style' => 'red' ),
			array( 'text' => 'Try the load worksheet', 'url' => '#worksheet', 'style' => 'gold' ),
		),
		'after'   => pe_b_shortcode( '[phoenix_fact_line key="generac_status"]' ),
	)
);

// How it works.
$how = array(
	array( 'It starts itself', 'An automatic transfer switch watches the utility. When power fails it starts the generator and moves the house over, whether you are home or not. When the utility returns, it moves you back and shuts down.' ),
	array( 'It runs on your gas', 'Natural gas or propane, piped in permanently. No cans, no cords through a window.' ),
	array( 'It is sized to the house', 'Too small and it stalls under load. Too large and you paid for capacity you never use. Sizing is a calculation, not a guess.' ),
);
$cards = '';
foreach ( $how as $item ) {
	$cards .= pe_b_group(
		pe_b_heading( esc_html( $item[0] ), 3, 'pe-card__title' ) . pe_b_p( esc_html( $item[1] ) ),
		array( 'class' => 'pe-card is-style-phoenix-glass' )
	);
}
echo pe_b_section( pe_b_intro( 'How standby power works', 'On its own, in seconds', '', 'gold' ) . pe_b_group( $cards, array( 'class' => 'pe-grid pe-grid--3' ) ) );

// Worksheet.
echo pe_b_section(
	pe_b_intro(
		'Size it roughly',
		'Generator load worksheet',
		esc_html( 'List what has to run in an outage and read the amps off each nameplate. The worksheet adds it up. It is a starting point for the conversation, not the answer.' ),
		'red'
	) . pe_b_shortcode( '[phoenix_load_worksheet]' ),
	array( 'anchor' => 'worksheet', 'class' => 'pe-section--tool', 'narrow' => true )
);

// Installation.
$install = array(
	'<strong>Site visit and load calculation.</strong> Where it can sit, what it has to carry, what the gas supply can deliver.',
	'<strong>Permits.</strong> Electrical, and gas where the job needs it.',
	'<strong>Pad and placement.</strong> Set to the manufacturer\'s clearances and your local rules.',
	'<strong>Transfer switch and wiring.</strong> Tied into your service so the changeover is automatic.',
	'<strong>Fuel connection.</strong> Natural gas or propane, sized for the generator at full load.',
	'<strong>Start-up and walk-through.</strong> We run it under load, show you how it works, and tell you what it needs from you.',
);
$maint = array(
	'Annual maintenance service',
	'Battery replacement',
	'WiFi module installation for remote monitoring',
	'Load-shedding module',
	'Extended warranty processing',
	'Repair and troubleshooting',
);
$cols  = pe_b_group(
	pe_b_p( 'Installation', 'pe-zone pe-zone--gold' ) . pe_b_heading( 'What the install involves', 2, 'pe-title' ) . pe_b_list( $install, 'pe-numbered', true ),
	array( 'class' => 'pe-card is-style-phoenix-glass' )
);
$cols .= pe_b_group(
	pe_b_p( 'Already own one?', 'pe-zone pe-zone--green' ) . pe_b_heading( 'Generator maintenance', 2, 'pe-title' ) .
	pe_b_p( 'Keep your Generac running strong. A generator that is not serviced is one that does not start when you need it.' ) .
	pe_b_list( array_map( 'esc_html', $maint ), 'pe-checklist' ) .
	pe_b_buttons( array( array( 'text' => 'Book generator service', 'path' => '/free-estimate/?pe_need=generator&pe_d[]=gn_service', 'style' => 'outline' ) ) ),
	array( 'class' => 'pe-card is-style-phoenix-glass', 'anchor' => 'maintenance' )
);
echo pe_b_section( pe_b_group( $cols, array( 'class' => 'pe-grid pe-grid--2' ) ) );

echo pe_b_faq( pe_generator_faqs(), 'Generator questions' );
echo pe_b_cta( 'Ready to talk generators?', 'Send the worksheet or just the address. We will come back to you with the next step.' );

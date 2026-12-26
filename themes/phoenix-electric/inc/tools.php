<?php
/**
 * Visitor tools: the "What do I need?" guide and the generator load worksheet.
 *
 * Both are plain HTML forms that work without JavaScript: they submit by GET
 * to the free-estimate page, where inc/estimate.php turns the answers into the
 * first lines of the request. JavaScript only adds the step-by-step flow and
 * the running total.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

/**
 * Guide questions and answers. Keys are what travels in the URL; only keys
 * defined here are ever accepted back.
 *
 * @return array
 */
function pe_guide_data() {
	return array(
		'needs'    => array(
			'power'      => array(
				'label'  => 'Something is not working',
				'hint'   => 'No power, tripping breaker, dead outlet, flicker',
				'icon'   => 'zap',
				'page'   => '/services/troubleshooting-repair/',
				'name'   => 'Troubleshooting & Repair',
				'result' => 'This is a troubleshooting call. We find the fault first, tell you what it is, then fix it.',
			),
			'generator'  => array(
				'label'  => 'Backup power',
				'hint'   => 'A standby generator, new or existing',
				'icon'   => 'power',
				'page'   => '/generac-generators/',
				'name'   => 'Generac Generators',
				'result' => 'Start on the generator page. It explains sizing and has a rough load worksheet you can send with your request.',
			),
			'ev'         => array(
				'label'  => 'EV charger',
				'hint'   => 'Level 2 charging at home or work',
				'icon'   => 'ev-charger',
				'page'   => '/services/ev-charger-installation/',
				'name'   => 'EV Charger Installation',
				'result' => 'The first question is what your panel can carry. Tell us the charger and the panel size if you know them.',
			),
			'panel'      => array(
				'label'  => 'Panel or service',
				'hint'   => 'Old, full, or too small for what is coming',
				'icon'   => 'circuit-board',
				'page'   => '/services/panel-upgrades/',
				'name'   => 'Panel Upgrades',
				'result' => 'A load calculation decides between a like-for-like replacement and a service upgrade. Have a photo of the panel with the door open ready; we may ask for it.',
			),
			'lighting'   => array(
				'label'  => 'Lighting or fans',
				'hint'   => 'Indoor, outdoor, ceiling fans, controls',
				'icon'   => 'lightbulb',
				'page'   => '/services/lighting/',
				'name'   => 'Lighting',
				'result' => 'Tell us the rooms and what you want them to feel like. We lay it out with you before anything is cut.',
			),
			'remodel'    => array(
				'label'  => 'Remodel or addition',
				'hint'   => 'Kitchen, bath, basement, addition, rewire',
				'icon'   => 'hammer',
				'page'   => '/services/remodel-wiring/',
				'name'   => 'Remodel Wiring',
				'result' => 'Tell us whether you have plans or a sketch. The earlier we see the layout, the less it costs to change.',
			),
			'build'      => array(
				'label'  => 'New construction',
				'hint'   => 'I am a builder or building a home',
				'icon'   => 'hard-hat',
				'page'   => '/new-construction/',
				'name'   => 'New Construction',
				'result' => 'The builders page covers how we bid and schedule. Tell us the jurisdiction and whether plans are ready, and we will reply with where to send them.',
			),
			'inspect'    => array(
				'label'  => 'Inspection items',
				'hint'   => 'A report, a failed inspection, an insurer',
				'icon'   => 'clipboard-check',
				'page'   => '/services/code-corrections/',
				'name'   => 'Code Corrections',
				'result' => 'Mention the report in your request and we will ask you for it. We go through it with you and price the corrections.',
			),
			'commercial' => array(
				'label'  => 'Commercial property',
				'hint'   => 'Tenant finish, equipment, lighting, service',
				'icon'   => 'building-2',
				'page'   => '/services/commercial-electrical/',
				'name'   => 'Commercial Electrical',
				'result' => 'Tell us the hours you need to stay open and who the landlord or general contractor is.',
			),
			'other'      => array(
				'label'  => 'Something else',
				'hint'   => 'New circuit, outlets, anything not listed',
				'icon'   => 'plug-zap',
				'page'   => '/services/',
				'name'   => 'All services',
				'result' => 'Describe it in your own words on the estimate form. If it carries current, we probably do it.',
			),
		),
		'urgency'  => array(
			'emergency' => array( 'label' => 'Emergency', 'hint' => 'It cannot wait' ),
			'soon'      => array( 'label' => 'This week', 'hint' => 'Soon, but it is safe for now' ),
			'flexible'  => array( 'label' => 'Flexible', 'hint' => 'Planning ahead' ),
		),
		'property' => array(
			'residential' => array( 'label' => 'Residential', 'icon' => 'house' ),
			'commercial'  => array( 'label' => 'Commercial', 'icon' => 'building-2' ),
		),
		'details'  => array(
			'power'      => array(
				'legend'  => 'What do you see?',
				'options' => array(
					'pw_whole'   => 'The whole building is out',
					'pw_part'    => 'Part of the building is out',
					'pw_trip'    => 'A breaker keeps tripping',
					'pw_dead'    => 'An outlet or switch is dead',
					'pw_flicker' => 'Lights flicker or dim',
					'pw_burn'    => 'Burning smell, heat, buzzing or sparks',
				),
			),
			'generator'  => array(
				'legend'  => 'Where are you with it?',
				'options' => array(
					'gn_new'     => 'I want a new generator',
					'gn_service' => 'I have one that needs service',
					'gn_size'    => 'I do not know what size I need',
					'gn_ng'      => 'Fuel: natural gas',
					'gn_lp'      => 'Fuel: propane',
				),
			),
			'ev'         => array(
				'legend'  => 'What do you know so far?',
				'options' => array(
					'ev_have'  => 'I already have the charger',
					'ev_pick'  => 'I need help choosing one',
					'ev_100'   => 'My main breaker is 100 amps',
					'ev_200'   => 'My main breaker is 200 amps',
					'ev_unk'   => 'I do not know my panel size',
				),
			),
			'panel'      => array(
				'legend'  => 'Why now?',
				'options' => array(
					'pn_load'  => 'I am adding something big (EV, heat pump, hot tub, addition)',
					'pn_old'   => 'The panel is old, damaged or a fuse box',
					'pn_full'  => 'There is no room for more circuits',
					'pn_asked' => 'An inspector or insurer asked for it',
				),
			),
			'lighting'   => array(
				'legend'  => 'Which of these?',
				'options' => array(
					'lt_in'   => 'Indoor lighting',
					'lt_out'  => 'Exterior or landscape lighting',
					'lt_fan'  => 'Ceiling fans',
					'lt_ctrl' => 'Dimmers, sensors or smart controls',
				),
			),
			'remodel'    => array(
				'legend'  => 'What is the project?',
				'options' => array(
					'rm_kitchen'  => 'Kitchen',
					'rm_bath'     => 'Bathroom',
					'rm_basement' => 'Basement finish',
					'rm_addition' => 'Addition, garage or outbuilding',
					'rm_rewire'   => 'Rewiring an older house',
				),
			),
			'build'      => array(
				'legend'  => 'Where is the project?',
				'options' => array(
					'bd_plans'  => 'Plans are ready to bid',
					'bd_design' => 'Still in design',
					'bd_single' => 'One home',
					'bd_multi'  => 'Several homes or units',
					'bd_comm'   => 'Commercial building',
				),
			),
			'inspect'    => array(
				'legend'  => 'What do you have?',
				'options' => array(
					'in_report' => 'A home inspection report',
					'in_failed' => 'A failed permit inspection',
					'in_insure' => 'A letter from an insurer',
					'in_unperm' => 'Work done without a permit',
				),
			),
			'commercial' => array(
				'legend'  => 'What kind of work?',
				'options' => array(
					'cm_service' => 'A service call or repair',
					'cm_tenant'  => 'Tenant finish or remodel',
					'cm_light'   => 'Lighting',
					'cm_equip'   => 'Power for equipment',
				),
			),
		),
	);
}

/**
 * [phoenix_guide]
 *
 * @return string
 */
function pe_sc_guide() {
	$data    = pe_guide_data();
	$preset  = isset( $_GET['pe_need'] ) ? sanitize_key( wp_unslash( $_GET['pe_need'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$preset  = isset( $data['needs'][ $preset ] ) ? $preset : '';

	ob_start();
	?>
	<form class="pe-guide pe-card" method="get" action="<?php echo pe_url( '/free-estimate/' ); ?>" data-pe-guide>
		<p class="pe-guide__progress" data-pe-guide-progress aria-live="polite"></p>

		<fieldset class="pe-guide__step" data-pe-step="need">
			<legend><span class="pe-guide__num">1</span> What is going on?</legend>
			<div class="pe-choices pe-choices--cards">
				<?php foreach ( $data['needs'] as $key => $need ) : ?>
					<label class="pe-choice pe-choice--card">
						<input type="radio" name="pe_need" value="<?php echo esc_attr( $key ); ?>" <?php checked( $preset, $key ); ?> required>
						<span class="pe-choice__box">
							<?php echo pe_icon( $need['icon'], 26 ); ?>
							<span class="pe-choice__label"><?php echo esc_html( $need['label'] ); ?></span>
							<span class="pe-choice__hint"><?php echo esc_html( $need['hint'] ); ?></span>
						</span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<fieldset class="pe-guide__step" data-pe-step="urgency">
			<legend><span class="pe-guide__num">2</span> How urgent is this?</legend>
			<div class="pe-choices pe-choices--row">
				<?php foreach ( $data['urgency'] as $key => $opt ) : ?>
					<label class="pe-choice">
						<input type="radio" name="pe_urgency" value="<?php echo esc_attr( $key ); ?>" required>
						<span class="pe-choice__box">
							<span class="pe-choice__label"><span class="pe-dot pe-dot--<?php echo esc_attr( $key ); ?>" aria-hidden="true"></span><?php echo esc_html( $opt['label'] ); ?></span>
							<span class="pe-choice__hint"><?php echo esc_html( $opt['hint'] ); ?></span>
						</span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<fieldset class="pe-guide__step" data-pe-step="property">
			<legend><span class="pe-guide__num">3</span> What kind of property?</legend>
			<div class="pe-choices pe-choices--row">
				<?php foreach ( $data['property'] as $key => $opt ) : ?>
					<label class="pe-choice">
						<input type="radio" name="pe_property" value="<?php echo esc_attr( $key ); ?>" required>
						<span class="pe-choice__box"><span class="pe-choice__label"><?php echo pe_icon( $opt['icon'], 20 ); ?> <?php echo esc_html( $opt['label'] ); ?></span></span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<div class="pe-guide__step" data-pe-step="details">
			<?php foreach ( $data['details'] as $need => $detail ) : ?>
				<fieldset class="pe-guide__detail" data-pe-detail="<?php echo esc_attr( $need ); ?>">
					<legend><span class="pe-guide__num">4</span> <?php echo esc_html( $detail['legend'] ); ?> <small>Tick any that apply. Optional.</small></legend>
					<p class="pe-guide__for">For: <?php echo esc_html( $data['needs'][ $need ]['label'] ); ?></p>
					<div class="pe-choices pe-choices--checks">
						<?php foreach ( $detail['options'] as $key => $label ) : ?>
							<label class="pe-check">
								<input type="checkbox" name="pe_d[]" value="<?php echo esc_attr( $key ); ?>">
								<span class="pe-check__box" aria-hidden="true"></span>
								<span><?php echo esc_html( $label ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>
			<?php endforeach; ?>
			<p class="pe-guide__nodetail" data-pe-detail="other">Nothing more to ask. Describe it in your own words on the next page.</p>
		</div>

		<div class="pe-guide__step pe-guide__result" data-pe-step="result" tabindex="-1">
			<h2 class="pe-guide__result-title">Here is where to go</h2>
			<?php foreach ( $data['needs'] as $key => $need ) : ?>
				<div class="pe-guide__rec" data-pe-rec="<?php echo esc_attr( $key ); ?>">
					<p class="pe-zone pe-zone--gold">We suggest</p>
					<h3><?php echo esc_html( $need['name'] ); ?></h3>
					<p><?php echo esc_html( $need['result'] ); ?></p>
					<p><a class="pe-link-arrow" href="<?php echo pe_url( $need['page'] ); ?>">Read about <?php echo esc_html( strtolower( $need['name'] ) ); ?> <?php echo pe_icon( 'arrow-right', 16 ); ?></a></p>
				</div>
			<?php endforeach; ?>
			<div class="pe-guide__summary" data-pe-guide-summary hidden>
				<p class="pe-zone pe-zone--red">Your answers</p>
				<ul data-pe-guide-summary-list></ul>
			</div>
			<p class="pe-note">Your answers go with you to the estimate form, already typed into the description. You can change anything there.</p>
		</div>

		<div class="pe-alert" data-pe-emergency>
			<?php echo pe_icon( 'triangle-alert', 22 ); ?>
			<div>
				<p><strong>If there is smoke, fire, or anyone is hurt, call 911.</strong> A downed or sagging power line: stay well away and call your utility.</p>
				<p>Otherwise, do not wait on a form. Call us.</p>
				<?php echo pe_call_button( 'red', 'Call' ); ?>
			</div>
		</div>

		<div class="pe-guide__nav">
			<button type="button" class="pe-btn pe-btn--outline" data-pe-guide-back hidden>Back</button>
			<button type="button" class="pe-btn pe-btn--gold" data-pe-guide-next hidden>Next</button>
			<button type="submit" class="pe-btn pe-btn--red" data-pe-guide-submit>Continue to the estimate form</button>
		</div>
		<p class="pe-guide__error" role="alert" data-pe-guide-error hidden>Choose one to continue.</p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'phoenix_guide', 'pe_sc_guide' );

/**
 * Appliance names offered as quick-add rows on the worksheet. Names only:
 * the visitor reads the amps off their own nameplate or breaker.
 *
 * @return array[] label, volts (the usual supply voltage for that kind of load).
 */
function pe_worksheet_presets() {
	return array(
		array( 'Furnace or air handler', 120 ),
		array( 'Refrigerator', 120 ),
		array( 'Freezer', 120 ),
		array( 'Sump pump', 120 ),
		array( 'Well pump', 240 ),
		array( 'Central A/C or heat pump', 240 ),
		array( 'Electric water heater', 240 ),
		array( 'Electric range', 240 ),
		array( 'Electric dryer', 240 ),
		array( 'EV charger', 240 ),
		array( 'Lights and outlets circuit', 120 ),
		array( 'Other', 120 ),
	);
}

/**
 * Coverage choices for the worksheet.
 *
 * @return array[]
 */
function pe_worksheet_coverage() {
	return array(
		'essential' => array(
			'label' => 'Essentials only',
			'text'  => 'A few chosen circuits stay on: heat, refrigeration, a pump, some lights. The generator is sized for those circuits.',
		),
		'managed'   => array(
			'label' => 'Managed whole home',
			'text'  => 'The whole panel is backed up, and a load-management system holds the biggest loads off until there is room for them. That allows a smaller generator than the full load would need.',
		),
		'full'      => array(
			'label' => 'Full whole home',
			'text'  => 'Everything can run at once. With an automatic transfer switch and no load management, the electrical code requires the generator to carry the whole load it is switched onto.',
		),
	);
}

/**
 * [phoenix_load_worksheet]
 *
 * @return string
 */
function pe_sc_load_worksheet() {
	$rows = 6;
	ob_start();
	?>
	<form class="pe-worksheet pe-card" method="get" action="<?php echo pe_url( '/free-estimate/' ); ?>" data-pe-worksheet>
		<input type="hidden" name="pe_ws" value="1">
		<input type="hidden" name="pe_need" value="generator">
		<p class="pe-worksheet__flag"><?php echo pe_icon( 'info', 18 ); ?> <span><strong>A rough guide, not a sizing.</strong> A licensed electrician must confirm the size with a full load calculation before anything is ordered.</span></p>

		<fieldset>
			<legend><span class="pe-guide__num">1</span> How much of the house should stay on?</legend>
			<div class="pe-choices pe-choices--row pe-choices--stack">
				<?php foreach ( pe_worksheet_coverage() as $key => $cov ) : ?>
					<label class="pe-choice">
						<input type="radio" name="pe_cov" value="<?php echo esc_attr( $key ); ?>" <?php checked( 'managed', $key ); ?>>
						<span class="pe-choice__box">
							<span class="pe-choice__label"><?php echo esc_html( $cov['label'] ); ?></span>
							<span class="pe-choice__hint"><?php echo esc_html( $cov['text'] ); ?></span>
						</span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<fieldset>
			<legend><span class="pe-guide__num">2</span> What size is your main breaker?</legend>
			<p class="pe-help">It is the largest breaker in the panel, usually at the top, with a number on the handle.</p>
			<div class="pe-choices pe-choices--chips">
				<?php foreach ( array( '100', '125', '150', '200', '400' ) as $amps ) : ?>
					<label class="pe-choice pe-choice--chip">
						<input type="radio" name="pe_main" value="<?php echo esc_attr( $amps ); ?>">
						<span class="pe-choice__box"><?php echo esc_html( $amps ); ?> A</span>
					</label>
				<?php endforeach; ?>
				<label class="pe-choice pe-choice--chip">
					<input type="radio" name="pe_main" value="" checked>
					<span class="pe-choice__box">Not sure</span>
				</label>
			</div>
		</fieldset>

		<fieldset>
			<legend><span class="pe-guide__num">3</span> What must run during an outage?</legend>
			<p class="pe-help">Add a row for each thing. Read the amps off its nameplate (a sticker or plate on the appliance). If you can only find the breaker size, enter that; it is the most the circuit can carry, so the total will run high.</p>
			<div class="pe-worksheet__presets" data-pe-ws-presets hidden>
				<span class="pe-worksheet__presets-label">Quick add:</span>
				<?php foreach ( pe_worksheet_presets() as $preset ) : ?>
					<button type="button" class="pe-chip" data-pe-ws-add data-label="<?php echo esc_attr( $preset[0] ); ?>" data-volts="<?php echo esc_attr( $preset[1] ); ?>"><?php echo esc_html( $preset[0] ); ?></button>
				<?php endforeach; ?>
			</div>
			<div class="pe-worksheet__rows" data-pe-ws-rows>
				<?php for ( $i = 1; $i <= $rows; $i++ ) : ?>
					<div class="pe-worksheet__row" data-pe-ws-row>
						<div class="pe-field pe-field--grow">
							<label for="pe-ws-l-<?php echo (int) $i; ?>">What it is</label>
							<input type="text" id="pe-ws-l-<?php echo (int) $i; ?>" name="pe_ll[]" maxlength="40" autocomplete="off">
						</div>
						<div class="pe-field">
							<label for="pe-ws-v-<?php echo (int) $i; ?>">Volts</label>
							<select id="pe-ws-v-<?php echo (int) $i; ?>" name="pe_lv[]">
								<option value="120">120</option>
								<option value="240">240</option>
							</select>
						</div>
						<div class="pe-field">
							<label for="pe-ws-a-<?php echo (int) $i; ?>">Amps</label>
							<input type="number" id="pe-ws-a-<?php echo (int) $i; ?>" name="pe_la[]" min="0" max="400" step="0.1" inputmode="decimal">
						</div>
						<output class="pe-worksheet__watts" data-pe-ws-watts aria-label="Watts for this row"></output>
						<button type="button" class="pe-worksheet__remove" data-pe-ws-remove hidden><span class="screen-reader-text">Remove this row</span><?php echo pe_icon( 'x', 16 ); ?></button>
					</div>
				<?php endfor; ?>
			</div>
			<button type="button" class="pe-btn pe-btn--dashed pe-btn--sm" data-pe-ws-add data-label="" data-volts="120" hidden>Add another row</button>
		</fieldset>

		<div class="pe-worksheet__result" data-pe-ws-result hidden>
			<p class="pe-zone pe-zone--gold">Your rough number</p>
			<p class="pe-worksheet__total"><span data-pe-ws-kw>0.0</span> <small>kW running, for the loads you listed</small></p>
			<ul class="pe-worksheet__notes" data-pe-ws-notes></ul>
		</div>

		<div class="pe-actions">
			<button type="submit" class="pe-btn pe-btn--red">Send this worksheet with my estimate request</button>
		</div>

		<details class="pe-worksheet__rules">
			<summary>The rules this worksheet uses</summary>
			<ul>
				<li><strong>Watts = volts × amps.</strong> Each row is multiplied out and the rows are added. Kilowatts are watts divided by 1,000. That is all the arithmetic there is.</li>
				<li><strong>Your service sets a ceiling.</strong> A 240-volt service can deliver at most 240 × the main breaker rating: 24 kW at 100 amps, 48 kW at 200 amps. A house rarely draws close to that.</li>
				<li><strong>National Electrical Code (NFPA 70), section 702.4.</strong> An optional standby system must have capacity for the load it supplies. With an automatic transfer switch that means the full load transferred, unless a load-management system limits it. The load is calculated under Article 220.</li>
			</ul>
			<p><strong>What this worksheet does not do,</strong> and your electrician will: allow for motor starting current (the surge when an A/C, well pump or fridge kicks on), apply the manufacturer's altitude derating for your elevation, check fuel supply and gas meter capacity, and apply the code edition and amendments your jurisdiction has adopted.</p>
		</details>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'phoenix_load_worksheet', 'pe_sc_load_worksheet' );

/**
 * Read guide / worksheet answers from the URL and turn them into plain text
 * for the estimate form's description. Only whitelisted keys are used; free
 * text from the worksheet is reduced to letters, digits and basic punctuation.
 *
 * @return string '' when the request carries no answers.
 */
function pe_request_summary() {
	// phpcs:disable WordPress.Security.NonceVerification -- read-only prefill of a public form.
	$data  = pe_guide_data();
	$lines = array();

	$need = isset( $_GET['pe_need'] ) ? sanitize_key( wp_unslash( $_GET['pe_need'] ) ) : '';
	if ( isset( $data['needs'][ $need ] ) ) {
		$lines[] = 'Need: ' . $data['needs'][ $need ]['label'];
	} else {
		$need = '';
	}

	$urgency = isset( $_GET['pe_urgency'] ) ? sanitize_key( wp_unslash( $_GET['pe_urgency'] ) ) : '';
	if ( isset( $data['urgency'][ $urgency ] ) ) {
		$lines[] = 'Urgency: ' . $data['urgency'][ $urgency ]['label'];
	}

	$property = isset( $_GET['pe_property'] ) ? sanitize_key( wp_unslash( $_GET['pe_property'] ) ) : '';
	if ( isset( $data['property'][ $property ] ) ) {
		$lines[] = 'Property: ' . $data['property'][ $property ]['label'];
	}

	if ( $need && isset( $data['details'][ $need ] ) && isset( $_GET['pe_d'] ) && is_array( $_GET['pe_d'] ) ) {
		$picked = array();
		foreach ( array_slice( wp_unslash( $_GET['pe_d'] ), 0, 12 ) as $key ) {
			$key = is_string( $key ) ? sanitize_key( $key ) : '';
			if ( isset( $data['details'][ $need ]['options'][ $key ] ) ) {
				$picked[ $key ] = $data['details'][ $need ]['options'][ $key ];
			}
		}
		if ( $picked ) {
			$lines[] = 'Details: ' . implode( '; ', $picked );
		}
	}

	$worksheet = pe_request_worksheet();
	if ( ! $lines && ! $worksheet ) {
		return '';
	}

	$out = '';
	if ( $lines && ( count( $lines ) > 1 || ! $worksheet ) ) {
		// A lone "Need" line (from a service page button) is still worth carrying.
		$out .= "From the website guide:\n- " . implode( "\n- ", $lines ) . "\n";
	}
	if ( $worksheet ) {
		$out .= ( $out ? "\n" : '' ) . $worksheet . "\n";
	}
	return $out . "\nMore detail:\n";
	// phpcs:enable
}

/**
 * The worksheet part of the request, as text.
 *
 * @return string
 */
function pe_request_worksheet() {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( empty( $_GET['pe_ws'] ) ) {
		return '';
	}
	$coverage = pe_worksheet_coverage();
	$cov      = isset( $_GET['pe_cov'] ) ? sanitize_key( wp_unslash( $_GET['pe_cov'] ) ) : '';
	$main     = isset( $_GET['pe_main'] ) ? absint( wp_unslash( $_GET['pe_main'] ) ) : 0;

	$labels = isset( $_GET['pe_ll'] ) && is_array( $_GET['pe_ll'] ) ? array_values( wp_unslash( $_GET['pe_ll'] ) ) : array();
	$volts  = isset( $_GET['pe_lv'] ) && is_array( $_GET['pe_lv'] ) ? array_values( wp_unslash( $_GET['pe_lv'] ) ) : array();
	$amps   = isset( $_GET['pe_la'] ) && is_array( $_GET['pe_la'] ) ? array_values( wp_unslash( $_GET['pe_la'] ) ) : array();
	// phpcs:enable

	$rows  = array();
	$total = 0;
	$count = min( 20, count( $amps ) );
	for ( $i = 0; $i < $count; $i++ ) {
		$a = isset( $amps[ $i ] ) && is_scalar( $amps[ $i ] ) ? (float) $amps[ $i ] : 0;
		$v = isset( $volts[ $i ] ) && 240 === (int) $volts[ $i ] ? 240 : 120;
		if ( $a <= 0 || $a > 400 ) {
			continue;
		}
		$label = isset( $labels[ $i ] ) && is_string( $labels[ $i ] ) ? $labels[ $i ] : '';
		$label = trim( preg_replace( '/[^A-Za-z0-9 \/&.,\-]/', '', $label ) );
		$label = '' === $label ? 'Load ' . ( $i + 1 ) : substr( $label, 0, 40 );
		$watts = (int) round( $a * $v );
		$total += $watts;
		$rows[] = sprintf( '- %s: %d V x %s A = %s W', $label, $v, rtrim( rtrim( number_format( $a, 1, '.', '' ), '0' ), '.' ), number_format( $watts ) );
	}

	$out = 'Generator load worksheet from the website (rough guide, to be confirmed by a licensed electrician):';
	if ( isset( $coverage[ $cov ] ) ) {
		$out .= "\n- Coverage wanted: " . $coverage[ $cov ]['label'];
	}
	if ( in_array( $main, array( 100, 125, 150, 200, 400 ), true ) ) {
		$out .= "\n- Main breaker: " . $main . ' A';
	}
	if ( $rows ) {
		$out .= "\n" . implode( "\n", $rows );
		$out .= "\n- Total listed: " . number_format( $total / 1000, 1 ) . ' kW running (before motor starting and altitude)';
	} else {
		$out .= "\n- No loads listed yet.";
	}
	return $out;
}

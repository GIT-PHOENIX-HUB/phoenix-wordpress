<?php
/**
 * Site content: the page map and the copy for every service.
 *
 * Source of the service list: the "What We Do" tags in Phoenix Electric's own
 * customer mini app (public repo phoenix-electric-miniapp, miniapp/index.html).
 * The live site could not be read when this was written, so the list still
 * needs Shane's confirmation. The copy explains the work in general terms and
 * makes no claim about Phoenix's history, prices, ratings or credentials.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

/**
 * Every page the theme ships a template for.
 *
 * key = page slug. 'parent' is a slug. 'nav' places it in the header menu.
 *
 * @return array[]
 */
function pe_site_pages() {
	$pages = array(
		'home'               => array(
			'title'       => 'Home',
			'path'        => '/',
			'seo_title'   => 'Phoenix Electric | Electricians on the Colorado Front Range',
			'description' => 'Electrical service, panel upgrades, EV chargers, Generac generators and new-construction wiring on the Colorado Front Range. Request a free estimate.',
		),
		'services'           => array(
			'title'       => 'Services',
			'path'        => '/services/',
			'nav'         => 'Services',
			'seo_title'   => 'Electrical Services',
			'description' => 'What Phoenix Electric does: troubleshooting and repair, panel upgrades, EV chargers, lighting, rewiring, remodel wiring, code corrections and commercial work.',
		),
		'generac-generators' => array(
			'title'       => 'Generac Generators',
			'path'        => '/generac-generators/',
			'nav'         => 'Generators',
			'seo_title'   => 'Generac Home Standby Generators: Sizing, Installation, Service',
			'description' => 'Generac standby generators for Colorado homes: how sizing works, what installation involves, and maintenance. Includes a rough load worksheet.',
		),
		'new-construction'   => array(
			'title'       => 'New Construction',
			'path'        => '/new-construction/',
			'nav'         => 'Builders',
			'seo_title'   => 'New Construction Electrical for Builders',
			'description' => 'Electrical for new construction: bids from your plans, temporary power, rough-in, trim and final. For builders choosing an electrician on the Colorado Front Range.',
		),
		'project-gallery'    => array(
			'title'       => 'Project Gallery',
			'path'        => '/project-gallery/',
			'nav'         => 'Gallery',
			'seo_title'   => 'Project Gallery',
			'description' => 'Photos of finished electrical work by Phoenix Electric: panels, generators, lighting and new construction.',
		),
		'about'              => array(
			'title'       => 'About',
			'path'        => '/about/',
			'nav'         => 'About',
			'seo_title'   => 'About Phoenix Electric',
			'description' => 'Who Phoenix Electric is and how we work: a residential and commercial electrical contractor on the Colorado Front Range.',
		),
		'service-area'       => array(
			'title'       => 'Service Area',
			'path'        => '/service-area/',
			'nav'         => 'Service Area',
			'seo_title'   => 'Service Area',
			'description' => 'Where Phoenix Electric works on the Colorado Front Range. Check your town, or ask us if you are close.',
		),
		'free-estimate'      => array(
			'title'       => 'Free Estimate',
			'path'        => '/free-estimate/',
			'seo_title'   => 'Request a Free Estimate',
			'description' => 'Tell Phoenix Electric what you need and where. We will get back to you with a free estimate.',
		),
		'contact'            => array(
			'title'       => 'Contact',
			'path'        => '/contact/',
			'nav'         => 'Contact',
			'seo_title'   => 'Contact Phoenix Electric',
			'description' => 'Call Phoenix Electric or send a request. Phone, hours and the fastest way to reach us.',
		),
		'what-do-i-need'     => array(
			'title'       => 'What Do I Need?',
			'path'        => '/what-do-i-need/',
			'seo_title'   => 'What Do I Need? A Short Guide',
			'description' => 'Answer three or four questions and we will point you to the right electrical service and start your estimate request with your answers filled in.',
		),
	);

	foreach ( pe_services() as $slug => $service ) {
		$pages[ $slug ] = array(
			'title'       => $service['title'],
			'path'        => '/services/' . $slug . '/',
			'parent'      => 'services',
			'seo_title'   => $service['seo_title'],
			'description' => $service['description'],
		);
	}

	return $pages;
}

/**
 * Absolute URL for a site path.
 *
 * @param string $path Path beginning with a slash.
 * @return string
 */
function pe_url( $path ) {
	return esc_url( home_url( $path ) );
}

/**
 * Services. Order here is the order on the services page.
 *
 * @return array[]
 */
function pe_services() {
	return array(
		'troubleshooting-repair'  => array(
			'title'       => 'Troubleshooting & Repair',
			'seo_title'   => 'Electrical Troubleshooting & Repair',
			'icon'        => 'search-check',
			'card'        => 'No power, tripping breakers, dead outlets, flickering lights.',
			'description' => 'Electrical troubleshooting and repair: no power, tripping breakers, dead outlets and flickering lights. What to check first and when to call.',
			'lede'        => 'Something stopped working and you want it found and fixed. We trace the fault, tell you what we found, and repair it.',
			'signs'       => array(
				'Part of the house has no power and the breakers look fine.',
				'A breaker trips again right after you reset it.',
				'Outlets or switches are dead, warm, loose or discoloured.',
				'Lights flicker or dim when an appliance starts.',
				'You smell burning, hear buzzing or see sparking. Turn that circuit off and call.',
			),
			'covers'      => array(
				'Finding the fault: testing circuits, connections and devices rather than guessing.',
				'Repairing or replacing failed breakers, outlets, switches and connections.',
				'Telling you plainly if what we found points to a bigger problem, such as a worn panel or damaged wiring.',
			),
			'faqs'        => array(
				array(
					'q' => 'My power is out. Is it my house or the utility?',
					'a' => 'Look outside first. If the neighbours are dark too, it is most likely the utility; report it to them using the number on your bill. If it is only your house, or only part of it, check the main breaker and any tripped breakers, then call us.',
				),
				array(
					'q' => 'Is it safe to keep resetting a breaker that trips?',
					'a' => 'No. A breaker that trips again straight away is doing its job. Leave it off, unplug what was running on that circuit, and have it looked at.',
				),
				array(
					'q' => 'When is it an emergency?',
					'a' => 'Smoke, fire or anyone hurt: call 911. A downed or sagging power line: stay well away and call your utility. Burning smell, heat or sparking at a panel or outlet: switch the circuit off if you can do so safely and call an electrician.',
				),
			),
			'guide'       => 'power',
		),
		'panel-upgrades'          => array(
			'title'       => 'Panel Upgrades',
			'seo_title'   => 'Electrical Panel & Service Upgrades',
			'icon'        => 'circuit-board',
			'card'        => 'Replace an old or full panel. Upgrade the service for new loads.',
			'description' => 'Electrical panel replacement and service upgrades: when a panel needs replacing, what the job involves, and how permits and the utility fit in.',
			'lede'        => 'The panel is where every circuit in the building starts. When it is worn out, full, or too small for what you are adding, it gets replaced or the service gets upgraded.',
			'signs'       => array(
				'Breakers trip often, or the panel is warm, buzzing or shows rust or scorch marks.',
				'There is no room left for new circuits.',
				'You are adding a large load: EV charger, heat pump, hot tub, range, addition.',
				'The home still has a fuse box.',
				'An inspector or insurer has flagged the panel.',
			),
			'covers'      => array(
				'A load calculation, so the new panel and service are sized for what the building actually uses.',
				'Replacing the panel and breakers, labelling every circuit.',
				'Service upgrades: new meter equipment and service conductors, coordinated with the utility.',
				'The permit and the inspection.',
			),
			'faqs'        => array(
				array(
					'q' => 'How long is the power off?',
					'a' => 'A like-for-like panel replacement is usually planned as a single working day without power. A service upgrade depends on the utility\'s schedule as well as ours. We tell you the plan before the day.',
				),
				array(
					'q' => 'Do I need a bigger panel or just a new one?',
					'a' => 'That is what the load calculation answers. Sometimes the panel is simply worn out and the same size is fine. Sometimes the loads you are adding need a larger service.',
				),
			),
			'guide'       => 'panel',
		),
		'ev-charger-installation' => array(
			'title'       => 'EV Charger Installation',
			'seo_title'   => 'EV Charger Installation (Level 2)',
			'icon'        => 'ev-charger',
			'card'        => 'A 240-volt Level 2 charger, wired to code and sized to your panel.',
			'description' => 'Level 2 EV charger installation: how the circuit is sized, whether your panel has room, and what the install involves.',
			'lede'        => 'A Level 2 charger runs on a dedicated 240-volt circuit. The work is deciding what your panel can carry, then running that circuit to where the car parks.',
			'signs'       => array(
				'You have, or are ordering, an electric vehicle or plug-in hybrid.',
				'Charging from a regular outlet is too slow.',
				'You want a second charger, or a charger moved.',
			),
			'covers'      => array(
				'Checking the panel\'s capacity with a load calculation before anything is installed.',
				'A dedicated circuit sized for the charger. EV charging counts as a continuous load, so the electrical code (NEC Article 625) has the circuit rated at 125% of the charger\'s draw: a 48-amp charger needs a 60-amp circuit.',
				'Mounting and wiring the charger, indoors or out.',
				'Options when the panel is short on capacity: a lower charging rate, load management, or a panel upgrade.',
				'The permit and the inspection.',
			),
			'faqs'        => array(
				array(
					'q' => 'Can my panel handle a charger?',
					'a' => 'Often yes, sometimes at a lower charging rate, sometimes not without an upgrade. It depends on the service size and what else is on it. We work that out before quoting the charger.',
				),
				array(
					'q' => 'Do I buy the charger or do you?',
					'a' => 'Either. If you already have one, tell us the make and model in your estimate request so we can size the circuit for it.',
				),
			),
			'guide'       => 'ev',
		),
		'lighting'                => array(
			'title'       => 'Lighting',
			'seo_title'   => 'Lighting Design & Installation',
			'icon'        => 'lightbulb',
			'card'        => 'Recessed, under-cabinet, exterior and landscape lighting, with controls.',
			'description' => 'Lighting design and installation: recessed and LED lighting, under-cabinet, exterior and landscape lighting, dimmers and controls.',
			'lede'        => 'Good lighting is planned: where the light falls, how it is switched, and how it is wired. We lay it out with you, then install it.',
			'signs'       => array(
				'A room is dim, or lit from one harsh fixture.',
				'You are remodelling and the lighting plan is still a blank.',
				'You want the outside of the house lit for safety or for looks.',
				'Old fixtures need replacing with LED.',
			),
			'covers'      => array(
				'Layout: fixture type, spacing and switching, agreed before any holes are cut.',
				'Recessed and surface LED lighting, pendants and under-cabinet lighting.',
				'Exterior, security and landscape lighting.',
				'Dimmers, timers, occupancy sensors and smart controls.',
			),
			'faqs'        => array(
				array(
					'q' => 'Can you add recessed lights to a finished ceiling?',
					'a' => 'Usually. How much patching it takes depends on what is above the ceiling and how the joists run. We look first and tell you.',
				),
			),
			'guide'       => 'lighting',
		),
		'ceiling-fans'            => array(
			'title'       => 'Ceiling Fans',
			'seo_title'   => 'Ceiling Fan Installation',
			'icon'        => 'fan',
			'card'        => 'New fans, replacements, and fans where there is only a light today.',
			'description' => 'Ceiling fan installation: replacing a fan, adding one where there is only a light, and why the ceiling box matters.',
			'lede'        => 'A ceiling fan is heavy and it moves. It has to hang from a box made to carry it, on wiring that suits how you want to control it.',
			'signs'       => array(
				'You are replacing an old or noisy fan.',
				'You want a fan where there is a light fixture now.',
				'You want a fan where there is nothing in the ceiling yet.',
				'The fan wobbles, hums or the light and fan cannot be switched separately.',
			),
			'covers'      => array(
				'A fan-rated ceiling box. The electrical code (NEC 314.27) requires a box listed for fan support; an ordinary light-fixture box is not enough.',
				'New wiring and switching where there is none.',
				'Assembly, hanging, balancing and controls.',
			),
			'faqs'        => array(
				array(
					'q' => 'There is a light there already. Can a fan just go in its place?',
					'a' => 'The wiring is often fine. The box usually is not, and is swapped for a fan-rated one. If you want the fan and its light on separate switches, that can need an extra conductor.',
				),
			),
			'guide'       => 'lighting',
		),
		'circuits-outlets'        => array(
			'title'       => 'Circuits & Outlets',
			'seo_title'   => 'New Circuits, Outlets & Switches',
			'icon'        => 'plug-zap',
			'card'        => 'Dedicated circuits, added outlets, GFCI and AFCI protection.',
			'description' => 'Adding circuits and outlets: dedicated circuits for appliances and equipment, new outlets and switches, GFCI and AFCI protection.',
			'lede'        => 'New equipment needs its own circuit. Rooms need outlets where you use them. We add both without overloading what is already there.',
			'signs'       => array(
				'A new appliance, hot tub, shop tool or piece of equipment needs its own circuit.',
				'You rely on power strips and extension cords.',
				'Outlets are two-prong, worn, or do not hold a plug.',
				'Kitchen, bath, garage or outdoor outlets have no GFCI protection.',
			),
			'covers'      => array(
				'Dedicated circuits sized for the equipment they feed.',
				'New outlets, switches and USB or smart devices.',
				'GFCI and AFCI protection where the electrical code calls for it (NEC 210.8 and 210.12).',
				'Replacing worn devices and correcting ungrounded outlets.',
			),
			'faqs'        => array(
				array(
					'q' => 'Why does it need its own circuit?',
					'a' => 'Large appliances and motors draw enough current that sharing a circuit trips the breaker or overheats the wiring. The manufacturer\'s instructions and the code say when a dedicated circuit is required.',
				),
			),
			'guide'       => 'other',
		),
		'whole-home-rewiring'     => array(
			'title'       => 'Whole-Home Rewiring',
			'seo_title'   => 'Whole-Home Rewiring',
			'icon'        => 'cable',
			'card'        => 'Replace old, unsafe or undersized wiring throughout the house.',
			'description' => 'Whole-home rewiring: when old wiring should be replaced, how the work is staged, and what to expect while it is done.',
			'lede'        => 'Wiring does not last forever, and some older types were never meant for how a house is used today. A rewire replaces it, room by room, to current code.',
			'signs'       => array(
				'Knob-and-tube or cloth-insulated wiring.',
				'Aluminium branch wiring from the 1960s and 70s.',
				'Outlets with no ground, throughout the house.',
				'Repeated failures: scorched devices, breakers tripping in several rooms.',
				'An inspection report or insurer asking for it.',
			),
			'covers'      => array(
				'A walk-through and a written scope, so you know what is replaced and what is not.',
				'New circuits, wiring, devices and usually a new panel.',
				'Staging the work so part of the house stays usable where that is possible.',
				'The permit, rough and final inspections.',
			),
			'faqs'        => array(
				array(
					'q' => 'Do the walls have to come down?',
					'a' => 'Not all of them. We fish wire through existing cavities where we can and open walls or ceilings where we must. The scope says which, before work starts.',
				),
				array(
					'q' => 'Can we live in the house during a rewire?',
					'a' => 'Often, with circuits moved over in stages. It depends on the house. We plan that with you up front.',
				),
			),
			'guide'       => 'remodel',
		),
		'remodel-wiring'          => array(
			'title'       => 'Remodel Wiring',
			'seo_title'   => 'Remodel, Addition & Basement Wiring',
			'icon'        => 'hammer',
			'card'        => 'Kitchens, baths, basements and additions, wired and inspected.',
			'description' => 'Electrical for remodels: kitchens, baths, basement finishes and additions. Rough-in, inspection and finish, coordinated with your contractor.',
			'lede'        => 'A remodel changes what the wiring has to do. We work from your plans, rough in while the walls are open, and come back to finish once they are closed.',
			'signs'       => array(
				'Kitchen or bathroom remodel.',
				'Finishing a basement.',
				'An addition, garage or outbuilding.',
				'Opening walls for any reason. It is the cheapest time to fix what is behind them.',
			),
			'covers'      => array(
				'A layout from your plans: circuits, outlets, lighting and switching.',
				'Rough-in wiring and the rough inspection before insulation and drywall.',
				'Trim: devices, fixtures, appliances connected and tested.',
				'Working alongside your general contractor\'s schedule, or directly with you.',
			),
			'faqs'        => array(
				array(
					'q' => 'When should the electrician get involved?',
					'a' => 'Before the layout is final. Moving an outlet on paper is free. Moving it after drywall is not.',
				),
			),
			'guide'       => 'remodel',
		),
		'code-corrections'        => array(
			'title'       => 'Code Corrections',
			'seo_title'   => 'Electrical Code Corrections',
			'icon'        => 'clipboard-check',
			'card'        => 'Inspection-report items, failed inspections and unpermitted work, put right.',
			'description' => 'Electrical code corrections: items from a home inspection report, a failed inspection or an insurer, corrected and documented.',
			'lede'        => 'A home inspection, an insurer or a building inspector has handed you a list. We go through it, fix what needs fixing, and tell you what does not.',
			'signs'       => array(
				'You are buying or selling and the inspection report lists electrical items.',
				'A permit inspection failed.',
				'An insurer has asked for corrections.',
				'Earlier work was done without a permit and you want it made right.',
			),
			'covers'      => array(
				'Reading the report with you and sorting real hazards from notes.',
				'Corrections: open splices, missing covers, double-tapped breakers, missing GFCI protection, improper grounding and bonding, and similar items.',
				'Permits and re-inspection where they are required.',
				'A written summary of what was corrected, for your records or the other party\'s.',
			),
			'faqs'        => array(
				array(
					'q' => 'Can you work from the inspection report alone?',
					'a' => 'It is a good start. Mention it in your estimate request and we will ask you to send it over. We still look in person before pricing, because reports describe symptoms and we price causes.',
				),
			),
			'guide'       => 'inspect',
		),
		'commercial-electrical'   => array(
			'title'       => 'Commercial Electrical',
			'seo_title'   => 'Commercial Electrical Services',
			'icon'        => 'building-2',
			'card'        => 'Tenant finishes, equipment circuits, lighting and service calls.',
			'description' => 'Commercial electrical work: tenant finish, equipment circuits, lighting, and service calls for shops, offices and other commercial properties.',
			'lede'        => 'Commercial work runs on your schedule and your landlord\'s rules. We scope it, permit it, and plan it around the hours you need to stay open.',
			'signs'       => array(
				'A tenant finish or a change of use.',
				'New equipment that needs power.',
				'Lighting that is failing or expensive to run.',
				'A recurring fault nobody has pinned down.',
			),
			'covers'      => array(
				'Tenant-finish wiring from plans.',
				'Dedicated circuits and disconnects for equipment.',
				'Interior and exterior lighting, including LED retrofits.',
				'Troubleshooting and repair.',
				'Permits and inspections.',
			),
			'faqs'        => array(
				array(
					'q' => 'Can the work be done outside business hours?',
					'a' => 'Tell us the hours you need to stay open when you ask for the estimate, and we will plan around them where we can.',
				),
			),
			'guide'       => 'commercial',
		),
	);
}

/**
 * The four steps every job follows. Shown on service pages and the home page.
 *
 * @return array[]
 */
function pe_process_steps() {
	return array(
		array(
			'title' => 'Tell us what is going on',
			'text'  => 'Call, or send the estimate form. A few lines and an address are enough to start.',
		),
		array(
			'title' => 'We look and we price it',
			'text'  => 'We look at the job, explain what we found in plain words, and give you an estimate before any work starts.',
		),
		array(
			'title' => 'We do the work',
			'text'  => 'With a permit and inspection when the job requires one. If something changes, you hear about it before it is done.',
		),
		array(
			'title' => 'We walk you through it',
			'text'  => 'What was done, what to watch, and how everything is labelled. Then we clean up.',
		),
	);
}

/**
 * Header menu, built from the page map. Filterable.
 *
 * @return array[] Items: label, url, children[].
 */
function pe_nav_items() {
	$items = array();
	foreach ( pe_site_pages() as $slug => $page ) {
		if ( empty( $page['nav'] ) ) {
			continue;
		}
		$item = array(
			'slug'     => $slug,
			'label'    => $page['nav'],
			'path'     => $page['path'],
			'children' => array(),
		);
		if ( 'services' === $slug ) {
			foreach ( pe_services() as $s_slug => $service ) {
				$item['children'][] = array(
					'slug'  => $s_slug,
					'label' => $service['title'],
					'path'  => '/services/' . $s_slug . '/',
				);
			}
		}
		$items[] = $item;
	}
	return apply_filters( 'pe_nav_items', $items );
}

/**
 * The slug of the page being viewed, mapped onto the theme's page map.
 *
 * @return string '' when the current view is not one of the theme's pages.
 */
function pe_current_slug() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_page() ) {
		$slug  = (string) get_post_field( 'post_name', get_queried_object_id() );
		$pages = pe_site_pages();
		return isset( $pages[ $slug ] ) ? $slug : '';
	}
	return '';
}

/**
 * Generator page FAQs.
 *
 * @return array[]
 */
function pe_generator_faqs() {
	return array(
		array(
			'q' => 'What size generator do I need?',
			'a' => 'It depends on what you want to keep running and what those things draw. The worksheet on this page gives a rough running-load number. The real size comes from a load calculation, with motor starting and altitude allowed for.',
		),
		array(
			'q' => 'Natural gas or propane?',
			'a' => 'A home standby generator runs on either. On natural gas, the meter and piping have to be able to supply the generator on top of your other gas appliances. On propane, the tank size sets how long it can run. We check both before quoting.',
		),
		array(
			'q' => 'Does altitude matter?',
			'a' => 'Yes. Engines make less power in thinner air. The manufacturer publishes a derating for elevation, and it is applied for your address when the generator is sized.',
		),
		array(
			'q' => 'Do I need a permit?',
			'a' => 'A standby generator is electrical work and usually gas work as well, so permits and inspections are part of the job. The requirements depend on your jurisdiction; we handle them.',
		),
		array(
			'q' => 'How often does it need service?',
			'a' => 'The owner\'s manual sets the schedule, by hours run and by time. We service to that schedule.',
		),
	);
}

/**
 * Builder page FAQs.
 *
 * @return array[]
 */
function pe_builder_faqs() {
	return array(
		array(
			'q' => 'Do you bid from plans?',
			'a' => 'Yes. Tell us about the project on the estimate form and we will reply with where to send the plans. A fixture schedule and any electrical sheets make the bid tighter.',
		),
		array(
			'q' => 'What do you need to hold a schedule?',
			'a' => 'The dates you are aiming for at rough-in and trim, and notice when they move. We plan crews around them.',
		),
		array(
			'q' => 'How are changes handled?',
			'a' => 'In writing, priced before the work is done. Nobody is surprised at the end.',
		),
	);
}

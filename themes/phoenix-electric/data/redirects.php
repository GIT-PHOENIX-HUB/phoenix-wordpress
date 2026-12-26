<?php
/**
 * Old address -> new address.
 *
 * IMPORTANT: the live site could not be read when this theme was built (the
 * build environment was not allowed to reach phoenixelectric.life), so this
 * list is NOT taken from the real site. It holds the one address known from
 * this repository (/free-estimate/, which keeps its address) plus the page
 * names electrician sites most often use, so that a likely old link still
 * lands somewhere sensible.
 *
 * It is safe to ship as-is because a rule only fires when WordPress would
 * otherwise show "page not found": a rule can never take over a page that
 * exists. Before go-live, replace the guesses with the real list. The setup
 * screen (Appearance -> Phoenix Site Setup -> Old addresses) lists every
 * published page on the site and shows which ones have no home in the new
 * structure, and takes extra rules without editing this file.
 *
 * Format: 'old-path' => '/new-path/'. No domain, no leading or trailing slash
 * on the old path. Matching ignores case and a trailing slash.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

return array(
	// --- Guessed: common names for pages this site now has ------------------
	'home'                          => '/',
	'about-us'                      => '/about/',
	'about-phoenix-electric'        => '/about/',
	'our-story'                     => '/about/',
	'contact-us'                    => '/contact/',
	'estimate'                      => '/free-estimate/',
	'estimates'                     => '/free-estimate/',
	'free-estimates'                => '/free-estimate/',
	'request-an-estimate'           => '/free-estimate/',
	'request-estimate'              => '/free-estimate/',
	'request-service'               => '/free-estimate/',
	'quote'                         => '/free-estimate/',
	'free-quote'                    => '/free-estimate/',
	'gallery'                       => '/project-gallery/',
	'projects'                      => '/project-gallery/',
	'our-work'                      => '/project-gallery/',
	'portfolio'                     => '/project-gallery/',
	'areas-we-serve'                => '/service-area/',
	'service-areas'                 => '/service-area/',
	'locations'                     => '/service-area/',
	'our-services'                  => '/services/',
	'electrical-services'           => '/services/',
	'residential'                   => '/services/',
	'residential-electrical'        => '/services/',
	'residential-services'          => '/services/',
	'commercial'                    => '/services/commercial-electrical/',
	'commercial-electrical'         => '/services/commercial-electrical/',
	'commercial-services'           => '/services/commercial-electrical/',
	'generators'                    => '/generac-generators/',
	'generator'                     => '/generac-generators/',
	'generac'                       => '/generac-generators/',
	'generac-generator'             => '/generac-generators/',
	'standby-generators'            => '/generac-generators/',
	'home-generators'               => '/generac-generators/',
	'generator-installation'        => '/generac-generators/',
	'generator-maintenance'         => '/generac-generators/#maintenance',
	'generator-service'             => '/generac-generators/#maintenance',
	'new-construction-electrical'   => '/new-construction/',
	'builders'                      => '/new-construction/',
	'home-builders'                 => '/new-construction/',
	'panel-upgrade'                 => '/services/panel-upgrades/',
	'panel-upgrades'                => '/services/panel-upgrades/',
	'electrical-panel-upgrades'     => '/services/panel-upgrades/',
	'service-upgrades'              => '/services/panel-upgrades/',
	'ev-charger'                    => '/services/ev-charger-installation/',
	'ev-chargers'                   => '/services/ev-charger-installation/',
	'ev-charger-installation'       => '/services/ev-charger-installation/',
	'ev-charging'                   => '/services/ev-charger-installation/',
	'lighting'                      => '/services/lighting/',
	'lighting-design'               => '/services/lighting/',
	'ceiling-fans'                  => '/services/ceiling-fans/',
	'ceiling-fan-installation'      => '/services/ceiling-fans/',
	'rewiring'                      => '/services/whole-home-rewiring/',
	'whole-home-rewiring'           => '/services/whole-home-rewiring/',
	'remodel'                       => '/services/remodel-wiring/',
	'remodels'                      => '/services/remodel-wiring/',
	'remodel-wiring'                => '/services/remodel-wiring/',
	'troubleshooting'               => '/services/troubleshooting-repair/',
	'electrical-repair'             => '/services/troubleshooting-repair/',
	'electrical-repairs'            => '/services/troubleshooting-repair/',
	'repairs'                       => '/services/troubleshooting-repair/',
	'emergency'                     => '/services/troubleshooting-repair/',
	'emergency-service'             => '/services/troubleshooting-repair/',
	'code-corrections'              => '/services/code-corrections/',
	'circuits'                      => '/services/circuits-outlets/',
	'outlets-switches'              => '/services/circuits-outlets/',
);

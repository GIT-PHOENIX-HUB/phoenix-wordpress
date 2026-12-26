<?php
/**
 * Findability: page titles, descriptions, social cards, local business data.
 *
 * Stands down when a dedicated SEO plugin is active. Structured data only
 * includes facts that have been entered at Appearance -> Phoenix Site Setup;
 * nothing is guessed, and there is no review or rating markup.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is another plugin already handling SEO output?
 *
 * @return bool
 */
function pe_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'The_SEO_Framework\Load', false );
}

/**
 * Title and description for the current view.
 *
 * Order: per-page custom fields (pe_seo_title / pe_seo_description), then the
 * theme's page map, then WordPress defaults.
 *
 * @return array title, description
 */
function pe_seo_current() {
	$out   = array( 'title' => '', 'description' => '' );
	$slug  = pe_current_slug();
	$pages = pe_site_pages();

	if ( $slug ) {
		$out['title']       = $pages[ $slug ]['seo_title'];
		$out['description'] = $pages[ $slug ]['description'];
	}
	if ( is_singular() ) {
		$id = get_queried_object_id();
		foreach ( array( 'title', 'description' ) as $field ) {
			$custom = trim( (string) get_post_meta( $id, 'pe_seo_' . $field, true ) );
			if ( '' !== $custom ) {
				$out[ $field ] = $custom;
			}
		}
		if ( '' === $out['description'] ) {
			$out['description'] = wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $id ) ) ), 28, '…' );
		}
	}
	return $out;
}

/**
 * Document title.
 *
 * @param array $parts Title parts.
 * @return array
 */
function pe_document_title_parts( $parts ) {
	if ( pe_seo_plugin_active() ) {
		return $parts;
	}
	$seo = pe_seo_current();
	if ( '' !== $seo['title'] ) {
		$parts['title'] = $seo['title'];
		if ( is_front_page() ) {
			unset( $parts['tagline'], $parts['site'] );
		} else {
			$parts['site'] = 'Phoenix Electric';
		}
	}
	return $parts;
}
add_filter( 'document_title_parts', 'pe_document_title_parts' );
add_filter(
	'document_title_separator',
	static function () {
		return '|';
	}
);

/**
 * Meta description, canonical for the front page, Open Graph, JSON-LD.
 */
function pe_seo_head() {
	if ( pe_seo_plugin_active() ) {
		return;
	}
	$seo   = pe_seo_current();
	$title = wp_get_document_title();
	global $wp;
	$url = is_singular() ? get_permalink() : home_url( ! empty( $wp->request ) ? '/' . $wp->request . '/' : '/' );
	if ( is_front_page() ) {
		$url = home_url( '/' );
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}

	if ( '' !== $seo['description'] ) {
		echo '<meta name="description" content="' . esc_attr( $seo['description'] ) . '">' . "\n";
	}

	$image = PE_THEME_URI . '/assets/img/og-default.jpg';
	$og    = array(
		'og:type'        => 'website',
		'og:site_name'   => 'Phoenix Electric',
		'og:title'       => $title,
		'og:description' => $seo['description'],
		'og:url'         => $url,
		'og:image'       => $image,
		'og:image:width' => '1200',
		'og:image:height' => '630',
		'og:image:alt'   => 'Phoenix Electric logo: a gold phoenix rising, with a cross at its breast',
		'og:locale'      => 'en_US',
	);
	foreach ( $og as $property => $content ) {
		if ( '' !== $content ) {
			echo '<meta property="' . esc_attr( $property ) . '" content="' . esc_attr( $content ) . '">' . "\n";
		}
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	$graph = pe_schema_graph();
	if ( $graph ) {
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}
add_action( 'wp_head', 'pe_seo_head', 5 );

/**
 * schema.org graph for the current view.
 *
 * @return array[]
 */
function pe_schema_graph() {
	$home  = home_url( '/' );
	$biz   = $home . '#business';
	$graph = array();

	// The business. Electrician is a LocalBusiness subtype.
	$business = array(
		'@type' => 'Electrician',
		'@id'   => $biz,
		'name'  => 'Phoenix Electric',
		'url'   => $home,
		'logo'  => PE_THEME_URI . '/assets/img/site-icon-512.png',
		'image' => PE_THEME_URI . '/assets/img/og-default.jpg',
	);
	$tel = pe_phone_href();
	if ( $tel ) {
		$business['telephone'] = substr( $tel, 4 );
	}
	$email = sanitize_email( pe_fact( 'email' ) );
	if ( $email ) {
		$business['email'] = $email;
	}
	if ( pe_fact( 'address_city' ) ) {
		$business['address'] = array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => pe_fact( 'address_street' ),
				'addressLocality' => pe_fact( 'address_city' ),
				'addressRegion'   => pe_fact( 'address_region' ),
				'postalCode'      => pe_fact( 'address_postal' ),
				'addressCountry'  => 'US',
			)
		);
	}
	$towns = pe_service_towns();
	if ( $towns ) {
		$business['areaServed'] = array_map(
			static function ( $town ) {
				return array( '@type' => 'Place', 'name' => $town . ( pe_fact( 'address_region' ) ? ', ' . pe_fact( 'address_region' ) : '' ) );
			},
			$towns
		);
	} elseif ( pe_fact( 'area_summary' ) ) {
		$business['areaServed'] = pe_fact( 'area_summary' );
	}
	$same_as = array_values( array_filter( array( pe_fact( 'reviews_url' ), pe_fact( 'facebook_url' ) ) ) );
	if ( $same_as ) {
		$business['sameAs'] = $same_as;
	}
	$catalog = array();
	foreach ( pe_services() as $slug => $service ) {
		$catalog[] = array(
			'@type'       => 'Offer',
			'itemOffered' => array(
				'@type' => 'Service',
				'name'  => $service['title'],
				'url'   => home_url( '/services/' . $slug . '/' ),
			),
		);
	}
	$business['hasOfferCatalog'] = array(
		'@type'           => 'OfferCatalog',
		'name'            => 'Electrical services',
		'itemListElement' => $catalog,
	);
	$graph[] = $business;

	$graph[] = array(
		'@type'     => 'WebSite',
		'@id'       => $home . '#website',
		'url'       => $home,
		'name'      => 'Phoenix Electric',
		'publisher' => array( '@id' => $biz ),
	);

	$slug  = pe_current_slug();
	$pages = pe_site_pages();

	// Service pages.
	$services = pe_services();
	if ( $slug && isset( $services[ $slug ] ) ) {
		$graph[] = array(
			'@type'       => 'Service',
			'@id'         => home_url( $pages[ $slug ]['path'] ) . '#service',
			'name'        => $services[ $slug ]['title'],
			'serviceType' => $services[ $slug ]['seo_title'],
			'description' => $services[ $slug ]['description'],
			'url'         => home_url( $pages[ $slug ]['path'] ),
			'provider'    => array( '@id' => $biz ),
		);
	}

	// Breadcrumbs.
	$crumbs = pe_breadcrumb_items();
	if ( count( $crumbs ) > 1 ) {
		$list = array();
		foreach ( $crumbs as $i => $crumb ) {
			$list[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $crumb['name'],
				'item'     => $crumb['url'],
			);
		}
		$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $list );
	}

	// FAQs that are actually on the page.
	$faqs = pe_page_faqs( $slug );
	if ( $faqs ) {
		$entities = array();
		foreach ( $faqs as $faq ) {
			$entities[] = array(
				'@type'          => 'Question',
				'name'           => $faq['q'],
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $faq['a'] ),
			);
		}
		$graph[] = array( '@type' => 'FAQPage', 'mainEntity' => $entities );
	}

	return $graph;
}

/**
 * The FAQs shown on a theme page.
 *
 * @param string $slug Page slug.
 * @return array[]
 */
function pe_page_faqs( $slug ) {
	$services = pe_services();
	if ( isset( $services[ $slug ] ) ) {
		return $services[ $slug ]['faqs'];
	}
	if ( 'generac-generators' === $slug && function_exists( 'pe_generator_faqs' ) ) {
		return pe_generator_faqs();
	}
	if ( 'new-construction' === $slug && function_exists( 'pe_builder_faqs' ) ) {
		return pe_builder_faqs();
	}
	return array();
}

/**
 * Keep author archives out of the sitemap; the site has no public authors.
 *
 * @param WP_Sitemaps_Provider $provider Provider.
 * @param string               $name     Provider name.
 * @return WP_Sitemaps_Provider|false
 */
function pe_sitemap_providers( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'pe_sitemap_providers', 10, 2 );

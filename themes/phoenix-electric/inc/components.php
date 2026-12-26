<?php
/**
 * Components rendered by shortcode: header, footer, call buttons, service
 * cards, facts, photo slots, service area. The guided path and the generator
 * worksheet live in inc/tools.php.
 *
 * Shortcodes (rather than baked-in values) keep phone numbers and other facts
 * live wherever a pattern is used, including after it is copied into a page.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

require PE_THEME_DIR . '/inc/tools.php';

/**
 * Inline SVG icon (Lucide).
 *
 * @param string $name  Icon name from inc/icons.php.
 * @param int    $size  Pixel size.
 * @param string $class Extra class.
 * @return string
 */
function pe_icon( $name, $size = 24, $class = '' ) {
	static $icons = null;
	if ( null === $icons ) {
		$icons = require PE_THEME_DIR . '/inc/icons.php';
	}
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="pe-icon %s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $class ),
		(int) $size,
		$icons[ $name ] // Trusted: static file shipped with the theme.
	);
}

/**
 * Theme image URL.
 *
 * @param string $file File in assets/img.
 * @return string
 */
function pe_img( $file ) {
	return esc_url( PE_THEME_URI . '/assets/img/' . $file );
}

/**
 * The phoenix mark (bird with the cross), never recoloured or stretched.
 *
 * @param int    $size CSS pixels.
 * @param string $alt  Alt text; empty when the name sits beside it.
 * @return string
 */
function pe_mark_img( $size = 44, $alt = '' ) {
	$src1 = $size <= 96 ? 'phoenix-mark-96.webp' : 'phoenix-mark-192.webp';
	$src2 = $size <= 96 ? 'phoenix-mark-192.webp' : 'phoenix-mark-384.webp';
	return sprintf(
		'<img class="pe-mark" src="%s" srcset="%s 1x, %s 2x" width="%4$d" height="%4$d" alt="%5$s" decoding="async">',
		pe_img( $src1 ),
		pe_img( $src1 ),
		pe_img( $src2 ),
		(int) $size,
		esc_attr( $alt )
	);
}

/* -------------------------------------------------------------------------
 * Facts, call buttons
 * ---------------------------------------------------------------------- */

/**
 * [phoenix_fact key="phone"]
 *
 * @param array $atts Attributes.
 * @return string
 */
function pe_sc_fact( $atts ) {
	$atts = shortcode_atts( array( 'key' => '' ), $atts );
	return pe_fact_html( sanitize_key( $atts['key'] ) );
}
add_shortcode( 'phoenix_fact', 'pe_sc_fact' );

/**
 * A call button. With a phone number: a tel: link that shows the number.
 * Without one: in preview a labelled stand-in; live, a link to the contact page.
 *
 * @param string $style red|gold|outline.
 * @param string $label Text before the number.
 * @param string $class Extra class.
 * @return string
 */
function pe_call_button( $style = 'outline', $label = 'Call', $class = '' ) {
	$href  = pe_phone_href();
	$class = trim( 'pe-btn pe-btn--' . sanitize_html_class( $style ) . ' pe-btn--call ' . $class );
	if ( $href ) {
		return sprintf(
			'<a class="%s" href="%s">%s<span>%s <span class="pe-btn__num">%s</span></span></a>',
			esc_attr( $class ),
			esc_attr( $href ),
			pe_icon( 'phone', 18 ),
			esc_html( $label ),
			esc_html( pe_fact( 'phone' ) )
		);
	}
	if ( pe_preview_mode() ) {
		return sprintf(
			'<a class="%s pe-btn--pending" href="%s">%s<span>%s <span class="pe-btn__num">(number needed)</span></span></a>',
			esc_attr( $class ),
			pe_url( '/contact/' ),
			pe_icon( 'phone', 18 ),
			esc_html( $label )
		);
	}
	return sprintf( '<a class="%s" href="%s">%s<span>Contact us</span></a>', esc_attr( $class ), pe_url( '/contact/' ), pe_icon( 'message-square', 18 ) );
}

/**
 * [phoenix_call style="outline" label="Call"]
 *
 * @param array $atts Attributes.
 * @return string
 */
function pe_sc_call( $atts ) {
	$atts = shortcode_atts( array( 'style' => 'outline', 'label' => 'Call' ), $atts );
	return pe_call_button( $atts['style'], $atts['label'] );
}
add_shortcode( 'phoenix_call', 'pe_sc_call' );

/**
 * [phoenix_credentials] — the three-fact line under the logo.
 *
 * @return string
 */
function pe_sc_credentials() {
	$parts = array();
	foreach ( array( 'generac_status', 'credentials', 'license' ) as $key ) {
		$html = pe_fact_html( $key );
		if ( '' !== $html ) {
			$parts[] = '<li>' . $html . '</li>';
		}
	}
	if ( ! $parts ) {
		return '';
	}
	return '<ul class="pe-credentials" aria-label="Credentials">' . implode( '', $parts ) . '</ul>';
}
add_shortcode( 'phoenix_credentials', 'pe_sc_credentials' );

/* -------------------------------------------------------------------------
 * Logo, watermark
 * ---------------------------------------------------------------------- */

/**
 * [phoenix_logo] — the full lockup, for hero use.
 *
 * @return string
 */
function pe_sc_logo() {
	return sprintf(
		'<img class="pe-lockup" src="%1$s" srcset="%2$s 360w, %1$s 720w, %3$s 1080w" sizes="(min-width: 900px) 360px, 240px" width="720" height="720" alt="Phoenix Electric logo: a gold phoenix rising, with a cross at its breast" fetchpriority="high" decoding="async">',
		pe_img( 'phoenix-lockup-720.webp' ),
		pe_img( 'phoenix-lockup-360.webp' ),
		pe_img( 'phoenix-lockup-1080.webp' )
	);
}
add_shortcode( 'phoenix_logo', 'pe_sc_logo' );

/**
 * [phoenix_watermark] — the breathing phoenix behind a hero. Decorative.
 *
 * @param array $atts strong="1" for the home hero.
 * @return string
 */
function pe_sc_watermark( $atts ) {
	$atts = shortcode_atts( array( 'strong' => '' ), $atts );
	return sprintf(
		'<div class="pe-backdrop%s" aria-hidden="true"><div class="pe-backdrop__glow"></div><img class="pe-backdrop__bird" src="%s" srcset="%s 560w, %s 1000w" sizes="(min-width: 900px) 560px, 80vw" width="560" height="560" alt="" decoding="async"%s></div>',
		$atts['strong'] ? ' pe-backdrop--strong' : '',
		pe_img( 'phoenix-watermark-560.webp' ),
		pe_img( 'phoenix-watermark-560.webp' ),
		pe_img( 'phoenix-watermark-1000.webp' ),
		$atts['strong'] ? ' fetchpriority="high"' : ' loading="lazy"'
	);
}
add_shortcode( 'phoenix_watermark', 'pe_sc_watermark' );

/* -------------------------------------------------------------------------
 * Header
 * ---------------------------------------------------------------------- */

/**
 * [phoenix_header]
 *
 * @return string
 */
function pe_sc_header() {
	$current = pe_current_slug();
	$pages   = pe_site_pages();
	$parent  = ( $current && ! empty( $pages[ $current ]['parent'] ) ) ? $pages[ $current ]['parent'] : '';

	ob_start();
	if ( pe_preview_mode() ) {
		echo '<p class="pe-ribbon"><strong>Preview build.</strong> Not live. Gold tags mark facts that still need Shane.</p>';
	}
	?>
	<div class="pe-header" data-pe-header>
		<div class="pe-header__inner">
			<a class="pe-brand" href="<?php echo pe_url( '/' ); ?>" <?php echo 'home' === $current ? 'aria-current="page"' : ''; ?>>
				<?php echo pe_mark_img( 44 ); ?>
				<span class="pe-brand__text">
					<span class="pe-brand__name">Phoenix <span>Electric</span></span>
					<?php if ( pe_fact( 'area_summary' ) ) : ?>
						<span class="pe-brand__sub"><?php echo esc_html( pe_fact( 'area_summary' ) ); ?></span>
					<?php endif; ?>
				</span>
			</a>

			<button type="button" class="pe-nav-toggle" aria-expanded="false" aria-controls="pe-nav" data-pe-nav-toggle>
				<span class="pe-nav-toggle__open"><?php echo pe_icon( 'menu', 22 ); ?></span>
				<span class="pe-nav-toggle__close"><?php echo pe_icon( 'x', 22 ); ?></span>
				<span class="pe-nav-toggle__label">Menu</span>
			</button>

			<nav id="pe-nav" class="pe-nav" aria-label="Main" data-pe-nav>
				<ul class="pe-nav__list">
					<?php foreach ( pe_nav_items() as $item ) : ?>
						<?php
						$is_current = ( $item['slug'] === $current );
						$is_parent  = ( $item['slug'] === $parent );
						$sub_id     = 'pe-sub-' . $item['slug'];
						?>
						<li class="pe-nav__item<?php echo $item['children'] ? ' has-children' : ''; ?>">
							<a class="pe-nav__link<?php echo ( $is_current || $is_parent ) ? ' is-active' : ''; ?>" href="<?php echo pe_url( $item['path'] ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?></a>
							<?php if ( $item['children'] ) : ?>
								<button type="button" class="pe-nav__more" aria-expanded="false" aria-controls="<?php echo esc_attr( $sub_id ); ?>" data-pe-sub-toggle>
									<span class="screen-reader-text"><?php echo esc_html( 'Show all ' . strtolower( $item['label'] ) ); ?></span>
									<?php echo pe_icon( 'chevron-down', 16 ); ?>
								</button>
								<ul class="pe-nav__sub" id="<?php echo esc_attr( $sub_id ); ?>">
									<?php foreach ( $item['children'] as $child ) : ?>
										<li><a href="<?php echo pe_url( $child['path'] ); ?>"<?php echo $child['slug'] === $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $child['label'] ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<div class="pe-nav__cta">
					<?php echo pe_call_button( 'outline', 'Call', 'pe-btn--sm' ); ?>
					<a class="pe-btn pe-btn--red pe-btn--sm" href="<?php echo pe_url( '/free-estimate/' ); ?>">Free estimate</a>
				</div>
			</nav>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'phoenix_header', 'pe_sc_header' );

/* -------------------------------------------------------------------------
 * Footer + phone bar
 * ---------------------------------------------------------------------- */

/**
 * [phoenix_footer]
 *
 * @return string
 */
function pe_sc_footer() {
	$current = pe_current_slug();
	ob_start();
	?>
	<div class="pe-footer">
		<div class="pe-footer__inner">
			<div class="pe-footer__brand">
				<a class="pe-brand" href="<?php echo pe_url( '/' ); ?>">
					<?php echo pe_mark_img( 56 ); ?>
					<span class="pe-brand__text">
						<span class="pe-brand__name">Phoenix <span>Electric</span></span>
						<?php if ( pe_fact( 'area_summary' ) ) : ?>
							<span class="pe-brand__sub"><?php echo esc_html( pe_fact( 'area_summary' ) ); ?></span>
						<?php endif; ?>
					</span>
				</a>
				<?php echo pe_sc_credentials(); ?>
			</div>

			<nav class="pe-footer__col" aria-label="Services">
				<h2 class="pe-footer__title">Services</h2>
				<ul>
					<?php foreach ( pe_services() as $slug => $service ) : ?>
						<li><a href="<?php echo pe_url( '/services/' . $slug . '/' ); ?>"><?php echo esc_html( $service['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<nav class="pe-footer__col" aria-label="Company">
				<h2 class="pe-footer__title">Company</h2>
				<ul>
					<li><a href="<?php echo pe_url( '/generac-generators/' ); ?>">Generac generators</a></li>
					<li><a href="<?php echo pe_url( '/new-construction/' ); ?>">New construction</a></li>
					<li><a href="<?php echo pe_url( '/project-gallery/' ); ?>">Project gallery</a></li>
					<li><a href="<?php echo pe_url( '/about/' ); ?>">About</a></li>
					<li><a href="<?php echo pe_url( '/service-area/' ); ?>">Service area</a></li>
					<li><a href="<?php echo pe_url( '/what-do-i-need/' ); ?>">What do I need?</a></li>
					<?php if ( function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url() ) : ?>
						<li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Privacy</a></li>
					<?php endif; ?>
				</ul>
			</nav>

			<div class="pe-footer__col pe-footer__contact">
				<h2 class="pe-footer__title">Contact</h2>
				<?php echo pe_contact_lines(); ?>
				<p class="pe-footer__actions">
					<a class="pe-btn pe-btn--red pe-btn--sm" href="<?php echo pe_url( '/free-estimate/' ); ?>">Free estimate</a>
				</p>
			</div>
		</div>
		<div class="pe-footer__base">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Phoenix Electric<?php echo pe_fact( 'license' ) ? ' · ' . esc_html( pe_fact( 'license' ) ) : ''; ?></p>
		</div>
		<div class="pe-accent-line" aria-hidden="true"></div>
	</div>

	<nav class="pe-phonebar" aria-label="Quick actions">
		<?php
		$href = pe_phone_href();
		printf(
			'<a class="pe-phonebar__item pe-phonebar__item--call" href="%s">%s<span>%s</span></a>',
			$href ? esc_attr( $href ) : pe_url( '/contact/' ),
			pe_icon( 'phone', 20 ),
			$href ? 'Call' : ( pe_preview_mode() ? 'Call (needed)' : 'Contact' )
		);
		printf(
			'<a class="pe-phonebar__item pe-phonebar__item--estimate%s" href="%s"%s>%s<span>Estimate</span></a>',
			'free-estimate' === $current ? ' is-active' : '',
			pe_url( '/free-estimate/' ),
			'free-estimate' === $current ? ' aria-current="page"' : '',
			pe_icon( 'file-text', 20 )
		);
		printf(
			'<a class="pe-phonebar__item%s" href="%s"%s>%s<span>What do I need?</span></a>',
			'what-do-i-need' === $current ? ' is-active' : '',
			pe_url( '/what-do-i-need/' ),
			'what-do-i-need' === $current ? ' aria-current="page"' : '',
			pe_icon( 'compass', 20 )
		);
		?>
	</nav>
	<?php
	return ob_get_clean();
}
add_shortcode( 'phoenix_footer', 'pe_sc_footer' );

/**
 * Phone, email, hours as a labelled list. Shared by footer and contact page.
 *
 * @return string
 */
function pe_contact_lines() {
	$rows = array();

	$href = pe_phone_href();
	if ( $href ) {
		$rows[] = array( 'phone', 'Phone', '<a href="' . esc_attr( $href ) . '">' . esc_html( pe_fact( 'phone' ) ) . '</a>' );
	} elseif ( pe_preview_mode() ) {
		$rows[] = array( 'phone', 'Phone', pe_needs( 'office phone' ) );
	}

	$email = sanitize_email( pe_fact( 'email' ) );
	if ( $email ) {
		$rows[] = array( 'mail', 'Email', '<a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a>' );
	} elseif ( pe_preview_mode() ) {
		$rows[] = array( 'mail', 'Email', pe_needs( 'public email' ) );
	}

	if ( pe_fact( 'hours' ) || pe_preview_mode() ) {
		$rows[] = array( 'clock', 'Hours', pe_fact_html( 'hours' ) );
	}

	$address = array_filter( array( pe_fact( 'address_street' ), trim( pe_fact( 'address_city' ) . ( pe_fact( 'address_city' ) ? ', ' : '' ) . ( pe_fact( 'address_city' ) ? pe_fact( 'address_region' ) : '' ) . ' ' . pe_fact( 'address_postal' ) ) ) );
	if ( pe_fact( 'address_city' ) ) {
		$rows[] = array( 'map-pin', 'Office', esc_html( implode( ', ', $address ) ) );
	}

	if ( ! $rows ) {
		return '';
	}
	$out = '<ul class="pe-contact-lines">';
	foreach ( $rows as $row ) {
		$out .= '<li class="pe-contact-lines__row">' . pe_icon( $row[0], 18 ) . '<span class="pe-contact-lines__label">' . esc_html( $row[1] ) . '</span><span class="pe-contact-lines__value">' . $row[2] . '</span></li>';
	}
	return $out . '</ul>';
}

/**
 * [phoenix_contact_card]
 *
 * @return string
 */
function pe_sc_contact_card() {
	$out  = '<div class="pe-card pe-card--contact">';
	$out .= '<h2 class="pe-card__title">Reach the office</h2>';
	$out .= pe_contact_lines();
	if ( pe_fact( 'after_hours' ) ) {
		$out .= '<p class="pe-note">' . esc_html( pe_fact( 'after_hours' ) ) . '</p>';
	} elseif ( pe_preview_mode() ) {
		$out .= '<p class="pe-note">' . pe_needs( 'what happens after hours' ) . '</p>';
	}
	$out .= '<div class="pe-actions">' . pe_call_button( 'red', 'Call' ) . '</div>';
	$links = array();
	if ( pe_fact( 'reviews_url' ) ) {
		$links[] = '<a href="' . esc_url( pe_fact( 'reviews_url' ) ) . '" rel="noopener">Read our reviews</a>';
	}
	if ( pe_fact( 'facebook_url' ) ) {
		$links[] = '<a href="' . esc_url( pe_fact( 'facebook_url' ) ) . '" rel="noopener">Facebook</a>';
	}
	if ( $links ) {
		$out .= '<p class="pe-card__links">' . implode( ' · ', $links ) . '</p>';
	}
	return $out . '</div>';
}
add_shortcode( 'phoenix_contact_card', 'pe_sc_contact_card' );

/* -------------------------------------------------------------------------
 * Service cards, breadcrumbs
 * ---------------------------------------------------------------------- */

/**
 * [phoenix_services exclude="slug" compact="1" extras="1"]
 *
 * @param array $atts Attributes.
 * @return string
 */
function pe_sc_services( $atts ) {
	$atts    = shortcode_atts( array( 'exclude' => '', 'compact' => '', 'extras' => '' ), $atts );
	$exclude = array_filter( array_map( 'trim', explode( ',', $atts['exclude'] ) ) );
	$compact = (bool) $atts['compact'];

	$cards = array();
	foreach ( pe_services() as $slug => $service ) {
		if ( in_array( $slug, $exclude, true ) ) {
			continue;
		}
		$cards[] = array(
			'path'  => '/services/' . $slug . '/',
			'icon'  => $service['icon'],
			'title' => $service['title'],
			'text'  => $service['card'],
		);
	}
	if ( $atts['extras'] ) {
		$cards[] = array(
			'path'  => '/generac-generators/',
			'icon'  => 'power',
			'title' => 'Generac Generators',
			'text'  => 'Standby power: sizing, installation and maintenance.',
			'gold'  => true,
		);
		$cards[] = array(
			'path'  => '/new-construction/',
			'icon'  => 'hard-hat',
			'title' => 'New Construction',
			'text'  => 'For builders: bids from plans, rough-in, trim and final.',
			'gold'  => true,
		);
	}

	$out = '<ul class="pe-services' . ( $compact ? ' pe-services--compact' : '' ) . '">';
	foreach ( $cards as $card ) {
		$out .= sprintf(
			'<li><a class="pe-service%s" href="%s"><span class="pe-service__icon">%s</span><span class="pe-service__body"><strong>%s</strong>%s</span><span class="pe-service__arrow">%s</span></a></li>',
			empty( $card['gold'] ) ? '' : ' pe-service--gold',
			pe_url( $card['path'] ),
			pe_icon( $card['icon'], $compact ? 20 : 26 ),
			esc_html( $card['title'] ),
			$compact ? '' : '<small>' . esc_html( $card['text'] ) . '</small>',
			pe_icon( 'chevron-right', 18 )
		);
	}
	return $out . '</ul>';
}
add_shortcode( 'phoenix_services', 'pe_sc_services' );

/**
 * Breadcrumb trail for the current page.
 *
 * @return array[] Items: name, url.
 */
function pe_breadcrumb_items() {
	$slug  = pe_current_slug();
	$pages = pe_site_pages();
	if ( ! $slug || 'home' === $slug ) {
		return array();
	}
	$items = array( array( 'name' => 'Home', 'url' => home_url( '/' ) ) );
	if ( ! empty( $pages[ $slug ]['parent'] ) ) {
		$parent  = $pages[ $slug ]['parent'];
		$items[] = array( 'name' => $pages[ $parent ]['title'], 'url' => home_url( $pages[ $parent ]['path'] ) );
	}
	$items[] = array( 'name' => $pages[ $slug ]['title'], 'url' => home_url( $pages[ $slug ]['path'] ) );
	return $items;
}

/**
 * [phoenix_breadcrumbs]
 *
 * @return string
 */
function pe_sc_breadcrumbs() {
	$items = pe_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return '';
	}
	$out  = '<nav class="pe-crumbs" aria-label="Breadcrumb"><ol>';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $item ) {
		$out .= $i === $last
			? '<li aria-current="page">' . esc_html( $item['name'] ) . '</li>'
			: '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['name'] ) . '</a></li>';
	}
	return $out . '</ol></nav>';
}
add_shortcode( 'phoenix_breadcrumbs', 'pe_sc_breadcrumbs' );

/* -------------------------------------------------------------------------
 * Home: start-here card (the mini app's four action buttons)
 * ---------------------------------------------------------------------- */

/**
 * [phoenix_start_card]
 *
 * @return string
 */
function pe_sc_start_card() {
	$actions = array(
		array( 'primary', 'zap', 'Something is not working', 'No power, tripping breaker, dead outlets', '/what-do-i-need/?pe_need=power' ),
		array( 'gold', 'power', 'Backup power', 'Generac generators: sizing, install, service', '/generac-generators/' ),
		array( 'secondary', 'hard-hat', 'I am a builder', 'New construction, bids from plans', '/new-construction/' ),
		array( 'outline', 'compass', 'Not sure what I need', 'Three questions, then the right page', '/what-do-i-need/' ),
	);
	$out = '<div class="pe-start pe-card"><h2 class="pe-start__title">Start here</h2><ul class="pe-start__list">';
	foreach ( $actions as $a ) {
		$out .= sprintf(
			'<li><a class="pe-action pe-action--%s" href="%s"><span class="pe-action__icon">%s</span><span class="pe-action__text"><strong>%s</strong><small>%s</small></span><span class="pe-action__arrow">%s</span></a></li>',
			esc_attr( $a[0] ),
			pe_url( $a[4] ),
			pe_icon( $a[1], 26 ),
			esc_html( $a[2] ),
			esc_html( $a[3] ),
			pe_icon( 'chevron-right', 20 )
		);
	}
	return $out . '</ul></div>';
}
add_shortcode( 'phoenix_start_card', 'pe_sc_start_card' );

/* -------------------------------------------------------------------------
 * Photos, service area, about
 * ---------------------------------------------------------------------- */

/**
 * [phoenix_photo_slots count="6" labels="Panel upgrade|Generator install"]
 *
 * Labelled empty frames. The theme ships no photos and invents no projects;
 * each slot says what belongs there. Hidden once preview mode is off.
 *
 * @param array $atts Attributes.
 * @return string
 */
function pe_sc_photo_slots( $atts ) {
	$atts = shortcode_atts( array( 'count' => 6, 'labels' => '' ), $atts );
	if ( ! pe_preview_mode() ) {
		return '';
	}
	$labels = array_filter( array_map( 'trim', explode( '|', $atts['labels'] ) ) );
	$count  = max( 1, min( 12, (int) $atts['count'] ) );
	$out    = '<ul class="pe-slots">';
	for ( $i = 0; $i < $count; $i++ ) {
		$label = isset( $labels[ $i ] ) ? $labels[ $i ] : 'Project photo';
		$out  .= '<li class="pe-slot">' . pe_icon( 'camera', 28 ) . '<span class="pe-slot__label">' . esc_html( $label ) . '</span>' . pe_needs( 'photo' ) . '</li>';
	}
	return $out . '</ul>';
}
add_shortcode( 'phoenix_photo_slots', 'pe_sc_photo_slots' );

/**
 * [phoenix_area] — towns served, with a type-to-check box.
 *
 * @return string
 */
function pe_sc_area() {
	$towns = pe_service_towns();
	if ( ! $towns ) {
		if ( ! pe_preview_mode() ) {
			return '<p class="pe-lede">Tell us where the job is in your estimate request and we will let you know.</p>';
		}
		return '<div class="pe-card pe-area"><h2 class="pe-card__title">Towns we serve</h2><p>' . pe_needs( 'list of towns and counties served' ) . '</p><p class="pe-note">Once the list is entered at Appearance → Phoenix Site Setup, it appears here as a searchable list and is added to the search data for the site.</p></div>';
	}
	$out  = '<div class="pe-card pe-area" data-pe-area>';
	$out .= '<h2 class="pe-card__title">Towns we serve</h2>';
	$out .= '<div class="pe-field pe-area__check"><label for="pe-area-q">Check your town</label><input type="search" id="pe-area-q" autocomplete="address-level2" placeholder="Start typing a town" data-pe-area-input></div>';
	$out .= '<p class="pe-area__status" role="status" aria-live="polite" data-pe-area-status></p>';
	$out .= '<ul class="pe-tags pe-area__list">';
	foreach ( $towns as $town ) {
		$out .= '<li class="pe-tag" data-pe-town>' . esc_html( $town ) . '</li>';
	}
	return $out . '</ul><p class="pe-note">Not on the list but close? Ask. Put the address in your estimate request.</p></div>';
}
add_shortcode( 'phoenix_area', 'pe_sc_area' );

/**
 * [phoenix_about_story] — Shane's own words, or the placeholder for them.
 *
 * @return string
 */
function pe_sc_about_story() {
	$story = pe_fact( 'about_story' );
	if ( '' === $story ) {
		return pe_preview_mode() ? '<p>' . pe_needs( 'the company story, in Shane\'s words' ) . '</p>' : '';
	}
	return wpautop( esc_html( $story ) );
}
add_shortcode( 'phoenix_about_story', 'pe_sc_about_story' );

/**
 * [phoenix_since] — "In business since …" line, only when entered.
 *
 * @return string
 */
function pe_sc_since() {
	if ( pe_fact( 'established' ) ) {
		return '<p class="pe-eyebrow">Since ' . esc_html( pe_fact( 'established' ) ) . '</p>';
	}
	return pe_preview_mode() ? '<p>' . pe_needs( 'year founded' ) . '</p>' : '';
}
add_shortcode( 'phoenix_since', 'pe_sc_since' );

/**
 * [phoenix_fact_line key="generac_status"] — a fact as its own gold line, or its placeholder.
 *
 * @param array $atts Attributes.
 * @return string
 */
function pe_sc_fact_line( $atts ) {
	$atts = shortcode_atts( array( 'key' => '' ), $atts );
	$html = pe_fact_html( sanitize_key( $atts['key'] ) );
	return '' === $html ? '' : '<p class="pe-factline">' . $html . '</p>';
}
add_shortcode( 'phoenix_fact_line', 'pe_sc_fact_line' );

/**
 * [phoenix_needs what="..."] — a free-standing placeholder tag. Preview only.
 *
 * @param array $atts Attributes.
 * @return string
 */
function pe_sc_needs( $atts ) {
	$atts = shortcode_atts( array( 'what' => '' ), $atts );
	$html = pe_needs( $atts['what'] );
	return '' === $html ? '' : '<p class="pe-needs-row">' . $html . '</p>';
}
add_shortcode( 'phoenix_needs', 'pe_sc_needs' );

/**
 * [phoenix_gallery_help] — preview-only note on how the gallery gets its photos.
 *
 * @return string
 */
function pe_sc_gallery_help() {
	if ( ! pe_preview_mode() ) {
		return '';
	}
	return '<p class="pe-note pe-note--box"><strong>How this page gets its photos:</strong> edit this template in the Site Editor, add a Gallery block and upload real project photos (with the customer\'s permission, and with no house numbers, faces or licence plates in shot). The theme frames them to match. These labelled frames disappear when preview mode is turned off.</p>';
}
add_shortcode( 'phoenix_gallery_help', 'pe_sc_gallery_help' );

/**
 * Run the theme's shortcodes wherever a block carries one.
 *
 * WordPress runs shortcodes on a template before it expands patterns, so a
 * shortcode that arrives inside a pattern would otherwise print as text.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string
 */
function pe_render_block_shortcodes( $content, $block ) {
	if ( ! is_string( $content ) || false === strpos( $content, '[phoenix_' ) ) {
		return $content;
	}
	$name = isset( $block['blockName'] ) ? $block['blockName'] : '';
	if ( in_array( $name, array( 'core/shortcode', 'core/paragraph', 'core/html', 'core/list-item' ), true ) ) {
		$content = do_shortcode( shortcode_unautop( $content ) );
	}
	return $content;
}
add_filter( 'render_block', 'pe_render_block_shortcodes', 10, 2 );

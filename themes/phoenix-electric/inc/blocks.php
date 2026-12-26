<?php
/**
 * Block-markup builders.
 *
 * The patterns are assembled from these helpers so every heading, group and
 * button is written the same way and stays valid in the block editor.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

/**
 * JSON for a block comment.
 *
 * @param array $attrs Attributes.
 * @return string Leading space + JSON, or '' when empty.
 */
function pe_b_attrs( $attrs ) {
	$attrs = array_filter(
		$attrs,
		static function ( $v ) {
			return null !== $v && '' !== $v;
		}
	);
	return $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';
}

/**
 * Group block.
 *
 * @param string $inner Inner block markup.
 * @param array  $args  class, tag, align ('full'|'wide'), anchor.
 * @return string
 */
function pe_b_group( $inner, $args = array() ) {
	$args    = wp_parse_args( $args, array( 'class' => '', 'tag' => 'div', 'align' => '', 'anchor' => '' ) );
	$classes = trim( 'wp-block-group ' . ( $args['align'] ? 'align' . $args['align'] . ' ' : '' ) . $args['class'] );
	$attrs   = pe_b_attrs(
		array(
			'tagName'   => 'div' === $args['tag'] ? null : $args['tag'],
			'align'     => $args['align'],
			'anchor'    => $args['anchor'],
			'className' => $args['class'],
			'layout'    => array( 'type' => 'default' ),
		)
	);
	$id      = $args['anchor'] ? ' id="' . esc_attr( $args['anchor'] ) . '"' : '';
	return "<!-- wp:group{$attrs} -->\n<{$args['tag']}{$id} class=\"" . esc_attr( $classes ) . "\">{$inner}</{$args['tag']}>\n<!-- /wp:group -->\n";
}

/**
 * Heading block.
 *
 * @param string $text  Text (may contain inline HTML).
 * @param int    $level 1-6.
 * @param string $class Extra class.
 * @return string
 */
function pe_b_heading( $text, $level = 2, $class = '' ) {
	$attrs   = pe_b_attrs( array( 'level' => 2 === $level ? null : $level, 'className' => $class ) );
	$classes = trim( 'wp-block-heading ' . $class );
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"" . esc_attr( $classes ) . "\">{$text}</h{$level}>\n<!-- /wp:heading -->\n";
}

/**
 * Paragraph block.
 *
 * @param string $html  Text (may contain inline HTML and shortcodes).
 * @param string $class Extra class.
 * @return string
 */
function pe_b_p( $html, $class = '' ) {
	$attrs = pe_b_attrs( array( 'className' => $class ) );
	$cls   = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	return "<!-- wp:paragraph{$attrs} -->\n<p{$cls}>{$html}</p>\n<!-- /wp:paragraph -->\n";
}

/**
 * List block.
 *
 * @param string[] $items   Items (inline HTML allowed).
 * @param string   $class   Extra class.
 * @param bool     $ordered Ordered list.
 * @return string
 */
function pe_b_list( $items, $class = '', $ordered = false ) {
	$tag     = $ordered ? 'ol' : 'ul';
	$attrs   = pe_b_attrs( array( 'ordered' => $ordered ? true : null, 'className' => $class ) );
	$classes = trim( 'wp-block-list ' . $class );
	$out     = "<!-- wp:list{$attrs} -->\n<{$tag} class=\"" . esc_attr( $classes ) . '">';
	foreach ( $items as $item ) {
		$out .= "<!-- wp:list-item -->\n<li>{$item}</li>\n<!-- /wp:list-item -->\n";
	}
	return $out . "</{$tag}>\n<!-- /wp:list -->\n";
}

/**
 * Buttons block.
 *
 * @param array[] $buttons Each: text, path (site path) or url, style (red|gold|outline|dashed).
 * @return string
 */
function pe_b_buttons( $buttons ) {
	$out = "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">";
	foreach ( $buttons as $button ) {
		$style = 'is-style-phoenix-' . ( isset( $button['style'] ) ? $button['style'] : 'red' );
		$url   = isset( $button['url'] ) ? esc_url( $button['url'] ) : pe_url( $button['path'] );
		$out  .= '<!-- wp:button' . pe_b_attrs( array( 'className' => $style ) ) . " -->\n";
		$out  .= '<div class="wp-block-button ' . esc_attr( $style ) . '"><a class="wp-block-button__link wp-element-button" href="' . $url . '">' . esc_html( $button['text'] ) . "</a></div>\n";
		$out  .= "<!-- /wp:button -->\n";
	}
	return $out . "</div>\n<!-- /wp:buttons -->\n";
}

/**
 * Details (FAQ) block.
 *
 * @param string $question Summary text.
 * @param string $answer   Answer text.
 * @return string
 */
function pe_b_details( $question, $answer ) {
	return "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>" . esc_html( $question ) . '</summary>' . pe_b_p( esc_html( $answer ) ) . "</details>\n<!-- /wp:details -->\n";
}

/**
 * Shortcode block.
 *
 * @param string $code Shortcode, brackets included.
 * @return string
 */
function pe_b_shortcode( $code ) {
	return "<!-- wp:shortcode -->\n{$code}\n<!-- /wp:shortcode -->\n";
}

/* -------------------------------------------------------------------------
 * Sections
 * ---------------------------------------------------------------------- */

/**
 * A full-width section with a centred wrap.
 *
 * @param string $inner Inner markup.
 * @param array  $args  class, narrow (bool), anchor, tag.
 * @return string
 */
function pe_b_section( $inner, $args = array() ) {
	$args = wp_parse_args( $args, array( 'class' => '', 'narrow' => false, 'anchor' => '', 'tag' => 'section' ) );
	$wrap = pe_b_group( $inner, array( 'class' => 'pe-wrap' . ( $args['narrow'] ? ' pe-wrap--narrow' : '' ) ) );
	return pe_b_group(
		$wrap,
		array(
			'class'  => trim( 'pe-section ' . $args['class'] ),
			'tag'    => $args['tag'],
			'align'  => 'full',
			'anchor' => $args['anchor'],
		)
	);
}

/**
 * Section intro: zone label, heading, optional lede.
 *
 * @param string $zone  Small uppercase label with a dot.
 * @param string $title Heading text.
 * @param string $lede  Optional lede.
 * @param string $dot   red|gold|green.
 * @return string
 */
function pe_b_intro( $zone, $title, $lede = '', $dot = 'gold' ) {
	$out = '';
	if ( $zone ) {
		$out .= pe_b_p( esc_html( $zone ), 'pe-zone pe-zone--' . $dot );
	}
	$out .= pe_b_heading( esc_html( $title ), 2, 'pe-title' );
	if ( $lede ) {
		$out .= pe_b_p( $lede, 'pe-lede' );
	}
	return pe_b_group( $out, array( 'class' => 'pe-intro' ) );
}

/**
 * Page hero used by every inner page.
 *
 * @param array $args eyebrow, title, lede, buttons (array for pe_b_buttons), call (bool), crumbs (bool).
 * @return string
 */
function pe_b_hero( $args ) {
	$args  = wp_parse_args( $args, array( 'eyebrow' => '', 'title' => '', 'lede' => '', 'buttons' => array(), 'call' => true, 'crumbs' => false, 'after' => '' ) );
	$inner = '';
	if ( $args['crumbs'] ) {
		$inner .= pe_b_shortcode( '[phoenix_breadcrumbs]' );
	}
	if ( $args['eyebrow'] ) {
		$inner .= pe_b_p( esc_html( $args['eyebrow'] ), 'pe-eyebrow' );
	}
	$inner .= pe_b_heading( esc_html( $args['title'] ), 1, 'pe-hero__title' );
	if ( $args['lede'] ) {
		$inner .= pe_b_p( $args['lede'], 'pe-lede' );
	}
	$actions = $args['buttons'] ? pe_b_buttons( $args['buttons'] ) : '';
	if ( $args['call'] ) {
		$actions .= pe_b_shortcode( '[phoenix_call style="outline"]' );
	}
	if ( $actions ) {
		$inner .= pe_b_group( $actions, array( 'class' => 'pe-actions' ) );
	}
	$inner .= $args['after'];

	$wrap = pe_b_shortcode( '[phoenix_watermark]' ) . pe_b_group( $inner, array( 'class' => 'pe-wrap pe-hero__copy' ) );
	return pe_b_group( $wrap, array( 'class' => 'pe-hero', 'tag' => 'section', 'align' => 'full' ) );
}

/**
 * The four-step "how a job goes" section.
 *
 * @param string $title Heading.
 * @return string
 */
function pe_b_steps( $title = 'How a job goes' ) {
	$cards = '';
	foreach ( pe_process_steps() as $step ) {
		$cards .= pe_b_group(
			pe_b_heading( esc_html( $step['title'] ), 3, 'pe-step__title' ) . pe_b_p( esc_html( $step['text'] ) ),
			array( 'class' => 'pe-step' )
		);
	}
	return pe_b_section(
		pe_b_intro( 'From first call to final walk-through', $title, '', 'red' ) . pe_b_group( $cards, array( 'class' => 'pe-steps' ) ),
		array( 'class' => 'pe-section--steps' )
	);
}

/**
 * FAQ section from question/answer pairs.
 *
 * @param array[] $faqs  Each: q, a.
 * @param string  $title Heading.
 * @return string
 */
function pe_b_faq( $faqs, $title = 'Common questions' ) {
	if ( ! $faqs ) {
		return '';
	}
	$items = '';
	foreach ( $faqs as $faq ) {
		$items .= pe_b_details( $faq['q'], $faq['a'] );
	}
	return pe_b_section(
		pe_b_intro( 'Straight answers', $title ) . pe_b_group( $items, array( 'class' => 'pe-faq' ) ),
		array( 'narrow' => true, 'class' => 'pe-section--faq' )
	);
}

/**
 * Closing call-to-action band.
 *
 * @param string $title Heading.
 * @param string $text  One line.
 * @return string
 */
function pe_b_cta( $title = 'Ready when you are', $text = 'Send the details and we will come back to you with an estimate. Or call and talk it through.' ) {
	$inner  = pe_b_heading( esc_html( $title ), 2, 'pe-title' );
	$inner .= pe_b_p( esc_html( $text ), 'pe-lede' );
	$inner .= pe_b_group(
		pe_b_buttons(
			array(
				array( 'text' => 'Request a free estimate', 'path' => '/free-estimate/', 'style' => 'red' ),
				array( 'text' => 'Not sure what you need?', 'path' => '/what-do-i-need/', 'style' => 'dashed' ),
			)
		) . pe_b_shortcode( '[phoenix_call style="gold"]' ),
		array( 'class' => 'pe-actions pe-actions--center' )
	);
	return pe_b_section( pe_b_group( $inner, array( 'class' => 'pe-cta is-style-phoenix-glass' ) ), array( 'class' => 'pe-section--cta' ) );
}

/**
 * A glass card with a heading and a checklist.
 *
 * @param string   $title Heading.
 * @param string[] $items List items.
 * @param string   $class Extra class.
 * @return string
 */
function pe_b_list_card( $title, $items, $class = '' ) {
	$items = array_map( 'esc_html', $items );
	return pe_b_group(
		pe_b_heading( esc_html( $title ), 2, 'pe-card__title' ) . pe_b_list( $items, 'pe-checklist' ),
		array( 'class' => trim( 'pe-card is-style-phoenix-glass ' . $class ) )
	);
}

/**
 * Whole service page from inc/content.php.
 *
 * @param string $slug Service slug.
 * @return string Block markup.
 */
function pe_build_service_page( $slug ) {
	$services = pe_services();
	if ( ! isset( $services[ $slug ] ) ) {
		return '';
	}
	$s = $services[ $slug ];

	$out = pe_b_hero(
		array(
			'eyebrow' => 'Services',
			'title'   => $s['title'],
			'lede'    => esc_html( $s['lede'] ),
			'crumbs'  => true,
			'buttons' => array(
				array( 'text' => 'Request a free estimate', 'path' => '/free-estimate/?pe_need=' . $s['guide'], 'style' => 'red' ),
			),
		)
	);

	$cards  = pe_b_list_card( 'Call us when', $s['signs'], 'pe-card--signs' );
	$cards .= pe_b_list_card( 'What the job covers', $s['covers'], 'pe-card--covers' );
	$out   .= pe_b_section( pe_b_group( $cards, array( 'class' => 'pe-grid pe-grid--2' ) ) );

	$out .= pe_b_steps();
	$out .= pe_b_faq( $s['faqs'] );

	$out .= pe_b_section(
		pe_b_intro( 'Also from Phoenix Electric', 'Other services', '', 'gold' ) . pe_b_shortcode( '[phoenix_services exclude="' . $slug . '" compact="1"]' ),
		array( 'class' => 'pe-section--related' )
	);

	$out .= pe_b_cta();
	return $out;
}

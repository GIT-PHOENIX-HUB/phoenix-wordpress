<?php
/**
 * Title: Service cards
 * Slug: phoenix-electric/section-services
 * Categories: phoenix-sections
 * Description: Every service as a card, kept in step with the services list.
 *
 * @package PhoenixElectric
 */

echo pe_b_section( pe_b_intro( 'What we do', 'Services', '', 'red' ) . pe_b_shortcode( '[phoenix_services extras="1"]' ) );

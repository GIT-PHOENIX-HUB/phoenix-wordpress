<?php
/**
 * Title: Two glass cards with checklists
 * Slug: phoenix-electric/section-cards
 * Categories: phoenix-sections
 * Description: Two glass cards side by side, each a heading and a ticked list.
 *
 * @package PhoenixElectric
 */

echo pe_b_section(
	pe_b_group(
		pe_b_list_card( 'Call us when', array( 'First sign', 'Second sign', 'Third sign' ) ) .
		pe_b_list_card( 'What the job covers', array( 'First thing', 'Second thing', 'Third thing' ) ),
		array( 'class' => 'pe-grid pe-grid--2' )
	)
);

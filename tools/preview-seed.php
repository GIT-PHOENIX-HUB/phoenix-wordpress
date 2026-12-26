<?php
/**
 * LOCAL PREVIEW ONLY. Run with WP-CLI against a throwaway install:
 *
 *   wp eval-file tools/preview-seed.php
 *
 * Activates the theme, creates the theme's pages as PUBLISHED so every address
 * can be looked at, and turns on pretty permalinks. Do not run this on the
 * live site: on the live site use Appearance -> Phoenix Site Setup, which only
 * ever creates drafts.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( "Run with WP-CLI.\n" );
}
$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
if ( ! in_array( $host, array( 'localhost', '127.0.0.1' ), true ) ) {
	WP_CLI::error( 'Refusing to run: this is not a localhost install (' . $host . ').' );
}

switch_theme( 'phoenix-electric' );
if ( ! function_exists( 'pe_seed_pages' ) ) {
	require get_theme_root() . '/phoenix-electric/functions.php';
}
$report = pe_seed_pages( 'publish' );
foreach ( $report as $slug => $row ) {
	WP_CLI::log( sprintf( '%-28s %s', $slug, $row['state'] ) );
}
global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
flush_rewrite_rules();
WP_CLI::success( 'Preview seeded. Theme active: ' . wp_get_theme()->get( 'Name' ) );

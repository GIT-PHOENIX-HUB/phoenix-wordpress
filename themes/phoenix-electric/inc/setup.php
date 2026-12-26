<?php
/**
 * Appearance -> Phoenix Site Setup.
 *
 * One screen for everything the theme needs from a person: the business facts,
 * the pages, the old addresses, and the preview switch. Nothing here publishes
 * anything: pages are created as drafts and stay drafts until someone
 * publishes them by hand.
 *
 * @package PhoenixElectric
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the screen.
 */
function pe_setup_menu() {
	add_theme_page( 'Phoenix Site Setup', 'Phoenix Site Setup', 'manage_options', 'phoenix-site-setup', 'pe_setup_screen' );
}
add_action( 'admin_menu', 'pe_setup_menu' );

/**
 * Find the page that lives at a site path, any status except trash.
 *
 * @param string $path e.g. /services/panel-upgrades/.
 * @return WP_Post|null
 */
function pe_find_page( $path ) {
	$page = get_page_by_path( trim( $path, '/' ), OBJECT, 'page' );
	return ( $page && 'trash' !== $page->post_status ) ? $page : null;
}

/**
 * Create the theme's pages where they do not exist yet. Never overwrites, never
 * touches an existing page, never sets the front page.
 *
 * @param string $status Post status for new pages. 'draft' from the admin screen.
 * @return array[] slug => array( state, id )
 */
function pe_seed_pages( $status = 'draft' ) {
	$report = array();
	$pages  = pe_site_pages();
	unset( $pages['home'] ); // The home page is the front-page template; no page needed.

	// Parents first.
	uasort(
		$pages,
		static function ( $a, $b ) {
			return (int) ! empty( $a['parent'] ) - (int) ! empty( $b['parent'] );
		}
	);

	foreach ( $pages as $slug => $page ) {
		$existing = pe_find_page( $page['path'] );
		if ( $existing ) {
			$report[ $slug ] = array( 'state' => 'exists', 'id' => $existing->ID );
			continue;
		}
		$parent_id = 0;
		if ( ! empty( $page['parent'] ) ) {
			$parent    = pe_find_page( $pages[ $page['parent'] ]['path'] );
			$parent_id = $parent ? $parent->ID : 0;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => $status,
				'post_title'   => $page['title'],
				'post_name'    => $slug,
				'post_parent'  => $parent_id,
				'post_content' => '',
			),
			true
		);
		$report[ $slug ] = is_wp_error( $id )
			? array( 'state' => 'error', 'id' => 0 )
			: array( 'state' => 'created', 'id' => $id );
	}
	return $report;
}

/**
 * Handle the screen's forms.
 */
function pe_setup_handle_post() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do that.', 'phoenix-electric' ) );
	}
	check_admin_referer( 'pe_setup' );

	$task = isset( $_POST['pe_task'] ) ? sanitize_key( wp_unslash( $_POST['pe_task'] ) ) : '';
	$note = 'saved';

	if ( 'facts' === $task ) {
		$raw = isset( $_POST['pe_facts'] ) && is_array( $_POST['pe_facts'] ) ? wp_unslash( $_POST['pe_facts'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized in pe_sanitize_facts().
		update_option( 'pe_facts', pe_sanitize_facts( $raw ) );
	} elseif ( 'preview' === $task ) {
		update_option( 'pe_preview_mode', empty( $_POST['pe_preview_mode'] ) ? '0' : '1' );
	} elseif ( 'redirects' === $task ) {
		$raw = isset( $_POST['pe_redirects_extra'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pe_redirects_extra'] ) ) : '';
		update_option( 'pe_redirects_extra', $raw, false );
	} elseif ( 'pages' === $task ) {
		$report  = pe_seed_pages( 'draft' );
		$created = count( wp_list_filter( $report, array( 'state' => 'created' ) ) );
		$note    = 'pages-' . $created;
	}

	wp_safe_redirect( add_query_arg( array( 'page' => 'phoenix-site-setup', 'pe_note' => $note ), admin_url( 'themes.php' ) ) );
	exit;
}
add_action( 'admin_post_pe_setup', 'pe_setup_handle_post' );

/**
 * Open a form on the screen.
 *
 * @param string $task Task key.
 */
function pe_setup_form_open( $task ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	echo '<input type="hidden" name="action" value="pe_setup"><input type="hidden" name="pe_task" value="' . esc_attr( $task ) . '">';
	wp_nonce_field( 'pe_setup' );
}

/**
 * Render the screen.
 */
function pe_setup_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$facts   = pe_facts();
	$fields  = pe_fact_fields();
	$missing = array();
	foreach ( array( 'phone', 'email', 'hours', 'credentials', 'license', 'generac_status', 'service_towns', 'about_story' ) as $key ) {
		if ( '' === $facts[ $key ] ) {
			$missing[] = $fields[ $key ]['label'];
		}
	}
	$note = isset( $_GET['pe_note'] ) ? sanitize_key( wp_unslash( $_GET['pe_note'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<div class="wrap">
		<h1>Phoenix Site Setup</h1>
		<?php if ( 'saved' === $note ) : ?>
			<div class="notice notice-success is-dismissible"><p>Saved.</p></div>
		<?php elseif ( 0 === strpos( $note, 'pages-' ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( (int) substr( $note, 6 ) ); ?> page(s) created as drafts. Nothing was published.</p></div>
		<?php endif; ?>

		<h2>1. Preview mode</h2>
		<p>While preview mode is on, the site shows a "Preview build" ribbon and a gold <strong>Needs Shane</strong> tag wherever a fact has not been entered. Turn it off as the last step before going live: missing facts are then simply left out.</p>
		<?php if ( $missing ) : ?>
			<p><strong>Still empty:</strong> <?php echo esc_html( implode( ', ', $missing ) ); ?>.</p>
		<?php else : ?>
			<p><strong>All the main facts are filled in.</strong></p>
		<?php endif; ?>
		<?php pe_setup_form_open( 'preview' ); ?>
			<label><input type="checkbox" name="pe_preview_mode" value="1" <?php checked( pe_preview_mode() ); ?>> Preview mode is on</label>
			<?php submit_button( 'Save', 'secondary', 'submit', true ); ?>
		</form>

		<hr>
		<h2>2. Business facts</h2>
		<p>Only enter what is true today and what you are happy to see in public. The theme never prints reviews, ratings or prices.</p>
		<?php pe_setup_form_open( 'facts' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( $fields as $key => $def ) : ?>
					<tr>
						<th scope="row"><label for="pe-fact-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $def['label'] ); ?></label></th>
						<td>
							<?php if ( 'textarea' === $def['type'] ) : ?>
								<textarea class="large-text" rows="6" id="pe-fact-<?php echo esc_attr( $key ); ?>" name="pe_facts[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $facts[ $key ] ); ?></textarea>
							<?php else : ?>
								<input class="regular-text" type="<?php echo 'url' === $def['type'] ? 'url' : 'text'; ?>" id="pe-fact-<?php echo esc_attr( $key ); ?>" name="pe_facts[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $facts[ $key ] ); ?>">
							<?php endif; ?>
							<?php if ( $def['help'] ) : ?>
								<p class="description"><?php echo esc_html( $def['help'] ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( 'Save facts' ); ?>
		</form>

		<hr>
		<h2>3. Pages</h2>
		<p>Each address below has its own template in the theme, so a page only has to <em>exist</em> at that address; the template supplies the layout and words. The button creates any that are missing as <strong>drafts</strong>. It never changes a page that already exists and never publishes.</p>
		<table class="widefat striped" style="max-width:900px">
			<thead><tr><th>Address</th><th>Page</th><th>Status</th></tr></thead>
			<tbody>
				<tr><td><code>/</code></td><td>Home</td><td>Uses the theme's front-page template</td></tr>
				<?php
				$pages = pe_site_pages();
				unset( $pages['home'] );
				foreach ( $pages as $page ) :
					$found = pe_find_page( $page['path'] );
					?>
					<tr>
						<td><code><?php echo esc_html( $page['path'] ); ?></code></td>
						<td><?php echo esc_html( $page['title'] ); ?></td>
						<td>
							<?php
							if ( $found ) {
								echo esc_html( 'publish' === $found->post_status ? 'Published' : ucfirst( $found->post_status ) );
								echo ' · <a href="' . esc_url( get_edit_post_link( $found->ID ) ) . '">edit</a>';
							} else {
								echo '<strong>Missing</strong>';
							}
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php pe_setup_form_open( 'pages' ); ?>
			<?php submit_button( 'Create the missing pages as drafts', 'secondary' ); ?>
		</form>

		<hr>
		<h2>4. Old addresses</h2>
		<p>When someone follows an old link that no longer exists, the theme sends them to the matching new page. The built-in list is in <code>data/redirects.php</code>. Add more here, one per line: <code>old-path /new-path/</code></p>
		<?php pe_setup_form_open( 'redirects' ); ?>
			<textarea class="large-text code" rows="6" name="pe_redirects_extra" placeholder="old-page-name /services/panel-upgrades/"><?php echo esc_textarea( (string) get_option( 'pe_redirects_extra', '' ) ); ?></textarea>
			<?php submit_button( 'Save old addresses', 'secondary' ); ?>
		</form>

		<h3>Published pages and posts with no place in the new structure</h3>
		<p>These keep working at their current address and show in the theme's plain page layout. Decide for each: keep it, or unpublish it and add a line above to send its address somewhere new.</p>
		<?php
		$known = array();
		foreach ( pe_site_pages() as $page ) {
			$known[ pe_redirect_key( $page['path'] ) ] = true;
		}
		$rules  = pe_redirect_rules();
		$others = get_posts(
			array(
				'post_type'      => array( 'page', 'post' ),
				'post_status'    => 'publish',
				'posts_per_page' => 300,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		$rows   = array();
		foreach ( $others as $post ) {
			$key = pe_redirect_key( get_permalink( $post ) );
			$key = trim( substr( $key, strlen( pe_redirect_key( home_url( '/' ) ) ) ), '/' );
			if ( '' === $key || isset( $known[ $key ] ) ) {
				continue;
			}
			$rows[] = array( $post, $key, isset( $rules[ $key ] ) ? $rules[ $key ] : '' );
		}
		?>
		<?php if ( $rows ) : ?>
			<table class="widefat striped" style="max-width:900px">
				<thead><tr><th>Title</th><th>Current address</th><th>Rule ready if it is unpublished</th></tr></thead>
				<tbody>
					<?php foreach ( $rows as $row ) : ?>
						<tr>
							<td><?php echo esc_html( get_the_title( $row[0] ) ); ?> <span class="description">(<?php echo esc_html( $row[0]->post_type ); ?>)</span></td>
							<td><code>/<?php echo esc_html( $row[1] ); ?>/</code></td>
							<td><?php echo $row[2] ? '<code>' . esc_html( $row[2] ) . '</code>' : '—'; ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<p><em>None.</em></p>
		<?php endif; ?>
	</div>
	<?php
}

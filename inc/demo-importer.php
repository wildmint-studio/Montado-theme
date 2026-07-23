<?php
/**
 * Natrul Demo Importer
 *
 * Adds Appearance → Import Demo.
 * One click creates the homepage using pattern block references
 * so that settings changes are reflected immediately.
 *
 * @package natrul
 */

declare( strict_types=1 );

// ─── Admin menu page ─────────────────────────────────────────────────────────

add_action( 'admin_menu', 'natrul_demo_menu' );
function natrul_demo_menu(): void {
	add_theme_page(
		__( 'Import Demo Content', 'natrul' ),
		__( 'Import Demo', 'natrul' ),
		'manage_options',
		'natrul-demo-import',
		'natrul_demo_page'
	);
}

// ─── Admin page UI ───────────────────────────────────────────────────────────

function natrul_demo_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$already_imported = (bool) get_option( 'natrul_demo_imported', false );
	$just_done        = isset( $_GET['imported'] ) && '1' === $_GET['imported'];
	?>
	<div class="wrap">
		<h1 style="font-family:Georgia,serif;font-weight:300;font-size:2rem;margin-bottom:0.5rem;">
			<?php esc_html_e( 'Natrul Demo Import', 'natrul' ); ?>
		</h1>
		<p style="color:#666;margin-bottom:2rem;max-width:560px;">
			<?php esc_html_e( 'This will create a full homepage with all sections, copy, and structure pre-inserted. It sets the page as your static front page automatically.', 'natrul' ); ?>
		</p>

		<?php if ( $just_done ) : ?>
			<div class="notice notice-success" style="max-width:560px;">
				<p>
					<strong><?php esc_html_e( '✓ Demo imported successfully.', 'natrul' ); ?></strong>
					<?php esc_html_e( 'Your homepage is live.', 'natrul' ); ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">
						<?php esc_html_e( 'View site →', 'natrul' ); ?>
					</a>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( $already_imported && ! $just_done ) : ?>
			<div class="notice notice-warning" style="max-width:560px;">
				<p><?php esc_html_e( 'Demo content has already been imported. Re-importing will create a new homepage page and update your front page setting.', 'natrul' ); ?></p>
			</div>
		<?php endif; ?>

		<div style="background:white;border:1px solid #e0e0e0;border-radius:8px;padding:2rem;max-width:560px;margin-top:1rem;">
			<h2 style="font-size:1rem;font-weight:600;margin-bottom:1rem;">
				<?php esc_html_e( 'What gets installed', 'natrul' ); ?>
			</h2>
			<ul style="list-style:none;padding:0;margin:0 0 2rem;line-height:2;">
				<li>✓ <?php esc_html_e( 'Homepage page created with all 13 sections', 'natrul' ); ?></li>
				<li>✓ <?php esc_html_e( 'Hero, manifesto pin, warmth sequence', 'natrul' ); ?></li>
				<li>✓ <?php esc_html_e( 'Icon list, use cases, vision starburst', 'natrul' ); ?></li>
				<li>✓ <?php esc_html_e( 'Forest, peach, dark features, router cards', 'natrul' ); ?></li>
				<li>✓ <?php esc_html_e( 'Testimonials, founder statement, final CTA', 'natrul' ); ?></li>
				<li>✓ <?php esc_html_e( 'Why Cork page (editorial, accordion, comparison table)', 'natrul' ); ?></li>
				<li>✓ <?php esc_html_e( 'Our Company page (founder story, podcast, beliefs)', 'natrul' ); ?></li>
				<li>✓ <?php esc_html_e( 'Reading Settings → Static front page configured', 'natrul' ); ?></li>
				<li>✓ <?php esc_html_e( 'Images & layout update live from Natrul Settings', 'natrul' ); ?></li>
			</ul>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="natrul_run_demo_import">
				<?php wp_nonce_field( 'natrul_demo_import_nonce' ); ?>
				<button type="submit" class="button button-primary" style="height:44px;padding:0 2rem;font-size:0.9rem;">
					<?php echo $already_imported
						? esc_html__( 'Re-import Demo Content', 'natrul' )
						: esc_html__( 'Install Demo Content', 'natrul' );
					?>
				</button>
			</form>
		</div>
	</div>
	<?php
}

// ─── Handle import action ────────────────────────────────────────────────────

add_action( 'admin_post_natrul_run_demo_import', 'natrul_run_demo_import' );
function natrul_run_demo_import(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorised.', 'natrul' ) );
	}

	check_admin_referer( 'natrul_demo_import_nonce' );

	// Build homepage from pattern references - they render dynamically
	$content = natrul_demo_homepage_content();

	$existing = get_page_by_path( 'natrul-home' );

	if ( $existing ) {
		$page_id = wp_update_post( [
			'ID'           => $existing->ID,
			'post_content' => $content,
			'post_status'  => 'publish',
		] );
	} else {
		$page_id = wp_insert_post( [
			'post_title'   => 'Home',
			'post_name'    => 'natrul-home',
			'post_content' => $content,
			'post_status'  => 'publish',
			'post_type'    => 'page',
		] );
	}

	if ( is_wp_error( $page_id ) ) {
		wp_die( esc_html( $page_id->get_error_message() ) );
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_id );
	update_option( 'natrul_demo_imported', true );

	// ── Why Cork page ────────────────────────────────────────────────
	natrul_demo_create_page( 'Why Cork', 'why-cork', 'page-why-cork.php' );

	// ── Our Company page ─────────────────────────────────────────────
	natrul_demo_create_page( 'Our Company', 'our-company', 'page-our-company.php' );

	wp_safe_redirect( add_query_arg(
		[ 'page' => 'natrul-demo-import', 'imported' => '1' ],
		admin_url( 'themes.php' )
	) );
	exit;
}

// ─── Homepage content using pattern references ───────────────────────────────
// Each <!-- wp:pattern --> block tells WordPress to render the registered
// pattern's PHP file on every page load, so settings changes apply immediately.

function natrul_demo_homepage_content(): string {
	$patterns = [
		'natrul/hero',
		'natrul/manifesto',
		'natrul/icon-list',
		'natrul/forest',
		'natrul/warmth',
		'natrul/peach',
		'natrul/dark-features',
		'natrul/distraction',
		'natrul/testimonials',
		'natrul/benefit',
		'natrul/vision',
		'natrul/router-cards',
		'natrul/final-cta',
	];

	$blocks = [];
	foreach ( $patterns as $slug ) {
		$blocks[] = '<!-- wp:pattern {"slug":"' . $slug . '"} /-->';
	}

	return implode( "\n\n", $blocks );
}

// ─── Helper: create or update a demo page with a page template ───────────────

function natrul_demo_create_page( string $title, string $slug, string $template ): int {
	$existing = get_page_by_path( $slug );

	if ( $existing ) {
		$page_id = wp_update_post( [
			'ID'          => $existing->ID,
			'post_status' => 'publish',
		] );
	} else {
		$page_id = wp_insert_post( [
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => '',
			'post_status'  => 'publish',
			'post_type'    => 'page',
		] );
	}

	if ( ! is_wp_error( $page_id ) ) {
		update_post_meta( $page_id, '_wp_page_template', $template );
	}

	return is_wp_error( $page_id ) ? 0 : (int) $page_id;
}

<?php
/**
 * SEO meta update for the live site (7 Dec 2026).
 *
 * Runs once, the first time an administrator opens WP-admin after the deploy,
 * from inc/content-sync/2026-12-07-seo-meta.json:
 *
 * - Rank Math SEO title, meta description and focus keyword for the pages,
 *   growth pages, case studies, blog post and category in the "meta" list.
 *   A page with no "description" in the file keeps its current one.
 * - Rank Math "noindex" for Hello World, Thank You, Speed Test Page and the
 *   Uncategorized category (Rank Math then leaves them out of the sitemap).
 *
 * Only Rank Math meta changes; page content is not touched. Tools → SLS SEO
 * Meta Update shows the log and can run it again.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_SEO_META_SYNC_FILE', 'inc/content-sync/2026-12-07-seo-meta.json' );
// Second run (b): adds the GEO page, whose slug differs from its URL.
define( 'SLN_SEO_META_SYNC_FLAG', 'sln_seo_meta_sync_2026_12_07b' );

/**
 * Find the post or term an entry points to.
 *
 * @param array $item Entry with path, type and slug.
 * @return array{0:string,1:int} 'post' or 'term', and its ID (0 if not found).
 */
function sln_seo_meta_sync_target( $item ) {
	if ( 'category' === $item['type'] ) {
		$term = get_term_by( 'slug', $item['slug'], 'category' );
		return array( 'term', $term ? (int) $term->term_id : 0 );
	}
	if ( 'page' === $item['type'] ) {
		$page = get_page_by_path( trim( $item['path'], '/' ), OBJECT, 'page' );
		if ( $page instanceof WP_Post ) {
			return array( 'post', (int) $page->ID );
		}
		// Some pages use a custom permalink, so their slug differs from the URL.
	}
	$found = get_posts(
		array(
			'post_type'   => $item['type'],
			'name'        => $item['slug'],
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	return array( 'post', $found ? (int) $found[0] : 0 );
}

/**
 * Save one meta value on a post or term.
 *
 * @param string $kind  'post' or 'term'.
 * @param int    $id    Object ID.
 * @param string $key   Meta key.
 * @param mixed  $value Value.
 */
function sln_seo_meta_sync_set( $kind, $id, $key, $value ) {
	if ( 'term' === $kind ) {
		update_term_meta( $id, $key, wp_slash( $value ) );
	} else {
		update_post_meta( $id, $key, wp_slash( $value ) );
	}
}

/**
 * Run the update.
 *
 * @return string[] Log lines.
 */
function sln_seo_meta_sync_run() {
	$log  = array();
	$file = SLN_THEME_DIR . '/' . SLN_SEO_META_SYNC_FILE;
	$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! is_array( $data ) ) {
		return array( 'Meta file not found or unreadable: ' . SLN_SEO_META_SYNC_FILE );
	}

	$done = 0;
	foreach ( (array) $data['meta'] as $item ) {
		list( $kind, $id ) = sln_seo_meta_sync_target( $item );
		if ( ! $id ) {
			$log[] = 'Not found, skipped: ' . $item['path'];
			continue;
		}
		sln_seo_meta_sync_set( $kind, $id, 'rank_math_title', $item['title'] );
		if ( ! empty( $item['description'] ) ) {
			sln_seo_meta_sync_set( $kind, $id, 'rank_math_description', $item['description'] );
		}
		if ( ! empty( $item['focus_keyword'] ) ) {
			sln_seo_meta_sync_set( $kind, $id, 'rank_math_focus_keyword', $item['focus_keyword'] );
		}
		++$done;
	}
	$log[] = sprintf( 'SEO title and description saved: %d of %d.', $done, count( (array) $data['meta'] ) );

	foreach ( (array) $data['noindex'] as $item ) {
		list( $kind, $id ) = sln_seo_meta_sync_target( $item );
		if ( ! $id ) {
			$log[] = 'Not found, noindex skipped: ' . $item['path'];
			continue;
		}
		sln_seo_meta_sync_set( $kind, $id, 'rank_math_robots', array( 'noindex' ) );
		$log[] = 'Set to noindex: ' . $item['path'];
	}

	$log[] = 'Done ' . gmdate( 'Y-m-d H:i' ) . ' UTC.';
	update_option( 'sln_seo_meta_sync_log', $log, false );
	return $log;
}

/**
 * Run once for an administrator in WP-admin after the deploy.
 */
function sln_seo_meta_sync_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( SLN_SEO_META_SYNC_FLAG ) ) {
		return;
	}
	update_option( SLN_SEO_META_SYNC_FLAG, gmdate( 'c' ), false );
	sln_seo_meta_sync_run();
	set_transient( 'sln_seo_meta_sync_notice', 1, HOUR_IN_SECONDS );
}
add_action( 'admin_init', 'sln_seo_meta_sync_maybe_run', 40 );

/**
 * Notice after the first run.
 */
function sln_seo_meta_sync_notice() {
	if ( ! current_user_can( 'manage_options' ) || ! get_transient( 'sln_seo_meta_sync_notice' ) ) {
		return;
	}
	delete_transient( 'sln_seo_meta_sync_notice' );
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'SEO titles and meta descriptions updated.', 'smart-leading-net' ),
		esc_url( admin_url( 'tools.php?page=sln-seo-meta-sync' ) ),
		esc_html__( 'See what changed', 'smart-leading-net' )
	);
}
add_action( 'admin_notices', 'sln_seo_meta_sync_notice' );

/**
 * Tools → SLS SEO Meta Update.
 */
function sln_seo_meta_sync_menu() {
	add_management_page( __( 'SLS SEO Meta Update', 'smart-leading-net' ), __( 'SLS SEO Meta Update', 'smart-leading-net' ), 'manage_options', 'sln-seo-meta-sync', 'sln_seo_meta_sync_page_html' );
}
add_action( 'admin_menu', 'sln_seo_meta_sync_menu' );

/**
 * Tools page: log and run-again button.
 */
function sln_seo_meta_sync_page_html() {
	$log = get_option( 'sln_seo_meta_sync_log', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SLS SEO Meta Update', 'smart-leading-net' ); ?></h1>
		<p><?php esc_html_e( 'Saves the Rank Math SEO titles, meta descriptions and noindex settings from the theme files. Running it again replaces edits made to those fields in WP-admin.', 'smart-leading-net' ); ?></p>
		<?php if ( $log ) : ?>
			<h2><?php esc_html_e( 'Last run', 'smart-leading-net' ); ?></h2>
			<ul style="list-style:disc;padding-left:20px">
				<?php foreach ( (array) $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'sln_seo_meta_sync' ); ?>
			<input type="hidden" name="action" value="sln_seo_meta_sync">
			<?php submit_button( __( 'Run the update again', 'smart-leading-net' ), 'secondary' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle the run-again button.
 */
function sln_seo_meta_sync_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'smart-leading-net' ) );
	}
	check_admin_referer( 'sln_seo_meta_sync' );
	sln_seo_meta_sync_run();
	wp_safe_redirect( admin_url( 'tools.php?page=sln-seo-meta-sync' ) );
	exit;
}
add_action( 'admin_post_sln_seo_meta_sync', 'sln_seo_meta_sync_handle' );

<?php
/**
 * Content update for the live site (16 Dec 2026).
 *
 * Runs once, the first time an administrator opens WP-admin after the deploy,
 * from inc/content-sync/2026-12-16.json:
 *
 * - Privacy Policy: new "Cabinet Visualizer App" section and intro line.
 *
 * Only the page text changes; its template, title and slug stay as they are.
 * Tools → SLS Content Update 16 Dec shows the log and can run it again.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_CONTENT_SYNC_1216_FILE', 'inc/content-sync/2026-12-16.json' );
define( 'SLN_CONTENT_SYNC_1216_FLAG', 'sln_content_sync_2026_12_16' );

/**
 * Run the content update.
 *
 * @return string[] Log lines.
 */
function sln_content_sync_1216_run() {
	$log  = array();
	$file = SLN_THEME_DIR . '/' . SLN_CONTENT_SYNC_1216_FILE;
	$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! is_array( $data ) || empty( $data['pages'] ) ) {
		return array( 'Content file not found or unreadable: ' . SLN_CONTENT_SYNC_1216_FILE );
	}

	foreach ( (array) $data['pages'] as $page ) {
		$post = get_page_by_path( $page['path'], OBJECT, 'page' );
		if ( ! $post instanceof WP_Post ) {
			$log[] = 'Page not found, skipped: /' . $page['path'] . '/';
			continue;
		}
		$id = wp_update_post(
			array(
				'ID'           => $post->ID,
				'post_content' => wp_slash( $page['content'] ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$log[] = 'Page failed (' . $page['path'] . '): ' . $id->get_error_message();
			continue;
		}
		$log[] = 'Updated page: ' . $page['title'] . ' (' . get_permalink( $id ) . ')';
	}

	$log[] = 'Done ' . gmdate( 'Y-m-d H:i' ) . ' UTC.';
	update_option( 'sln_content_sync_1216_log', $log, false );
	return $log;
}

/**
 * Run once for an administrator in WP-admin after the deploy.
 */
function sln_content_sync_1216_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( SLN_CONTENT_SYNC_1216_FLAG ) ) {
		return;
	}
	update_option( SLN_CONTENT_SYNC_1216_FLAG, gmdate( 'c' ), false );
	sln_content_sync_1216_run();
	set_transient( 'sln_content_sync_1216_notice', 1, HOUR_IN_SECONDS );
}
add_action( 'admin_init', 'sln_content_sync_1216_maybe_run', 31 );

/**
 * Notice after the first run.
 */
function sln_content_sync_1216_notice() {
	if ( ! current_user_can( 'manage_options' ) || ! get_transient( 'sln_content_sync_1216_notice' ) ) {
		return;
	}
	delete_transient( 'sln_content_sync_1216_notice' );
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'Privacy Policy updated with the Cabinet Visualizer App section.', 'smart-leading-net' ),
		esc_url( admin_url( 'tools.php?page=sln-content-sync-1216' ) ),
		esc_html__( 'See what changed', 'smart-leading-net' )
	);
}
add_action( 'admin_notices', 'sln_content_sync_1216_notice' );

/**
 * Tools → SLS Content Update 16 Dec.
 */
function sln_content_sync_1216_menu() {
	add_management_page( __( 'SLS Content Update 16 Dec', 'smart-leading-net' ), __( 'SLS Content Update 16 Dec', 'smart-leading-net' ), 'manage_options', 'sln-content-sync-1216', 'sln_content_sync_1216_page_html' );
}
add_action( 'admin_menu', 'sln_content_sync_1216_menu' );

/**
 * Tools page: log and run-again button.
 */
function sln_content_sync_1216_page_html() {
	$log = get_option( 'sln_content_sync_1216_log', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SLS Content Update 16 Dec', 'smart-leading-net' ); ?></h1>
		<p><?php esc_html_e( 'Brings the updated Privacy Policy text from the theme files into this site. Running it again replaces edits made to that page in WP-admin.', 'smart-leading-net' ); ?></p>
		<?php if ( $log ) : ?>
			<h2><?php esc_html_e( 'Last run', 'smart-leading-net' ); ?></h2>
			<ul style="list-style:disc;padding-left:20px">
				<?php foreach ( (array) $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'sln_content_sync_1216' ); ?>
			<input type="hidden" name="action" value="sln_content_sync_1216">
			<?php submit_button( __( 'Run the update again', 'smart-leading-net' ), 'secondary' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle the run-again button.
 */
function sln_content_sync_1216_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'smart-leading-net' ) );
	}
	check_admin_referer( 'sln_content_sync_1216' );
	sln_content_sync_1216_run();
	wp_safe_redirect( admin_url( 'tools.php?page=sln-content-sync-1216' ) );
	exit;
}
add_action( 'admin_post_sln_content_sync_1216', 'sln_content_sync_1216_handle' );

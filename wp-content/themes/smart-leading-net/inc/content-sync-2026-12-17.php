<?php
/**
 * Content update for the live site (17 Dec 2026): Catazilo.
 *
 * Runs once, the first time an administrator opens WP-admin after the deploy,
 * from inc/content-sync/2026-12-17.json:
 *
 * - Registers the 9 Catazilo images (logo, icon, 6 screenshots, social image).
 * - Creates or updates the "Plugins" page and the "Catazilo – Product Catalog
 *   Manager" page at /plugins/catazilo/ (Plugin Landing Page template, Rank
 *   Math title, description and social image), both published.
 * - Inserts the "Catazilo WordPress Plugin" section into the Privacy Policy
 *   and the "Catazilo Open-Source WordPress Plugin" section into Terms &
 *   Conditions, just before a named heading. The rest of each policy is left
 *   exactly as it is on live. A section that is already there is not added again.
 *
 * Tools → SLS Content Update 17 Dec shows the log and can run it again.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_CONTENT_SYNC_1217_FILE', 'inc/content-sync/2026-12-17.json' );
define( 'SLN_CONTENT_SYNC_1217_FLAG', 'sln_content_sync_2026_12_17' );

/**
 * Replace local attachment IDs in block markup with live ones.
 *
 * @param string $html Block markup.
 * @param array  $map  Local ID => live ID.
 * @return string
 */
function sln_content_sync_1217_remap_ids( $html, $map ) {
	$swap = static function ( $m ) use ( $map ) {
		$old = (int) $m[2];
		return $m[1] . ( isset( $map[ $old ] ) ? (int) $map[ $old ] : $old );
	};
	$html = preg_replace_callback( '/("id":)(\d+)/', $swap, $html );
	return preg_replace_callback( '/(wp-image-)(\d+)/', $swap, $html );
}

/**
 * Create or update one page.
 *
 * @param array $page Page data from the JSON file.
 * @param array $map  Local attachment ID => live ID.
 * @param array $log  Log lines.
 * @return int Page ID or 0.
 */
function sln_content_sync_1217_page( $page, $map, &$log ) {
	$parent_id = 0;
	if ( ! empty( $page['parent'] ) ) {
		$parent = get_page_by_path( $page['parent'], OBJECT, 'page' );
		if ( ! $parent instanceof WP_Post ) {
			$log[] = 'Parent page missing, skipped: /' . $page['path'] . '/';
			return 0;
		}
		$parent_id = $parent->ID;
	}

	$existing = get_page_by_path( $page['path'], OBJECT, 'page' );
	$data     = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $page['title'],
		'post_name'    => $page['slug'],
		'post_parent'  => $parent_id,
		'post_excerpt' => isset( $page['excerpt'] ) ? $page['excerpt'] : '',
		'post_content' => wp_slash( sln_content_sync_1217_remap_ids( (string) $page['content'], $map ) ),
	);

	if ( $existing instanceof WP_Post ) {
		$data['ID'] = $existing->ID;
		$id         = wp_update_post( $data, true );
	} else {
		$data['post_author'] = get_current_user_id();
		$id                  = wp_insert_post( $data, true );
	}

	if ( is_wp_error( $id ) || ! $id ) {
		$log[] = 'Page failed (' . $page['path'] . '): ' . ( is_wp_error( $id ) ? $id->get_error_message() : 'unknown error' );
		return 0;
	}

	update_post_meta( $id, '_wp_page_template', ! empty( $page['template'] ) ? $page['template'] : 'default' );

	foreach ( isset( $page['meta'] ) ? (array) $page['meta'] : array() as $key => $value ) {
		update_post_meta( $id, $key, $value );
	}

	if ( ! empty( $page['og_image'] ) && isset( $map[ (int) $page['og_image'] ] ) ) {
		$og = (int) $map[ (int) $page['og_image'] ];
		update_post_meta( $id, 'rank_math_facebook_image', wp_get_attachment_url( $og ) );
		update_post_meta( $id, 'rank_math_facebook_image_id', $og );
	}

	$log[] = ( $existing instanceof WP_Post ? 'Updated' : 'Created' ) . ' page: ' . $page['title'] . ' (' . get_permalink( $id ) . ')';
	return (int) $id;
}

/**
 * Readable heading text for the log.
 *
 * @param string $heading Heading match string, e.g. ">Title</h2>".
 * @return string
 */
function sln_content_sync_1217_label( $heading ) {
	return trim( wp_strip_all_tags( '<h2' . $heading ) );
}

/**
 * Insert a section into an existing page before a given heading.
 *
 * @param array $insert Insert data from the JSON file.
 * @param array $log    Log lines.
 */
function sln_content_sync_1217_insert( $insert, &$log ) {
	$post = get_page_by_path( $insert['path'], OBJECT, 'page' );
	if ( ! $post instanceof WP_Post ) {
		$log[] = 'Page not found, section not added: /' . $insert['path'] . '/';
		return;
	}

	$content = (string) $post->post_content;
	if ( false !== strpos( $content, $insert['heading'] ) ) {
		$log[] = 'Already present, left as is: "' . sln_content_sync_1217_label( $insert['heading'] ) . '" on /' . $insert['path'] . '/';
		return;
	}

	$at = strpos( $content, $insert['before'] );
	if ( false === $at ) {
		$log[] = 'Heading "' . wp_strip_all_tags( $insert['before'] ) . '" not found on /' . $insert['path'] . '/, section not added.';
		return;
	}

	// Insert before the block comment that opens that heading.
	$open = strrpos( substr( $content, 0, $at ), '<!-- wp:heading' );
	$at   = false !== $open ? $open : $at;
	$new  = substr( $content, 0, $at ) . rtrim( (string) $insert['html'] ) . "\n\n" . substr( $content, $at );

	$id = wp_update_post(
		array(
			'ID'           => $post->ID,
			'post_content' => wp_slash( $new ),
		),
		true
	);

	$log[] = is_wp_error( $id )
		? 'Section failed on /' . $insert['path'] . '/: ' . $id->get_error_message()
		: 'Added section "' . sln_content_sync_1217_label( $insert['heading'] ) . '" to ' . html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ) . ' (' . get_permalink( $post ) . ')';
}

/**
 * Run the content update.
 *
 * @return string[] Log lines.
 */
function sln_content_sync_1217_run() {
	$log  = array();
	$file = SLN_THEME_DIR . '/' . SLN_CONTENT_SYNC_1217_FILE;
	$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! is_array( $data ) || empty( $data['pages'] ) ) {
		return array( 'Content file not found or unreadable: ' . SLN_CONTENT_SYNC_1217_FILE );
	}

	$map = array();
	foreach ( isset( $data['images'] ) ? (array) $data['images'] : array() as $image ) {
		$id = sln_content_sync_attachment( $image['file'], $image, $log );
		if ( $id ) {
			$map[ (int) $image['local_id'] ] = $id;
		}
	}
	$log[] = 'Images ready: ' . count( $map ) . ' of ' . count( (array) $data['images'] ) . '.';

	foreach ( (array) $data['pages'] as $page ) {
		sln_content_sync_1217_page( $page, $map, $log );
	}

	foreach ( isset( $data['inserts'] ) ? (array) $data['inserts'] : array() as $insert ) {
		sln_content_sync_1217_insert( $insert, $log );
	}

	$log[] = 'Done ' . gmdate( 'Y-m-d H:i' ) . ' UTC.';
	update_option( 'sln_content_sync_1217_log', $log, false );
	return $log;
}

/**
 * Run once for an administrator in WP-admin after the deploy.
 */
function sln_content_sync_1217_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( SLN_CONTENT_SYNC_1217_FLAG ) ) {
		return;
	}
	update_option( SLN_CONTENT_SYNC_1217_FLAG, gmdate( 'c' ), false );
	sln_content_sync_1217_run();
	set_transient( 'sln_content_sync_1217_notice', 1, HOUR_IN_SECONDS );
}
add_action( 'admin_init', 'sln_content_sync_1217_maybe_run', 32 );

/**
 * Notice after the first run.
 */
function sln_content_sync_1217_notice() {
	if ( ! current_user_can( 'manage_options' ) || ! get_transient( 'sln_content_sync_1217_notice' ) ) {
		return;
	}
	delete_transient( 'sln_content_sync_1217_notice' );
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'Catazilo page published, and Catazilo sections added to the Privacy Policy and Terms & Conditions.', 'smart-leading-net' ),
		esc_url( admin_url( 'tools.php?page=sln-content-sync-1217' ) ),
		esc_html__( 'See what changed', 'smart-leading-net' )
	);
}
add_action( 'admin_notices', 'sln_content_sync_1217_notice' );

/**
 * Tools → SLS Content Update 17 Dec.
 */
function sln_content_sync_1217_menu() {
	add_management_page( __( 'SLS Content Update 17 Dec', 'smart-leading-net' ), __( 'SLS Content Update 17 Dec', 'smart-leading-net' ), 'manage_options', 'sln-content-sync-1217', 'sln_content_sync_1217_page_html' );
}
add_action( 'admin_menu', 'sln_content_sync_1217_menu' );

/**
 * Tools page: log and run-again button.
 */
function sln_content_sync_1217_page_html() {
	$log = get_option( 'sln_content_sync_1217_log', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SLS Content Update 17 Dec', 'smart-leading-net' ); ?></h1>
		<p><?php esc_html_e( 'Brings the Catazilo page and the Catazilo policy sections from the theme files into this site. Running it again replaces edits made to the Catazilo page in WP-admin; policy sections already present are left alone.', 'smart-leading-net' ); ?></p>
		<?php if ( $log ) : ?>
			<h2><?php esc_html_e( 'Last run', 'smart-leading-net' ); ?></h2>
			<ul style="list-style:disc;padding-left:20px">
				<?php foreach ( (array) $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'sln_content_sync_1217' ); ?>
			<input type="hidden" name="action" value="sln_content_sync_1217">
			<?php submit_button( __( 'Run the update again', 'smart-leading-net' ), 'secondary' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle the run-again button.
 */
function sln_content_sync_1217_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'smart-leading-net' ) );
	}
	check_admin_referer( 'sln_content_sync_1217' );
	sln_content_sync_1217_run();
	wp_safe_redirect( admin_url( 'tools.php?page=sln-content-sync-1217' ) );
	exit;
}
add_action( 'admin_post_sln_content_sync_1217', 'sln_content_sync_1217_handle' );

<?php
/**
 * Content update for the live site (7 Dec 2026).
 *
 * Runs once, the first time an administrator opens WP-admin after the deploy,
 * from inc/content-sync/2026-12-07.json:
 *
 * - Case studies: USA Marble and Granite, Cabinets MKE (with their images).
 * - Trust pages: Privacy Policy and Terms & Conditions updated, Cookie Policy
 *   and Disclaimer created, all on the Trust Page template.
 * - Tools page and the LeadLeak Chrome Extension page (/tools/leadleak/).
 * - Founders page: Muhammad Farooq's name, role, focus and description, and
 *   the hero intro. His profile is shown first. Photos, socials and courses
 *   on live are left as they are.
 *
 * Needs inc/content-sync.php (image and ID helpers). Tools → SLS Content
 * Update 7 Dec shows the log and can run it again.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_CONTENT_SYNC_1207_FILE', 'inc/content-sync/2026-12-07.json' );
define( 'SLN_CONTENT_SYNC_1207_FLAG', 'sln_content_sync_2026_12_07' );

/**
 * Create or update a page found by any of its slugs.
 *
 * @param array $page   Page data from the JSON.
 * @param int   $parent Parent page ID.
 * @param array $log    Log lines.
 * @return int Page ID or 0.
 */
function sln_content_sync_1207_page( $page, $parent, &$log ) {
	$existing = 0;
	foreach ( (array) $page['match'] as $slug ) {
		$found = get_posts(
			array(
				'post_type'   => 'page',
				'name'        => $slug,
				'post_parent' => $parent,
				'post_status' => 'any',
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( $found ) {
			$existing = (int) $found[0];
			break;
		}
	}

	$postarr = array(
		'post_type'    => 'page',
		'post_title'   => $page['title'],
		'post_name'    => $page['slug'],
		'post_content' => wp_slash( $page['content'] ),
		'post_status'  => 'publish',
		'post_parent'  => $parent,
	);
	if ( $existing ) {
		$postarr['ID'] = $existing;
	}
	$id = $existing ? wp_update_post( $postarr, true ) : wp_insert_post( $postarr, true );
	if ( is_wp_error( $id ) ) {
		$log[] = 'Page failed (' . $page['slug'] . '): ' . $id->get_error_message();
		return 0;
	}

	update_post_meta( $id, '_wp_page_template', $page['template'] );
	foreach ( (array) $page['meta'] as $key => $value ) {
		update_post_meta( $id, $key, wp_slash( $value ) );
	}
	$log[] = ( $existing ? 'Updated' : 'Created' ) . ' page: ' . $page['title'] . ' (' . get_permalink( $id ) . ')';
	return (int) $id;
}

/**
 * Run the content update.
 *
 * @return string[] Log lines.
 */
function sln_content_sync_1207_run() {
	$log  = array();
	$file = SLN_THEME_DIR . '/' . SLN_CONTENT_SYNC_1207_FILE;
	$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! is_array( $data ) || ! function_exists( 'sln_content_sync_attachment' ) ) {
		return array( 'Content file or helpers not found: ' . SLN_CONTENT_SYNC_1207_FILE );
	}

	// 1. Images.
	$map = array();
	foreach ( (array) $data['attachments'] as $local_id => $info ) {
		$map[ (int) $local_id ] = sln_content_sync_attachment( $info['file'], $info, $log );
	}
	$log[] = sprintf( 'Images ready: %d of %d.', count( array_filter( $map ) ), count( $map ) );

	// 2. Case studies.
	if ( defined( 'SLN_CASE_STUDY_POST_TYPE' ) && post_type_exists( SLN_CASE_STUDY_POST_TYPE ) ) {
		foreach ( (array) $data['case_studies'] as $cs ) {
			$existing = get_posts( array( 'post_type' => SLN_CASE_STUDY_POST_TYPE, 'name' => $cs['slug'], 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
			$postarr  = array(
				'post_type'    => SLN_CASE_STUDY_POST_TYPE,
				'post_title'   => $cs['title'],
				'post_name'    => $cs['slug'],
				'post_content' => wp_slash( $cs['content'] ),
				'post_excerpt' => wp_slash( $cs['excerpt'] ),
				'post_status'  => 'publish',
				'post_date'    => $cs['date'],
				'menu_order'   => (int) $cs['menu_order'],
			);
			if ( $existing ) {
				$postarr['ID'] = (int) $existing[0];
			}
			$id = $existing ? wp_update_post( $postarr, true ) : wp_insert_post( $postarr, true );
			if ( is_wp_error( $id ) ) {
				$log[] = 'Case study failed (' . $cs['slug'] . '): ' . $id->get_error_message();
				continue;
			}
			$meta                = sln_content_sync_remap( $cs['meta'], $map );
			$meta['web_related'] = 0;
			update_post_meta( $id, SLN_CASE_STUDY_META, wp_slash( $meta ) );
			$thumb = ! empty( $cs['thumbnail'] ) && ! empty( $map[ (int) $cs['thumbnail'] ] ) ? $map[ (int) $cs['thumbnail'] ] : 0;
			if ( $thumb ) {
				set_post_thumbnail( $id, $thumb );
			}
			$log[] = ( $existing ? 'Updated' : 'Created' ) . ' case study: ' . $cs['title'];
		}
	} else {
		$log[] = 'Case study post type is not registered; case studies skipped.';
	}

	// 3. Pages (parents first: the JSON lists Tools before LeadLeak).
	$ids = array();
	foreach ( (array) $data['pages'] as $page ) {
		$parent = 0;
		if ( ! empty( $page['parent'] ) ) {
			if ( empty( $ids[ $page['parent'] ] ) ) {
				$log[] = 'Page skipped (' . $page['slug'] . '): parent ' . $page['parent'] . ' missing.';
				continue;
			}
			$parent = $ids[ $page['parent'] ];
		}
		$id = sln_content_sync_1207_page( $page, $parent, $log );
		if ( $id ) {
			$ids[ $page['slug'] ] = $id;
		}
	}

	// 4. Founders: Muhammad Farooq's details. Aqib Khan stays first (owner, 9 Dec 2026).
	$founders = get_page_by_path( 'founders-behind', OBJECT, 'page' );
	if ( $founders instanceof WP_Post && defined( 'SLN_FOUNDERS_META_KEY' ) && ! empty( $data['founders'] ) ) {
		$live  = get_post_meta( $founders->ID, SLN_FOUNDERS_META_KEY, true );
		$patch = $data['founders'];
		if ( is_array( $live ) && ! empty( $live['founders'] ) ) {
			$first   = array();
			$rest    = array();
			$updated = false;
			foreach ( $live['founders'] as $founder ) {
				if ( in_array( $founder['name'], (array) $patch['farooq']['match'], true ) ) {
					$founder = array_merge( $founder, $patch['farooq']['set'] );
					$updated = true;
				}
				if ( 'Aqib Khan' === $founder['name'] ) {
					$first[] = $founder;
				} else {
					$rest[] = $founder;
				}
			}
			$live['founders'] = array_merge( $first, $rest );
			if ( ! empty( $patch['hero_intro'] ) && isset( $live['hero'] ) && is_array( $live['hero'] ) ) {
				$live['hero']['intro'] = $patch['hero_intro'];
			}
			update_post_meta( $founders->ID, SLN_FOUNDERS_META_KEY, wp_slash( $live ) );
			$log[] = $updated ? 'Founders page: Muhammad Farooq updated; Aqib Khan shown first.' : 'Founders page: Farooq profile not found; only the intro changed.';
		}
	}

	flush_rewrite_rules( false );
	$log[] = 'Done ' . gmdate( 'Y-m-d H:i' ) . ' UTC.';
	update_option( 'sln_content_sync_1207_log', $log, false );
	return $log;
}

/**
 * Run once for an administrator in WP-admin after the deploy (after the 3 Dec
 * update and the founders photo update).
 */
function sln_content_sync_1207_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( SLN_CONTENT_SYNC_1207_FLAG ) ) {
		return;
	}
	update_option( SLN_CONTENT_SYNC_1207_FLAG, gmdate( 'c' ), false );
	sln_content_sync_1207_run();
	set_transient( 'sln_content_sync_1207_notice', 1, HOUR_IN_SECONDS );
}
add_action( 'admin_init', 'sln_content_sync_1207_maybe_run', 30 );

/**
 * Notice after the first run.
 */
function sln_content_sync_1207_notice() {
	if ( ! current_user_can( 'manage_options' ) || ! get_transient( 'sln_content_sync_1207_notice' ) ) {
		return;
	}
	delete_transient( 'sln_content_sync_1207_notice' );
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'Site content updated: 2 case studies, trust pages, LeadLeak page and founders text.', 'smart-leading-net' ),
		esc_url( admin_url( 'tools.php?page=sln-content-sync-1207' ) ),
		esc_html__( 'See what changed', 'smart-leading-net' )
	);
}
add_action( 'admin_notices', 'sln_content_sync_1207_notice' );

/**
 * Tools → SLS Content Update 7 Dec.
 */
function sln_content_sync_1207_menu() {
	add_management_page( __( 'SLS Content Update 7 Dec', 'smart-leading-net' ), __( 'SLS Content Update 7 Dec', 'smart-leading-net' ), 'manage_options', 'sln-content-sync-1207', 'sln_content_sync_1207_page_html' );
}
add_action( 'admin_menu', 'sln_content_sync_1207_menu' );

/**
 * Tools page: log and run-again button.
 */
function sln_content_sync_1207_page_html() {
	$log = get_option( 'sln_content_sync_1207_log', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SLS Content Update 7 Dec', 'smart-leading-net' ); ?></h1>
		<p><?php esc_html_e( 'Brings the 2 new case studies, the trust pages, the LeadLeak page and the founders text from the theme files into this site. Running it again replaces edits made to those pages in WP-admin.', 'smart-leading-net' ); ?></p>
		<?php if ( $log ) : ?>
			<h2><?php esc_html_e( 'Last run', 'smart-leading-net' ); ?></h2>
			<ul style="list-style:disc;padding-left:20px">
				<?php foreach ( (array) $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'sln_content_sync_1207' ); ?>
			<input type="hidden" name="action" value="sln_content_sync_1207">
			<?php submit_button( __( 'Run the update again', 'smart-leading-net' ), 'secondary' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle the run-again button.
 */
function sln_content_sync_1207_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'smart-leading-net' ) );
	}
	check_admin_referer( 'sln_content_sync_1207' );
	sln_content_sync_1207_run();
	wp_safe_redirect( admin_url( 'tools.php?page=sln-content-sync-1207' ) );
	exit;
}
add_action( 'admin_post_sln_content_sync_1207', 'sln_content_sync_1207_handle' );

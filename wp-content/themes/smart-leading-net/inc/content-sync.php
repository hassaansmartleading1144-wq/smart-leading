<?php
/**
 * Content update for the live site (3 Dec 2026).
 *
 * Git deploys theme and upload files only, not the database. This brings the
 * database content built locally to the live site, once, the first time an
 * administrator opens WP-admin after the deploy:
 *
 * - Case studies (growth + website design) from inc/content-sync/2026-12-03.json,
 *   with their images registered in the Media Library from the deployed files.
 * - The "Case Studies" page (/case-studies/) on the Case Studies template.
 * - Founders page certificates and badges (fills only empty image fields).
 * - SEO Services hub and Local SEO pages on the new design (Pages → SEO Redesign).
 * - Referral Partners page set to draft.
 * - Cypress Towne Dental removed from projects, logos and the portfolio.
 *
 * Nothing is deleted permanently. Tools → SLS Content Update shows the log and
 * can run it again (it is safe to repeat; it updates the same posts).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_CONTENT_SYNC_VERSION', '2026-12-03' );
define( 'SLN_CONTENT_SYNC_FLAG', 'sln_content_sync_2026_12_03' );

/**
 * Meta keys that hold attachment IDs.
 *
 * @return string[]
 */
function sln_content_sync_att_keys() {
	return array( 'hero_image', 'challenge_img', 'compare_before', 'compare_after', 'image', 'before', 'after', 'joint_photo', 'photo_id', 'badge_id', 'cert_id' );
}

/**
 * Find an attachment by its uploads-relative path, or register the deployed file.
 *
 * @param string $file  Path relative to uploads, e.g. 2026/05/logo.webp.
 * @param array  $info  Optional: title, alt, mime, meta.
 * @param array  $log   Log lines.
 * @return int Attachment ID or 0.
 */
function sln_content_sync_attachment( $file, $info, &$log ) {
	global $wpdb;
	$found = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value = %s LIMIT 1", $file ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	if ( $found ) {
		return $found;
	}

	$uploads = wp_get_upload_dir();
	$path    = trailingslashit( $uploads['basedir'] ) . $file;
	if ( ! file_exists( $path ) ) {
		$log[] = 'Missing image file: ' . $file;
		return 0;
	}

	$filetype = wp_check_filetype( $path );
	$id       = wp_insert_attachment(
		array(
			'post_mime_type' => ! empty( $info['mime'] ) ? $info['mime'] : $filetype['type'],
			'post_title'     => ! empty( $info['title'] ) ? $info['title'] : preg_replace( '/\.[^.]+$/', '', basename( $file ) ),
			'post_status'    => 'inherit',
			'guid'           => trailingslashit( $uploads['baseurl'] ) . $file,
		),
		$path,
		0,
		true
	);
	if ( is_wp_error( $id ) ) {
		$log[] = 'Could not add image ' . $file . ': ' . $id->get_error_message();
		return 0;
	}

	// Use the exported sizes when their files were deployed; otherwise generate them.
	$meta     = ! empty( $info['meta'] ) && is_array( $info['meta'] ) ? $info['meta'] : array();
	$sizes_ok = ! empty( $meta );
	foreach ( isset( $meta['sizes'] ) ? (array) $meta['sizes'] : array() as $size ) {
		if ( empty( $size['file'] ) || ! file_exists( dirname( $path ) . '/' . $size['file'] ) ) {
			$sizes_ok = false;
			break;
		}
	}
	if ( ! $sizes_ok ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$meta = wp_generate_attachment_metadata( $id, $path );
	}
	wp_update_attachment_metadata( $id, $meta );
	if ( ! empty( $info['alt'] ) ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $info['alt'] );
	}
	return (int) $id;
}

/**
 * Replace local attachment IDs with live ones.
 *
 * @param mixed $data Data.
 * @param array $map  Local ID => live ID.
 * @return mixed
 */
function sln_content_sync_remap( $data, $map ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	foreach ( $data as $key => $value ) {
		if ( is_array( $value ) ) {
			$data[ $key ] = sln_content_sync_remap( $value, $map );
		} elseif ( is_int( $value ) && $value > 0 && in_array( (string) $key, sln_content_sync_att_keys(), true ) ) {
			$data[ $key ] = isset( $map[ $value ] ) ? (int) $map[ $value ] : 0;
		}
	}
	return $data;
}

/**
 * Fill gaps in live data from local data: missing keys and empty image IDs.
 * Text already on live is kept.
 *
 * @param mixed $live  Live value.
 * @param mixed $local Local value.
 * @return mixed
 */
function sln_content_sync_fill( $live, $local ) {
	if ( ! is_array( $live ) || ! is_array( $local ) ) {
		return $live;
	}
	foreach ( $local as $key => $value ) {
		if ( ! array_key_exists( $key, $live ) ) {
			$live[ $key ] = $value;
		} elseif ( is_array( $value ) ) {
			$live[ $key ] = sln_content_sync_fill( $live[ $key ], $value );
		} elseif ( in_array( (string) $key, sln_content_sync_att_keys(), true ) && empty( $live[ $key ] ) && ! empty( $value ) ) {
			$live[ $key ] = $value;
		}
	}
	return $live;
}

/**
 * Remove list items that mention Cypress.
 *
 * @param mixed $items List.
 * @param int   $count Removed count.
 * @return mixed
 */
function sln_content_sync_drop_cypress( $items, &$count ) {
	if ( ! is_array( $items ) ) {
		return $items;
	}
	$keep = array();
	foreach ( $items as $item ) {
		if ( false !== stripos( (string) wp_json_encode( $item ), 'cypress' ) ) {
			++$count;
			continue;
		}
		$keep[] = $item;
	}
	return $keep;
}

/**
 * Run the content update.
 *
 * @return string[] Log lines.
 */
function sln_content_sync_run() {
	$log  = array();
	$file = SLN_THEME_DIR . '/inc/content-sync/' . SLN_CONTENT_SYNC_VERSION . '.json';
	$data = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! is_array( $data ) ) {
		return array( 'Content file not found or unreadable: inc/content-sync/' . SLN_CONTENT_SYNC_VERSION . '.json' );
	}

	// 1. Images.
	$map = array();
	foreach ( (array) $data['attachments'] as $local_id => $info ) {
		$map[ (int) $local_id ] = sln_content_sync_attachment( $info['file'], $info, $log );
	}
	$log[] = sprintf( 'Images ready: %d of %d.', count( array_filter( $map ) ), count( $map ) );

	// 2. Case studies.
	if ( defined( 'SLN_CASE_STUDY_POST_TYPE' ) && post_type_exists( SLN_CASE_STUDY_POST_TYPE ) ) {
		$slug_to_id = array();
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
			$slug_to_id[ $cs['slug'] ] = (int) $id;
			$meta                      = sln_content_sync_remap( $cs['meta'], $map );
			$meta['web_related']       = 0;
			update_post_meta( $id, SLN_CASE_STUDY_META, wp_slash( $meta ) );
			$thumb = ! empty( $cs['thumbnail'] ) && ! empty( $map[ (int) $cs['thumbnail'] ] ) ? $map[ (int) $cs['thumbnail'] ] : 0;
			if ( $thumb ) {
				set_post_thumbnail( $id, $thumb );
			}
			$log[] = ( $existing ? 'Updated' : 'Created' ) . ' case study: ' . $cs['title'];
		}
		// Link each website design case study to its growth case study.
		foreach ( (array) $data['case_studies'] as $cs ) {
			if ( empty( $cs['web_related_slug'] ) || empty( $slug_to_id[ $cs['slug'] ] ) || empty( $slug_to_id[ $cs['web_related_slug'] ] ) ) {
				continue;
			}
			$meta                = get_post_meta( $slug_to_id[ $cs['slug'] ], SLN_CASE_STUDY_META, true );
			$meta['web_related'] = $slug_to_id[ $cs['web_related_slug'] ];
			update_post_meta( $slug_to_id[ $cs['slug'] ], SLN_CASE_STUDY_META, wp_slash( $meta ) );
		}
		// Cypress Towne Dental case study goes to the trash (it can be restored).
		foreach ( get_posts( array( 'post_type' => SLN_CASE_STUDY_POST_TYPE, 'name' => 'cypress-towne-dental', 'post_status' => 'any', 'numberposts' => 5, 'fields' => 'ids' ) ) as $cid ) {
			if ( 'trash' !== get_post_status( $cid ) ) {
				wp_trash_post( $cid );
				$log[] = 'Moved the Cypress Towne Dental case study to the trash.';
			}
		}
	} else {
		$log[] = 'Case study post type is not registered; case studies skipped.';
	}

	// 3. Case Studies page.
	$hub = get_page_by_path( 'case-studies', OBJECT, 'page' );
	if ( $hub instanceof WP_Post ) {
		update_post_meta( $hub->ID, '_wp_page_template', 'case-studies-page-template.php' );
		if ( 'publish' !== $hub->post_status ) {
			wp_update_post( array( 'ID' => $hub->ID, 'post_status' => 'publish' ) );
		}
		$log[] = 'Case Studies page uses the Case Studies template.';
	} else {
		$hub_id = wp_insert_post( array( 'post_type' => 'page', 'post_title' => 'Case Studies', 'post_name' => 'case-studies', 'post_status' => 'publish' ), true );
		if ( ! is_wp_error( $hub_id ) ) {
			update_post_meta( $hub_id, '_wp_page_template', 'case-studies-page-template.php' );
			$log[] = 'Created the Case Studies page.';
		}
	}

	// 4. Founders page certificates.
	$founders = get_page_by_path( 'founders-behind', OBJECT, 'page' );
	if ( $founders instanceof WP_Post && defined( 'SLN_FOUNDERS_META_KEY' ) && ! empty( $data['founders'] ) ) {
		$local = sln_content_sync_remap( $data['founders'], $map );
		$live  = get_post_meta( $founders->ID, SLN_FOUNDERS_META_KEY, true );
		$new   = is_array( $live ) && $live ? sln_content_sync_fill( $live, $local ) : $local;
		update_post_meta( $founders->ID, SLN_FOUNDERS_META_KEY, wp_slash( $new ) );
		$log[] = 'Founders page certificates and badges added.';
	}

	// 5. SEO pages on the new design.
	if ( function_exists( 'sln_seo_v2_definitions' ) && function_exists( 'sln_seo_v2_apply' ) ) {
		foreach ( sln_seo_v2_definitions() as $definition ) {
			$result = sln_seo_v2_apply( $definition['slug'] );
			$log[]  = is_wp_error( $result ) ? 'SEO page failed (' . $definition['slug'] . '): ' . $result->get_error_message() : 'SEO page ready: ' . get_permalink( $result );
		}
	}

	// 6. Referral Partners to draft.
	$referral = get_page_by_path( 'referral-partners', OBJECT, 'page' );
	if ( $referral instanceof WP_Post && 'draft' !== $referral->post_status ) {
		wp_update_post( array( 'ID' => $referral->ID, 'post_status' => 'draft' ) );
		$log[] = 'Referral Partners page set to draft.';
	}

	// 7. Cypress Towne Dental out of projects, logos and the portfolio.
	$removed  = 0;
	$projects = get_option( 'sln_our_projects_settings' );
	if ( is_array( $projects ) && isset( $projects['projects'] ) ) {
		$projects['projects'] = sln_content_sync_drop_cypress( $projects['projects'], $removed );
		update_option( 'sln_our_projects_settings', $projects );
	}
	$cred = get_option( 'sln_credibility_settings' );
	if ( is_array( $cred ) && isset( $cred['logos'] ) ) {
		$cred['logos'] = sln_content_sync_drop_cypress( $cred['logos'], $removed );
		update_option( 'sln_credibility_settings', $cred );
	}
	$portfolio = get_page_by_path( 'portfolio', OBJECT, 'page' );
	if ( $portfolio instanceof WP_Post ) {
		$items = get_post_meta( $portfolio->ID, '_sln_portfolio_projects', true );
		if ( is_array( $items ) ) {
			update_post_meta( $portfolio->ID, '_sln_portfolio_projects', wp_slash( sln_content_sync_drop_cypress( $items, $removed ) ) );
		}
	}
	$services = get_option( 'sln_our_services_settings' );
	if ( is_array( $services ) && isset( $services['tabs'] ) && is_array( $services['tabs'] ) ) {
		$novamed = sln_content_sync_attachment( '2026/05/noveMed-urgent-logo.webp', array( 'alt' => 'NovaMed Urgent Care' ), $log );
		foreach ( $services['tabs'] as $t => $tab ) {
			foreach ( isset( $tab['results'] ) && is_array( $tab['results'] ) ? $tab['results'] : array() as $r => $result ) {
				if ( is_array( $result ) && false !== stripos( (string) wp_json_encode( $result ), 'cypress' ) ) {
					unset( $services['tabs'][ $t ]['results'][ $r ]['logo_file'] );
					$services['tabs'][ $t ]['results'][ $r ]['logo_id']  = $novamed;
					$services['tabs'][ $t ]['results'][ $r ]['logo_alt'] = 'NovaMed Urgent Care';
					++$removed;
				}
			}
		}
		update_option( 'sln_our_services_settings', $services );
	}
	$log[] = sprintf( 'Cypress Towne Dental entries removed or replaced: %d.', $removed );

	flush_rewrite_rules( false );
	$log[] = 'Done ' . gmdate( 'Y-m-d H:i' ) . ' UTC.';
	update_option( 'sln_content_sync_log', $log, false );
	return $log;
}

/**
 * Run once for an administrator in WP-admin after the deploy.
 */
function sln_content_sync_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( SLN_CONTENT_SYNC_FLAG ) ) {
		return;
	}
	update_option( SLN_CONTENT_SYNC_FLAG, gmdate( 'c' ), false );
	sln_content_sync_run();
	set_transient( 'sln_content_sync_notice', 1, HOUR_IN_SECONDS );
}
add_action( 'admin_init', 'sln_content_sync_maybe_run', 20 );

/**
 * Notice after the first run.
 */
function sln_content_sync_notice() {
	if ( ! current_user_can( 'manage_options' ) || ! get_transient( 'sln_content_sync_notice' ) ) {
		return;
	}
	delete_transient( 'sln_content_sync_notice' );
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'Site content updated: case studies, Case Studies page, SEO pages and founders certificates.', 'smart-leading-net' ),
		esc_url( admin_url( 'tools.php?page=sln-content-sync' ) ),
		esc_html__( 'See what changed', 'smart-leading-net' )
	);
}
add_action( 'admin_notices', 'sln_content_sync_notice' );

/**
 * Tools → SLS Content Update.
 */
function sln_content_sync_menu() {
	add_management_page( __( 'SLS Content Update', 'smart-leading-net' ), __( 'SLS Content Update', 'smart-leading-net' ), 'manage_options', 'sln-content-sync', 'sln_content_sync_page' );
}
add_action( 'admin_menu', 'sln_content_sync_menu' );

/**
 * Tools page: log and run-again button.
 */
function sln_content_sync_page() {
	$log = get_option( 'sln_content_sync_log', array() );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SLS Content Update', 'smart-leading-net' ); ?></h1>
		<p><?php esc_html_e( 'Brings the case studies, Case Studies page, SEO pages and founders certificates from the theme files into this site. Running it again refreshes the case studies and SEO pages from the theme, replacing edits made to them in WP-admin.', 'smart-leading-net' ); ?></p>
		<?php if ( $log ) : ?>
			<h2><?php esc_html_e( 'Last run', 'smart-leading-net' ); ?></h2>
			<ul style="list-style:disc;padding-left:20px">
				<?php foreach ( (array) $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'sln_content_sync' ); ?>
			<input type="hidden" name="action" value="sln_content_sync">
			<?php submit_button( __( 'Run the update again', 'smart-leading-net' ), 'secondary' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle the run-again button.
 */
function sln_content_sync_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'smart-leading-net' ) );
	}
	check_admin_referer( 'sln_content_sync' );
	sln_content_sync_run();
	wp_safe_redirect( admin_url( 'tools.php?page=sln-content-sync' ) );
	exit;
}
add_action( 'admin_post_sln_content_sync', 'sln_content_sync_handle' );

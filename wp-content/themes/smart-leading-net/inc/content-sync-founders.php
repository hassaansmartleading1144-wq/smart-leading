<?php
/**
 * Founders page update for the live site (4 Dec 2026, order changed 9 Dec 2026).
 *
 * Runs once, the first time an administrator opens WP-admin after the deploy:
 * - registers Aqib Khan's portrait (uploads/2026/10/aqib-khan-ceo-smart-leading-solutions.webp)
 *   and sets it on his profile if no photo is set yet;
 * - shows Aqib Khan's profile first, then Muhammad Farooq (owner, 9 Dec 2026).
 *   The flag was renamed on 9 Dec so sites that already ran the 4 Dec version
 *   (which put Farooq first) run it once more.
 *
 * Everything else on the page (bios, socials, courses) is left as it is on live.
 * Needs inc/content-sync.php (for sln_content_sync_attachment()).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_FOUNDERS_SYNC_FLAG', 'sln_content_sync_2026_12_09_founders_order' );

/**
 * Apply the founders update.
 *
 * @return string[] Log lines.
 */
function sln_founders_sync_run() {
	$log  = array();
	$page = get_page_by_path( 'founders-behind', OBJECT, 'page' );
	if ( ! $page instanceof WP_Post || ! function_exists( 'sln_content_sync_attachment' ) || ! function_exists( 'sln_founders_get_data' ) ) {
		return array( 'Founders page or helpers not found; nothing changed.' );
	}

	$photo = sln_content_sync_attachment(
		'2026/10/aqib-khan-ceo-smart-leading-solutions.webp',
		array(
			'title' => 'Aqib Khan – CEO, Smart Leading Solutions',
			'alt'   => 'Portrait of Aqib Khan, CEO of Smart Leading Solutions',
			'mime'  => 'image/webp',
		),
		$log
	);

	$data  = sln_founders_get_data( $page->ID );
	$first = array();
	$rest  = array();
	foreach ( $data['founders'] as $founder ) {
		if ( 'Aqib Khan' === $founder['name'] && $photo && empty( $founder['photo_id'] ) ) {
			$founder['photo_id'] = $photo;
			$log[]               = 'Aqib Khan photo set.';
		}
		if ( 'Aqib Khan' === $founder['name'] ) {
			$first[] = $founder;
		} else {
			$rest[] = $founder;
		}
	}
	$data['founders'] = array_merge( $first, $rest );
	update_post_meta( $page->ID, SLN_FOUNDERS_META_KEY, wp_slash( $data ) );
	$log[] = 'Founder order: ' . implode( ', ', wp_list_pluck( $data['founders'], 'name' ) ) . '.';

	update_option( 'sln_founders_sync_log', $log, false );
	return $log;
}

/**
 * Run once for an administrator in WP-admin after the deploy.
 */
function sln_founders_sync_maybe_run() {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || get_option( SLN_FOUNDERS_SYNC_FLAG ) ) {
		return;
	}
	update_option( SLN_FOUNDERS_SYNC_FLAG, gmdate( 'c' ), false );
	sln_founders_sync_run();
}
add_action( 'admin_init', 'sln_founders_sync_maybe_run', 25 );

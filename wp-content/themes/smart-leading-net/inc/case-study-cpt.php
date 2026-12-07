<?php
/**
 * Case Studies — custom post type, fields schema and data helpers.
 *
 * Each case study is a "sls_case_study" post served at /case-studies/{slug}/.
 * The listing hub stays the existing "Case Studies" page (/case-studies/).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_CASE_STUDY_POST_TYPE', 'sls_case_study' );
define( 'SLN_CASE_STUDY_META', '_sln_case_study' );
define( 'SLN_CASE_STUDY_CPT_VERSION', '1.0.0' );

/**
 * Register the Case Study post type.
 */
function sln_register_case_study_post_type() {
	$labels = array(
		'name'               => __( 'Case Studies', 'smart-leading-net' ),
		'singular_name'      => __( 'Case Study', 'smart-leading-net' ),
		'menu_name'          => __( 'Case Studies', 'smart-leading-net' ),
		'name_admin_bar'     => __( 'Case Study', 'smart-leading-net' ),
		'add_new'            => __( 'Add New', 'smart-leading-net' ),
		'add_new_item'       => __( 'Add New Case Study', 'smart-leading-net' ),
		'new_item'           => __( 'New Case Study', 'smart-leading-net' ),
		'edit_item'          => __( 'Edit Case Study', 'smart-leading-net' ),
		'view_item'          => __( 'View Case Study', 'smart-leading-net' ),
		'all_items'          => __( 'All Case Studies', 'smart-leading-net' ),
		'search_items'       => __( 'Search Case Studies', 'smart-leading-net' ),
		'not_found'          => __( 'No case studies found.', 'smart-leading-net' ),
		'not_found_in_trash' => __( 'No case studies found in Trash.', 'smart-leading-net' ),
		'featured_image'     => __( 'Client logo', 'smart-leading-net' ),
		'set_featured_image' => __( 'Set client logo', 'smart-leading-net' ),
	);

	register_post_type(
		SLN_CASE_STUDY_POST_TYPE,
		array(
			'labels'          => $labels,
			'public'          => true,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-portfolio',
			'menu_position'   => 22,
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'hierarchical'    => false,
			// Content lives in the structured meta box, not the block editor.
			'supports'        => array( 'title', 'thumbnail', 'excerpt', 'revisions' ),
			'has_archive'     => false,
			'rewrite'         => array(
				'slug'       => 'case-studies',
				'with_front' => false,
			),
			'show_in_rest'    => false,
			'can_export'      => true,
		)
	);
}
add_action( 'init', 'sln_register_case_study_post_type', 5 );

/**
 * Flush rewrite rules once when the CPT version changes.
 */
function sln_case_study_maybe_flush_rewrites() {
	if ( get_option( 'sln_case_study_cpt_version' ) !== SLN_CASE_STUDY_CPT_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'sln_case_study_cpt_version', SLN_CASE_STUDY_CPT_VERSION );
	}
}
add_action( 'init', 'sln_case_study_maybe_flush_rewrites', 99 );

/**
 * Services a case study can be tagged with.
 *
 * @return array<string, string>
 */
function sln_case_study_services() {
	return array(
		'seo'       => 'SEO',
		'local-seo' => 'Local SEO',
		'ppc'       => 'PPC Ads',
		'web'       => 'Web Development',
		'social'    => 'Social Media',
		'uiux'      => 'UI/UX & Graphics',
	);
}

/**
 * Default (empty) data shape. Every section is optional; empty sections are not rendered.
 *
 * @return array<string, mixed>
 */
function sln_case_study_defaults() {
	return array(
		'headline'      => '',
		'summary'       => '',
		'hero_image'    => 0,
		'industry'      => '',
		'location'      => '',
		'services'      => array(),
		'period'        => '',
		'website'       => '',
		'results_title' => 'Key results',
		'results'       => array(),
		'results_note'  => '',
		'metric_groups' => array(),
		'kw_intro'      => '',
		'kw_source'     => '',
		'kw_date'       => '',
		'keywords'      => array(),
		'about'         => '',
		'challenge'     => '',
		'challenge_img' => 0,
		'goals'         => array(),
		'scope'         => array(),
		'approach'      => array(),
		'milestones'    => array(),
		'evidence'      => array(),
		'takeaways'     => array(),
		'next_intro'    => '',
		'next_steps'    => array(),
		'quote'         => '',
		'quote_name'    => '',
		'quote_role'    => '',
		'cta_title'     => 'Want results like these for your business?',
		'cta_text'      => 'Tell us about your website and goals. We will look at where your leads can grow.',
		'cta_label'     => 'Discuss My Project',
		'cta_url'       => '',
		// Website design case studies (type = web).
		'type'          => 'growth',
		'web_platform'  => '',
		'web_related'   => 0,
		'compare_before' => 0,
		'compare_after' => 0,
		'compare_note'  => '',
		'persona_intro' => '',
		'personas'      => array(),
		'sitemap_intro' => '',
		'sitemap'       => array(),
		'palette'       => array(),
		'fonts'         => array(),
		'design_note'   => '',
		'features'      => array(),
		'mobile_intro'  => '',
		'mobile_shots'  => array(),
		'stack'         => '',
	);
}

/**
 * Get merged case study data for a post.
 *
 * @param int $post_id Post ID.
 * @return array<string, mixed>
 */
function sln_get_case_study_data( $post_id ) {
	$saved = get_post_meta( $post_id, SLN_CASE_STUDY_META, true );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), sln_case_study_defaults() );
}

/**
 * Sanitize submitted data.
 *
 * @param array $raw Raw $_POST data.
 * @return array<string, mixed>
 */
function sln_sanitize_case_study_data( $raw ) {
	$raw  = is_array( $raw ) ? wp_unslash( $raw ) : array();
	$text = static function ( $key ) use ( $raw ) {
		return isset( $raw[ $key ] ) ? sanitize_text_field( $raw[ $key ] ) : '';
	};
	$area = static function ( $key ) use ( $raw ) {
		return isset( $raw[ $key ] ) ? sanitize_textarea_field( $raw[ $key ] ) : '';
	};
	$rows = static function ( $key, $fields ) use ( $raw ) {
		$out = array();
		if ( empty( $raw[ $key ] ) || ! is_array( $raw[ $key ] ) ) {
			return $out;
		}
		foreach ( $raw[ $key ] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$clean = array();
			foreach ( $fields as $field => $type ) {
				$value = isset( $row[ $field ] ) ? $row[ $field ] : '';
				if ( 'int' === $type ) {
					$clean[ $field ] = absint( $value );
				} elseif ( 'icon' === $type ) {
					$value           = sanitize_key( $value );
					$clean[ $field ] = isset( sln_case_study_icons()[ $value ] ) ? $value : '';
				} elseif ( 'hex' === $type ) {
					$clean[ $field ] = (string) sanitize_hex_color( $value );
				} elseif ( 'area' === $type ) {
					$clean[ $field ] = sanitize_textarea_field( $value );
				} else {
					$clean[ $field ] = sanitize_text_field( $value );
				}
			}
			$content = array_diff_key( $clean, array_flip( array_keys( $fields, 'icon', true ) ) );
			if ( array_filter( $content ) ) {
				$out[] = $clean;
			}
		}
		return $out;
	};

	$services = array();
	if ( ! empty( $raw['services'] ) && is_array( $raw['services'] ) ) {
		$services = array_values( array_intersect( array_map( 'sanitize_key', $raw['services'] ), array_keys( sln_case_study_services() ) ) );
	}

	$goals = array();
	foreach ( $rows( 'goals', array( 'text' => 'text' ) ) as $goal ) {
		$goals[] = $goal['text'];
	}

	return array(
		'headline'      => $text( 'headline' ),
		'summary'       => $area( 'summary' ),
		'hero_image'    => isset( $raw['hero_image'] ) ? absint( $raw['hero_image'] ) : 0,
		'industry'      => $text( 'industry' ),
		'location'      => $text( 'location' ),
		'services'      => $services,
		'period'        => $text( 'period' ),
		'website'       => isset( $raw['website'] ) ? esc_url_raw( $raw['website'] ) : '',
		'results_title' => $text( 'results_title' ),
		'results'       => $rows(
			'results',
			array(
				'label'  => 'text',
				'before' => 'text',
				'after'  => 'text',
				'change' => 'text',
				'period' => 'text',
				'source' => 'text',
			)
		),
		'results_note'  => $area( 'results_note' ),
		'kw_intro'      => $area( 'kw_intro' ),
		'kw_source'     => $text( 'kw_source' ),
		'kw_date'       => $text( 'kw_date' ),
		'keywords'      => array_slice(
			$rows(
				'keywords',
				array(
					'keyword' => 'text',
					'before'  => 'text',
					'after'   => 'text',
					'volume'  => 'text',
					'note'    => 'text',
				)
			),
			0,
			20
		),
		'metric_groups' => $rows(
			'metric_groups',
			array(
				'title' => 'text',
				'icon'  => 'icon',
				'items' => 'area',
			)
		),
		'about'         => $area( 'about' ),
		'challenge'     => $area( 'challenge' ),
		'challenge_img' => isset( $raw['challenge_img'] ) ? absint( $raw['challenge_img'] ) : 0,
		'goals'         => $goals,
		'scope'         => $rows(
			'scope',
			array(
				'title' => 'text',
				'text'  => 'area',
			)
		),
		'milestones'    => $rows(
			'milestones',
			array(
				'label' => 'text',
				'title' => 'text',
				'text'  => 'area',
				'image' => 'int',
			)
		),
		'approach'      => $rows(
			'approach',
			array(
				'title'   => 'text',
				'icon'    => 'icon',
				'text'    => 'area',
				'image'   => 'int',
				'caption' => 'text',
			)
		),
		'evidence'      => $rows(
			'evidence',
			array(
				'title'  => 'text',
				'before' => 'int',
				'after'  => 'int',
				'text'   => 'area',
			)
		),
		'takeaways'     => $rows(
			'takeaways',
			array(
				'title' => 'text',
				'text'  => 'area',
			)
		),
		'next_intro'    => $area( 'next_intro' ),
		'next_steps'    => $rows(
			'next_steps',
			array(
				'title' => 'text',
				'text'  => 'area',
			)
		),
		'quote'         => $area( 'quote' ),
		'quote_name'    => $text( 'quote_name' ),
		'quote_role'    => $text( 'quote_role' ),
		'cta_title'     => $text( 'cta_title' ),
		'cta_text'      => $area( 'cta_text' ),
		'cta_label'     => $text( 'cta_label' ),
		'cta_url'       => isset( $raw['cta_url'] ) ? esc_url_raw( $raw['cta_url'] ) : '',
		'type'          => ( isset( $raw['type'] ) && 'web' === $raw['type'] ) ? 'web' : 'growth',
		'web_platform'  => $text( 'web_platform' ),
		'web_related'   => isset( $raw['web_related'] ) ? absint( $raw['web_related'] ) : 0,
		'compare_before' => isset( $raw['compare_before'] ) ? absint( $raw['compare_before'] ) : 0,
		'compare_after' => isset( $raw['compare_after'] ) ? absint( $raw['compare_after'] ) : 0,
		'compare_note'  => $area( 'compare_note' ),
		'persona_intro' => $area( 'persona_intro' ),
		'personas'      => $rows(
			'personas',
			array(
				'name'   => 'text',
				'icon'   => 'icon',
				'moment' => 'area',
				'needs'  => 'area',
				'worry'  => 'area',
				'answer' => 'area',
			)
		),
		'sitemap_intro' => $area( 'sitemap_intro' ),
		'sitemap'       => $rows(
			'sitemap',
			array(
				'title' => 'text',
				'icon'  => 'icon',
				'count' => 'text',
				'text'  => 'area',
				'pages' => 'area',
			)
		),
		'palette'       => $rows(
			'palette',
			array(
				'name' => 'text',
				'hex'  => 'hex',
				'use'  => 'text',
			)
		),
		'fonts'         => $rows(
			'fonts',
			array(
				'name' => 'text',
				'role' => 'text',
			)
		),
		'design_note'   => $area( 'design_note' ),
		'features'      => $rows(
			'features',
			array(
				'title' => 'text',
				'icon'  => 'icon',
				'text'  => 'area',
			)
		),
		'mobile_intro'  => $area( 'mobile_intro' ),
		'mobile_shots'  => $rows(
			'mobile_shots',
			array(
				'image'   => 'int',
				'caption' => 'text',
			)
		),
		'stack'         => $area( 'stack' ),
	);
}

/**
 * Whether a case study uses the website design layout.
 *
 * @param array $data Case study data.
 * @return bool
 */
function sln_case_study_is_web( $data ) {
	return isset( $data['type'] ) && 'web' === $data['type'];
}

/**
 * Service labels for a case study.
 *
 * @param array $data Case study data.
 * @return string[]
 */
function sln_case_study_service_labels( $data ) {
	$all    = sln_case_study_services();
	$labels = array();
	foreach ( (array) $data['services'] as $key ) {
		if ( isset( $all[ $key ] ) ) {
			$labels[] = $all[ $key ];
		}
	}
	return $labels;
}

/**
 * CTA URL with contact-page fallback.
 *
 * @param array $data Case study data.
 * @return string
 */
function sln_case_study_cta_url( $data ) {
	if ( ! empty( $data['cta_url'] ) ) {
		return $data['cta_url'];
	}
	$contact = get_page_by_path( 'contact-us' );
	return $contact ? get_permalink( $contact ) : home_url( '/contact-us/' );
}

/**
 * Up to three related published case studies, preferring shared services.
 *
 * @param int   $post_id Current post ID.
 * @param array $data    Current data.
 * @return WP_Post[]
 */
function sln_case_study_related( $post_id, $data ) {
	$posts = get_posts(
		array(
			'post_type'      => SLN_CASE_STUDY_POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'post__not_in'   => array( $post_id ),
			'no_found_rows'  => true,
		)
	);
	$mine  = (array) $data['services'];
	usort(
		$posts,
		static function ( $a, $b ) use ( $mine ) {
			$sa = count( array_intersect( $mine, (array) sln_get_case_study_data( $a->ID )['services'] ) );
			$sb = count( array_intersect( $mine, (array) sln_get_case_study_data( $b->ID )['services'] ) );
			return $sb <=> $sa;
		}
	);
	return array_slice( $posts, 0, 3 );
}

/**
 * Icons for process steps and result groups: key => [label, SVG inner markup].
 * Outline style, 24×24, drawn with currentColor.
 *
 * @return array<string, array{0:string,1:string}>
 */
function sln_case_study_icons() {
	return array(
		'search'   => array( 'Search / SEO', '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.8-4.8"/>' ),
		'map-pin'  => array( 'Location / Maps', '<path d="M12 21s-6.5-5.8-6.5-11a6.5 6.5 0 0 1 13 0c0 5.2-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.4"/>' ),
		'trending' => array( 'Growth / traffic', '<path d="m3 17 6-6 4 4 8-8"/><path d="M14 7h7v7"/>' ),
		'website'  => array( 'Website / pages', '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01"/>' ),
		'code'     => array( 'Technical / code', '<path d="m8 8-4 4 4 4M16 8l4 4-4 4M13.5 5l-3 14"/>' ),
		'content'  => array( 'Content / blog', '<path d="M14 3H6.5A1.5 1.5 0 0 0 5 4.5v15A1.5 1.5 0 0 0 6.5 21h11a1.5 1.5 0 0 0 1.5-1.5V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/>' ),
		'link'     => array( 'Backlinks / authority', '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>' ),
		'ai'       => array( 'AI search', '<path d="m12 3 1.8 4.7 4.7 1.8-4.7 1.8L12 16l-1.8-4.7-4.7-1.8 4.7-1.8z"/><path d="m18.5 14.5.8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8z"/>' ),
		'phone'    => array( 'Calls / leads', '<path d="M5 4h3.5l2 5-2.3 1.4a11 11 0 0 0 5.4 5.4L15 13.5l5 2V19a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2z"/>' ),
		'target'   => array( 'Ads / targeting', '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r=".8"/>' ),
		'megaphone' => array( 'Campaigns / social', '<path d="M4 10v4a1 1 0 0 0 1 1h2.5l6.5 4V5L7.5 9H5a1 1 0 0 0-1 1z"/><path d="M17.5 9a4 4 0 0 1 0 6"/>' ),
		'star'     => array( 'Reviews / reputation', '<path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8L3.5 9.7l5.9-.9z"/>' ),
		'tracking' => array( 'Tracking / analytics', '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 16v-3M12 16V8M16 16v-5"/>' ),
		'settings' => array( 'Setup / fixes', '<path d="M14.6 6.4a4 4 0 0 0-5.3 5.2L4 17v3h3l5.4-5.3a4 4 0 0 0 5.2-5.3l-2.6 2.6-2.3-.6-.6-2.3z"/>' ),
		'users'    => array( 'Audience / customers', '<circle cx="9" cy="8" r="3.4"/><path d="M2.8 20a6.2 6.2 0 0 1 12.4 0M16 4.7a3.4 3.4 0 0 1 0 6.6M18 14.2a6 6 0 0 1 3.2 5.8"/>' ),
		'shield'   => array( 'Trust / security', '<path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.4 7.5 9.5 4.3-1.1 7.5-4.9 7.5-9.5V6z"/><path d="m9 12 2.2 2.2L15.5 10"/>' ),
		'report'   => array( 'Reporting', '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 16v-3M12 16v-6M15 16v-2"/>' ),
		'calendar' => array( 'Timeline / schedule', '<rect x="4" y="5" width="16" height="16" rx="2"/><path d="M16 3v4M8 3v4M4 11h16"/>' ),
		'rocket'   => array( 'Launch / next steps', '<path d="M12 15.5 8.5 12c1.5-4.5 4.5-8 10-8.5-.5 5.5-4 8.5-8.5 10z"/><path d="M8.5 12 5 11.5 7.5 8.5h3.5M12 15.5l.5 3.5 3-2.5V13M6 18c-1 1-1.5 2.5-1.5 2.5S6 20 7 19"/>' ),
		'briefcase' => array( 'Business / industry', '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7M3 13h18"/>' ),
		'pencil'   => array( 'Design / creative', '<path d="M4 20l1-4.5L15.5 5a2.1 2.1 0 0 1 3 3L8 18.5z"/><path d="m13.5 7 3 3"/>' ),
		'sitemap'  => array( 'Site structure', '<rect x="9" y="3" width="6" height="4.5" rx="1"/><rect x="3" y="16.5" width="6" height="4.5" rx="1"/><rect x="15" y="16.5" width="6" height="4.5" rx="1"/><path d="M12 7.5v4.5M6 16.5V14a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2.5"/>' ),
		'mobile'   => array( 'Mobile / phone', '<rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/><path d="M10.5 18.5h3"/>' ),
		'palette'  => array( 'Colours / brand', '<path d="M12 3.5a8.5 8.5 0 1 0 0 17c1.2 0 1.8-.8 1.8-1.7 0-1.2-1-1.6-1-2.6 0-1 .8-1.7 1.8-1.7h2.1a3.8 3.8 0 0 0 3.8-3.8C20.5 6.9 16.7 3.5 12 3.5z"/><circle cx="7.8" cy="11" r="1"/><circle cx="10.5" cy="7.5" r="1"/><circle cx="15" cy="7.8" r="1"/>' ),
		'heart'    => array( 'Care / health', '<path d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.2a4.3 4.3 0 0 1 7.5 2.6C19.5 15.4 12 20 12 20z"/><path d="M8 12h2.2l1.2-2 1.6 4 1.2-2H16"/>' ),
		'dollar'   => array( 'Price / cost', '<circle cx="12" cy="12" r="8.5"/><path d="M14.8 9.2c-.4-.9-1.5-1.5-2.8-1.5-1.6 0-2.8.8-2.8 2.1 0 2.9 5.8 1.6 5.8 4.4 0 1.3-1.3 2.1-3 2.1-1.4 0-2.6-.6-3-1.6M12 6v1.7M12 16.3V18"/>' ),
		'clock'    => array( 'Time / hours', '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>' ),
		'check'    => array( 'General / done', '<circle cx="12" cy="12" r="8.5"/><path d="m8.5 12 2.4 2.4 4.6-4.8"/>' ),
	);
}

/**
 * Icon key for each service.
 *
 * @return array<string, string>
 */
function sln_case_study_service_icons() {
	return array(
		'seo'       => 'search',
		'local-seo' => 'map-pin',
		'ppc'       => 'target',
		'web'       => 'code',
		'social'    => 'megaphone',
		'uiux'      => 'pencil',
	);
}

/**
 * Inline SVG for an icon key (falls back to the given default key).
 *
 * @param string $key      Icon key.
 * @param string $fallback Fallback key.
 * @param bool   $draw     Normalise path lengths so CSS can "draw" the lines in.
 * @return string
 */
function sln_case_study_icon( $key, $fallback = 'check', $draw = false ) {
	$icons = sln_case_study_icons();
	$icon  = isset( $icons[ $key ] ) ? $icons[ $key ] : $icons[ $fallback ];
	$inner = $draw ? preg_replace( '/<(path|circle|rect)\b/', '<$1 pathLength="1"', $icon[1] ) : $icon[1];
	return '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}

/**
 * Headline number for a result card: explicit change, else % from numeric before/after, else the total.
 *
 * @param array $r Result row.
 * @return string
 */
function sln_case_study_result_big( $r ) {
	if ( '' !== $r['change'] ) {
		return $r['change'];
	}
	if ( '' === $r['before'] ) {
		return (string) $r['after'];
	}
	$num = static function ( $v ) {
		$v = str_replace( array( ',', '$', '£', '€', ' ' ), '', (string) $v );
		return is_numeric( rtrim( $v, '%' ) ) ? (float) rtrim( $v, '%' ) : null;
	};
	$b = $num( $r['before'] );
	$a = $num( $r['after'] );
	if ( null === $b || null === $a || 0.0 === $b ) {
		return (string) $r['after'];
	}
	$pct = ( $a - $b ) / $b * 100;
	return ( $pct >= 0 ? '+' : '−' ) . number_format( abs( $pct ) ) . '%';
}

/**
 * Removed case studies: old slug => 301 to the case studies hub.
 * A redirect stops working on its own if a published case study uses the slug again.
 *
 * @return string[]
 */
function sln_case_study_removed_slugs() {
	return array(
		'cypress-towne-dental', // Removed 3 Dec 2026 at the owner's request.
	);
}

/**
 * 301 removed case study URLs to /case-studies/.
 */
function sln_case_study_redirect_removed() {
	if ( is_admin() || ! is_404() ) {
		return;
	}
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( ! is_string( $path ) || ! preg_match( '#^/case-studies/([a-z0-9-]+)/?$#', $path, $m ) ) {
		return;
	}
	if ( ! in_array( $m[1], sln_case_study_removed_slugs(), true ) ) {
		return;
	}
	$hub = get_page_by_path( 'case-studies' );
	wp_safe_redirect( $hub ? get_permalink( $hub ) : home_url( '/case-studies/' ), 301 );
	exit;
}
add_action( 'template_redirect', 'sln_case_study_redirect_removed', 1 );

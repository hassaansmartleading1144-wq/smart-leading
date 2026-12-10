<?php
/**
 * Our Team page (/our-team/), added 9 Dec 2026.
 *
 * Team data lives in inc/team-data.json, generated from
 * work/team/SLS-Team-Master.xlsx by work/team/build_team_master.py.
 * Photos: assets/images/team/<slug>.webp (initials are shown until one exists).
 *
 * The page itself is created once, the first time an administrator opens
 * WP-admin, so it also appears on the live site after a deploy.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_TEAM_TEMPLATE', 'team-page-template.php' );
define( 'SLN_TEAM_MEMBER_TEMPLATE', 'team-member-template.php' );
define( 'SLN_TEAM_SLUG', 'our-team' );

/*
 * On/off switch for everything team-related on the front end: the "Meet the
 * team" section (homepage, service pages, case studies, [sln_team]) and the
 * /our-team/ pages. Off since 9 Dec 2026 until better team photos are ready.
 * Set to true to bring it all back.
 */
define( 'SLN_TEAM_PUBLIC', false );

/**
 * Is the team shown to visitors?
 *
 * @return bool
 */
function sln_team_is_public() {
	return (bool) apply_filters( 'sln_team_is_public', SLN_TEAM_PUBLIC );
}

/**
 * While the team is hidden, its pages return "not found".
 */
function sln_team_hide_pages() {
	if ( sln_team_is_public() || ! is_page() ) {
		$hit = false;
	} else {
		$post = get_queried_object();
		$hub  = sln_team_hub_page();
		$hit  = $post instanceof WP_Post && $hub && ( (int) $post->ID === (int) $hub->ID || (int) $post->post_parent === (int) $hub->ID );
	}

	if ( ! $hit ) {
		return;
	}

	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'sln_team_hide_pages', 1 );

/**
 * While the team is hidden, keep its pages out of the sitemap.
 *
 * @param array  $args      Query args.
 * @param string $post_type Post type.
 * @return array
 */
function sln_team_sitemap_exclude( $args, $post_type ) {
	if ( sln_team_is_public() || 'page' !== $post_type ) {
		return $args;
	}

	$hub = get_page_by_path( SLN_TEAM_SLUG );

	if ( $hub ) {
		$ids = array_merge( array( $hub->ID ), wp_list_pluck( get_pages( array( 'child_of' => $hub->ID ) ), 'ID' ) );
		$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), $ids );
	}

	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'sln_team_sitemap_exclude', 10, 2 );

/**
 * While the team is hidden, remove its pages (Our Team and every profile)
 * from the live site: they go to Pages → Trash. Runs on admin_init, so the
 * first admin visit after a deploy cleans up; after that there is nothing
 * left to find. The local site (localhost) keeps its pages for later work.
 *
 * The seed flags are cleared too, so setting SLN_TEAM_PUBLIC back to true
 * creates the pages again from scratch.
 */
function sln_team_remove_hidden_pages() {
	if ( sln_team_is_public() || wp_doing_ajax() || ! current_user_can( 'delete_pages' ) ) {
		return;
	}

	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	if ( 'localhost' === $host || '127.0.0.1' === $host || preg_match( '/\.(test|local|localhost)$/', $host ) ) {
		return;
	}

	$hub = get_page_by_path( SLN_TEAM_SLUG, OBJECT, 'page' );
	if ( ! $hub instanceof WP_Post || 'trash' === $hub->post_status ) {
		return;
	}

	$children = get_posts(
		array(
			'post_type'      => 'page',
			'post_parent'    => $hub->ID,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $children as $child_id ) {
		wp_trash_post( $child_id );
	}
	wp_trash_post( $hub->ID );

	delete_option( 'sln_team_page_seeded_1' );
	delete_option( 'sln_team_member_pages' );
}
add_action( 'admin_init', 'sln_team_remove_hidden_pages', 5 );

/**
 * Decoded team data (departments + members).
 *
 * @return array{departments: array<int, array>, members: array<int, array>}
 */
function sln_team_data() {
	static $data = null;

	if ( null === $data ) {
		$file = SLN_THEME_DIR . '/inc/team-data.json';
		$json = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$data = array(
			'departments' => is_array( $json['departments'] ?? null ) ? $json['departments'] : array(),
			'members'     => is_array( $json['members'] ?? null ) ? $json['members'] : array(),
		);
	}

	return $data;
}

/**
 * Departments that have at least one member, each with its members attached.
 *
 * @return array<int, array>
 */
function sln_team_departments() {
	$data  = sln_team_data();
	$out   = array();
	$by    = array();

	foreach ( $data['members'] as $member ) {
		$by[ $member['dept'] ][] = $member;
	}

	foreach ( $data['departments'] as $dept ) {
		if ( empty( $by[ $dept['key'] ] ) ) {
			continue;
		}
		$dept['members'] = $by[ $dept['key'] ];
		$out[]           = $dept;
	}

	return $out;
}

/**
 * All members in department order.
 *
 * @return array<int, array>
 */
function sln_team_members() {
	$all = array();

	foreach ( sln_team_departments() as $dept ) {
		foreach ( $dept['members'] as $member ) {
			$member['dept_name'] = $dept['name'];
			$all[]               = $member;
		}
	}

	return $all;
}

/**
 * The department lead (falls back to the first member).
 *
 * @param array $dept Department with members.
 * @return array
 */
function sln_team_dept_lead( $dept ) {
	foreach ( $dept['members'] as $member ) {
		if ( ( $dept['lead'] ?? '' ) === $member['slug'] ) {
			return $member;
		}
	}

	return $dept['members'][0];
}

/**
 * Most-used tools across a department.
 *
 * @param array $dept  Department with members.
 * @param int   $limit Max tools.
 * @return array<int, string>
 */
function sln_team_dept_tools( $dept, $limit = 8 ) {
	$count = array();

	foreach ( $dept['members'] as $member ) {
		foreach ( (array) $member['tools'] as $tool ) {
			$count[ $tool ] = ( $count[ $tool ] ?? 0 ) + 1;
		}
	}

	arsort( $count );

	return array_slice( array_keys( $count ), 0, $limit );
}

/**
 * Combined years of experience in a department (rounded down).
 *
 * @param array $dept Department with members.
 * @return int
 */
function sln_team_dept_years( $dept ) {
	$total = 0.0;

	foreach ( $dept['members'] as $member ) {
		$total += (float) ( $member['experience'] ?? 0 );
	}

	return (int) floor( $total );
}

/**
 * URL for a site path, or '' when no published page lives there.
 *
 * @param string $path Path such as /seo-services/local-seo/.
 * @return string
 */
function sln_team_page_link( $path ) {
	$page = get_page_by_path( trim( $path, '/' ) );

	return $page instanceof WP_Post && 'publish' === $page->post_status ? home_url( $path ) : '';
}

/**
 * Sum of years of experience across the team (rounded down).
 *
 * @return int
 */
function sln_team_total_experience() {
	$total = 0.0;

	foreach ( sln_team_data()['members'] as $member ) {
		$total += (float) ( $member['experience'] ?? 0 );
	}

	return (int) floor( $total );
}

/**
 * Photo URL for a member, or '' when there is none yet.
 *
 * @param array $member Member.
 * @return string
 */
function sln_team_photo_url( $member ) {
	$file = (string) ( $member['photo'] ?? '' );

	if ( '' === $file || ! file_exists( SLN_THEME_DIR . '/assets/images/team/' . $file ) ) {
		return '';
	}

	// File time as a version, so a replaced photo is never served from an old cache.
	$path = SLN_THEME_DIR . '/assets/images/team/' . $file;
	return SLN_THEME_URI . '/assets/images/team/' . rawurlencode( $file ) . '?v=' . filemtime( $path );
}

/**
 * Two-letter initials for the avatar placeholder.
 *
 * @param string $name Full name.
 * @return string
 */
function sln_team_initials( $name ) {
	$parts = preg_split( '/[\s.]+/', trim( $name ), -1, PREG_SPLIT_NO_EMPTY );

	// Skip one-letter prefixes such as "M." or "H.M.".
	$parts = array_values( array_filter( $parts, static fn( $p ) => strlen( $p ) > 1 ) );

	if ( ! $parts ) {
		return '';
	}

	$first = $parts[0];
	$last  = count( $parts ) > 1 ? end( $parts ) : '';

	return strtoupper( substr( $first, 0, 1 ) . ( '' !== $last ? substr( $last, 0, 1 ) : '' ) );
}

/**
 * Avatar markup: photo when available, otherwise initials.
 *
 * @param array  $member Member.
 * @param string $class  Extra class.
 * @return string
 */
function sln_team_avatar( $member, $class = '' ) {
	$url     = sln_team_photo_url( $member );
	$classes = trim( 'sln-team-avatar ' . $class );

	if ( '' !== $url ) {
		return sprintf(
			'<span class="%1$s sln-team-avatar--photo"><img src="%2$s" alt="%3$s" width="160" height="160" loading="lazy" decoding="async"></span>',
			esc_attr( $classes ),
			esc_url( $url ),
			/* translators: 1: name, 2: job title */
			esc_attr( sprintf( __( '%1$s, %2$s at Smart Leading Solutions', 'smart-leading-net' ), $member['name'], $member['title'] ) )
		);
	}

	return sprintf(
		'<span class="%1$s" aria-hidden="true">%2$s</span>',
		esc_attr( $classes ),
		esc_html( sln_team_initials( $member['name'] ) )
	);
}

/**
 * One member by slug (with dept_name), or null.
 *
 * @param string $slug Member slug.
 * @return array|null
 */
function sln_team_member_by_slug( $slug ) {
	foreach ( sln_team_members() as $member ) {
		if ( $member['slug'] === $slug ) {
			return $member;
		}
	}

	return null;
}

/**
 * Department (with members) by key, or null.
 *
 * @param string $key Department key.
 * @return array|null
 */
function sln_team_department( $key ) {
	foreach ( sln_team_departments() as $dept ) {
		if ( $dept['key'] === $key ) {
			return $dept;
		}
	}

	return null;
}

/**
 * The published Our Team hub page, or null.
 *
 * @return WP_Post|null
 */
function sln_team_hub_page() {
	static $hub = false;

	if ( false === $hub ) {
		$page = get_page_by_path( SLN_TEAM_SLUG, OBJECT, 'page' );
		$hub  = $page instanceof WP_Post ? $page : null;
	}

	return $hub;
}

/**
 * Profile page URL for a member, or '' when that page is not published.
 *
 * @param array $member Member.
 * @return string
 */
function sln_team_member_url( $member ) {
	$page = get_page_by_path( SLN_TEAM_SLUG . '/' . $member['slug'], OBJECT, 'page' );

	if ( ! $page instanceof WP_Post || 'publish' !== $page->post_status ) {
		return '';
	}

	return (string) get_permalink( $page );
}

/**
 * The member shown on the current request (a child page of Our Team whose
 * slug matches a member), or null.
 *
 * @return array|null
 */
function sln_team_current_member() {
	static $member = false;

	if ( false !== $member ) {
		return $member;
	}

	$member = null;
	$hub    = sln_team_hub_page();

	if ( $hub && is_page() && sln_team_is_public() ) {
		$post = get_queried_object();

		if ( $post instanceof WP_Post && (int) $post->post_parent === (int) $hub->ID ) {
			$member = sln_team_member_by_slug( $post->post_name );
		}
	}

	return $member;
}

/**
 * Logo URL for a tool name, or '' when there is no logo yet.
 * Logos: assets/images/tools/ (Simple Icons, CC0) and existing theme logos.
 *
 * @param string $tool Tool name as written in the team sheet.
 * @return string
 */
function sln_team_tool_logo( $tool ) {
	$map = array(
		'Claude'                => 'tools/claude.svg',
		'ChatGPT'               => 'partners/chatgpt.svg',
		'Semrush'               => 'tools/semrush.svg',
		'Google Search Console' => 'lead-analytics/google-search-console.webp',
		'Google Analytics'      => 'lead-analytics/google-analytics.webp',
		'Google Tag Manager'    => 'tools/googletagmanager.svg',
		'Gemini'                => 'tools/googlegemini.svg',
		'GoHighLevel'           => 'lead-analytics/gohighlevel.webp',
		'GitHub'                => 'tools/github.svg',
		'WooCommerce'           => 'tools/woocommerce.svg',
		'Make'                  => 'tools/make.svg',
		'Zapier'                => 'tools/zapier.svg',
		'Wix'                   => 'tools/wix.svg',
		'Figma'                 => 'tools/figma.svg',
		'Meta Business Suite'   => 'lead-analytics/meta.webp',
		'Meta Ads Manager'      => 'lead-analytics/meta.webp',
		'Cursor'                => 'tools/cursor.svg',
		'Vercel'                => 'tools/vercel.svg',
		'Netlify'               => 'tools/netlify.svg',
		'Elementor'             => 'tools/elementor.svg',
		'Cloudflare'            => 'tools/cloudflare.svg',
		'HubSpot'               => 'tools/hubspot.svg',
		'Notion'                => 'tools/notion.svg',
		'Odoo'                  => 'tools/odoo.svg',
		'Google Ads Editor'     => 'lead-analytics/google-ads.webp',
		'Adobe Photoshop'       => 'tools/adobephotoshop.svg',
		'Adobe Illustrator'     => 'tools/adobeillustrator.svg',
		'Adobe After Effects'   => 'tools/adobeaftereffects.svg',
	);

	$file = $map[ $tool ] ?? '';

	if ( '' === $file || ! file_exists( SLN_THEME_DIR . '/assets/images/' . $file ) ) {
		return '';
	}

	return SLN_THEME_URI . '/assets/images/' . $file;
}

/**
 * First name used in headings ("About Ahmer"). Skips "M." / "H.M." / "Muhammad".
 *
 * @param array $member Member.
 * @return string
 */
function sln_team_first_name( $member ) {
	$parts = preg_split( '/\s+/', trim( $member['name'] ) );
	$parts = array_values(
		array_filter(
			$parts,
			static function ( $p ) {
				return ! preg_match( '/^(?:[A-Z]\.)+$/', $p ) && 'Muhammad' !== $p;
			}
		)
	);

	return $parts ? $parts[0] : $member['name'];
}

/**
 * Is the current request the Our Team page?
 *
 * @return bool
 */
function sln_team_is_page() {
	return is_page( SLN_TEAM_SLUG ) || is_page_template( SLN_TEAM_TEMPLATE ) || null !== sln_team_current_member();
}

/**
 * Use the team template for the our-team slug.
 *
 * @param string $template Template path.
 * @return string
 */
function sln_team_template_include( $template ) {
	if ( null !== sln_team_current_member() ) {
		$file = locate_template( SLN_TEAM_MEMBER_TEMPLATE );

		if ( $file ) {
			return $file;
		}
	}

	if ( is_page( SLN_TEAM_SLUG ) && ! is_page_template( SLN_TEAM_TEMPLATE ) ) {
		$file = locate_template( SLN_TEAM_TEMPLATE );

		if ( $file ) {
			return $file;
		}
	}

	return $template;
}
add_filter( 'template_include', 'sln_team_template_include', 20 );

/**
 * Body class.
 *
 * @param array<int, string> $classes Classes.
 * @return array<int, string>
 */
function sln_team_body_class( $classes ) {
	if ( sln_team_is_page() ) {
		$classes[] = 'sln-team';
	}

	if ( null !== sln_team_current_member() ) {
		$classes[] = 'sln-team-member-page';
	}

	return $classes;
}
add_filter( 'body_class', 'sln_team_body_class' );

/**
 * Enqueue page assets.
 */
function sln_team_enqueue_assets() {
	if ( ! sln_team_is_page() ) {
		return;
	}

	if ( function_exists( 'sln_enqueue_page_banner_assets' ) ) {
		sln_enqueue_page_banner_assets();
	}

	$css = SLN_THEME_DIR . '/assets/css/team-page.css';
	$js  = SLN_THEME_DIR . '/assets/js/team-page.js';

	wp_enqueue_style( 'sln-team-page', SLN_THEME_URI . '/assets/css/team-page.css', array( 'sln-page-banner' ), SLN_THEME_VERSION . '.' . ( file_exists( $css ) ? filemtime( $css ) : '0' ) );
	if ( null !== sln_team_current_member() ) {
		$mcss = SLN_THEME_DIR . '/assets/css/team-member.css';
		wp_enqueue_style( 'sln-team-member', SLN_THEME_URI . '/assets/css/team-member.css', array( 'sln-team-page' ), SLN_THEME_VERSION . '.' . ( file_exists( $mcss ) ? filemtime( $mcss ) : '0' ) );
	}
	wp_enqueue_script( 'sln-team-page', SLN_THEME_URI . '/assets/js/team-page.js', array(), SLN_THEME_VERSION . '.' . ( file_exists( $js ) ? filemtime( $js ) : '0' ), true );
}
add_action( 'wp_enqueue_scripts', 'sln_team_enqueue_assets' );

/**
 * SEO title and description (Rank Math meta is set when the page is created;
 * these are the fallback when no SEO plugin is active, e.g. locally).
 *
 * @return array{title: string, description: string}
 */
function sln_team_seo() {
	$member = sln_team_current_member();

	if ( null !== $member ) {
		return sln_team_member_seo( $member );
	}

	$count = count( sln_team_data()['members'] );

	return array(
		'title'       => __( 'Our Team | Smart Leading Solutions', 'smart-leading-net' ),
		/* translators: %d: number of team members */
		'description' => sprintf( __( 'Meet the %d people behind Smart Leading Solutions: SEO, paid ads, social media, design and web development specialists working together to grow your leads.', 'smart-leading-net' ), $count ),
	);
}

/**
 * SEO title and description for one member's profile page.
 *
 * @param array $member Member.
 * @return array{title: string, description: string}
 */
function sln_team_member_seo( $member ) {
	$desc = trim( (string) $member['bio'] );

	if ( strlen( $desc ) > 158 ) {
		$cut  = substr( $desc, 0, 155 );
		$desc = substr( $cut, 0, (int) strrpos( $cut, ' ' ) ) . '...';
	}

	return array(
		/* translators: 1: name, 2: job title */
		'title'       => sprintf( __( '%1$s, %2$s | Smart Leading Solutions', 'smart-leading-net' ), $member['name'], $member['title'] ),
		'description' => $desc,
	);
}

/**
 * Is an SEO plugin handling titles?
 *
 * @return bool
 */
function sln_team_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/**
 * Document title fallback.
 *
 * @param string $title Title.
 * @return string
 */
function sln_team_document_title( $title ) {
	if ( ! sln_team_is_page() || sln_team_seo_plugin_active() ) {
		return $title;
	}

	return sln_team_seo()['title'];
}
add_filter( 'pre_get_document_title', 'sln_team_document_title', 20 );

/**
 * Meta description fallback and Organization/Person JSON-LD.
 */
function sln_team_head() {
	if ( ! sln_team_is_page() ) {
		return;
	}

	if ( ! sln_team_seo_plugin_active() ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( sln_team_seo()['description'] ) );
	}

	$current = sln_team_current_member();

	if ( null !== $current ) {
		echo '<script type="application/ld+json">' . wp_json_encode( sln_team_profile_schema( $current ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	$people = array();

	foreach ( sln_team_members() as $member ) {
		$person = array(
			'@type'    => 'Person',
			'name'     => $member['name'],
			'jobTitle' => $member['title'],
		);

		if ( ! empty( $member['linkedin'] ) ) {
			$person['sameAs'] = array( $member['linkedin'] );
		}
		if ( ! empty( $member['skills'] ) ) {
			$person['knowsAbout'] = array_values( $member['skills'] );
		}
		$photo = sln_team_photo_url( $member );
		if ( '' !== $photo ) {
			$person['image'] = $photo;
		}

		$people[] = $person;
	}

	$graph = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'AboutPage',
		'url'        => get_permalink(),
		'name'       => sln_team_seo()['title'],
		'mainEntity' => array(
			'@type'    => 'Organization',
			'name'     => 'Smart Leading Solutions LLC',
			'url'      => home_url( '/' ),
			'employee' => $people,
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'sln_team_head', 5 );

/**
 * ProfilePage → Person structured data for one member.
 *
 * @param array $member Member.
 * @return array
 */
function sln_team_profile_schema( $member ) {
	$person = array(
		'@type'       => 'Person',
		'name'        => $member['name'],
		'jobTitle'    => $member['title'],
		'description' => $member['bio'],
		'url'         => get_permalink(),
		'worksFor'    => array(
			'@type' => 'Organization',
			'name'  => 'Smart Leading Solutions LLC',
			'url'   => home_url( '/' ),
		),
	);

	$photo = sln_team_photo_url( $member );
	if ( '' !== $photo ) {
		$person['image'] = $photo;
	}
	if ( ! empty( $member['linkedin'] ) ) {
		$person['sameAs'] = array( $member['linkedin'] );
	}
	$knows = array_values( array_unique( array_merge( (array) $member['skills'], (array) $member['tools'] ) ) );
	if ( $knows ) {
		$person['knowsAbout'] = $knows;
	}
	if ( ! empty( $member['certs'] ) ) {
		$person['hasCredential'] = array_map(
			static function ( $cert ) {
				return array_filter(
					array(
						'@type' => 'EducationalOccupationalCredential',
						'name'  => $cert['name'],
						'url'   => $cert['url'] ?? '',
					)
				);
			},
			(array) $member['certs']
		);
	}

	return array(
		'@context'     => 'https://schema.org',
		'@type'        => 'ProfilePage',
		'url'          => get_permalink(),
		'name'         => sln_team_member_seo( $member )['title'],
		'dateModified' => get_the_modified_date( 'c' ),
		'mainEntity'   => $person,
	);
}

/**
 * Create the Our Team page once (published) for an administrator in WP-admin.
 */
function sln_team_seed_page() {
	if ( ! sln_team_is_public() || wp_doing_ajax() || ! current_user_can( 'publish_pages' ) || get_option( 'sln_team_page_seeded_1' ) ) {
		return;
	}

	if ( ! get_page_by_path( SLN_TEAM_SLUG, OBJECT, 'page' ) ) {
		$seo     = sln_team_seo();
		$page_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_title'  => __( 'Our Team', 'smart-leading-net' ),
				'post_name'   => SLN_TEAM_SLUG,
				'post_status' => 'publish',
			),
			true
		);

		if ( ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', SLN_TEAM_TEMPLATE );
			update_post_meta( $page_id, 'rank_math_title', $seo['title'] );
			update_post_meta( $page_id, 'rank_math_description', $seo['description'] );
			update_post_meta( $page_id, 'rank_math_focus_keyword', 'smart leading solutions team' );
		}
	}

	update_option( 'sln_team_page_seeded_1', gmdate( 'c' ), false );
}
add_action( 'admin_init', 'sln_team_seed_page' );

/**
 * Create a published child page of Our Team for every member who does not
 * have one yet. Runs again only when the member list changes.
 */
function sln_team_seed_member_pages() {
	if ( ! sln_team_is_public() || wp_doing_ajax() || ! current_user_can( 'publish_pages' ) ) {
		return;
	}

	$members = sln_team_members();
	$hash    = md5( implode( ',', wp_list_pluck( $members, 'slug' ) ) );
	$hub     = get_page_by_path( SLN_TEAM_SLUG, OBJECT, 'page' );

	if ( ! $hub instanceof WP_Post || get_option( 'sln_team_member_pages' ) === $hash ) {
		return;
	}

	foreach ( $members as $index => $member ) {
		if ( get_page_by_path( SLN_TEAM_SLUG . '/' . $member['slug'], OBJECT, 'page' ) ) {
			continue;
		}

		$seo     = sln_team_member_seo( $member );
		$page_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_title'  => $member['name'],
				'post_name'   => $member['slug'],
				'post_parent' => $hub->ID,
				'post_status' => 'publish',
				'menu_order'  => $index,
			),
			true
		);

		if ( ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', SLN_TEAM_MEMBER_TEMPLATE );
			update_post_meta( $page_id, 'rank_math_title', $seo['title'] );
			update_post_meta( $page_id, 'rank_math_description', $seo['description'] );
			update_post_meta( $page_id, 'rank_math_focus_keyword', strtolower( $member['name'] ) );
		}
	}

	// People taken off the team: move their profile pages to draft.
	$slugs    = wp_list_pluck( $members, 'slug' );
	$children = get_pages(
		array(
			'parent'      => $hub->ID,
			'post_status' => 'publish',
			'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => SLN_TEAM_MEMBER_TEMPLATE, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	foreach ( $children as $child ) {
		if ( ! in_array( $child->post_name, $slugs, true ) ) {
			wp_update_post(
				array(
					'ID'          => $child->ID,
					'post_status' => 'draft',
				)
			);
		}
	}

	update_option( 'sln_team_member_pages', $hash, false );
}
add_action( 'admin_init', 'sln_team_seed_member_pages', 11 );

/**
 * Inline SVG icon.
 *
 * @param string $key Icon key.
 * @return string
 */
function sln_team_icon( $key ) {
	$paths = array(
		'compass'   => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
		'search'    => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/>',
		'code'      => '<path d="m8 8-4 4 4 4"/><path d="m16 8 4 4-4 4"/><path d="m13.5 5-3 14"/>',
		'target'    => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/>',
		'megaphone' => '<path d="M4 10v4a1 1 0 0 0 1 1h2l5 4V5L7 9H5a1 1 0 0 0-1 1Z"/><path d="M16 9a4 4 0 0 1 0 6"/><path d="M18.5 6.5a7.5 7.5 0 0 1 0 11"/>',
		'pen'       => '<path d="M4 20l4-1 11-11a2.1 2.1 0 0 0-3-3L5 16z"/><path d="m14.5 6.5 3 3"/>',
		'users'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8"/><path d="M18 14.2A6.5 6.5 0 0 1 21.5 20"/>',
		'layers'    => '<path d="m12 3 9 5-9 5-9-5z"/><path d="m3 13 9 5 9-5"/>',
		'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'calendar'  => '<rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
		'pin'       => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'check'     => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'arrow'     => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
		'external'  => '<path d="M14 4h6v6"/><path d="M20 4 11 13"/><path d="M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
		'badge'     => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14 -1.5 7 5-3 5 3-1.5-7"/>',
		'heart'     => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10Z"/>',
		'flip'      => '<path d="M4 9a8 8 0 0 1 14-3l2 2"/><path d="M20 4v4h-4"/><path d="M20 15a8 8 0 0 1-14 3l-2-2"/><path d="M4 20v-4h4"/>',
	);

	if ( 'linkedin' === $key ) {
		return '<svg class="sln-team-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20.45 20.45h-3.55v-5.57c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.36V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12ZM7.12 20.45H3.56V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"/></svg>';
	}

	if ( ! isset( $paths[ $key ] ) ) {
		return '';
	}

	return '<svg class="sln-team-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $key ] . '</svg>';
}

/* -------------------------------------------------------------------------
 * Reusable "Meet the team" section for the homepage, service pages and
 * case studies: sln_team_strip( array( 'dept' => 'seo' ) ) or the
 * [sln_team dept="seo"] shortcode.
 * ---------------------------------------------------------------------- */

/**
 * Team members for the strip: the department first (lead first), then
 * leadership and others to fill the row. People with a photo come first.
 *
 * @param string $dept  Department key, or '' for the whole team.
 * @param int    $limit Max people.
 * @return array<int, array>
 */
function sln_team_strip_people( $dept, $limit ) {
	$all     = sln_team_members();
	$d       = '' !== $dept ? sln_team_department( $dept ) : null;
	$lead    = $d ? sln_team_dept_lead( $d )['slug'] : '';
	$primary = array();
	$rest    = array();

	foreach ( $all as $m ) {
		if ( $d && $m['dept'] === $dept ) {
			if ( $m['slug'] === $lead ) {
				array_unshift( $primary, $m );
			} else {
				$primary[] = $m;
			}
		} else {
			$rest[] = $m;
		}
	}

	$photo_first = static function ( $list ) {
		$with    = array_filter( $list, static fn( $m ) => '' !== sln_team_photo_url( $m ) );
		$without = array_filter( $list, static fn( $m ) => '' === sln_team_photo_url( $m ) );
		return array_merge( $with, $without );
	};

	if ( ! $d ) {
		// Whole team: one person per department in turn, so every team shows.
		$queues = array();
		foreach ( sln_team_departments() as $dep ) {
			$lead_slug = sln_team_dept_lead( $dep )['slug'];
			$list      = array_values( array_filter( $all, static fn( $m ) => $m['dept'] === $dep['key'] ) );
			usort( $list, static fn( $a, $b ) => ( $b['slug'] === $lead_slug ) <=> ( $a['slug'] === $lead_slug ) );
			$queues[] = array_values( array_filter( $list, static fn( $m ) => '' !== sln_team_photo_url( $m ) ) );
		}
		$out = array();
		while ( count( $out ) < $limit && array_filter( $queues ) ) {
			foreach ( $queues as &$q ) {
				if ( $q && count( $out ) < $limit ) {
					$out[] = array_shift( $q );
				}
			}
			unset( $q );
		}
		return $out;
	}

	// Department people always come first; the fillers only need a photo.
	$fill = array_filter( $rest, static fn( $m ) => '' !== sln_team_photo_url( $m ) );

	return array_slice( array_merge( $photo_first( $primary ), $fill ), 0, $limit );
}

/**
 * Department key for a case study, from its type and services.
 *
 * @param array $data Case study data (sln_get_case_study_data()).
 * @return string
 */
function sln_team_dept_for_case_study( $data ) {
	if ( function_exists( 'sln_case_study_is_web' ) && sln_case_study_is_web( $data ) ) {
		return 'web';
	}

	$map = array(
		'seo'       => 'seo',
		'local-seo' => 'seo',
		'ppc'       => 'ppc',
		'web'       => 'web',
		'social'    => 'social',
		'uiux'      => 'design',
	);

	foreach ( (array) ( $data['services'] ?? array() ) as $service ) {
		if ( isset( $map[ $service ] ) ) {
			return $map[ $service ];
		}
	}

	return '';
}

/**
 * Enqueue the strip styles.
 */
function sln_team_strip_enqueue() {
	$css = SLN_THEME_DIR . '/assets/css/team-strip.css';
	$js  = SLN_THEME_DIR . '/assets/js/team-strip.js';
	wp_enqueue_style( 'sln-team-strip', SLN_THEME_URI . '/assets/css/team-strip.css', array(), SLN_THEME_VERSION . '.' . ( file_exists( $css ) ? filemtime( $css ) : '0' ) );
	wp_enqueue_script( 'sln-team-strip', SLN_THEME_URI . '/assets/js/team-strip.js', array(), SLN_THEME_VERSION . '.' . ( file_exists( $js ) ? filemtime( $js ) : '0' ), true );
}

/**
 * Load the styles in the <head> on pages that show the strip.
 */
function sln_team_strip_assets() {
	if ( ! sln_team_is_public() ) {
		return;
	}

	$post    = get_post();
	$wanted  = is_front_page()
		|| is_singular( 'sls_case_study' )
		|| is_page_template( array( 'seo-page-template.php', 'ppc-google-ads-page-template.php', 'web-development-page-template.php', 'digital-marketing-page-template.php', 'ai-seo.php', 'locel-seo.php', 'aeo-page-template.php' ) )
		|| ( $post instanceof WP_Post && has_shortcode( (string) $post->post_content, 'sln_team' ) );

	if ( $wanted ) {
		sln_team_strip_enqueue();
	}
}
add_action( 'wp_enqueue_scripts', 'sln_team_strip_assets', 30 );

/**
 * Render the strip.
 *
 * @param array $args {
 *     @type string $dept  Department key ('' = whole team).
 *     @type string $title Heading (default depends on department).
 *     @type string $lede  Intro line (default: department summary).
 *     @type int    $limit People to show (default 4).
 *     @type string $tone  'white' or 'soft' background.
 * }
 */
function sln_team_strip( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'dept'  => '',
			'title' => '',
			'lede'  => '',
			'limit' => 8,
			'tone'  => 'soft',
		)
	);

	if ( ! sln_team_is_public() ) {
		return;
	}

	$people = sln_team_strip_people( (string) $args['dept'], max( 1, (int) $args['limit'] ) );

	if ( ! $people || ! sln_team_hub_page() ) {
		return;
	}

	sln_team_strip_enqueue();
	get_template_part( 'template-parts/team/strip', null, array_merge( $args, array( 'people' => $people ) ) );
}

/**
 * [sln_team dept="seo" limit="4" title="" lede=""] shortcode.
 *
 * @param array $atts Attributes.
 * @return string
 */
function sln_team_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'dept'  => '',
			'title' => '',
			'lede'  => '',
			'limit' => 8,
			'tone'  => 'soft',
		),
		$atts,
		'sln_team'
	);

	ob_start();
	sln_team_strip( $atts );
	return (string) ob_get_clean();
}
add_shortcode( 'sln_team', 'sln_team_shortcode' );

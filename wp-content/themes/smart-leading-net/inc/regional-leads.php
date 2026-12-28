<?php
/**
 * Regional leadership: the four regional heads shown on the About page.
 *
 * Source: work/brand-foundation/01-positioning-and-leadership.md (owner asked
 * for these bios on 22 Dec 2026). Bios use the person's role and confirmed
 * company facts only: add years, degrees or results only when the person
 * supplies them.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Regional heads, in map order (west to east).
 *
 * US team works in Austin, Texas (owner, 22 Dec 2026).
 * summary, timezone and clock are used by the homepage section
 * (template-parts/home/regional-heads.php). The clock shows the market's time,
 * not where the person sits.
 * Map position: x = longitude + 180, y = 80 - latitude, matching the
 * viewBox of assets/images/world-dots.svg (0 0 360 136).
 *
 * @return array[]
 */
function sln_regional_leads() {
	return array(
		array(
			'slug'      => 'us',
			'region'    => __( 'United States', 'smart-leading-net' ),
			'short'     => 'US',
			'name'      => 'Muhammed Erenay',
			'alt_name'  => '',
			'title'     => __( 'Managing Partner, United States', 'smart-leading-net' ),
			'place'     => __( 'Austin, Texas', 'smart-leading-net' ),
			'bio'       => __( 'Muhammed Erenay heads Smart Leading Solutions LLC in the United States. A Columbus, Ohio business owner himself, he runs Rug Gallery, Columbus Cabinet City and Columbus Flooring City, so he judges marketing the way our clients do: by calls, showroom visits and booked estimates.', 'smart-leading-net' ),
			'summary'   => __( 'Leads our US team in Austin, Texas. Also owns Rug Gallery, Columbus Cabinet City and Columbus Flooring City, so results are judged the way you judge them: calls, showroom visits and booked estimates.', 'smart-leading-net' ),
			'timezone'  => 'America/Chicago',
			'clock'     => __( 'Austin time', 'smart-leading-net' ),
			'leads'     => array(
				__( 'Our team in the United States', 'smart-leading-net' ),
				__( 'Strategy and budget planning with US clients', 'smart-leading-net' ),
				__( 'Monthly results reviews and reporting', 'smart-leading-net' ),
				__( 'Home-improvement and showroom businesses', 'smart-leading-net' ),
			),
			'linkedin'  => 'https://www.linkedin.com/in/muhammed-erenay-14973597',
			'colour'    => '#1f4e9e',
			'tint'      => '#eaf1fd',
			'x'         => 82.3,
			'y'         => 49.7,
		),
		array(
			'slug'      => 'au',
			'region'    => __( 'Australia', 'smart-leading-net' ),
			'short'     => 'AU',
			'name'      => 'Recep Kırkıl',
			'alt_name'  => 'Recep Kirkil',
			'title'     => __( 'Head of Australia', 'smart-leading-net' ),
			'place'     => __( 'Australia', 'smart-leading-net' ),
			'bio'       => __( 'Recep Kırkıl heads Smart Leading Solutions LLC in Australia. He leads our Australian team and works directly with Australian businesses, from the first call to the monthly results review, in their own time zone.', 'smart-leading-net' ),
			'summary'   => __( 'Leads our Australian team and works with clients directly, from the first call to the monthly results review.', 'smart-leading-net' ),
			'timezone'  => 'Australia/Sydney',
			'clock'     => __( 'Sydney time', 'smart-leading-net' ),
			'leads'     => array(
				__( 'Our team in Australia', 'smart-leading-net' ),
				__( 'Client relationships and onboarding', 'smart-leading-net' ),
				__( 'Goals, budgets and monthly results reviews', 'smart-leading-net' ),
				__( 'Local market planning for service businesses', 'smart-leading-net' ),
			),
			'linkedin'  => 'https://au.linkedin.com/in/recep-kirkil-2b0492231',
			'colour'    => '#5b3fc4',
			'tint'      => '#f0ecfb',
			'x'         => 314,
			'y'         => 105,
		),
		array(
			'slug'      => 'uk',
			'region'    => __( 'United Kingdom', 'smart-leading-net' ),
			'short'     => 'UK',
			'name'      => 'Usama Zaid',
			'alt_name'  => '',
			'title'     => __( 'Head of UK', 'smart-leading-net' ),
			'place'     => __( 'United Kingdom', 'smart-leading-net' ),
			'bio'       => __( 'Usama Zaid heads Smart Leading Solutions LLC in the United Kingdom. He leads our UK team and is the main contact for British businesses, keeping plans, budgets and reporting in their own time zone.', 'smart-leading-net' ),
			'summary'   => __( 'Leads our UK team and is the main contact for British businesses, from the first plan and budget to the monthly report.', 'smart-leading-net' ),
			'timezone'  => 'Europe/London',
			'clock'     => __( 'UK time', 'smart-leading-net' ),
			'leads'     => array(
				__( 'Our team in the United Kingdom', 'smart-leading-net' ),
				__( 'New client conversations and onboarding', 'smart-leading-net' ),
				__( 'Campaign planning, budgets and monthly reviews', 'smart-leading-net' ),
				__( 'Answers in UK working hours', 'smart-leading-net' ),
			),
			'linkedin'  => '',
			'colour'    => '#d9531b',
			'tint'      => '#fff0e8',
			'x'         => 180,
			'y'         => 28.5,
		),
		array(
			'slug'      => 'eu',
			'region'    => __( 'Europe & International', 'smart-leading-net' ),
			'short'     => 'EU',
			'name'      => 'Farooq Saleh',
			'alt_name'  => '',
			'title'     => __( 'Head of International & Europe', 'smart-leading-net' ),
			'place'     => __( 'Europe', 'smart-leading-net' ),
			'bio'       => __( 'Farooq Saleh heads Smart Leading Solutions LLC in Europe and our international markets. He leads the team that serves clients outside the US, UK and Australia, and turns different languages, search habits and ad rules into one clear plan.', 'smart-leading-net' ),
			'summary'   => __( 'Leads our team for Europe and international markets, and turns different languages, search habits and ad rules into one clear plan.', 'smart-leading-net' ),
			'timezone'  => 'Europe/Paris',
			'clock'     => __( 'Central Europe time', 'smart-leading-net' ),
			'leads'     => array(
				__( 'Our team in Europe and international markets', 'smart-leading-net' ),
				__( 'Client relationships outside the US, UK and Australia', 'smart-leading-net' ),
				__( 'Campaigns across countries and languages', 'smart-leading-net' ),
				__( 'Opening new markets for the agency', 'smart-leading-net' ),
			),
			'linkedin'  => '',
			'colour'    => '#0f8a52',
			'tint'      => '#e6f6ee',
			'x'         => 195,
			'y'         => 32,
		),
	);
}

/**
 * Initials for the avatar (first letter of the first and last name).
 *
 * @param string $name Full name.
 * @return string
 */
function sln_regional_lead_initials( $name ) {
	$parts = preg_split( '/\s+/u', trim( $name ) );
	$first = mb_substr( $parts[0], 0, 1 );
	$last  = count( $parts ) > 1 ? mb_substr( end( $parts ), 0, 1 ) : '';
	return mb_strtoupper( $first . $last );
}

/**
 * Whether the current page is the About page.
 *
 * @return bool
 */
function sln_is_about_page() {
	return is_page_template( array( 'about-us-template.php', 'about-template.php' ) );
}

/**
 * Whether the page shows the founder profile and the regional heads
 * (About page and Founders page).
 *
 * @return bool
 */
function sln_shows_leadership() {
	return sln_is_about_page() || is_page_template( 'founders-behind.php' );
}

/**
 * Section assets, About and Founders pages.
 */
function sln_regional_leads_assets() {
	if ( ! sln_shows_leadership() ) {
		return;
	}
	wp_enqueue_style( 'sln-regional-leads', SLN_THEME_URI . '/assets/css/regional-leads.css', array(), SLN_THEME_VERSION . '.2' );
	wp_enqueue_script( 'sln-regional-leads', SLN_THEME_URI . '/assets/js/regional-leads.js', array(), SLN_THEME_VERSION . '.2', array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'sln_regional_leads_assets' );

/**
 * Organization + Person schema for the regional heads (homepage, About and
 * Founders pages; the @ids point at the About page on all, so they are one set
 * of people).
 * The Organization @id matches the one SEO plugins use, so the nodes merge.
 */
function sln_regional_leads_schema() {
	if ( ! is_front_page() && ! sln_shows_leadership() ) {
		return;
	}

	$org_id = home_url( '/#organization' );
	$people = array();

	foreach ( sln_regional_leads() as $lead ) {
		$person = array(
			'@type'        => 'Person',
			'@id'          => sln_about_url( 'about-us' ) . '#lead-' . $lead['slug'],
			'name'         => $lead['name'],
			'jobTitle'     => $lead['title'],
			'description'  => $lead['bio'],
			'worksFor'     => array( '@id' => $org_id ),
			'workLocation' => array(
				'@type' => 'Place',
				'name'  => $lead['place'],
			),
		);
		if ( '' !== $lead['alt_name'] ) {
			$person['alternateName'] = $lead['alt_name'];
		}
		if ( '' !== $lead['linkedin'] ) {
			$person['sameAs'] = array( $lead['linkedin'] );
		}
		$people[] = $person;
	}

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'    => 'Organization',
				'@id'      => $org_id,
				'name'     => 'Smart Leading Solutions LLC',
				'url'      => home_url( '/' ),
				'employee' => array_map(
					static function ( $p ) {
						return array( '@id' => $p['@id'] );
					},
					$people
				),
			),
		),
	);

	$graph['@graph'] = array_merge( $graph['@graph'], $people );

	echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'sln_regional_leads_schema', 20 );

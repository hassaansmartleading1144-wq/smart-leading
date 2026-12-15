<?php
/**
 * Web Development Services page — defaults, meta keys, and frontend data helpers.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_WD_TEMPLATE', 'web-development-page-template.php' );

// The page was rewritten in December 2026. Content saved in wp-admin before that
// (old prices, stats and section order) is ignored until the page is saved again.
define( 'SLN_WD_COPY_META', '_sln_wd_copy' );
define( 'SLN_WD_COPY_VERSION', '2026-12' );
define( 'SLN_WD_HERO_META', '_sln_wd_hero' );
define( 'SLN_WD_STATS_META', '_sln_wd_stats' );
define( 'SLN_WD_PLATFORMS_SECTION_META', '_sln_wd_platforms_section' );
define( 'SLN_WD_PLATFORMS_META', '_sln_wd_platforms' );
define( 'SLN_WD_EXTRAS_SECTION_META', '_sln_wd_extras_section' );
define( 'SLN_WD_EXTRAS_META', '_sln_wd_extras' );
define( 'SLN_WD_MATTERS_SECTION_META', '_sln_wd_matters_section' );
define( 'SLN_WD_MATTERS_CARDS_META', '_sln_wd_matters_cards' );
define( 'SLN_WD_PROCESS_SECTION_META', '_sln_wd_process_section' );
define( 'SLN_WD_PROCESS_STAGES_META', '_sln_wd_process_stages' );
define( 'SLN_WD_PROMISES_SECTION_META', '_sln_wd_promises_section' );
define( 'SLN_WD_PROMISES_META', '_sln_wd_promises' );
define( 'SLN_WD_SERVICES_SECTION_META', '_sln_wd_services_section' );
define( 'SLN_WD_SERVICES_META', '_sln_wd_services' );
define( 'SLN_WD_COMPARE_SECTION_META', '_sln_wd_compare_section' );
define( 'SLN_WD_COMPARE_ROWS_META', '_sln_wd_compare_rows' );
define( 'SLN_WD_BENEFITS_SECTION_META', '_sln_wd_benefits_section' );
define( 'SLN_WD_BENEFITS_META', '_sln_wd_benefits' );
define( 'SLN_WD_CASES_SECTION_META', '_sln_wd_cases_section' );
define( 'SLN_WD_CASES_META', '_sln_wd_cases' );
define( 'SLN_WD_PRICING_SECTION_META', '_sln_wd_pricing_section' );
define( 'SLN_WD_PRICING_PLANS_META', '_sln_wd_pricing_plans' );
define( 'SLN_WD_CARE_SECTION_META', '_sln_wd_care_section' );
define( 'SLN_WD_CARE_PLANS_META', '_sln_wd_care_plans' );
define( 'SLN_WD_FAQ_SECTION_META', '_sln_wd_faq_section' );
define( 'SLN_WD_FAQ_ITEMS_META', '_sln_wd_faq_items' );
define( 'SLN_WD_FINAL_SECTION_META', '_sln_wd_final_section' );

/**
 * Resolve post ID for Web Development data.
 *
 * @param int|null $post_id Optional post ID.
 * @return int
 */
function sln_wd_resolve_post_id( $post_id = null ) {
	if ( $post_id ) {
		return absint( $post_id );
	}

	$queried = get_queried_object();

	if ( $queried instanceof WP_Post && 'page' === $queried->post_type ) {
		return (int) $queried->ID;
	}

	return (int) get_the_ID();
}

/**
 * Whether a page uses the Web Development template.
 *
 * @param int|null $post_id Optional post ID.
 * @return bool
 */
function sln_wd_uses_template( $post_id = null ) {
	$post_id = sln_wd_resolve_post_id( $post_id );

	if ( ! $post_id ) {
		return function_exists( 'sln_is_web_development_page' ) && sln_is_web_development_page();
	}

	return SLN_WD_TEMPLATE === get_page_template_slug( $post_id );
}

/**
 * Read stored meta, or defaults when never saved since the December 2026 rewrite.
 *
 * @param int    $post_id  Post ID.
 * @param string $meta_key Meta key.
 * @param mixed  $default  Default value.
 * @return mixed
 */
function sln_wd_get_meta_or_default( $post_id, $meta_key, $default ) {
	if ( SLN_WD_COPY_VERSION !== get_post_meta( $post_id, SLN_WD_COPY_META, true ) || ! metadata_exists( 'post', $post_id, $meta_key ) ) {
		return $default;
	}

	return get_post_meta( $post_id, $meta_key, true );
}

/**
 * Merge associative section settings with defaults.
 *
 * @param array<string, mixed> $defaults Defaults.
 * @param mixed                $stored   Stored value.
 * @return array<string, mixed>
 */
function sln_wd_merge_section( $defaults, $stored ) {
	if ( ! is_array( $stored ) ) {
		return $defaults;
	}

	return array_merge( $defaults, $stored );
}

/**
 * Strip tags for plain text output.
 *
 * @param string $content HTML content.
 * @return string
 */
function sln_wd_plain_text( $content ) {
	return trim( wp_strip_all_tags( (string) $content ) );
}

/**
 * Output sanitized rich text.
 *
 * @param string $content HTML content.
 * @return string
 */
function sln_wd_format_content( $content ) {
	if ( function_exists( 'sln_growth_page_format_wysiwyg_content' ) ) {
		return sln_growth_page_format_wysiwyg_content( $content );
	}

	return wp_kses_post( $content );
}

/**
 * Whether a repeater row is active.
 *
 * @param array<string, mixed> $row Row data.
 * @return bool
 */
function sln_wd_row_is_active( $row ) {
	return ! array_key_exists( 'active', $row ) || ! empty( $row['active'] );
}

/**
 * Sanitize URL field — pages, growth pages, anchors, external.
 *
 * @param string $url Raw URL.
 * @return string
 */
function sln_wd_sanitize_url( $url ) {
	$url = trim( (string) $url );

	if ( '' === $url || '#' === $url ) {
		return $url;
	}

	if ( 0 === strpos( $url, '#' ) ) {
		return sanitize_text_field( $url );
	}

	return esc_url_raw( $url );
}

/**
 * Filter repeater rows to active entries only.
 *
 * @param mixed             $rows     Stored or posted rows.
 * @param array<int, mixed> $defaults Default rows when stored is empty.
 * @return array<int, array<string, mixed>>
 */
function sln_wd_filter_active_rows( $rows, $defaults = array() ) {
	if ( ! is_array( $rows ) || empty( $rows ) ) {
		$rows = $defaults;
	}

	$active = array();

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) || ! sln_wd_row_is_active( $row ) ) {
			continue;
		}

		$active[] = $row;
	}

	return $active;
}

/**
 * Filter active process stages and nested steps.
 *
 * @param mixed             $stages   Stored or default stages.
 * @param array<int, mixed> $defaults Default stages when stored is empty.
 * @return array<int, array<string, mixed>>
 */
function sln_wd_filter_active_process_stages( $stages, $defaults = array() ) {
	if ( ! is_array( $stages ) || empty( $stages ) ) {
		$stages = $defaults;
	}

	$active_stages = array();

	foreach ( $stages as $stage ) {
		if ( ! is_array( $stage ) || ! sln_wd_row_is_active( $stage ) ) {
			continue;
		}

		$steps = $stage['steps'] ?? array();
		if ( is_array( $steps ) ) {
			$stage['steps'] = sln_wd_filter_active_rows( $steps, $steps );
		}

		$active_stages[] = $stage;
	}

	return $active_stages;
}

/**
 * Default project need options for the contact form.
 *
 * @return array<int, string>
 */
function sln_wd_default_need_options() {
	return array(
		__( 'New website', 'smart-leading-net' ),
		__( 'Online store', 'smart-leading-net' ),
		__( 'Redesign', 'smart-leading-net' ),
		__( 'Ongoing care', 'smart-leading-net' ),
		__( 'Advice', 'smart-leading-net' ),
	);
}

/**
 * Default budget range options for the contact form.
 *
 * @return array<int, string>
 */
function sln_wd_default_budget_options() {
	return array(
		__( 'Under $1,500', 'smart-leading-net' ),
		__( '$1,500–$3,000', 'smart-leading-net' ),
		__( '$3,000–$5,000', 'smart-leading-net' ),
		__( '$5,000+', 'smart-leading-net' ),
		__( 'Not sure yet', 'smart-leading-net' ),
	);
}

/**
 * Default country list for the contact form.
 *
 * @return array<int, string>
 */
function sln_wd_default_countries() {
	return array(
		__( 'United States', 'smart-leading-net' ),
		__( 'United Kingdom', 'smart-leading-net' ),
		__( 'Australia', 'smart-leading-net' ),
		__( 'Canada', 'smart-leading-net' ),
		__( 'Pakistan', 'smart-leading-net' ),
		__( 'Other', 'smart-leading-net' ),
	);
}

/**
 * Default hero section.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_hero() {
	return array(
		'trust_badge'           => __( 'Web Development Services', 'smart-leading-net' ),
		'certified_text'        => '',
		'main_heading'          => __( 'We build websites that', 'smart-leading-net' ),
		'highlighted_text'      => __( 'turn visitors into customers', 'smart-leading-net' ),
		'description'           => __( 'We design, build and look after fast, mobile-friendly websites that bring you customers. From a brand-new site to a redesign or an online store, our web development services are built around your customers and tracked, so you see every call, form and booking your website brings in.', 'smart-leading-net' ),
		'primary_button_text'   => __( 'Get My Free Website Quote', 'smart-leading-net' ),
		'primary_button_url'    => '#wd-contact',
		'secondary_button_text' => __( 'See Our Work', 'smart-leading-net' ),
		'secondary_button_url'  => '#wd-cases',
		'hero_image_id'         => 0,
		'float_stat_1_label'    => __( 'Built on', 'smart-leading-net' ),
		'float_stat_1_value'    => __( 'WordPress', 'smart-leading-net' ),
		'float_stat_2_label'    => __( 'Online stores', 'smart-leading-net' ),
		'float_stat_2_value'    => __( 'Shopify', 'smart-leading-net' ),
		'float_stat_3_label'    => __( 'Leads tracked', 'smart-leading-net' ),
		'float_stat_3_value'    => __( 'Every form', 'smart-leading-net' ),
		'float_stat_4_label'    => __( 'Designed for', 'smart-leading-net' ),
		'float_stat_4_value'    => __( 'Mobile first', 'smart-leading-net' ),
		'float_stat_5_label'    => __( 'Set up for', 'smart-leading-net' ),
		'float_stat_5_value'    => __( 'Google', 'smart-leading-net' ),
		'rating_line'           => '',
		'active'                => true,
	);
}

/**
 * Default hero dashboard project cards (PDF visual).
 *
 * @return array<int, array<string, string>>
 */
function sln_wd_default_hero_projects() {
	return array(
		array(
			'name'   => 'Nexis Holdings',
			'result' => '↑ 34%',
			'type'   => __( 'Corporate Website', 'smart-leading-net' ),
		),
		array(
			'name'   => 'Pinnacle',
			'result' => '↑ 18%',
			'type'   => __( 'Industrial Equipment Site', 'smart-leading-net' ),
		),
		array(
			'name'   => 'BlueOak Realty',
			'result' => '↑ 22%',
			'type'   => __( 'Corporate Website', 'smart-leading-net' ),
		),
	);
}

/**
 * Default hero dashboard metrics (PDF visual).
 *
 * @return array<int, array<string, string>>
 */
function sln_wd_default_hero_metrics() {
	return array(
		array(
			'value' => '1.2K',
			'label' => __( 'Leads Generated', 'smart-leading-net' ),
			'note'  => __( '↑ 28% vs last month', 'smart-leading-net' ),
		),
		array(
			'value' => '5.6%',
			'label' => __( 'Conversion Rate', 'smart-leading-net' ),
			'note'  => '',
		),
		array(
			'value' => '$550K+',
			'label' => __( 'Revenue Impact', 'smart-leading-net' ),
			'note'  => '',
		),
	);
}

/**
 * Hero section data.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_hero( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_hero();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_HERO_META, $defaults )
	);
}

/**
 * Default stats repeater.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_stats() {
	return array(
		array(
			'prefix'  => '',
			'value'   => '',
			'suffix'  => '',
			'label'   => '',
			'icon_id' => 0,
			'active'  => false,
		),
	);
}

/**
 * Active stats for frontend.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_stats( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_stats();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_STATS_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default platforms section header.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_platforms_section() {
	return array(
		'small_heading'    => '',
		'main_heading'     => __( 'Which platform', 'smart-leading-net' ),
		'highlighted_text' => __( 'fits your business?', 'smart-leading-net' ),
		'description'      => __( 'Not every business needs the same kind of website. Choose what matters most to you and see the platform we would usually recommend.', 'smart-leading-net' ),
		'bottom_note'      => '',
		'active'           => true,
	);
}

/**
 * Platform finder: what the visitor needs => the platform we usually suggest.
 * `match` holds logo slugs (or "move" for migrations) of the cards to highlight.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_platform_finder() {
	return array(
		array(
			'icon'   => 'calendar',
			'need'   => __( 'Get calls and bookings', 'smart-leading-net' ),
			'match'  => array( 'wordpress' ),
			'answer' => __( 'WordPress', 'smart-leading-net' ),
			'why'    => __( 'Room for every service page, form and booking tool you need, and your team can edit it.', 'smart-leading-net' ),
		),
		array(
			'icon'   => 'cart',
			'need'   => __( 'Sell products online', 'smart-leading-net' ),
			'match'  => array( 'shopify', 'woocommerce' ),
			'answer' => __( 'Shopify or WooCommerce', 'smart-leading-net' ),
			'why'    => __( 'Shopify if you want it simple to run. WooCommerce if your website is already on WordPress.', 'smart-leading-net' ),
		),
		array(
			'icon'   => 'pen',
			'need'   => __( 'Stand out with design', 'smart-leading-net' ),
			'match'  => array( 'webflow' ),
			'answer' => __( 'Webflow', 'smart-leading-net' ),
			'why'    => __( 'A good choice when the look and movement of the site matter as much as the words.', 'smart-leading-net' ),
		),
		array(
			'icon'   => 'browser',
			'need'   => __( 'Keep it small and simple', 'smart-leading-net' ),
			'match'  => array( 'squarespace', 'wix' ),
			'answer' => __( 'Squarespace or Wix', 'smart-leading-net' ),
			'why'    => __( 'Enough for a few pages and a contact form, and easy to manage yourself.', 'smart-leading-net' ),
		),
		array(
			'icon'   => 'puzzle',
			'need'   => __( 'Build something custom', 'smart-leading-net' ),
			'match'  => array( 'react' ),
			'answer' => __( 'Custom code', 'smart-leading-net' ),
			'why'    => __( 'For portals, calculators and features that ready-made platforms cannot do well.', 'smart-leading-net' ),
		),
		array(
			'icon'   => 'move',
			'need'   => __( 'Move my current website', 'smart-leading-net' ),
			'match'  => array( 'move' ),
			'answer' => __( 'A planned migration', 'smart-leading-net' ),
			'why'    => __( 'We look at what you have now, then help you choose where it should live next.', 'smart-leading-net' ),
		),
	);
}

/**
 * Default platform cards.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_platforms() {
	return array(
		array(
			'title'       => __( 'WordPress', 'smart-leading-net' ),
			'description' => __( 'Flexible business websites your team can update easily. The best fit for most service businesses.', 'smart-leading-net' ),
			'logos'       => 'wordpress',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'WooCommerce', 'smart-leading-net' ),
			'description' => __( 'An online store inside your WordPress website, with full control over products and checkout.', 'smart-leading-net' ),
			'logos'       => 'woocommerce',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Shopify', 'smart-leading-net' ),
			'description' => __( 'Online stores built to sell, with a reliable checkout and simple product management.', 'smart-leading-net' ),
			'logos'       => 'shopify',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Webflow', 'smart-leading-net' ),
			'description' => __( 'Design-led marketing websites with smooth animation and pixel-perfect layouts.', 'smart-leading-net' ),
			'logos'       => 'webflow',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Squarespace & Wix', 'smart-leading-net' ),
			'description' => __( 'Simple, quick-to-launch websites for smaller businesses and new brands.', 'smart-leading-net' ),
			'logos'       => 'squarespace,wix',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Custom coded (HTML/React)', 'smart-leading-net' ),
			'description' => __( 'Fully custom websites and features, with no platform limits.', 'smart-leading-net' ),
			'logos'       => 'react',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Website & store migrations', 'smart-leading-net' ),
			'description' => __( 'Moving your site or store to a new platform without losing content or Google rankings.', 'smart-leading-net' ),
			'logos'       => '',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
	);
}

/**
 * Platforms section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_platforms_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_platforms_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_PLATFORMS_SECTION_META, $defaults )
	);
}

/**
 * Active platform cards.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_platforms( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_platforms();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_PLATFORMS_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default helpful extras section.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_extras_section() {
	return array(
		'heading'     => __( 'Helpful extras, whenever you need them', 'smart-leading-net' ),
		'description' => '',
		'active'      => false,
	);
}

/**
 * Default helpful extras items.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_extras() {
	return array(
		array(
			'title'       => __( 'Lead tracking and analytics', 'smart-leading-net' ),
			'description' => __( 'See which pages and ads bring in calls and enquiries, so you spend where it works.', 'smart-leading-net' ),
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Mobile apps', 'smart-leading-net' ),
			'description' => __( 'A simple app for your customers that works alongside your website.', 'smart-leading-net' ),
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Reporting', 'smart-leading-net' ),
			'description' => __( 'Plain-English reports so you always know what your website is doing.', 'smart-leading-net' ),
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Personalised content', 'smart-leading-net' ),
			'description' => __( 'Show different visitors the message that fits them best.', 'smart-leading-net' ),
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Integrations and automation', 'smart-leading-net' ),
			'description' => __( 'Connect your website to your CRM, booking tool and email, so information flows automatically.', 'smart-leading-net' ),
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
	);
}

/**
 * Helpful extras section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_extras_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_extras_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_EXTRAS_SECTION_META, $defaults )
	);
}

/**
 * Active helpful extras items.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_extras( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_extras();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_EXTRAS_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default why-it-matters section.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_matters_section() {
	return array(
		'small_heading'    => '',
		'main_heading'     => __( 'Web development services', 'smart-leading-net' ),
		'highlighted_text' => __( 'built around your customers', 'smart-leading-net' ),
		'description'      => __( 'Web development services cover everything needed to plan, design, build and run a website: how it looks (web design), how it works (web development), and the care that keeps it fast and safe after launch. Our website design and development services handle all three under one team.', 'smart-leading-net' ) . "\n\n" . __( 'For most customers, your website is the first impression of your business. This is what we build into every one.', 'smart-leading-net' ),
		'image_id'         => 0,
		'active'           => true,
	);
}

/**
 * Default why-it-matters cards.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_matters_cards() {
	return array(
		array(
			'title'       => __( 'Easy to find', 'smart-leading-net' ),
			'description' => __( 'Clear titles, headings and page structure, so Google and AI search tools can understand every page.', 'smart-leading-net' ),
			'part'        => 'search',
			'icon_id'     => 0,
			'active'      => true,
		),
		array(
			'title'       => __( 'Fast to load', 'smart-leading-net' ),
			'description' => __( 'Light images and clean code, so pages open quickly on any phone or connection.', 'smart-leading-net' ),
			'part'        => 'speed',
			'icon_id'     => 0,
			'active'      => true,
		),
		array(
			'title'       => __( 'Rankings protected', 'smart-leading-net' ),
			'description' => __( 'In a redesign, old links are redirected to the new pages, which helps you keep the rankings you have earned.', 'smart-leading-net' ),
			'part'        => 'redirect',
			'icon_id'     => 0,
			'active'      => true,
		),
		array(
			'title'       => __( 'Easy on a phone', 'smart-leading-net' ),
			'description' => __( 'Text people can read and buttons they can tap, on every screen size.', 'smart-leading-net' ),
			'part'        => 'phone',
			'icon_id'     => 0,
			'active'      => true,
		),
		array(
			'title'       => __( 'Simple to act on', 'smart-leading-net' ),
			'description' => __( 'Call, book and quote buttons where people look.', 'smart-leading-net' ),
			'part'        => 'action',
			'icon_id'     => 0,
			'active'      => true,
		),
		array(
			'title'       => __( 'Leads you can see', 'smart-leading-net' ),
			'description' => __( 'Forms, calls and bookings are linked to Lead Analytics, so you know what your website brings in.', 'smart-leading-net' ),
			'part'        => 'track',
			'icon_id'     => 0,
			'active'      => true,
		),
	);
}

/**
 * Why-it-matters section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_matters_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_matters_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_MATTERS_SECTION_META, $defaults )
	);
}

/**
 * Active why-it-matters cards.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_matters_cards( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_matters_cards();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_MATTERS_CARDS_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default process section header.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_process_section() {
	return array(
		'small_heading'    => '',
		'main_heading'     => __( 'From first chat', 'smart-leading-net' ),
		'highlighted_text' => __( 'to live website', 'smart-leading-net' ),
		'description'      => __( 'You always know what\'s happening, what we need from you and what comes next.', 'smart-leading-net' ),
		'active'           => true,
	);
}

/**
 * Default process stages with nested steps.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_process_stages() {
	return array(
		array(
			'number' => '01',
			'title'  => __( 'Discover', 'smart-leading-net' ),
			'steps'  => array(
				array(
					'number'      => '1',
					'title'       => __( 'A friendly first chat', 'smart-leading-net' ),
					'description' => __( 'We talk through your goals, customers and budget, and give honest advice.', 'smart-leading-net' ),
					'active'      => true,
				),
				array(
					'number'      => '2',
					'title'       => __( 'We look at what you have', 'smart-leading-net' ),
					'description' => __( 'We review your current website and competitors to see what to keep and fix.', 'smart-leading-net' ),
					'active'      => true,
				),
				array(
					'number'      => '3',
					'title'       => __( 'Your plan and quote', 'smart-leading-net' ),
					'description' => __( 'You get a page plan, the right platform and a quote for your project.', 'smart-leading-net' ),
					'active'      => true,
				),
			),
			'active' => true,
		),
		array(
			'number' => '02',
			'title'  => __( 'Design & Build', 'smart-leading-net' ),
			'steps'  => array(
				array(
					'number'      => '4',
					'title'       => __( 'We design it first', 'smart-leading-net' ),
					'description' => __( 'You approve the look before the build begins.', 'smart-leading-net' ),
					'active'      => true,
				),
				array(
					'number'      => '5',
					'title'       => __( 'We build it', 'smart-leading-net' ),
					'description' => __( 'We build on a private preview and keep you updated.', 'smart-leading-net' ),
					'active'      => true,
				),
				array(
					'number'      => '6',
					'title'       => __( 'We connect your leads', 'smart-leading-net' ),
					'description' => __( 'Forms, calls and bookings are linked to Lead Analytics.', 'smart-leading-net' ),
					'active'      => true,
				),
			),
			'active' => true,
		),
		array(
			'number' => '03',
			'title'  => __( 'Launch & Grow', 'smart-leading-net' ),
			'steps'  => array(
				array(
					'number'      => '7',
					'title'       => __( 'You test everything', 'smart-leading-net' ),
					'description' => __( 'You check every page, form and device before launch.', 'smart-leading-net' ),
					'active'      => true,
				),
				array(
					'number'      => '8',
					'title'       => __( 'We launch it', 'smart-leading-net' ),
					'description' => __( 'We handle hosting, domain, security and redirects so old links keep working.', 'smart-leading-net' ),
					'active'      => true,
				),
				array(
					'number'      => '9',
					'title'       => __( 'We keep improving', 'smart-leading-net' ),
					'description' => __( 'You see which pages bring leads, and we help you improve what works.', 'smart-leading-net' ),
					'active'      => true,
				),
			),
			'active' => true,
		),
	);
}

/**
 * Process section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_process_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_process_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_PROCESS_SECTION_META, $defaults )
	);
}

/**
 * Active process stages with active nested steps.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_process_stages( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_process_stages();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_process_stages( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_PROCESS_STAGES_META, $defaults );

	return sln_wd_filter_active_process_stages( $stored, $defaults );
}

/**
 * Default promises section header.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_promises_section() {
	return array(
		'heading' => __( 'Our promise', 'smart-leading-net' ),
		'active'  => false,
	);
}

/**
 * Default promise cards.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_promises() {
	return array(
		array(
			'icon_id'         => 0,
			'icon_key'        => 'calendar',
			'main_text'       => __( 'Most sites live in', 'smart-leading-net' ),
			'supporting_text' => __( '3–6 weeks', 'smart-leading-net' ),
			'active'          => true,
		),
		array(
			'icon_id'         => 0,
			'icon_key'        => 'card',
			'main_text'       => __( 'Pay in stages,', 'smart-leading-net' ),
			'supporting_text' => __( 'never one lump sum', 'smart-leading-net' ),
			'active'          => true,
		),
		array(
			'icon_id'         => 0,
			'icon_key'        => 'folder',
			'main_text'       => __( 'You own all', 'smart-leading-net' ),
			'supporting_text' => __( 'files & content', 'smart-leading-net' ),
			'active'          => true,
		),
		array(
			'icon_id'         => 0,
			'icon_key'        => 'clock',
			'main_text'       => __( 'We work around', 'smart-leading-net' ),
			'supporting_text' => __( 'your hours', 'smart-leading-net' ),
			'active'          => true,
		),
	);
}

/**
 * Normalize a promise row against defaults (legacy one-line text → split + icon keys).
 *
 * @param array<string, mixed> $row     Stored row.
 * @param int                  $index   Row index.
 * @param array<int, array>    $defaults Default rows.
 * @return array<string, mixed>
 */
function sln_wd_normalize_promise_row( $row, $index, $defaults ) {
	$default = ( isset( $defaults[ $index ] ) && is_array( $defaults[ $index ] ) ) ? $defaults[ $index ] : array();
	$row     = is_array( $row ) ? $row : array();

	$legacy_map = array(
		'Most sites live in 3–6 weeks'      => array( 'Most sites live in', '3–6 weeks' ),
		'Pay in stages, never one lump sum' => array( 'Pay in stages,', 'never one lump sum' ),
		'You own all files & content'       => array( 'You own all', 'files & content' ),
		'We work around your hours'         => array( 'We work around', 'your hours' ),
	);

	$main = trim( (string) ( $row['main_text'] ?? '' ) );
	$support = trim( (string) ( $row['supporting_text'] ?? '' ) );

	if ( '' === $support && isset( $legacy_map[ $main ] ) ) {
		$row['main_text']       = $legacy_map[ $main ][0];
		$row['supporting_text'] = $legacy_map[ $main ][1];
	} elseif ( '' === $main && ! empty( $default['main_text'] ) ) {
		$row['main_text']       = $default['main_text'];
		$row['supporting_text'] = $default['supporting_text'] ?? '';
	} elseif ( '' === $support && ! empty( $default['supporting_text'] ) && $main === ( $default['main_text'] ?? '' ) ) {
		$row['supporting_text'] = $default['supporting_text'];
	}

	if ( empty( $row['icon_key'] ) ) {
		$row['icon_key'] = $default['icon_key'] ?? 'calendar';
	}

	if ( ! isset( $row['icon_id'] ) ) {
		$row['icon_id'] = $default['icon_id'] ?? 0;
	}

	if ( ! isset( $row['active'] ) ) {
		$row['active'] = true;
	}

	return $row;
}

/**
 * Promises section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_promises_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_promises_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	$section = sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_PROMISES_SECTION_META, $defaults )
	);

	return $section;
}

/**
 * Active promise cards.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_promises( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_promises();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		$rows = $defaults;
	} else {
		$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_PROMISES_META, $defaults );
		$rows   = is_array( $stored ) && ! empty( $stored ) ? $stored : $defaults;
	}

	$normalized = array();
	foreach ( array_values( $rows ) as $index => $row ) {
		$normalized[] = sln_wd_normalize_promise_row( $row, $index, $defaults );
	}

	return sln_wd_filter_active_rows( $normalized, $defaults );
}

/**
 * Default services section header.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_services_section() {
	return array(
		'small_heading'    => '',
		'main_heading'     => __( 'Website development services', 'smart-leading-net' ),
		'highlighted_text' => __( 'from first idea to long after launch', 'smart-leading-net' ),
		'description'      => __( 'One team builds your website, improves it and looks after it, so you don\'t have to juggle different providers.', 'smart-leading-net' ),
		'active'           => true,
	);
}

/**
 * Service groups, in the order a website lives: build it, improve it, look after it.
 *
 * @return array<string, string>
 */
function sln_wd_service_groups() {
	return array(
		'build'   => __( 'Build something new', 'smart-leading-net' ),
		'improve' => __( 'Improve what you have', 'smart-leading-net' ),
		'care'    => __( 'Keep it running', 'smart-leading-net' ),
	);
}

/**
 * Group and icon for a service row. Rows saved in wp-admin keep only their text,
 * so both are matched from the title there.
 *
 * @param array<string, mixed> $service Service row.
 * @return array{group:string,icon:string}
 */
function sln_wd_service_meta( $service ) {
	if ( ! empty( $service['group'] ) && ! empty( $service['icon'] ) ) {
		return array(
			'group' => (string) $service['group'],
			'icon'  => (string) $service['icon'],
		);
	}

	$map   = array(
		'redesign' => array( 'improve', 'refresh' ),
		'move'     => array( 'improve', 'move' ),
		'migrat'   => array( 'improve', 'move' ),
		'integrat' => array( 'improve', 'integrate' ),
		'care'     => array( 'care', 'wrench' ),
		'secur'    => array( 'care', 'shield-check' ),
		'update'   => array( 'care', 'pen' ),
		'store'    => array( 'build', 'cart' ),
		'landing'  => array( 'build', 'convert' ),
		'app'      => array( 'build', 'mobile' ),
	);
	$title = strtolower( (string) ( $service['title'] ?? '' ) );
	foreach ( $map as $needle => $meta ) {
		if ( false !== strpos( $title, $needle ) ) {
			return array(
				'group' => $meta[0],
				'icon'  => $meta[1],
			);
		}
	}

	return array(
		'group' => 'build',
		'icon'  => 'browser',
	);
}

/**
 * Default service rows.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_services() {
	return array(
		array(
			'title'       => __( 'Brand-new websites', 'smart-leading-net' ),
			'description' => __( 'Custom websites built around your brand, services and customers.', 'smart-leading-net' ),
			'group'       => 'build',
			'icon'        => 'browser',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Online stores', 'smart-leading-net' ),
			'description' => __( 'Clear product pages, a smooth checkout and tools to manage orders.', 'smart-leading-net' ),
			'group'       => 'build',
			'icon'        => 'cart',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Landing pages', 'smart-leading-net' ),
			'description' => __( 'Focused pages that turn ad clicks into calls and forms, built with our PPC team.', 'smart-leading-net' ),
			'group'       => 'build',
			'icon'        => 'convert',
			'icon_id'     => 0,
			'url'         => '/ppc/',
			'link_text'   => __( 'See our PPC services', 'smart-leading-net' ),
			'active'      => true,
		),
		array(
			'title'       => __( 'Mobile apps', 'smart-leading-net' ),
			'description' => __( 'A simple app for your customers that works alongside your website.', 'smart-leading-net' ),
			'group'       => 'build',
			'icon'        => 'mobile',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Redesigns', 'smart-leading-net' ),
			'description' => __( 'We modernise dated websites and improve speed and enquiries while protecting your Google rankings.', 'smart-leading-net' ),
			'group'       => 'improve',
			'icon'        => 'refresh',
			'icon_id'     => 0,
			'url'         => '/seo-services/',
			'link_text'   => __( 'See our SEO services', 'smart-leading-net' ),
			'active'      => true,
		),
		array(
			'title'       => __( 'Platform moves', 'smart-leading-net' ),
			'description' => __( 'We move your site from Wix, Squarespace or an old build without losing content or rankings.', 'smart-leading-net' ),
			'group'       => 'improve',
			'icon'        => 'move',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Integrations and automation', 'smart-leading-net' ),
			'description' => __( 'Connect your website to your CRM, booking tool and email, so information flows automatically.', 'smart-leading-net' ),
			'group'       => 'improve',
			'icon'        => 'integrate',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Ongoing website care', 'smart-leading-net' ),
			'description' => __( 'Backups, updates, fixes and small changes to keep your site fast and online.', 'smart-leading-net' ),
			'group'       => 'care',
			'icon'        => 'wrench',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Security and protection', 'smart-leading-net' ),
			'description' => __( 'SSL and security checks to protect your site and your customers\' data.', 'smart-leading-net' ),
			'group'       => 'care',
			'icon'        => 'shield-check',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
		array(
			'title'       => __( 'Easy to update', 'smart-leading-net' ),
			'description' => __( 'Simple editing so you can change text, images and products yourself.', 'smart-leading-net' ),
			'group'       => 'care',
			'icon'        => 'pen',
			'icon_id'     => 0,
			'url'         => '',
			'active'      => true,
		),
	);
}

/**
 * Services section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_services_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_services_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_SERVICES_SECTION_META, $defaults )
	);
}

/**
 * Active service cards.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_services( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_services();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_SERVICES_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default comparison section header.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_compare_section() {
	return array(
		'small_heading'    => '',
		'main_heading'     => __( 'A web development company', 'smart-leading-net' ),
		'highlighted_text' => __( 'that tracks leads', 'smart-leading-net' ),
		'description'      => __( 'Here\'s how working with us compares to doing it in-house or hiring a typical agency or freelancer.', 'smart-leading-net' ),
		'col_features'     => __( 'Features', 'smart-leading-net' ),
		'col_sl'           => __( 'Smart Leading', 'smart-leading-net' ),
		'col_inhouse'      => __( 'Doing it in-house', 'smart-leading-net' ),
		'col_agency'       => __( 'Typical agency', 'smart-leading-net' ),
		'active'           => true,
	);
}

/**
 * Reasons to choose us. They replaced the comparison table (owner, 15 Dec 2026).
 *
 * @return array<int, array<string, string>>
 */
function sln_wd_why_reasons() {
	return array(
		array(
			'icon'  => 'chart',
			'title' => __( 'You see where every lead comes from', 'smart-leading-net' ),
			'text'  => __( 'Calls, forms and bookings are tracked in Lead Analytics, by page and by source.', 'smart-leading-net' ),
		),
		array(
			'icon'  => 'personal',
			'title' => __( 'One team for your website, SEO and ads', 'smart-leading-net' ),
			'text'  => __( 'You have one point of contact, with no separate providers to manage.', 'smart-leading-net' ),
		),
		array(
			'icon'  => 'pen',
			'title' => __( 'You approve the design before we build', 'smart-leading-net' ),
			'text'  => __( 'You see how your website will look first, and we build it once you are happy.', 'smart-leading-net' ),
		),
	);
}

/**
 * Default comparison table rows.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_compare_rows() {
	return array(
		array(
			'feature'       => __( 'You see the design before we build', 'smart-leading-net' ),
			'smart_leading' => __( 'Always', 'smart-leading-net' ),
			'in_house'      => __( 'Sometimes', 'smart-leading-net' ),
			'agency'        => __( 'Sometimes', 'smart-leading-net' ),
			'active'        => true,
		),
		array(
			'feature'       => __( 'Built to be found on Google', 'smart-leading-net' ),
			'smart_leading' => __( 'Always', 'smart-leading-net' ),
			'in_house'      => __( 'Sometimes', 'smart-leading-net' ),
			'agency'        => __( 'Extra cost', 'smart-leading-net' ),
			'active'        => true,
		),
		array(
			'feature'       => __( 'Leads tracked by page and source', 'smart-leading-net' ),
			'smart_leading' => __( 'Yes', 'smart-leading-net' ),
			'in_house'      => __( 'Rarely', 'smart-leading-net' ),
			'agency'        => __( 'Rarely', 'smart-leading-net' ),
			'active'        => true,
		),
		array(
			'feature'       => __( 'Works with any platform', 'smart-leading-net' ),
			'smart_leading' => __( 'Yes', 'smart-leading-net' ),
			'in_house'      => __( 'Limited to your skills', 'smart-leading-net' ),
			'agency'        => __( 'Usually one platform', 'smart-leading-net' ),
			'active'        => true,
		),
		array(
			'feature'       => __( 'SEO and PPC team under one roof', 'smart-leading-net' ),
			'smart_leading' => __( 'Yes', 'smart-leading-net' ),
			'in_house'      => __( 'No', 'smart-leading-net' ),
			'agency'        => __( 'Separate providers', 'smart-leading-net' ),
			'active'        => true,
		),
		array(
			'feature'       => __( 'Security set up from day one', 'smart-leading-net' ),
			'smart_leading' => __( 'Always', 'smart-leading-net' ),
			'in_house'      => __( 'Sometimes', 'smart-leading-net' ),
			'agency'        => __( 'Extra cost', 'smart-leading-net' ),
			'active'        => true,
		),
		array(
			'feature'       => __( 'One point of contact', 'smart-leading-net' ),
			'smart_leading' => __( 'Yes', 'smart-leading-net' ),
			'in_house'      => __( 'Stretched thin', 'smart-leading-net' ),
			'agency'        => __( 'Often none', 'smart-leading-net' ),
			'active'        => true,
		),
		array(
			'feature'       => __( 'Help after launch', 'smart-leading-net' ),
			'smart_leading' => __( 'Care plans', 'smart-leading-net' ),
			'in_house'      => __( 'Varies', 'smart-leading-net' ),
			'agency'        => __( 'Rarely', 'smart-leading-net' ),
			'active'        => true,
		),
	);
}

/**
 * Comparison section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_compare_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_compare_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_COMPARE_SECTION_META, $defaults )
	);
}

/**
 * Active comparison table rows.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_compare_rows( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_compare_rows();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_COMPARE_ROWS_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default summary benefits section header.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_benefits_section() {
	return array(
		'active' => false,
	);
}

/**
 * Default summary benefit cards.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_benefits() {
	return array(
		array(
			'main_text'       => __( '3–6 weeks', 'smart-leading-net' ),
			'supporting_text' => __( 'Most sites live in just 3–6 weeks', 'smart-leading-net' ),
			'icon_id'         => 0,
			'active'          => true,
		),
		array(
			'main_text'       => __( 'Pay in stages', 'smart-leading-net' ),
			'supporting_text' => __( 'Never one lump sum', 'smart-leading-net' ),
			'icon_id'         => 0,
			'active'          => true,
		),
		array(
			'main_text'       => __( 'You own everything', 'smart-leading-net' ),
			'supporting_text' => __( 'All files & content are 100% yours', 'smart-leading-net' ),
			'icon_id'         => 0,
			'active'          => true,
		),
		array(
			'main_text'       => __( 'We work around you', 'smart-leading-net' ),
			'supporting_text' => __( 'Flexible support that fits your hours', 'smart-leading-net' ),
			'icon_id'         => 0,
			'active'          => true,
		),
	);
}

/**
 * Summary benefits section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_benefits_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_benefits_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_BENEFITS_SECTION_META, $defaults )
	);
}

/**
 * Active summary benefit cards.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_benefits( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_benefits();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_BENEFITS_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default case studies section header.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_cases_section() {
	return array(
		'small_heading'    => '',
		'main_heading'     => __( 'Websites that brought', 'smart-leading-net' ),
		'highlighted_text' => __( 'real bookings', 'smart-leading-net' ),
		'description'      => '',
		'active'           => true,
	);
}

/**
 * Default case study cards.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_cases() {
	return array(
		array(
			'client_name'        => __( 'NovaMed Urgent Care', 'smart-leading-net' ),
			'industry'           => __( 'Urgent care clinic', 'smart-leading-net' ),
			'metric_value'       => '+658%',
			'metric_description' => __( 'more clicks to book a visit (766 → 5,809, 2026 vs 2025) after a website rebuilt around patients.', 'smart-leading-net' ),
			'image_id'           => 0,
			'project_url'        => '/case-studies/novamed-urgent-care-website-design/',
			'active'             => true,
		),
		array(
			'client_name'        => __( 'Arynova Aesthetics', 'smart-leading-net' ),
			'industry'           => __( 'Skin care clinic', 'smart-leading-net' ),
			'metric_value'       => '+91%',
			'metric_description' => __( 'more people tapped to call (33 → 63, 2026 vs 2025) after a new website and local SEO.', 'smart-leading-net' ),
			'image_id'           => 0,
			'project_url'        => '/case-studies/arynova-aesthetics/',
			'active'             => true,
		),
	);
}

/**
 * Case studies section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_cases_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_cases_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_CASES_SECTION_META, $defaults )
	);
}

/**
 * Active case study cards.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_cases( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_cases();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_CASES_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default pricing section header.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_pricing_section() {
	return array(
		'small_heading'    => __( 'Transparent Pricing', 'smart-leading-net' ),
		'main_heading'     => __( 'Clear prices.', 'smart-leading-net' ),
		'highlighted_text' => __( 'No pushy sales calls.', 'smart-leading-net' ),
		'description'      => __( 'We tell you what things cost up front, because we\'re confident in the value. Pick the starting point that fits — we\'ll tailor the final quote to you.', 'smart-leading-net' ),
		'active'           => false,
	);
}

/**
 * Default pricing plans.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_pricing_plans() {
	return array(
		array(
			'name'        => __( 'Starter', 'smart-leading-net' ),
			'price'       => __( 'From $1,200+', 'smart-leading-net' ),
			'timeline'    => __( '2–3 week delivery', 'smart-leading-net' ),
			'description' => __( 'A simple 5–8 page website', 'smart-leading-net' ),
			'features'    => array(
				__( 'Looks great on every device', 'smart-leading-net' ),
				__( 'Contact form and clear buttons', 'smart-leading-net' ),
				__( 'Set up to be found on Google', 'smart-leading-net' ),
				__( '30 days of free support', 'smart-leading-net' ),
			),
			'button_text' => __( 'Get Started', 'smart-leading-net' ),
			'button_url'  => '#wd-contact',
			'is_popular'  => false,
			'active'      => true,
		),
		array(
			'name'        => __( 'Growth', 'smart-leading-net' ),
			'price'       => __( 'From $2,800+', 'smart-leading-net' ),
			'timeline'    => __( '3–5 week delivery', 'smart-leading-net' ),
			'description' => __( 'A larger custom-designed site (10–20 pages)', 'smart-leading-net' ),
			'features'    => array(
				__( 'You see the design before we build', 'smart-leading-net' ),
				__( 'Set up to be found on Google', 'smart-leading-net' ),
				__( 'Simple reports so you see what\'s working', 'smart-leading-net' ),
				__( 'Pay in stages · you own everything', 'smart-leading-net' ),
			),
			'button_text' => __( 'Get Started', 'smart-leading-net' ),
			'button_url'  => '#wd-contact',
			'is_popular'  => true,
			'active'      => true,
		),
		array(
			'name'        => __( 'Online Store', 'smart-leading-net' ),
			'price'       => __( 'From $3,500+', 'smart-leading-net' ),
			'timeline'    => __( '4–6 week delivery', 'smart-leading-net' ),
			'description' => __( 'A full online shop', 'smart-leading-net' ),
			'features'    => array(
				__( 'Easy-to-manage products', 'smart-leading-net' ),
				__( 'A safe, smooth checkout', 'smart-leading-net' ),
				__( 'Everything you need to start selling', 'smart-leading-net' ),
				__( 'We show you how to run it', 'smart-leading-net' ),
			),
			'button_text' => __( 'Get Started', 'smart-leading-net' ),
			'button_url'  => '#wd-contact',
			'is_popular'  => false,
			'active'      => true,
		),
		array(
			'name'        => __( 'Custom / Larger', 'smart-leading-net' ),
			'price'       => __( 'Let\'s talk — Custom', 'smart-leading-net' ),
			'timeline'    => __( 'Timeline by scope', 'smart-leading-net' ),
			'description' => __( 'Bigger or more complex websites', 'smart-leading-net' ),
			'features'    => array(
				__( 'A tailored plan and price', 'smart-leading-net' ),
				__( 'A dedicated project manager', 'smart-leading-net' ),
				__( 'Priority support', 'smart-leading-net' ),
				__( 'Scoped together with you', 'smart-leading-net' ),
			),
			'button_text' => __( 'Let\'s Talk', 'smart-leading-net' ),
			'button_url'  => '#wd-contact',
			'is_popular'  => false,
			'active'      => true,
		),
	);
}

/**
 * Pricing section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_pricing_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_pricing_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_PRICING_SECTION_META, $defaults )
	);
}

/**
 * Active pricing plans.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_pricing_plans( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_pricing_plans();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_PRICING_PLANS_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default website care section header.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_care_section() {
	return array(
		'small_heading' => __( 'Website Care Plans', 'smart-leading-net' ),
		'main_heading'  => __( 'Website maintenance, so you don\'t have to', 'smart-leading-net' ),
		'description'   => __( 'A website needs regular care to stay fast, safe and working, much like a car needs servicing. Choose the level of help that suits you.', 'smart-leading-net' ),
		'active'        => true,
	);
}

/**
 * Default website care plans.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_care_plans() {
	return array(
		array(
			'name'        => __( 'Essential Care', 'smart-leading-net' ),
			'price'       => '',
			'description' => __( 'Backups, updates and security checks that keep your site protected.', 'smart-leading-net' ),
			'features'    => array(
				__( 'Regular backups', 'smart-leading-net' ),
				__( 'Security checks and software updates', 'smart-leading-net' ),
				__( 'Help if something goes wrong', 'smart-leading-net' ),
			),
			'button_text' => __( 'Ask About Care Plans', 'smart-leading-net' ),
			'button_url'  => '#wd-contact',
			'is_popular'  => false,
			'active'      => true,
		),
		array(
			'name'        => __( 'Plus Care', 'smart-leading-net' ),
			'price'       => '',
			'description' => __( 'Everything in Essential, plus monthly time for changes and priority help.', 'smart-leading-net' ),
			'features'    => array(
				__( 'Everything in Essential Care', 'smart-leading-net' ),
				__( 'Monthly time for changes and improvements', 'smart-leading-net' ),
				__( 'Priority help if your site goes down', 'smart-leading-net' ),
			),
			'button_text' => __( 'Ask About Care Plans', 'smart-leading-net' ),
			'button_url'  => '#wd-contact',
			'is_popular'  => true,
			'active'      => true,
		),
		array(
			'name'        => __( 'Complete Care', 'smart-leading-net' ),
			'price'       => '',
			'description' => __( 'Everything in Plus, plus monitoring and a monthly look at how your site performs.', 'smart-leading-net' ),
			'features'    => array(
				__( 'Everything in Plus Care', 'smart-leading-net' ),
				__( 'Round-the-clock monitoring', 'smart-leading-net' ),
				__( 'Monthly performance report', 'smart-leading-net' ),
				__( 'Monthly call with your project manager', 'smart-leading-net' ),
			),
			'button_text' => __( 'Ask About Care Plans', 'smart-leading-net' ),
			'button_url'  => '#wd-contact',
			'is_popular'  => false,
			'active'      => true,
		),
	);
}

/**
 * Website care section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_care_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_care_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_CARE_SECTION_META, $defaults )
	);
}

/**
 * Active website care plans.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_care_plans( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_care_plans();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_CARE_PLANS_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default FAQ section header.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_faq_section() {
	return array(
		'small_heading'    => __( 'Common Questions', 'smart-leading-net' ),
		'main_heading'     => __( 'Web development FAQs,', 'smart-leading-net' ),
		'highlighted_text' => __( 'answered', 'smart-leading-net' ),
		'description'      => __( 'Straight answers to common questions about websites, platforms and how we work.', 'smart-leading-net' ),
		'active'           => true,
	);
}

/**
 * Default FAQ items.
 *
 * @return array<int, array<string, mixed>>
 */
function sln_wd_default_faq_items() {
	return array(
		array(
			'question' => __( 'How much does a website cost?', 'smart-leading-net' ),
			'answer'   => __( 'It depends on the number of pages, the features you need and the platform. After a short call about your goals, we send a quote for your project.', 'smart-leading-net' ),
			'active'   => true,
		),
		array(
			'question' => __( 'How long does it take to build a website?', 'smart-leading-net' ),
			'answer'   => __( 'A small business site is quicker than a large store or custom build. You get a timeline with your quote, and we keep you updated at every step.', 'smart-leading-net' ),
			'active'   => true,
		),
		array(
			'question' => __( 'What\'s the difference between web design and web development?', 'smart-leading-net' ),
			'answer'   => __( 'Design is how your site looks: colours, layout and style. Development is what makes it work: pages, forms, booking and checkout. We handle both, so they work together.', 'smart-leading-net' ),
			'active'   => true,
		),
		array(
			'question' => __( 'Which platform should I choose?', 'smart-leading-net' ),
			'answer'   => __( 'WordPress suits most service businesses, Shopify and WooCommerce suit online stores, and custom code suits special features. We recommend one based on your goals and budget.', 'smart-leading-net' ),
			'active'   => true,
		),
		array(
			'question' => __( 'Do you build mobile apps too?', 'smart-leading-net' ),
			'answer'   => __( 'Yes. We can build a simple app for your customers that works alongside your website.', 'smart-leading-net' ),
			'active'   => true,
		),
		array(
			'question' => __( 'Can you redesign my site without hurting my Google rankings?', 'smart-leading-net' ),
			'answer'   => __( 'Yes. We keep or redirect every URL, carry over titles and content, and check Search Console after launch.', 'smart-leading-net' ),
			'active'   => true,
		),
		array(
			'question' => __( 'Can you move my site from Wix or Squarespace?', 'smart-leading-net' ),
			'answer'   => __( 'Yes. We move your pages, content and images, and redirect old links so you keep your rankings.', 'smart-leading-net' ),
			'active'   => true,
		),
		array(
			'question' => __( 'Will my site work on phones?', 'smart-leading-net' ),
			'answer'   => __( 'Yes. Every site is designed for phones first, then tablets and desktops.', 'smart-leading-net' ),
			'active'   => true,
		),
		array(
			'question' => __( 'Do I need ongoing website care?', 'smart-leading-net' ),
			'answer'   => __( 'We recommend it. Websites need updates, backups and security checks to stay fast and safe. Our care plans handle that for you.', 'smart-leading-net' ),
			'active'   => true,
		),
		array(
			'question' => __( 'What does "website security" mean for me?', 'smart-leading-net' ),
			'answer'   => __( 'Your site and your customers\' data are protected with SSL, updates, backups and monitoring.', 'smart-leading-net' ),
			'active'   => true,
		),
	);
}

/**
 * FAQ section settings.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_faq_section( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_faq_section();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return $defaults;
	}

	return sln_wd_merge_section(
		$defaults,
		sln_wd_get_meta_or_default( $post_id, SLN_WD_FAQ_SECTION_META, $defaults )
	);
}

/**
 * Active FAQ items.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<int, array<string, mixed>>
 */
function sln_get_wd_faq_items( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_faq_items();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		return sln_wd_filter_active_rows( $defaults, $defaults );
	}

	$stored = sln_wd_get_meta_or_default( $post_id, SLN_WD_FAQ_ITEMS_META, $defaults );

	return sln_wd_filter_active_rows( $stored, $defaults );
}

/**
 * Default final CTA and contact form section.
 *
 * @return array<string, mixed>
 */
function sln_wd_default_final() {
	return array(
		'small_heading'       => __( 'Contact Us', 'smart-leading-net' ),
		'main_heading'        => __( 'Ready for a website', 'smart-leading-net' ),
		'highlighted_text'    => __( 'that works?', 'smart-leading-net' ),
		'description'         => __( 'Tell us about your project. No pressure, just honest advice and a quote that fits what you need.', 'smart-leading-net' ),
		'benefits'            => array(
			array(
				'text'   => __( 'Honest advice on the right platform', 'smart-leading-net' ),
				'active' => true,
			),
			array(
				'text'   => __( 'We review your current website first', 'smart-leading-net' ),
				'active' => true,
			),
			array(
				'text'   => __( 'Built to bring leads, tracked in Lead Analytics', 'smart-leading-net' ),
				'active' => true,
			),
			array(
				'text'   => __( 'One point of contact for your project', 'smart-leading-net' ),
				'active' => true,
			),
		),
		'form_heading'        => __( 'Tell us about your project', 'smart-leading-net' ),
		'name_label'          => __( 'Your name', 'smart-leading-net' ),
		'name_placeholder'    => __( 'Enter your name', 'smart-leading-net' ),
		'email_label'         => __( 'Email', 'smart-leading-net' ),
		'email_placeholder'   => __( 'Enter your email', 'smart-leading-net' ),
		'website_label'       => __( 'Your website (if you have one)', 'smart-leading-net' ),
		'website_placeholder' => __( 'https://yourwebsite.com', 'smart-leading-net' ),
		'country_label'       => __( 'Country', 'smart-leading-net' ),
		'country_placeholder' => __( 'Select your country', 'smart-leading-net' ),
		'need_label'          => __( 'What do you need?', 'smart-leading-net' ),
		'need_options'        => sln_wd_default_need_options(),
		'budget_label'        => __( 'Budget range', 'smart-leading-net' ),
		'budget_options'      => sln_wd_default_budget_options(),
		'message_label'       => __( 'A few words about your project', 'smart-leading-net' ),
		'message_placeholder' => __( 'Tell us about your goals, features, and any other details...', 'smart-leading-net' ),
		'submit_text'         => __( 'Get My Free Website Quote', 'smart-leading-net' ),
		'form_note'           => '',
		'thank_you_url'       => '/thank-you/',
		'countries'           => sln_wd_default_countries(),
		'active'              => true,
	);
}

/**
 * Final CTA and contact form section data.
 *
 * @param int|null $post_id Optional post ID.
 * @return array<string, mixed>
 */
function sln_get_wd_final( $post_id = null ) {
	$post_id  = sln_wd_resolve_post_id( $post_id );
	$defaults = sln_wd_default_final();

	if ( ! $post_id || ! sln_wd_uses_template( $post_id ) ) {
		$data = $defaults;
	} else {
		$data = sln_wd_merge_section(
			$defaults,
			sln_wd_get_meta_or_default( $post_id, SLN_WD_FINAL_SECTION_META, $defaults )
		);
	}

	$data['benefits'] = sln_wd_filter_active_rows( $data['benefits'] ?? array(), $defaults['benefits'] );

	return $data;
}

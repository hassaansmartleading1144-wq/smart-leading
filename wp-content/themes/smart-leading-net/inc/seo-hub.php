<?php
/**
 * Main SEO page (/seo-services/), rebuilt 22 Dec 2026 on the owner's copy.
 *
 * Copy source: work/seo/hub/04-owner-content-2026-12-22.md (used word for word).
 * Markup: template-parts/seo-hub/*.php · assets/css/seo-hub.css · assets/js/seo-hub.js
 * To go back to the 2 Dec 2026 version, return false from sln_seo_hub_active().
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current page is the rebuilt main SEO page.
 *
 * @param int|null $post_id Optional post ID.
 * @return bool
 */
function sln_seo_hub_active( $post_id = null ) {
	return function_exists( 'sln_seo_v2_is_hub' ) && sln_seo_v2_is_hub( $post_id );
}

/**
 * Page assets.
 */
function sln_seo_hub_assets() {
	if ( ! is_page() || ! sln_seo_hub_active() ) {
		return;
	}

	wp_enqueue_style( 'sln-home-trust', SLN_THEME_URI . '/assets/css/home-trust.css', array( 'sln-main' ), SLN_THEME_VERSION );
	wp_enqueue_style( 'sln-seo-hub', SLN_THEME_URI . '/assets/css/seo-hub.css', array( 'sln-ppc-subpage', 'sln-home-trust' ), filemtime( SLN_THEME_DIR . '/assets/css/seo-hub.css' ) );
	wp_enqueue_script( 'sln-seo-hub', SLN_THEME_URI . '/assets/js/seo-hub.js', array(), filemtime( SLN_THEME_DIR . '/assets/js/seo-hub.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'sln_seo_hub_assets', 30 );

/**
 * Section heading: dark text, then the blue part.
 *
 * @param string $id     Heading id.
 * @param string $main   First part.
 * @param string $accent Highlighted part.
 */
function sln_seo_hub_heading( $id, $main, $accent = '' ) {
	printf(
		'<h2 id="%1$s" class="sh-title">%2$s%3$s</h2>',
		esc_attr( $id ),
		esc_html( $main ),
		'' !== $accent ? ' <span class="sh-accent">' . esc_html( $accent ) . '</span>' : ''
	);
}

/**
 * The nine SEO services. "mock" picks the small illustration.
 *
 * @return array[]
 */
function sln_seo_hub_services() {
	return array(
		array(
			'title' => 'Technical SEO',
			'text'  => array( 'Build a reliable foundation for your website. We identify and resolve issues related to website crawling, indexing, broken links, page speed, mobile usability, website architecture and structured data.' ),
			'url'   => '/seo-services/technical-seo/',
			'mock'  => 'checks',
			'rows'  => array( 'Crawling and indexing', 'Broken links', 'Page speed', 'Mobile usability', 'Structured data' ),
		),
		array(
			'title' => 'On-Page SEO',
			'text'  => array( 'Make your website more relevant to customer searches. We optimize service pages, product pages, metadata, headings, internal links and website content around your audience\'s needs and search behavior.' ),
			'url'   => '',
			'mock'  => 'serp',
			'rows'  => array(),
		),
		array(
			'title' => 'Off-Page SEO',
			'text'  => array( 'Strengthen your business\'s online authority through relevant backlinks, credible brand mentions, industry publications and digital partnerships.', 'Our focus is on building lasting credibility rather than acquiring links simply to increase their number.' ),
			'url'   => '/seo-services/link-building/',
			'link'  => 'Explore link building',
			'mock'  => 'links',
			'rows'  => array( 'Backlinks', 'Brand mentions', 'Publications', 'Partnerships' ),
		),
		array(
			'title' => 'Local SEO',
			'text'  => array( 'Reach customers searching for products and services in your area.', 'We optimize Google Business Profiles, business listings, local landing pages, service area information and other relevant local search signals.' ),
			'url'   => '/seo-services/local-seo/',
			'mock'  => 'map',
			'rows'  => array(),
		),
		array(
			'title' => 'AI SEO — GEO & AEO',
			'text'  => array( 'Prepare your business for discovery through AI-powered search.', 'Our approach combines Generative Engine Optimization (GEO), Answer Engine Optimization (AEO), structured business information and brand authority development to improve your opportunities for AI citations and recommendations.' ),
			'url'   => '/ai-seo-services/',
			'link'  => 'Explore AI SEO',
			'mock'  => 'chat',
			'rows'  => array(),
		),
		array(
			'title' => 'E-commerce SEO',
			'text'  => array( 'Help customers discover the products you sell.', 'We optimize product pages, category pages, store navigation, product information and internal linking to support search visibility and the shopping experience.' ),
			'url'   => '/seo-services/ecommerce-seo/',
			'mock'  => 'shop',
			'rows'  => array(),
		),
		array(
			'title' => 'Enterprise SEO',
			'text'  => array( 'Manage the search challenges of larger websites, multiple locations and extensive product or service portfolios through structured optimization, technical analysis and coordinated content strategies.' ),
			'url'   => '',
			'mock'  => 'tree',
			'rows'  => array( 'Locations', 'Products', 'Services' ),
		),
		array(
			'title' => 'SEO Content Strategy',
			'text'  => array( 'Develop content around the questions customers ask at each stage of their buying journey.', 'We identify content gaps, relevant topics, commercial search opportunities and ways to strengthen your website\'s subject expertise.' ),
			'url'   => '',
			'mock'  => 'checks',
			'rows'  => array( 'Customer questions', 'Content gaps', 'Relevant topics', 'Commercial searches' ),
		),
		array(
			'title' => 'SEO Auditing',
			'text'  => array( 'Understand what is limiting your website\'s performance.', 'Our audits examine technical SEO, content, backlinks, local search, competitors, user experience and AI visibility to identify and prioritize improvement opportunities.' ),
			'url'   => '/seo-services/seo-audit/',
			'link'  => 'Explore SEO audits',
			'mock'  => 'checks',
			'rows'  => array( 'Technical SEO', 'Content', 'Backlinks', 'Local search', 'AI visibility' ),
		),
	);
}

/**
 * The four-layer framework.
 *
 * @return array[]
 */
function sln_seo_hub_layers() {
	return array(
		array( 'title' => 'Human Experience', 'lead' => 'Help people understand, trust and choose your business.', 'items' => array( 'Website design and usability', 'Brand identity and messaging', 'Customer journey optimization', 'Trust signals and social proof', 'Conversion rate optimization' ) ),
		array( 'title' => 'Search Engine Experience', 'lead' => 'Help search engines discover and understand your business.', 'items' => array( 'Technical SEO', 'Crawling and indexing', 'Keyword and search intent strategy', 'Content and topical authority', 'Structured data and internal linking', 'Backlinks and local search optimization' ) ),
		array( 'title' => 'AI Information Experience', 'lead' => 'Make your business information accessible and reliable for AI systems.', 'items' => array( 'Generative Engine Optimization', 'Answer Engine Optimization', 'Brand entity development', 'Structured business knowledge', 'AI-readable content', 'AI visibility and citation monitoring' ) ),
		array( 'title' => 'AI Action Experience', 'lead' => 'Prepare your business for AI-assisted customer actions.', 'items' => array( 'Product and service discovery', 'Product comparisons', 'Appointment scheduling', 'Quote requests', 'Ordering and purchasing', 'Supported AI agent integrations' ) ),
	);
}

/**
 * Client work deck. Results come from the published case study, so a client
 * without one is left out (Columbus Flooring City was in the owner's copy).
 *
 * @return array[]
 */
function sln_seo_hub_cases() {
	$cases = array(
		array( 'slug' => 'novamed-urgent-care', 'metric' => 'Booking page clicks', 'name' => 'NovaMed Urgent Care', 'text' => 'Healthcare SEO, local search optimization, content development and Google Business Profile management.' ),
		array( 'slug' => 'cabinets-mke', 'metric' => 'Organic keywords', 'name' => 'Cabinets MKE', 'text' => 'SEO and local SEO for a kitchen cabinet, countertop and remodeling company in Brookfield, Wisconsin.' ),
		array( 'slug' => 'arynova-aesthetics', 'metric' => 'Calls from Google Business Profile', 'name' => 'Arynova Aesthetics', 'text' => 'Local search strategy, aesthetic treatment content, online visibility and brand presence development.' ),
		array( 'slug' => 'usa-marble-and-granite', 'metric' => "Tracked keywords in Google's top 3", 'name' => 'USA Marble and Granite', 'text' => 'SEO, local SEO and design for a countertop fabricator in Fairfax, Virginia.' ),
		array( 'slug' => 'south-shore-dentistry', 'metric' => 'Appointment requests from the website', 'name' => 'South Shore Dentistry', 'text' => 'SEO, local SEO and a new website for a family and implant dental practice in Cudahy, Wisconsin.' ),
	);
	$out   = array();

	foreach ( $cases as $case ) {
		$post = defined( 'SLN_CASE_STUDY_POST_TYPE' ) ? get_page_by_path( $case['slug'], OBJECT, SLN_CASE_STUDY_POST_TYPE ) : null;

		// Only published case studies with a screenshot and the named result.
		if ( ! $post instanceof WP_Post || 'publish' !== $post->post_status || ! function_exists( 'sln_get_case_study_data' ) ) {
			continue;
		}

		$data         = sln_get_case_study_data( $post->ID );
		$case['url']  = get_permalink( $post );
		$case['shot'] = $data['hero_image'] ? (string) wp_get_attachment_image_url( (int) $data['hero_image'], 'medium_large' ) : '';

		foreach ( (array) $data['results'] as $row ) {
			if ( ( $row['label'] ?? '' ) === $case['metric'] && ! empty( $row['after'] ) && $case['shot'] ) {
				$case['result'] = $row;
				$out[]          = $case;
				break;
			}
		}
	}

	return $out;
}

/**
 * Industries: name => drawing (48 x 48 line icon, static markup).
 *
 * @return array<string, string>
 */
function sln_seo_hub_industries() {
	return array(
		'Healthcare'                  => '<path d="M24 41S6 31 6 18.5A9.5 9.5 0 0 1 24 14a9.5 9.5 0 0 1 18 4.5C42 31 24 41 24 41Z"/><path d="M10 24h8l3-6 5 12 3-6h9"/>',
		'Med Spas & Wellness'         => '<path d="M24 39c-6-5-9-11-9-17 0-6 4-11 9-15 5 4 9 9 9 15 0 6-3 12-9 17Z"/><path d="M24 39C14 40 6 34 5 22c4 0 7 1 10 3"/><path d="M24 39c10 1 18-5 19-17-4 0-7 1-10 3"/>',
		'Home Remodeling'             => '<path d="M5 24 24 7l19 17"/><path d="M10 20v21h28V20"/><path d="M19 41V29h10v12"/>',
		'Cabinets & Countertops'      => '<path d="M5 17h38"/><path d="M8 17v24h32V17"/><path d="M24 17v24"/><path d="M19 26v6"/><path d="M29 26v6"/><path d="M14 17v-5a4 4 0 0 1 8 0"/>',
		'Flooring & Home Improvement' => '<path d="M6 8h36v32H6Z"/><path d="M6 18.700h36"/><path d="M6 29.300h36"/><path d="M20 8v10.700"/><path d="M32 18.700v10.600"/><path d="M16 29.300V40"/>',
		'E-commerce & Retail'         => '<path d="M9 15h30l3 27H6Z"/><path d="M16 21v-7a8 8 0 0 1 16 0v7"/>',
		'Construction'                => '<path d="M6 35a18 18 0 0 1 36 0"/><path d="M3 35h42v5H3Z"/><path d="M19 27V13h10v14"/>',
		'Professional Services'       => '<path d="M5 15h38v25H5Z"/><path d="M17 15v-6h14v6"/><path d="M5 25c12 6 26 6 38 0"/><path d="M24 26v5"/>',
		'Local Businesses'            => '<path d="M9 7h30l5 11H4Z"/><path d="M4 18a5 5 0 0 0 10 0 5 5 0 0 0 10 0 5 5 0 0 0 10 0 5 5 0 0 0 10 0"/><path d="M8 24v17h32V24"/><path d="M20 41V30h8v11"/>',
	);
}

/**
 * Project schedule: the owner's SEO checklist (93 tasks, 23 Dec 2026) in the
 * order the work happens. 'from'/'to' are columns of the timeline below.
 *
 * @return array[]
 */
function sln_seo_hub_phases() {
	return array(
		array( 'name' => 'Set up and measure', 'when' => 'Week 1', 'from' => 1, 'to' => 1, 'checks' => array( 'Google Analytics and Search Console', 'Keyword rank tracking', 'Call, form and booking tracking', 'Google, Bing and Yelp listings claimed', 'Uptime monitoring' ), 'get' => 'Working tracking, with your starting numbers on record.' ),
		array( 'name' => 'Audit and plan', 'when' => 'Weeks 1–2', 'from' => 1, 'to' => 2, 'checks' => array( 'Keyword research and search intent', 'Competitor review', 'Pages competing for the same keyword', 'Duplicate and missing content', 'Pages Google is not indexing' ), 'get' => 'A prioritized plan that says what we fix first and why.' ),
		array( 'name' => 'Fix the website', 'when' => 'Weeks 2–4', 'from' => 2, 'to' => 3, 'checks' => array( 'Page speed, images and caching', 'Mobile layout', 'Broken links and redirect chains', 'Sitemap, robots.txt and HTTPS', 'Clear URLs, three clicks from home' ), 'get' => 'A list of every fix, with before and after checks.' ),
		array( 'name' => 'Improve pages and content', 'when' => 'Months 2–3', 'from' => 4, 'to' => 5, 'checks' => array( 'Titles, headings and descriptions', 'Pages that answer what customers ask', 'Content hubs and supporting articles', 'Links between related pages', 'Local business markup' ), 'get' => 'Updated pages and a content plan for the months ahead.' ),
		array( 'name' => 'Build authority', 'when' => 'Month 2 onwards', 'from' => 4, 'to' => 6, 'checks' => array( 'Links from relevant websites', 'Local and industry directories', 'Matching name, address and phone everywhere', 'Review requests and replies', 'Google Posts' ), 'get' => 'A record of the links and listings we build.' ),
		array( 'name' => 'Report and improve', 'when' => 'Ongoing', 'from' => 2, 'to' => 6, 'checks' => array( 'Reports on your package\'s schedule', 'Audit every month', 'Deeper audits every quarter and six months', 'Older content refreshed', 'Heatmaps to see where visitors stop' ), 'get' => 'Regular reports, and a closing report when the project ends.' ),
	);
}

/**
 * SEO tools with their logos. A tool without a logo file shows its name only,
 * so a missing file never breaks the page.
 *
 * @return array[]
 */
function sln_seo_hub_tools() {
	$tools = array(
		'Google Search Console'   => 'lead-analytics/google-search-console.webp',
		'Google Analytics'        => 'lead-analytics/google-analytics.webp',
		'Google Business Profile' => 'lead-analytics/google-business-profile.webp',
		'Semrush'                 => 'tools/semrush.svg',
		'Ahrefs'                  => 'tools/ahrefs.svg',
		'Screaming Frog'          => 'tools/screaming-frog.png',
		'BrightLocal'             => 'tools/brightlocal.png',
		'Yext'                    => 'tools/yext.png',
		'CallRail'                => 'tools/callrail.png',
		'GoHighLevel'             => 'lead-analytics/gohighlevel.webp',
	);
	$out   = array();

	foreach ( $tools as $name => $file ) {
		$out[] = array(
			'name' => $name,
			'logo' => file_exists( SLN_THEME_DIR . '/assets/images/' . $file ) ? SLN_THEME_URI . '/assets/images/' . $file : '',
		);
	}

	return $out;
}

/**
 * Main button: the homepage component (inc/template-tags.php, buttons.css).
 *
 * @param string $text Label.
 * @param string $url  Link.
 */
function sln_seo_hub_button( $text, $url ) {
	if ( function_exists( 'sln_render_cta_button' ) ) {
		sln_render_cta_button( array( 'text' => $text, 'url' => $url, 'variant' => 'secondary', 'class' => 'sh-cta' ) );
	}
}

/**
 * Packages. Growth targets are campaign objectives, not results: always show
 * them with the note under the cards.
 *
 * @return array[]
 */
function sln_seo_hub_packages() {
	return array(
		array( 'name' => 'Managed Growth', 'tag' => 'Establish. Improve. Grow.', 'pre' => '', 'price' => '$799', 'per' => 'per month', 'target' => '5–10%', 'from' => 5, 'to' => 10, 'term' => '6-month plan', 'items' => array( 'Essential marketing management', 'SEO and website optimization', 'Lead tracking', 'Brand development', 'Monthly reporting' ), 'best' => 'Best for sustainable growth.' ),
		array( 'name' => 'Aggressive Growth', 'tag' => 'Accelerate. Compete. Expand.', 'pre' => 'Custom pricing', 'price' => '$1,000–$2,000', 'per' => 'per month', 'talk' => 'Let\'s discuss what\'s included', 'target' => '15–20%', 'from' => 15, 'to' => 20, 'term' => '', 'items' => array( 'Expanded SEO and AI SEO', 'Multichannel marketing', 'CRM automation', 'Advanced sales funnels', 'Conversion optimization' ), 'best' => 'Best for growth acceleration.' ),
		array( 'name' => 'Market Expansion', 'tag' => 'Expand. Compete. Lead.', 'pre' => '', 'price' => '$3,000–$5,000', 'per' => 'per month', 'target' => '25–40%', 'from' => 25, 'to' => 40, 'term' => '', 'items' => array( 'Intensive marketing management', 'Advanced search strategies', 'Multichannel campaigns', 'Brand authority development', 'Sales infrastructure management' ), 'best' => 'Best for ambitious expansion.' ),
	);
}

/**
 * FAQ, also printed as FAQPage schema (inc/ppc-subpages.php).
 *
 * @return array<int, array{question: string, answer: string}>
 */
function sln_seo_hub_faq() {
	$items = array(
		'What are SEO services?' => 'SEO services help improve a website\'s visibility in relevant search results through technical optimization, useful content, keyword strategy, link building and other search-related improvements.',
		'How long does SEO take to show results?' => 'SEO results vary depending on competition, the website\'s existing condition and the work required. Some improvements may appear earlier, while wider growth often requires ongoing work over several months.',
		'How much do your SEO services cost?' => 'Standalone SEO pricing depends on your website, competition and requirements. Our proposed full digital marketing packages range from $799 to $5,000 per month.',
		'Do you offer AI SEO services?' => 'Yes. Our SEO approach includes GEO, AEO, structured business information, brand authority and AI visibility monitoring.',
		'Can you manage our entire digital marketing strategy?' => 'Yes. We can develop a marketing management plan covering SEO, website management, advertising, content, CRM, funnels, email and other agreed marketing activities.',
		'Do I need Google Ads if I already invest in SEO?' => 'Not necessarily. SEO and paid advertising serve different purposes. The right combination depends on your market, budget, competition and customer acquisition goals.',
		'Do you guarantee business growth or first-page rankings?' => 'No. We establish growth targets based on your business circumstances, but search rankings and revenue depend on multiple factors. We focus on transparent execution and measurable progress.',
		'Can you track the leads generated through marketing?' => 'Yes. Where suitable tracking systems are implemented, we can monitor phone calls, website inquiries, bookings and other customer actions.',
		'Can I purchase standalone SEO services?' => 'Yes. Businesses can discuss their specific SEO requirements without necessarily choosing a full digital marketing management package.',
		'How do we get started?' => 'We begin by understanding your business and evaluating your current digital presence. We then discuss opportunities and recommend an approach based on your objectives.',
	);
	$out = array();

	foreach ( $items as $q => $a ) {
		$out[] = array( 'question' => $q, 'answer' => $a );
	}

	return $out;
}

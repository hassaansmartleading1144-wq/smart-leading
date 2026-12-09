<?php
/**
 * SEO sub-pages on the redesigned (PPC sub-page) layout.
 *
 * SEO service pages that move onto the approved PPC sub-page design are
 * regular children of the main SEO page (/seo-services/) that use the
 * PPC & Google Ads template with the v2 flag. Their copy lives in post meta
 * (same keys as the PPC sub-pages), seeded from sln_seo_v2_definitions().
 *
 * - Pages → SEO Redesign: creates or refreshes each page from this file.
 * - 301 redirects from the old Local SEO URLs.
 *
 * Copy source: work/seo/<slug>/03-content.md. Facts: project-context/business-facts.md.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a page is an SEO page on the redesigned layout
 * (v2 PPC template, child of the main SEO page).
 *
 * @param int|null $post_id Optional post ID.
 * @return bool
 */
function sln_seo_v2_is_page( $post_id = null ) {
	if ( ! function_exists( 'sln_ppc_new_design' ) || ! function_exists( 'sln_seo_subpages_hub' ) ) {
		return false;
	}

	$post_id = sln_ppc_resolve_post_id( $post_id );
	$post    = $post_id ? get_post( $post_id ) : null;
	$hub     = sln_seo_subpages_hub();

	if ( ! $post instanceof WP_Post || ! $hub || ! sln_ppc_new_design( $post_id ) ) {
		return false;
	}

	// The hub itself, or one of its children.
	return (int) $post->ID === (int) $hub->ID || (int) $post->post_parent === (int) $hub->ID;
}

/**
 * Whether the current (or given) page is the main SEO page on the new layout.
 *
 * @param int|null $post_id Optional post ID.
 * @return bool
 */
function sln_seo_v2_is_hub( $post_id = null ) {
	return 'seo-services' === sln_seo_v2_slug( $post_id );
}

/**
 * Slug of the current redesigned SEO page, or ''.
 *
 * @param int|null $post_id Optional post ID.
 * @return string
 */
function sln_seo_v2_slug( $post_id = null ) {
	if ( ! sln_seo_v2_is_page( $post_id ) ) {
		return '';
	}

	return (string) get_post_field( 'post_name', sln_ppc_resolve_post_id( $post_id ) );
}

/**
 * Page definitions.
 *
 * @return array<int, array{slug: string, title: string, menu_order: int, meta: array<string, mixed>}>
 */
function sln_seo_v2_definitions() {
	require_once SLN_THEME_DIR . '/inc/ppc-subpages-content.php';

	$audit = '#contact';

	return array(
		// The main SEO page itself (work/seo/hub/03-content.md, approved 2 Dec 2026).
		array(
			'slug'       => 'seo-services',
			'hub'        => true,
			'title'      => 'SEO Services',
			'menu_order' => 0,
			'meta'       => array_merge(
				sln_ppc_subpage_hidden_sections(),
				array(
					'_sln_seo_title'       => 'SEO Services That Bring Leads, Not Just Traffic | Smart Leading',
					'_sln_focus_keyword'   => 'seo services',
					'_sln_seo_description' => 'SEO services for growing businesses: technical SEO, content, links, local and AI search, with every call and form tracked. Get your free SEO proposal today.',
					'_sln_service_type'    => 'Search Engine Optimization',

					SLN_PPC_HERO_META => array(
						'small_heading'             => '',
						'main_heading'              => 'SEO Services That Turn',
						'highlighted_text'          => 'Searches Into Leads.',
						'description'               => 'Your customers are searching on Google and AI search right now. Our SEO services help them find you, trust you and get in touch, then show you every call and form that search brings in.',
						'primary_button_text'       => 'Get My Free SEO Proposal',
						'primary_button_url'        => $audit,
						'secondary_button_text'     => 'See how SEO works',
						'secondary_button_url'      => '#approach',
						'search_label'              => 'When customers search, your business shows up',
						'search_result_ad_label'    => 'Top result',
						'search_result_url'         => 'yourbusiness.com',
						'search_result_title'       => 'Your Business · The Service They Searched For',
						'search_result_description' => 'Clear answers, real reviews and an easy way to call or book.',
						'dashboard_title'           => 'Why Businesses Choose Our SEO',
						'chart_label'               => '',
						'live_label'                => 'SINCE 2018',
						'active'                    => true,
					),
					SLN_PPC_HERO_SEARCH_QUERIES_META => sln_ppc_subpage_rows(
						array(
							array( 'query' => 'dentist near me' ),
							array( 'query' => 'kitchen remodel quotes' ),
							array( 'query' => 'best solar installer' ),
							array( 'query' => 'deep cleaning service' ),
							array( 'query' => 'meal delivery near me' ),
						)
					),
					SLN_PPC_KEYWORD_MARQUEE_META => sln_ppc_subpage_rows(
						array(
							array( 'keyword' => 'dentist near me', 'icon_text' => '⌕' ),
							array( 'keyword' => 'kitchen remodel quotes', 'icon_text' => '⌕' ),
							array( 'keyword' => 'best solar installer', 'icon_text' => '⌕' ),
							array( 'keyword' => 'deep cleaning service', 'icon_text' => '⌕' ),
							array( 'keyword' => 'buy online with free shipping', 'icon_text' => '⌕' ),
							array( 'keyword' => 'emergency plumber open now', 'icon_text' => '⌕' ),
							array( 'keyword' => 'meal delivery near me', 'icon_text' => '⌕' ),
							array( 'keyword' => 'bathroom renovation in my area', 'icon_text' => '⌕' ),
						)
					),

					SLN_PPC_REALITY_SECTION_META => array(
						'small_heading'    => 'The Problem',
						'main_heading'     => 'Where Your SEO',
						'highlighted_text' => 'Stops Bringing Leads.',
						'description'      => 'Most businesses don\'t have one big SEO problem. They have small breaks at each step between a search and an enquiry. Here\'s where they usually happen.',
						'bottom_note'      => 'If even one of these sounds familiar, <b>a free SEO proposal will show you where the leads are slipping away.</b>',
						'active'           => true,
					),
					SLN_PPC_REALITY_CHALLENGES_META => sln_ppc_subpage_rows(
						array(
							array( 'icon_text' => 'search', 'stage' => 'Search', 'stage_icon' => 'search', 'title' => 'Not on Page One', 'description' => 'Customers search for what you sell and see your competitors first. Page two gets almost no clicks, so they never reach you.' ),
							array( 'icon_text' => 'gauge', 'stage' => 'Website', 'stage_icon' => 'layout', 'title' => 'A Site Google Can\'t Read', 'description' => 'Slow pages, broken links and pages Google can\'t index hold you back, no matter how good your content is.' ),
							array( 'icon_text' => 'file-question', 'stage' => 'Content', 'stage_icon' => 'list-check', 'title' => 'Pages That Don\'t Answer', 'description' => 'Your pages talk about your business, but not about the questions customers type. Google sends them to the sites that answer.' ),
							array( 'icon_text' => 'link', 'stage' => 'Trust', 'stage_icon' => 'link', 'title' => 'No Links, No Authority', 'description' => 'Few other websites mention or link to you, so Google has no reason to rank you above businesses that have earned that trust.' ),
							array( 'icon_text' => 'sparkles', 'stage' => 'AI Search', 'stage_icon' => 'sparkles', 'title' => 'Missing From AI Answers', 'description' => 'Customers now ask ChatGPT and Google\'s AI Overviews. If your business details and answers aren\'t clear, AI tools leave you out.' ),
							array( 'icon_text' => 'eye-off', 'stage' => 'Results', 'stage_icon' => 'line-chart', 'title' => 'Traffic, But No Leads', 'description' => 'Reports show rankings and visits, but nobody can tell you which searches turned into calls, forms or sales.' ),
						)
					),

					SLN_PPC_APPROACH_SECTION_META => array(
						'small_heading'    => 'How It Works',
						'main_heading'     => 'How Our',
						'highlighted_text' => 'SEO Marketing Works.',
						'description'      => 'Good SEO marketing services follow the path your customer takes, from the search to the enquiry. Here\'s what we work on at each step.',
						'active'           => true,
					),
					SLN_PPC_APPROACH_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'problem' => 'Research your customers', 'solution' => 'We learn who buys from you and what they type into Google and AI search, then map those searches to <b>the pages that should win them</b>.' ),
							array( 'problem' => 'Fix the foundations', 'solution' => 'We fix speed, mobile issues, broken links, indexing and structured data, so <b>Google can read every page that matters</b>.' ),
							array( 'problem' => 'Optimize every page', 'solution' => '<b>On-page SEO</b>: titles, headings, internal links and content shaped around one clear search per page.' ),
							array( 'problem' => 'Build trust and links', 'solution' => 'We earn links and mentions from <b>relevant, real websites</b> in your industry and area. No link farms, no paid spam.' ),
							array( 'problem' => 'Show up locally and in AI', 'solution' => 'We keep your Google Business Profile and business details consistent, and structure answers so <b>AI tools can quote you</b>.' ),
							array( 'problem' => 'Track every lead', 'solution' => 'Every call and form is <b>tracked back to the search and page</b> it came from, so you see what SEO is really worth.' ),
						)
					),

					SLN_PPC_TRUTH_SECTION_META => array(
						'statement'        => 'What Are SEO Services?',
						'highlighted_text' => 'And Why They Matter.',
						'body'             => '<b>What are SEO services?</b> SEO (search engine optimization) services are the work of helping your website show up when people search for what you offer, without paying for each click. That covers fixing your website so Google can read it, writing pages that answer customers\' questions, earning links and mentions from other sites, and keeping your business details correct on Google, maps and AI search.',
						'more'             => '<b>Why SEO matters for a growing business:</b> most people start with a search before they call, book or buy. Organic SEO services win you those visits without a cost per click, and the pages you build keep working month after month. Paid ads stop the day the budget stops; good SEO keeps bringing leads.<br><br><b>What Google looks at:</b> Google ranks pages it can crawl easily, that answer the search well, and that other trusted sites point to. Today it also looks at whether your business information is consistent everywhere, because AI answers pull from the same signals. That\'s why we treat technical SEO, content, links, local and AI search as one plan, not separate jobs.',
						'quote'            => 'Rankings were never the goal.',
						'quote_highlight'  => 'Leads are.',
						'attribution'      => '',
						'button_text'      => 'Get My Free SEO Proposal',
						'button_url'       => $audit,
						'active'           => true,
					),

					SLN_PPC_WHY_SECTION_META => array(
						'small_heading'    => 'Why SLS',
						'main_heading'     => 'An SEO Agency That',
						'highlighted_text' => 'Reports Leads.',
						'description'      => 'Looking for the best SEO company for your business? Smart Leading Solutions LLC has worked with businesses in the USA and Australia since 2018. Compare how most agencies work with how we do.',
						'left_heading'     => 'Typical Agency',
						'right_heading'    => 'Smart Leading Solutions',
						'active'           => true,
					),
					SLN_PPC_WHY_COMPARISON_META => sln_ppc_subpage_rows(
						array(
							array( 'typical' => 'Promises "#1 on Google"', 'sls' => 'Nobody can guarantee #1, so we don\'t. We promise <b>clear work and honest reporting</b>' ),
							array( 'typical' => 'Reports full of rankings', 'sls' => 'The calls, forms and sales from search, <b>by source in Lead Analytics</b>' ),
							array( 'typical' => 'Priced for big brands', 'sls' => '<b>Affordable SEO services</b> scoped to your budget and goals, not a one-size package' ),
							array( 'typical' => 'Keeps the work in their accounts', 'sls' => '<b>You own everything</b>: your site, content, profile and data' ),
							array( 'typical' => 'Risky links that can get you penalized', 'sls' => '<b>Only real, relevant links</b>. No link farms, no paid spam' ),
						)
					),
					SLN_PPC_WHY_BADGES_META => array( array( 'active' => false ) ),

					SLN_PPC_SERVICES_SECTION_META => array(
						'small_heading'    => 'What\'s Included',
						'main_heading'     => 'What\'s Included in',
						'highlighted_text' => 'Our Monthly SEO.',
						'description'      => 'People often ask what is included in SEO services. With us, the monthly work covers the whole journey, not just rankings. Need help with the website itself? Our <a href="' . esc_url( home_url( '/web-development-services/' ) ) . '">web development</a> team can build or fix it.',
						'active'           => true,
					),
					SLN_PPC_SERVICES_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'icon_key' => 'search', 'icon_text' => '⌕', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Keyword and Persona Research', 'description' => 'We find the searches your buyers use and group them by the page that should rank for each one.' ),
							array( 'icon_key' => 'cro', 'icon_text' => '▣', 'icon_style' => 'blue', 'tag' => '', 'title' => 'On-Page SEO', 'description' => 'Titles, meta descriptions, headings, images and internal links tuned on every key page.' ),
							array( 'icon_key' => 'list', 'icon_text' => '☰', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Content That Answers', 'description' => 'New and improved pages and articles written for real customer questions, in plain language.' ),
							array( 'icon_key' => 'data', 'icon_text' => '▤', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Technical SEO Fixes', 'description' => 'Speed, Core Web Vitals, indexing, redirects and schema checked and fixed. More on our <a href="' . esc_url( home_url( '/seo-services/technical-seo/' ) ) . '">technical SEO</a> service.' ),
							array( 'icon_key' => 'link', 'icon_text' => '∞', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Link Building', 'description' => 'Relevant links and mentions earned from trusted sites, reported one by one. See our <a href="' . esc_url( home_url( '/seo-services/link-building/' ) ) . '">link building services</a>.' ),
							array( 'icon_key' => 'pin', 'icon_text' => '●', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Local SEO', 'description' => 'Google Business Profile, listings and reviews for businesses that serve an area, through our <a href="' . esc_url( home_url( '/seo-services/local-seo/' ) ) . '">local SEO services</a>.' ),
							array( 'icon_key' => 'ai', 'icon_text' => '★', 'icon_style' => 'blue', 'tag' => '', 'title' => 'AI Search Readiness', 'description' => 'Clear answers, consistent business details and structured data so AI tools can cite you.' ),
							array( 'icon_key' => 'report', 'icon_text' => '▦', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Monthly Lead Reporting', 'description' => 'A simple report showing calls, forms and sales from search, not just rankings.' ),
						)
					),

					SLN_PPC_PROCESS_SECTION_META => array(
						'small_heading'    => 'How It Starts',
						'main_heading'     => 'How Our SEO Company',
						'highlighted_text' => 'Gets You Started.',
						'description'      => 'Starting SEO with us is simple. Timing depends on your website, your market and the scope you agree.',
						'bottom_note'      => 'You always know what\'s being done, why it matters and which leads it brought in.',
						'goal_title'       => 'Destination: more leads from search',
						'goal_text'        => 'Month after month, tracked by source.',
						'active'           => true,
					),
					SLN_PPC_PROCESS_STEPS_META => sln_ppc_subpage_rows(
						array(
							array( 'number' => '01', 'title' => 'Share Your Website', 'bullets' => array( 'Your business and customers', 'The enquiries that matter most', 'Your goals' ), 'outcome' => 'We understand what a good lead looks like for you' ),
							array( 'number' => '02', 'title' => 'Free SEO Proposal', 'bullets' => array( 'Website review', 'Search presence check', 'Competitor check' ), 'outcome' => 'A clear plan with what to fix first' ),
							array( 'number' => '03', 'title' => 'Fix and Build', 'bullets' => array( 'Technical foundations first', 'Pages, links and listings', 'Agreed scope only' ), 'outcome' => 'Your site becomes easier to find and trust' ),
							array( 'number' => '04', 'title' => 'Track and Grow', 'bullets' => array( 'Leads tracked by source', 'Monthly report', 'Next priorities agreed' ), 'outcome' => 'You see what search brings in and where to grow next' ),
						)
					),

					SLN_PPC_MID_CTA_META => array(
						'heading'     => 'Not Sure Where Your SEO Stands?',
						'description' => 'Send us your website. We\'ll show you what\'s working, what\'s holding you back and what to fix first.',
						'note'        => 'Free, with no obligation.',
						'areas'       => array( 'Technical health', 'Keyword opportunities', 'Content gaps', 'Links and local presence' ),
						'button_text' => 'Get My Free SEO Proposal',
						'button_url'  => $audit,
						'active'      => true,
					),

					SLN_PPC_INDUSTRIES_SECTION_META => array(
						'small_heading'    => 'Industries',
						'main_heading'     => 'SEO for',
						'highlighted_text' => 'Service Businesses.',
						'description'      => 'We help small and growing businesses across these industries. Pick yours to see what SEO looks like for you.',
						'active'           => true,
					),
					SLN_PPC_INDUSTRIES_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'icon_text' => 'tooth', 'title' => 'Dentists', 'description' => 'Dental SEO services that help new patients find your practice and book.', 'query' => 'dentist near me', 'business' => 'Your Dental Clinic', 'category' => 'Dentist', 'lead' => 'New patient booking' ),
							array( 'icon_text' => 'chef-hat', 'title' => 'Kitchen Businesses', 'description' => 'Rank for remodel and design searches in the areas you serve.', 'query' => 'kitchen remodel near me', 'business' => 'Your Kitchen Co.', 'category' => 'Kitchen remodeler', 'lead' => 'New quote request' ),
							array( 'icon_text' => 'hammer', 'title' => 'Home Improvement', 'description' => 'Home services SEO for the jobs people search for every day.', 'query' => 'bathroom renovation quotes', 'business' => 'Your Home Pros', 'category' => 'Contractor', 'lead' => 'Call for a quote' ),
							array( 'icon_text' => 'zap', 'title' => 'Energy', 'description' => 'Reach homeowners comparing solar and energy installers.', 'query' => 'solar installer near me', 'business' => 'Your Solar Co.', 'category' => 'Solar energy company', 'lead' => 'Site visit request' ),
							array( 'icon_text' => 'sparkles', 'title' => 'Cleaning', 'description' => 'Get found for regular and one-off cleaning jobs.', 'query' => 'house cleaning service', 'business' => 'Your Cleaning Co.', 'category' => 'House cleaning service', 'lead' => 'Booking enquiry' ),
							array( 'icon_text' => 'utensils', 'title' => 'Meal Delivery', 'description' => 'Show up when hungry customers search nearby.', 'query' => 'meal delivery near me', 'business' => 'Your Meal Co.', 'category' => 'Meal delivery service', 'lead' => 'Online order' ),
						)
					),

					SLN_PPC_FAQ_SECTION_META => array(
						'small_heading'    => 'Common Questions',
						'main_heading'     => 'SEO Services Questions,',
						'highlighted_text' => 'Answered.',
						'description'      => 'Straight answers to the questions business owners ask most before choosing an SEO company.',
						'active'           => true,
					),
					// Tab 1 = first 7 (About our SEO services), tab 2 = last 5 (About SEO): sln_ppc_faq_groups().
					SLN_PPC_FAQ_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'question' => 'What are SEO services?', 'answer' => 'SEO services help your website show up in Google and AI search for the things your customers look for, without paying per click. They cover technical fixes, on-page SEO, content, links, local listings and reporting.' ),
							array( 'question' => 'What is included in your SEO services?', 'answer' => 'Keyword and persona research, on-page SEO, content, technical fixes, link building, local SEO where it fits, AI search readiness and a monthly report showing the leads search brings in.' ),
							array( 'question' => 'How much do SEO services cost?', 'answer' => 'It depends on your site, your market and how competitive your searches are. We scope SEO to your budget and goals, and you\'ll see the price in your free proposal before you commit to anything.' ),
							array( 'question' => 'Do you work with small businesses?', 'answer' => 'Yes. Most of our clients are small and growing businesses. Our SEO services for small business focus on the searches that bring calls and enquiries, not vanity keywords.' ),
							array( 'question' => 'Who owns the website, content and accounts?', 'answer' => 'You do. Everything we create or set up belongs to your business, and we hand it all over if you ever leave.' ),
							array( 'question' => 'How do you report SEO results?', 'answer' => 'Every month you get a clear report with calls, forms and sales from search, tracked by source in Lead Analytics, alongside rankings and traffic.' ),
							array( 'question' => 'Do you work outside the USA?', 'answer' => 'Yes. We work with clients in the USA and Australia, including international SEO for businesses selling in both.' ),
							array( 'question' => 'How long does SEO take to work?', 'answer' => 'Technical fixes and quick wins can show early, but SEO builds over months. Most businesses see steady growth across the first 3 to 6 months, depending on the site and competition.' ),
							array( 'question' => 'Are SEO services worth it?', 'answer' => 'For most businesses, yes. Leads from SEO don\'t cost per click, and the pages keep working long after they\'re built. The key is tracking leads, not just rankings, so you can see the return.' ),
							array( 'question' => 'What is organic SEO?', 'answer' => 'Organic SEO is earning your place in the normal (unpaid) search results, rather than paying for ad spots above them.' ),
							array( 'question' => 'What\'s the difference between SEO and PPC?', 'answer' => 'PPC brings leads from day one but stops when the budget does. SEO takes longer but keeps bringing leads without a cost per click. Many businesses use both.' ),
							array( 'question' => 'Does SEO help with AI search like ChatGPT?', 'answer' => 'Yes. AI tools draw on the same signals: clear answers, consistent business details and trusted sites. Our AI SEO service focuses on this directly.' ),
						)
					),

					// The request form is the closing section on this page.
					SLN_PPC_FINAL_CTA_META => array( 'active' => false ),
				)
			),
		),
		array(
			'slug'       => 'local-seo',
			'title'      => 'Local SEO Services',
			'menu_order' => 1,
			'meta'       => array_merge(
				sln_ppc_subpage_hidden_sections(),
				array(
					'_sln_seo_title'       => 'Local SEO Services That Bring Nearby Calls | Smart Leading',
					'_sln_focus_keyword'   => 'local seo services',
					'_sln_seo_description' => 'Local SEO services for businesses that want more calls, quotes and bookings from nearby customers. Every lead tracked. Get your free Local SEO audit today.',
					'_sln_service_type'    => 'Local SEO',

					SLN_PPC_HERO_META => array(
						'small_heading'             => '',
						'main_heading'              => 'Local SEO Services That Turn',
						'highlighted_text'          => 'Nearby Searches Into Customers.',
						'description'               => 'When someone nearby searches for what you do, they should find you, trust you and call you. Our local SEO services connect your Google Business Profile, your website, your reviews and your listings, then track every call and form they bring in.',
						'primary_button_text'       => 'Get My Free Local SEO Audit',
						'primary_button_url'        => $audit,
						'secondary_button_text'     => 'See how local SEO works',
						'secondary_button_url'      => '#approach',
						'search_label'              => 'When nearby customers search, your business shows up',
						'search_result_ad_label'    => 'Map',
						'search_result_url'         => 'Open now · Serves your area',
						'search_result_title'       => 'Your Business · ★★★★★',
						'search_result_description' => 'Call · Directions · Website · Book online',
						'dashboard_title'           => 'Why Local Businesses Choose Us',
						'chart_label'               => '',
						'live_label'                => 'SINCE 2018',
						'active'                    => true,
					),
					SLN_PPC_HERO_SEARCH_QUERIES_META => sln_ppc_subpage_rows(
						array(
							array( 'query' => 'dentist near me' ),
							array( 'query' => 'kitchen remodel near me' ),
							array( 'query' => 'house cleaning service' ),
							array( 'query' => 'solar installer near me' ),
							array( 'query' => 'bathroom renovation quotes' ),
						)
					),
					SLN_PPC_KEYWORD_MARQUEE_META => sln_ppc_subpage_rows(
						array(
							array( 'keyword' => 'dentist near me', 'icon_text' => '⌕' ),
							array( 'keyword' => 'kitchen remodel near me', 'icon_text' => '⌕' ),
							array( 'keyword' => 'house cleaning service', 'icon_text' => '⌕' ),
							array( 'keyword' => 'solar installer near me', 'icon_text' => '⌕' ),
							array( 'keyword' => 'emergency plumber open now', 'icon_text' => '⌕' ),
							array( 'keyword' => 'bathroom renovation quotes', 'icon_text' => '⌕' ),
							array( 'keyword' => 'meal delivery near me', 'icon_text' => '⌕' ),
							array( 'keyword' => 'best roofer in town', 'icon_text' => '⌕' ),
						)
					),

					SLN_PPC_REALITY_SECTION_META => array(
						'small_heading'    => 'The Problem',
						'main_heading'     => 'Where Your Local Customer',
						'highlighted_text' => 'Journey Breaks Down.',
						'description'      => 'Most local businesses don\'t have one big SEO problem. They have several small ones, each costing a few calls a month. These are the six we see most.',
						'bottom_note'      => 'If even one of these sounds familiar, <b>a free Local SEO audit will show you where the calls are slipping away.</b>',
						'active'           => true,
					),
					SLN_PPC_REALITY_CHALLENGES_META => sln_ppc_subpage_rows(
						array(
							array( 'icon_text' => 'map-pin-off', 'stage' => 'Search', 'stage_icon' => 'search', 'title' => 'Missing From the Map Pack', 'description' => 'Competitors show in the top three map results for your main services. You show further down, or not at all.', 'impact' => 'LOST CALLS' ),
							array( 'icon_text' => 'layout', 'stage' => 'Profile', 'stage_icon' => 'store', 'title' => 'A Half-Finished Profile', 'description' => 'Wrong categories, missing services, old photos or hours that don\'t match reality make Google less sure you\'re the right answer.', 'impact' => 'LESS VISIBLE' ),
							array( 'icon_text' => 'layers', 'stage' => 'Listings', 'stage_icon' => 'list-check', 'title' => 'Different Details Everywhere', 'description' => 'Your name, address or phone number reads differently across Google, Facebook, Yelp and directories. Customers and Google both notice.', 'impact' => 'LOST TRUST' ),
							array( 'icon_text' => 'star', 'stage' => 'Reviews', 'stage_icon' => 'star', 'title' => 'Too Few Recent Reviews', 'description' => 'A competitor with plenty of fresh reviews looks safer than you with a handful from years ago, even if your work is better.', 'impact' => 'FEWER CLICKS' ),
							array( 'icon_text' => 'phone-off', 'stage' => 'Website', 'stage_icon' => 'layout', 'title' => 'Website Visits, No Enquiries', 'description' => 'People land on your site but can\'t quickly see what you do, where you work or how to book.', 'impact' => 'NO LEADS' ),
							array( 'icon_text' => 'eye-off', 'stage' => 'Results', 'stage_icon' => 'line-chart', 'title' => 'No Idea What\'s Working', 'description' => 'Your reports show rankings and traffic. You want to know how many calls and quote requests came from search.', 'impact' => 'ZERO CLARITY' ),
						)
					),

					SLN_PPC_APPROACH_SECTION_META => array(
						'small_heading'    => 'How It Works',
						'main_heading'     => 'How Does',
						'highlighted_text' => 'Local SEO Work?',
						'description'      => 'Every local customer follows the same path. Our local SEO service works on each step, so nothing between the search and the enquiry is left to chance.',
						'active'           => true,
					),
					SLN_PPC_APPROACH_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'problem' => 'A customer types your service plus "near me" or a town name.', 'solution' => 'We find which local searches bring <b>buyers, not browsers</b>, and how your competitors show up for them.' ),
							array( 'problem' => 'Google shows three businesses on a map.', 'solution' => 'Your <b>Google Business Profile</b> decides whether you\'re one of them. We claim it and complete every part of it.' ),
							array( 'problem' => 'The customer compares star ratings and recent reviews.', 'solution' => 'A simple, guideline-friendly process brings in <b>more genuine Google reviews</b>, with replies that show you care.' ),
							array( 'problem' => 'Google cross-checks your details on other websites.', 'solution' => 'We submit your business to <b>100 local listings</b> and keep your name, address and phone consistent everywhere.' ),
							array( 'problem' => 'They tap through to your website to check you.', 'solution' => 'A <b>location page strategy</b> gives every service and area you cover a clear page, with click-to-call and quote forms.' ),
							array( 'problem' => 'They call, fill a form or book.', 'solution' => 'Every lead is <b>tracked by source in Lead Analytics</b>, so you see which work brings customers.' ),
						)
					),

					SLN_PPC_TRUTH_SECTION_META => array(
						// Persona-led heading (owner, 1 Dec 2026); "what is local seo" moves to the opening line.
						'statement'        => 'Nearby Customers Are Searching.',
						'highlighted_text' => 'Will They Find You First?',
						'body'             => '<b>What is local SEO?</b> It\'s the work of helping nearby customers find your business when they search for a service in their area. It covers your Google Business Profile, your website\'s service and location pages, your reviews and your listings across the web. The goal isn\'t just higher rankings. It\'s more calls, quote requests, bookings and visits.',
						'more'             => '<b>Why local SEO is important:</b> local searches come from people with a job that needs doing. Someone searching "emergency plumber" or "dentist near me" usually wants to call today. If you\'re not in the map results or the first few listings, that call goes to a competitor.<br><br><b>What Google looks at:</b> Google says local results depend mainly on <b>relevance</b> (how well you match the search), <b>distance</b> (how close you are, which no agency controls) and <b>prominence</b> (how well known and trusted you are, from reviews, links and mentions). No one can guarantee visibility for every search',

						'quote'            => 'Rankings were never the goal.',
						'quote_highlight'  => 'Calls are.',
						'attribution'      => '',
						'button_text'      => 'Get My Free Local SEO Audit',
						'button_url'       => $audit,
						'active'           => true,
					),

					SLN_PPC_WHY_SECTION_META => array(
						'small_heading'    => 'Why SLS',
						'main_heading'     => 'Why Business Owners Choose',
						'highlighted_text' => 'Our Local SEO Agency.',
						'description'      => 'You\'ve probably been sold local SEO before. Smart Leading Solutions LLC has worked with business owners in the USA and Australia since 2018. Here\'s what we do differently.',
						'left_heading'     => 'Typical Agency',
						'right_heading'    => 'Smart Leading Solutions',
						'active'           => true,
					),
					SLN_PPC_WHY_COMPARISON_META => sln_ppc_subpage_rows(
						array(
							array( 'typical' => 'Promises to get you to #1', 'sls' => 'No honest local SEO expert can promise a ranking. Distance alone rules it out. We promise <b>clear work and honest reporting</b>' ),
							array( 'typical' => 'Reports full of rankings', 'sls' => 'Calls, forms and bookings <b>by source in Lead Analytics</b>, next to the work that produced them' ),
							array( 'typical' => 'Year-long contracts before you see anything', 'sls' => 'A free audit, then a <b>3-month term</b>. Our clients see an average <b>15% increase in leads in the first month</b>. Leads, not traffic charts' ),
							array( 'typical' => 'Priced for big brands', 'sls' => '<b>Budget-friendly</b> local SEO scoped to your areas and goals, not a one-size package' ),
							array( 'typical' => 'Fake reviews and shortcuts', 'sls' => '<b>Guideline-friendly methods only.</b> No fake reviews, no keyword-stuffed business names, no rented addresses' ),
						)
					),
					// Badge row removed (owner, 1 Dec 2026). A single inactive row renders nothing.
					SLN_PPC_WHY_BADGES_META => array( array( 'active' => false ) ),

					SLN_PPC_SERVICES_SECTION_META => array(
						'small_heading'    => 'What\'s Included',
						'main_heading'     => 'What\'s Included in Our',
						'highlighted_text' => 'Local SEO Services.',
						'description'      => 'Local SEO works best when your profile, listings, website and reviews tell the same accurate story. We handle them as one job, so you don\'t piece it together from different freelancers and tools. Website problems holding you back? Our <a href="' . esc_url( home_url( '/seo-services/technical-seo/' ) ) . '">technical SEO</a> team can fix those too.',
						'active'           => true,
					),
					SLN_PPC_SERVICES_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'icon_key' => 'profile', 'icon_text' => '▣', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Google Business Profile', 'description' => 'We claim or recover your Google Business Profile, then complete every part of it: categories, services, service areas, hours, photos, products and attributes. Your profile becomes the most complete answer Google can show for your services.' ),
							array( 'icon_key' => 'pin', 'icon_text' => '●', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Location Page Strategy', 'description' => 'We plan the service and location pages your website needs, based on the places you genuinely serve and what people there search for. Each page earns its place. No thin "city name swapped" copies.' ),
							array( 'icon_key' => 'list', 'icon_text' => '☰', 'icon_style' => 'blue', 'tag' => '', 'title' => '100 Local Citations', 'description' => 'We submit your business to 100 relevant local directories and platforms, and follow each one through to approval, so customers and Google find the same trusted details everywhere.' ),
							array( 'icon_key' => 'star', 'icon_text' => '★', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Google Reviews Growth', 'description' => 'A simple, guideline-friendly process to ask happy customers for Google reviews, plus help writing replies. More recent, genuine reviews. No fake, bought or filtered ones.' ),
							array( 'icon_key' => 'data', 'icon_text' => '▥', 'icon_style' => 'blue', 'tag' => '', 'title' => 'NAP Consistency', 'description' => 'We find and fix every mismatch in your business name, address and phone number (NAP) across the web, and clean up duplicate listings that split your trust signals.' ),
							array( 'icon_key' => 'link', 'icon_text' => '∞', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Local Outreach and Local Links', 'description' => 'We reach out to local magazines, news sites, associations and community pages to earn links and mentions that tell Google you\'re a known, trusted name in your area. More on our <a href="' . esc_url( home_url( '/seo-services/link-building/' ) ) . '">link building services</a>.' ),
							array( 'icon_key' => 'cro', 'icon_text' => '▤', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Every Lead Tracked', 'description' => 'Calls, forms and bookings are tracked by source in Lead Analytics, so you see exactly what local search brings in.' ),
							array( 'icon_key' => 'report', 'icon_text' => '▦', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Monthly Reporting', 'description' => 'A clear monthly report on work done, leads recorded and what comes next.' ),
						)
					),

					SLN_PPC_PROCESS_SECTION_META => array(
						'small_heading'    => 'How It Starts',
						'main_heading'     => 'Know What Happens After',
						'highlighted_text' => 'You Get in Touch.',
						'description'      => 'Starting local SEO with us is simple. Timing depends on your business, your market and the scope you agree.',
						'bottom_note'      => 'You always know what\'s being done, why it matters and which leads it brought in.',
						'goal_title'       => 'Destination: more calls from local search',
						'goal_text'        => 'Our clients see an average 15% increase in leads in the first month.',
						'active'           => true,
					),
					SLN_PPC_PROCESS_STEPS_META => sln_ppc_subpage_rows(
						array(
							array( 'number' => '01', 'title' => 'Understand Your Business', 'bullets' => array( 'Your services and areas', 'The enquiries that matter most', 'Your goals for the next 3 months' ), 'outcome' => 'A clear brief of your services, areas and goals' ),
							array( 'number' => '02', 'title' => 'Audit and Opportunities', 'bullets' => array( 'Profile and listings review', 'Website and location pages', 'Local competitor check' ), 'outcome' => 'Your free Local SEO audit as a PDF' ),
							array( 'number' => '03', 'title' => 'Agree Priorities', 'bullets' => array( 'What to tackle first', 'Based on likely impact', 'Clear scope before work starts' ), 'outcome' => 'A 3-month plan with a clear scope' ),
							array( 'number' => '04', 'title' => 'Work, Track and Review', 'bullets' => array( 'Agreed work carried out', 'Leads tracked by source', 'Results reviewed every month' ), 'outcome' => 'A monthly report and every lead in Lead Analytics' ),
						)
					),

					SLN_PPC_MID_CTA_META => array(
						'heading'     => 'Get Your Free Local SEO Audit',
						'description' => 'Find out how nearby customers see your business on Google, what\'s holding back your calls, and what to fix first.',
						'note'        => 'Delivered as a PDF, with the option to talk it through on a call.',
						'areas'       => array( 'Local keyword visibility', 'Local search demand', 'Local page opportunities', 'Citations and community presence' ),
						'button_text' => 'Get My Free Local SEO Audit',
						'button_url'  => $audit,
						'active'      => true,
					),

					SLN_PPC_INDUSTRIES_SECTION_META => array(
						'small_heading'    => 'Industries',
						'main_heading'     => 'Local SEO for the Businesses',
						'highlighted_text' => 'We Know Best.',
						'description'      => 'If your customers search nearby before they call, local SEO brings them to you. Pick your industry to see what that looks like.',
						'active'           => true,
					),
					SLN_PPC_INDUSTRIES_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'icon_text' => 'tooth', 'title' => 'Dentists and Dental Clinics', 'description' => 'Show up when new patients search for a dentist nearby, with reviews and services that help them choose you.', 'query' => 'dentist near me', 'business' => 'Your Dental Clinic', 'category' => 'Dentist', 'lead' => 'New patient call' ),
							array( 'icon_text' => 'chef-hat', 'title' => 'Kitchen Businesses', 'description' => 'Reach homeowners planning a kitchen project in your area, when they start comparing companies.', 'query' => 'kitchen remodel near me', 'business' => 'Your Kitchen Co.', 'category' => 'Kitchen remodeler', 'lead' => 'New quote request' ),
							array( 'icon_text' => 'hammer', 'title' => 'Home Improvement', 'description' => 'Be the name people see for remodeling, repairs and renovation work in the towns you cover.', 'query' => 'bathroom renovation near me', 'business' => 'Your Home Pros', 'category' => 'Contractor', 'lead' => 'New quote request' ),
							array( 'icon_text' => 'sparkles', 'title' => 'Cleaning Services', 'description' => 'Win recurring local customers searching for home and office cleaning near them.', 'query' => 'house cleaning near me', 'business' => 'Your Cleaning Co.', 'category' => 'House cleaning service', 'lead' => 'New booking request' ),
							array( 'icon_text' => 'zap', 'title' => 'Energy and Solar', 'description' => 'Appear when homeowners research installers and request quotes in your region.', 'query' => 'solar installer near me', 'business' => 'Your Solar Co.', 'category' => 'Solar energy company', 'lead' => 'New quote request' ),
							array( 'icon_text' => 'utensils', 'title' => 'Meal Delivery', 'description' => 'Get found by people searching for meal delivery in the areas you deliver to.', 'query' => 'meal delivery near me', 'business' => 'Your Meal Co.', 'category' => 'Meal delivery service', 'lead' => 'New order' ),
						)
					),

					SLN_PPC_FAQ_SECTION_META => array(
						'small_heading'    => 'Common Questions',
						'main_heading'     => 'Local SEO Questions,',
						'highlighted_text' => 'Answered.',
						'description'      => 'Straight answers to the questions business owners ask most before choosing a local SEO service.',
						'active'           => true,
					),
					SLN_PPC_FAQ_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'question' => 'What are local SEO services?', 'answer' => 'Local SEO services help nearby customers find and contact your business. Ours cover your Google Business Profile, location pages, 100 local business listings, Google reviews, name, address and phone consistency, and local links. The right mix depends on where your business is starting from.' ),
							array( 'question' => 'How much does local SEO cost?', 'answer' => 'It depends on how many locations and services you have, how competitive your area is, and how much work your profile and website need. We don\'t sell fixed local SEO packages that ignore those differences. After your free audit, we quote a monthly scope based on what we found, on a 3-month term.' ),
							array( 'question' => 'How long does local SEO take to work?', 'answer' => 'Profile and listing fixes often show first. On average, our clients see a 15% increase in leads in the first month. Reviews, location pages and local links keep building over the following months. Every market is different, so we measure your progress in leads, not promises.' ),
							array( 'question' => 'Is local SEO the same as Google Business Profile management?', 'answer' => 'No. Your Business Profile is one important part. Your website, listings on other sites, reviews and local links all affect how you show up and whether people get in touch.' ),
							array( 'question' => 'How can I improve my local SEO rankings?', 'answer' => 'Start with an accurate, complete Business Profile, consistent details across listings, a steady flow of genuine reviews, and clear service and location pages on your website. Those cover relevance and prominence, the two factors you can influence.' ),
							array( 'question' => 'How do I choose the best local SEO company?', 'answer' => 'Ask any local SEO consultant or agency five questions: what exactly is included each month, will you show me calls and forms or only rankings, who owns my Business Profile and content, do you use fake reviews or keyword-stuffed business names, and what happens if I want to stop. Clear answers to all five are a good sign.' ),
							array( 'question' => 'Do I keep my Google Business Profile if I stop working with you?', 'answer' => 'Yes. Your Business Profile, listings and content stay yours. If you leave, we share everything with you.' ),
							array( 'question' => 'Can tools replace a local SEO service?', 'answer' => 'Tools are useful for spotting issues and tracking listings. They don\'t decide what to fix first, write your pages, earn local links or connect the work to the calls you get. Many businesses use tools and an agency together.' ),
							array( 'question' => 'What does the free Local SEO audit include?', 'answer' => 'It covers your local keyword visibility, local search demand, local page opportunities, and your citations and community presence. You get the findings as a PDF, with the option to discuss them on a call.' ),
							array( 'question' => 'Do you work with businesses outside the USA?', 'answer' => 'Yes. We work with clients in the USA and Australia.' ),
						)
					),

					// The audit request form is the closing section on this page.
					SLN_PPC_FINAL_CTA_META => array( 'active' => false ),
				)
			),
		),
		// SEO Audit (work/seo/seo-audit/03-content.md v3, approved 4 Dec 2026).
		// Only 9 sections, chosen for the page's job (owner): free audit request.
		array(
			'slug'       => 'seo-audit',
			'title'      => 'SEO Audit Services',
			'menu_order' => 2,
			'meta'       => array_merge(
				sln_ppc_subpage_hidden_sections(),
				array(
					'_sln_seo_title'       => 'Free SEO Audit Services Focused on Leads | Smart Leading',
					'_sln_focus_keyword'   => 'seo audit services',
					'_sln_seo_description' => 'Free SEO audit services that check your site the way your customers see it. Technical, Business Profile and backlink audits, as a PDF in one day.',
					'_sln_service_type'    => 'SEO Audit',

					SLN_PPC_HERO_META => array(
						'small_heading'             => '',
						'main_heading'              => 'SEO Audit Services That Look for',
						'highlighted_text'          => 'Leads, Not Just Rankings.',
						'description'               => 'Your reports say traffic is up. Your phone says otherwise. Our free SEO audit looks at your website the way your customers see it, finds why visits aren\'t turning into calls, and shows you what to fix first.',
						'cta_note'                  => 'Free. No obligation. Your PDF within one business day.',
						'primary_button_text'       => 'Get My Free SEO Audit',
						'primary_button_url'        => $audit,
						'secondary_button_text'     => 'See what we check',
						'secondary_button_url'      => '#approach',
						'search_label'              => 'What your customer sees first',
						'search_result_ad_label'    => 'Your result',
						'search_result_url'         => 'yourbusiness.com',
						'search_result_title'       => 'The Service They Searched For · Your Business',
						'search_result_description' => 'A clear promise, real reviews and a button to call or book.',
						'dashboard_title'           => 'Your Free SEO Audit',
						'chart_label'               => '',
						'live_label'                => 'FREE',
						'active'                    => true,
					),
					SLN_PPC_HERO_SEARCH_QUERIES_META => sln_ppc_subpage_rows(
						array(
							array( 'query' => 'why is my website not getting calls' ),
							array( 'query' => 'kitchen remodel near me' ),
							array( 'query' => 'dentist near me' ),
							array( 'query' => 'solar installer quotes' ),
						)
					),
					// No keyword marquee on this page.
					SLN_PPC_KEYWORD_MARQUEE_META => array( array( 'keyword' => '', 'active' => false ) ),

					SLN_PPC_REALITY_SECTION_META => array(
						'small_heading'    => 'The Problem',
						'main_heading'     => 'Great Reports.',
						'highlighted_text' => 'So Where Are the Leads?',
						'description'      => 'Rankings, impressions, traffic charts. Most SEO reports look busy. But if enquiries haven\'t moved, something between the search and the call is broken. These are the four breaks we find most.',
						'bottom_note'      => 'Sound familiar? <b>Your free audit shows exactly where it breaks on your site.</b>',
						'active'           => true,
					),
					SLN_PPC_REALITY_CHALLENGES_META => sln_ppc_subpage_rows(
						array(
							array( 'icon_text' => 'trending-up', 'stage' => 'Search', 'stage_icon' => 'search', 'title' => 'Traffic Up, Calls Flat', 'description' => 'You rank for searches people use to research, not to buy. Visits grow. Enquiries don\'t.' ),
							array( 'icon_text' => 'eye-off', 'stage' => 'First Look', 'stage_icon' => 'eye', 'title' => 'Gone in One Second', 'description' => 'Your top section doesn\'t say what you do or give a clear next step, so visitors hit back.' ),
							array( 'icon_text' => 'shield-check', 'stage' => 'Trust', 'stage_icon' => 'shield-check', 'title' => 'Not Enough to Trust', 'description' => 'A few thin pages and no proof of who you are. Customers pick the business that looks real.' ),
							array( 'icon_text' => 'phone-off', 'stage' => 'Action', 'stage_icon' => 'phone', 'title' => 'Clicks That Go Nowhere', 'description' => 'Hidden buttons, long forms, ad pages that don\'t match the ad. You pay for visits that never become leads.' ),
						)
					),

					SLN_PPC_APPROACH_SECTION_META => array(
						'small_heading'    => 'What We Audit',
						'main_heading'     => 'What Our',
						'highlighted_text' => 'SEO Audit Covers.',
						'description'      => '<b>What is an SEO audit?</b> It\'s a full check of how your business shows up in search and what happens when people land on your site. Ours covers six areas, and we can check every page.',
						'active'           => true,
					),
					SLN_PPC_APPROACH_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'problem' => 'Your customers', 'solution' => 'We start with <b>who buys from you</b>, what they search for and what makes them choose one business over another.' ),
							array( 'problem' => 'Your SEO so far', 'solution' => 'We review the SEO work already done and <b>whether it\'s bringing the right visitors</b>.' ),
							array( 'problem' => 'Pages and layout', 'solution' => 'We open <b>each page the way a customer would</b>.' ),
							array( 'problem' => 'Buttons and forms', 'solution' => 'We check every <b>call to action (CTA)</b> and every page meant to convert (<b>CRO pages</b>).' ),
							array( 'problem' => 'Ad landing pages', 'solution' => 'We check the pages your <b>ads and campaigns</b> send people to.' ),
							array( 'problem' => 'Trust (E-E-A-T)', 'solution' => 'We check whether your site <b>proves you\'re real and worth calling</b>.' ),
						)
					),

					// "What is an SEO audit?" is answered in the guide intro and FAQ.
					SLN_PPC_TRUTH_SECTION_META => array( 'active' => false ),

					SLN_PPC_WHY_SECTION_META => array(
						'small_heading'    => 'The Difference',
						'main_heading'     => 'Most Audits Check Your Site.',
						'highlighted_text' => 'We Check Your Customer.',
						'description'      => 'Speed scores and keyword checks are part of every audit, ours included. But a fast page that doesn\'t convince anyone still doesn\'t bring leads. So we read your site the way your next customer will.',
						'left_heading'     => 'Most Audits Ask',
						'right_heading'    => 'We Also Ask',
						'active'           => true,
					),
					SLN_PPC_WHY_COMPARISON_META => sln_ppc_subpage_rows(
						array(
							array( 'typical' => 'Is the keyword in your headings?', 'sls' => 'Does your Google title and description <b>match what the customer actually wants</b>?' ),
							array( 'typical' => 'What\'s your page speed score?', 'sls' => 'In one second, does your top section <b>say what you do, with a button right there</b>?' ),
							array( 'typical' => 'How many pages are indexed?', 'sls' => 'Is there <b>a clear page for every service and area</b> you sell?' ),
							array( 'typical' => 'How many words is the page?', 'sls' => 'Does your site show <b>real experience, credentials, reviews and contact details</b>? (Google calls this E-E-A-T.)' ),
							array( 'typical' => 'Are rankings going up?', 'sls' => 'Do your <b>buttons, forms, sales pages and ad landing pages</b> turn visits into leads?' ),
						)
					),
					SLN_PPC_WHY_BADGES_META => array( array( 'active' => false ) ),

					SLN_PPC_SERVICES_SECTION_META => array(
						'small_heading'    => 'Your Report',
						'main_heading'     => 'Your Free SEO Audit,',
						'highlighted_text' => 'In Your Inbox Tomorrow.',
						'description'      => 'Send us your website today. Within one business day you get one PDF with three complete audits, not a summary.',
						'bottom_note'      => 'Plus our customer-first review of your pages, buttons, ad landing pages and trust signals. <b>Free, with no obligation.</b>',
						'active'           => true,
					),
					SLN_PPC_SERVICES_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'icon_key' => 'data', 'icon_text' => '▤', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Technical Audit', 'description' => 'Every page, from your home page down: page speed, how it loads on a phone, what Google can and can\'t index, and broken links.' ),
							array( 'icon_key' => 'profile', 'icon_text' => '▣', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Google Business Profile Audit', 'description' => 'Your Google listing, checked in full: categories, services, photos, reviews and how you show up on Google Maps.' ),
							array( 'icon_key' => 'link', 'icon_text' => '∞', 'icon_style' => 'blue', 'tag' => '', 'title' => 'Backlink Audit', 'description' => 'Who links to your site, which links help, which could hurt, and where to earn better ones.' ),
						)
					),

					SLN_PPC_PROCESS_SECTION_META => array(
						'small_heading'    => 'After the Audit',
						'main_heading'     => 'From Audit to',
						'highlighted_text' => 'More Leads in 3 Months.',
						'description'      => 'Your audit tells you what to fix. Fix it yourself, or let us do it in a 3-month package: SEO only, or all your digital marketing handled by one team.',
						'bottom_note'      => '',
						'goal_title'       => 'Destination: more leads from real people',
						'goal_text'        => 'Our clients see 10–15% more leads within 3 months.',
						'active'           => true,
					),
					SLN_PPC_PROCESS_STEPS_META => sln_ppc_subpage_rows(
						array(
							array( 'number' => '01', 'title' => 'Free SEO Audit', 'bullets' => array( 'Your customers and pages', 'Buttons and ad landing pages', 'Business Profile and backlinks' ), 'outcome' => 'Your PDF in one business day' ),
							array( 'number' => '02', 'title' => 'Your Plan', 'bullets' => array( 'What to fix first', 'Why it matters', 'What it should bring' ), 'outcome' => 'A clear priority list' ),
							array( 'number' => '03', 'title' => '3-Month Package', 'bullets' => array( 'SEO only', 'Or full digital marketing', 'Website development and PPC included' ), 'outcome' => 'The work done for you' ),
							array( 'number' => '04', 'title' => 'Every Lead Tracked', 'bullets' => array( 'Calls and forms counted', 'Lead source in Lead Analytics', 'Monthly review' ), 'outcome' => 'Real leads, not just traffic' ),
						)
					),

					SLN_PPC_MID_CTA_META             => array( 'active' => false ),
					SLN_PPC_INDUSTRIES_SECTION_META  => array( 'active' => false ),

					SLN_PPC_FAQ_SECTION_META => array(
						'small_heading'    => 'Common Questions',
						'main_heading'     => 'SEO Audit Questions,',
						'highlighted_text' => 'Answered.',
						'description'      => 'Straight answers before you send us your website.',
						'active'           => true,
					),
					SLN_PPC_FAQ_ITEMS_META => sln_ppc_subpage_rows(
						array(
							array( 'question' => 'What is an SEO audit?', 'answer' => 'A full check of how your business shows up in search and what happens when people land on your site. Ours looks at your customers, your SEO so far, your pages, buttons, ad landing pages and trust signals, plus a technical, Google Business Profile and backlink audit.' ),
							array( 'question' => 'Is your SEO audit really free?', 'answer' => 'Yes. The audit and the PDF are free, with no obligation to work with us.' ),
							array( 'question' => 'How long does the audit take?', 'answer' => 'You get your PDF within one business day of sending us your website.' ),
							array( 'question' => 'What\'s in the PDF?', 'answer' => 'A complete technical audit of every page, a complete Google Business Profile audit, a complete backlink audit, and our customer-first review of your pages, buttons and ad landing pages.' ),
							array( 'question' => 'How is your audit different from other SEO audit services?', 'answer' => 'Most audits check page speed and keywords in headings. We check those too, then ask what your customer would ask: would I click, would I stay, would I trust this business, and would I get in touch?' ),
							array( 'question' => 'Why is an SEO audit important?', 'answer' => 'Traffic can grow while leads stay flat. An audit shows where visitors drop off and what to change, so you fix the cause instead of guessing.' ),
							array( 'question' => 'How often should you do an SEO audit?', 'answer' => 'At least once a year, and always after a redesign, a change of agency, or a drop in traffic or enquiries.' ),
							array( 'question' => 'What happens after the audit?', 'answer' => 'Fix the issues yourself, or let us do it in a 3-month package: SEO only, or full digital marketing with website development and PPC. Our clients see 10–15% more leads within 3 months.' ),
						)
					),

					SLN_PPC_FINAL_CTA_META => array( 'active' => false ),
				)
			),
		),
	);
}

/**
 * Create or refresh one redesigned SEO page from its definition.
 *
 * Creates the page under /seo-services/ when missing; otherwise rewrites the
 * page's section meta from the definition (the page's own edits are replaced).
 *
 * @param string $slug Page slug.
 * @return int|WP_Error Page ID.
 */
function sln_seo_v2_apply( $slug ) {
	$hub = function_exists( 'sln_seo_subpages_hub' ) ? sln_seo_subpages_hub() : null;

	if ( ! $hub ) {
		return new WP_Error( 'sln_seo_v2_no_hub', __( 'The main SEO page (/seo-services/) was not found.', 'smart-leading-net' ) );
	}

	$definition = null;

	foreach ( sln_seo_v2_definitions() as $item ) {
		if ( $slug === $item['slug'] ) {
			$definition = $item;
			break;
		}
	}

	if ( ! $definition ) {
		return new WP_Error( 'sln_seo_v2_unknown', __( 'Unknown SEO page.', 'smart-leading-net' ) );
	}

	$is_hub = ! empty( $definition['hub'] );
	$page   = $is_hub ? $hub : get_page_by_path( 'seo-services/' . $slug, OBJECT, 'page' );

	if ( $page instanceof WP_Post ) {
		$page_id = (int) $page->ID;
		wp_update_post(
			array(
				'ID'           => $page_id,
				'post_title'   => $definition['title'],
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);
	} else {
		$page_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_title'  => $definition['title'],
				'post_name'   => $slug,
				'post_parent' => $hub->ID,
				'post_status' => 'publish',
				'menu_order'  => $definition['menu_order'],
			),
			true
		);

		if ( is_wp_error( $page_id ) ) {
			return $page_id;
		}
	}

	update_post_meta( $page_id, '_wp_page_template', SLN_PPC_TEMPLATE );
	update_post_meta( $page_id, SLN_PPC_V2_META, '1' );

	foreach ( $definition['meta'] as $meta_key => $value ) {
		update_post_meta( $page_id, $meta_key, wp_slash( $value ) );
	}

	if ( function_exists( 'sln_ppc_write_seo_plugin_meta' ) ) {
		sln_ppc_write_seo_plugin_meta( $page_id, $definition['meta'] );
	}

	return (int) $page_id;
}

/**
 * "What's Included" as a Local SEO self-check (work/seo/local-seo/04-self-check.md).
 *
 * Each question maps to a part of the profile mock and to the service that
 * fixes a "Not yet". Fix lines come from owner-confirmed deliverables.
 *
 * @param string $slug Page slug.
 * @return array<string, mixed>
 */
function sln_seo_v2_self_check( $slug = '' ) {
	$slug = '' !== $slug ? $slug : sln_seo_v2_slug();

	// Switched off on Local SEO (owner, 2 Dec 2026): the page uses the 8
	// "What's Included" cards again. Copy kept here in case it comes back.
	$enabled = array();

	if ( ! in_array( $slug, $enabled, true ) ) {
		return array();
	}

	return array(
		'items'    => array(
			array( 'group' => 'Your Google listing', 'part' => 'verified', 'service' => 'local', 'q' => 'Do you have control of your business listing on Google (the one with your map pin, phone number and opening hours)?', 'fix' => 'We take control of your Google listing for you and get it confirmed by Google, so your business can show up on Google Maps.' ),
			array( 'group' => 'Your Google listing', 'part' => 'info', 'service' => 'local', 'q' => 'Does your Google listing show the right services, opening hours and recent photos?', 'fix' => 'We fill in everything Google asks for, so you show up when people search for any of your services.' ),
			array( 'group' => 'Reviews', 'part' => 'reviews', 'service' => 'local', 'q' => 'Did a customer leave you a new Google review in the last month?', 'fix' => 'We give you an easy way to ask happy customers for reviews, so new ones keep coming in.' ),
			array( 'group' => 'Reviews', 'part' => 'replies', 'service' => 'local', 'q' => 'Do you answer your Google reviews, the good ones and the bad ones?', 'fix' => 'We help you reply quickly and politely, in your own words.' ),
			array( 'group' => 'Your details online', 'part' => 'listings', 'service' => 'local', 'q' => 'Are your business name, address and phone number exactly the same everywhere online, like Facebook, Yelp and local directories?', 'fix' => 'We correct your details everywhere and add your business to 100 local directories, all approved.' ),
			array( 'group' => 'Your website', 'part' => 'pages', 'service' => 'local', 'q' => 'Does your website have a page for each service you offer and each town you work in?', 'fix' => 'We plan those pages for you, so people in each town find the right service.' ),
			array( 'group' => 'Your website', 'part' => 'speed', 'service' => 'web', 'q' => 'Does your website open quickly on a phone, with a call button that\'s easy to tap?', 'fix' => 'Our website team can make it fast on phones, with a call button on every page.' ),
			array( 'group' => 'Your website', 'part' => 'design', 'service' => 'web', 'q' => 'Would a new customer look at your website and think it looks modern and trustworthy?', 'fix' => 'A fresh, modern design that makes people want to call you.' ),
			array( 'group' => 'Local reputation', 'part' => 'links', 'service' => 'local', 'q' => 'Has a local newspaper, magazine or business group mentioned your business on their website?', 'fix' => 'We reach out to local news sites and groups to get your business mentioned, with a link back to you.' ),
			array( 'group' => 'Your results', 'part' => 'tracking', 'service' => 'analytics', 'q' => 'Do you know how many phone calls and enquiries came from Google last month?', 'fix' => 'We track every call and enquiry, so you can see exactly what Google brings you.' ),
		),
		'services' => array(
			'local'     => array( 'title' => 'Local SEO', 'text' => 'Your Google listing, reviews and details online are where we\'d start.', 'cta' => 'Get My Free Local SEO Audit', 'url' => '#contact' ),
			'web'       => array( 'title' => 'Web Development', 'text' => 'Your website is the next fix: faster on phones, clearer, and built to bring calls.', 'cta' => 'Explore Web Development', 'url' => home_url( '/web-development-services/' ) ),
			'analytics' => array( 'title' => 'Lead Analytics', 'text' => 'See exactly where every call and enquiry comes from.', 'cta' => 'See Lead Analytics', 'url' => '#marketing-dashboard' ),
		),
	);
}

/**
 * Old URL → redesigned page slug.
 *
 * @return array<string, string>
 */
function sln_seo_v2_redirects() {
	return array(
		'locale-seo'         => 'local-seo',
		'local-seo-services' => 'local-seo',
	);
}

/**
 * 301 the old Local SEO URLs once the new page is published.
 */
function sln_seo_v2_redirect_old_urls() {
	if ( is_admin() ) {
		return;
	}

	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	if ( ! is_string( $path ) ) {
		return;
	}

	$old = trim( $path, '/' );
	$map = sln_seo_v2_redirects();

	if ( ! isset( $map[ $old ] ) ) {
		return;
	}

	$target = get_page_by_path( 'seo-services/' . $map[ $old ], OBJECT, 'page' );

	if ( ! $target instanceof WP_Post || 'publish' !== $target->post_status ) {
		return;
	}

	wp_safe_redirect( get_permalink( $target ), 301 );
	exit;
}
add_action( 'template_redirect', 'sln_seo_v2_redirect_old_urls', 1 );

/**
 * Register Pages → SEO Redesign.
 */
function sln_seo_v2_admin_menu() {
	add_pages_page(
		__( 'SEO Redesign', 'smart-leading-net' ),
		__( 'SEO Redesign', 'smart-leading-net' ),
		'publish_pages',
		'sln-seo-v2',
		'sln_seo_v2_render_admin'
	);
}
add_action( 'admin_menu', 'sln_seo_v2_admin_menu' );

/**
 * Admin screen.
 */
function sln_seo_v2_render_admin() {
	$notice = isset( $_GET['sln_seo_v2'] ) ? sanitize_text_field( wp_unslash( $_GET['sln_seo_v2'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SEO Redesign', 'smart-leading-net' ); ?></h1>
		<p><?php esc_html_e( 'Creates each SEO service page on the new design under /seo-services/, or refreshes its copy from the theme. Refreshing replaces any edits made to that page\'s sections in WP-admin.', 'smart-leading-net' ); ?></p>
		<?php if ( '' !== $notice ) : ?>
			<div class="notice notice-info"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>
		<table class="widefat striped" style="max-width:760px">
			<tbody>
				<?php foreach ( sln_seo_v2_definitions() as $definition ) : ?>
					<?php $sln_path = ! empty( $definition['hub'] ) ? 'seo-services' : 'seo-services/' . $definition['slug']; ?>
						<?php $page = get_page_by_path( $sln_path, OBJECT, 'page' ); ?>
					<tr>
						<td><strong><?php echo esc_html( $definition['title'] ); ?></strong><br><code>/<?php echo esc_html( $sln_path ); ?>/</code></td>
						<td><?php echo $page instanceof WP_Post ? esc_html( ucfirst( $page->post_status ) ) : esc_html__( 'Not created', 'smart-leading-net' ); ?></td>
						<td>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<?php wp_nonce_field( 'sln_seo_v2_apply' ); ?>
								<input type="hidden" name="action" value="sln_seo_v2_apply">
								<input type="hidden" name="slug" value="<?php echo esc_attr( $definition['slug'] ); ?>">
								<?php
								$sln_label = $page instanceof WP_Post ? __( 'Refresh from theme', 'smart-leading-net' ) : __( 'Create page', 'smart-leading-net' );
								if ( ! empty( $definition['hub'] ) && $page instanceof WP_Post && ! sln_ppc_new_design( $page->ID ) ) {
									$sln_label = __( 'Switch to new design', 'smart-leading-net' );
								}
								submit_button( $sln_label, 'secondary', 'submit', false );
								?>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * Handle the admin button.
 */
function sln_seo_v2_handle_apply() {
	if ( ! current_user_can( 'publish_pages' ) ) {
		wp_die( esc_html__( 'You do not have permission to edit pages.', 'smart-leading-net' ) );
	}

	check_admin_referer( 'sln_seo_v2_apply' );

	$slug   = isset( $_POST['slug'] ) ? sanitize_title( wp_unslash( $_POST['slug'] ) ) : '';
	$result = sln_seo_v2_apply( $slug );
	$notice = is_wp_error( $result ) ? $result->get_error_message() : sprintf( /* translators: %s: page URL. */ __( 'Done: %s', 'smart-leading-net' ), get_permalink( $result ) );

	wp_safe_redirect( add_query_arg( array( 'page' => 'sln-seo-v2', 'sln_seo_v2' => rawurlencode( $notice ) ), admin_url( 'edit.php?post_type=page' ) ) );
	exit;
}
add_action( 'admin_post_sln_seo_v2_apply', 'sln_seo_v2_handle_apply' );

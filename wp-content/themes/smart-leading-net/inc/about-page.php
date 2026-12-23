<?php
/**
 * About Us page: content, assets and FAQ schema for the rebuilt sections
 * (template-parts/about/*.php). Copy approved by the owner on 22 Dec 2026
 * (work/brand-foundation/04-about-page-copy.md). "Our story" waits for the
 * owner's text, so it isn't built yet.
 *
 * Claim rules: numbers come from the case-study list and the owner; the only
 * guarantee is milestones delivered on time (a missed milestone refunds that
 * month's fee). Never promise rankings, leads or other results.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Permalink of a page by path, with a fallback URL.
 *
 * @param string $path Page path.
 * @return string
 */
function sln_about_url( $path ) {
	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' . trailingslashit( $path ) );
}

/**
 * Hero: trust chips and the company facts card.
 *
 * @return array<string, array>
 */
function sln_about_hero() {
	return array(
		'chips' => array(
			array( 'icon' => 'badge', 'text' => 'Google Partner' ),
			array( 'icon' => 'shield', 'text' => 'US-registered LLC' ),
			array( 'icon' => 'calendar', 'text' => 'Milestones in writing' ),
			array( 'icon' => 'globe', 'text' => 'Teams in 4 regions' ),
		),
		'facts' => array(
			array( 'icon' => 'key', 'label' => 'Company', 'value' => 'Smart Leading Solutions LLC' ),
			array( 'icon' => 'shield', 'label' => 'Registered', 'value' => 'United States' ),
			array( 'icon' => 'pin', 'label' => 'US team', 'value' => 'Austin, Texas' ),
			array( 'icon' => 'calendar', 'label' => 'Founded', 'value' => '2018' ),
			array( 'icon' => 'globe', 'label' => 'Regions', 'value' => 'USA · UK · Europe · Australia' ),
			array( 'icon' => 'badge', 'label' => 'Partner', 'value' => 'Google Partner' ),
		),
	);
}

/**
 * What we do: one row per service.
 *
 * @return array<int, array<string, string>>
 */
function sln_about_services() {
	return array(
		array( 'icon' => 'search', 'title' => 'SEO', 'text' => 'Rank higher on Google for the searches your customers make.', 'url' => sln_about_url( 'seo-services' ) ),
		array( 'icon' => 'sparkle', 'title' => 'AI search optimization', 'text' => 'Get your business named in ChatGPT, Gemini, Perplexity and Google AI Overviews.', 'url' => sln_about_url( 'ai-seo-services' ) ),
		array( 'icon' => 'pin', 'title' => 'Local SEO', 'text' => 'Show up in the map pack and local results where you work.', 'url' => sln_about_url( 'seo-services/local-seo' ) ),
		array( 'icon' => 'click', 'title' => 'Google & Meta Ads', 'text' => 'Paid campaigns measured by cost per lead, not clicks.', 'url' => sln_about_url( 'ppc' ) ),
		array( 'icon' => 'layout', 'title' => 'Web development', 'text' => 'Fast, conversion-focused websites that turn visits into enquiries.', 'url' => sln_about_url( 'web-development-services' ) ),
	);
}

/**
 * AI-powered agency: four steps.
 *
 * @return array<int, array<string, string>>
 */
function sln_about_ai_steps() {
	return array(
		array( 'icon' => 'sparkle', 'title' => 'Found in AI search', 'text' => 'We optimize your business to be named in ChatGPT, Gemini, Perplexity and Google AI Overviews, not just on Google\'s blue links.' ),
		array( 'icon' => 'search', 'title' => 'Faster research and audits', 'text' => 'AI helps us analyse websites, keywords and competitors in hours instead of days, so your plan starts sooner.' ),
		array( 'icon' => 'bot', 'title' => 'AI agents and automation', 'text' => 'We set up AI chat, lead follow-up and reporting automations that work around the clock.' ),
		array( 'icon' => 'users', 'title' => 'People check everything', 'text' => 'Every strategy, ad and report is reviewed by a specialist before it reaches you.' ),
	);
}

/**
 * How we work differently: three points and the numbers band.
 *
 * Sources: 2018 (trust copy), 50+ and 100+ projects (owner), 4 countries /
 * 13 states (output/case-studies/projects.json, Cypress Dental removed).
 *
 * @return array<string, array>
 */
function sln_about_approach() {
	return array(
		'points'  => array(
			array( 'icon' => 'target', 'title' => 'Custom strategies. Real results.', 'text' => 'We create tailored marketing plans built around your goals, with a sharp focus on what matters most: leads, revenue and real business growth.' ),
			array( 'icon' => 'chart', 'title' => 'Full-service, measured in one place', 'text' => 'Our strategies combine SEO, AI search, PPC and content. With Lead Analytics, our own reporting dashboard, you see where every lead came from and make smarter decisions at each step.' ),
			array( 'icon' => 'users', 'title' => 'Built for your business', 'text' => 'Forget one-size-fits-all. We deliver fully custom strategies powered by real people, real tech and a shared passion for helping you grow.' ),
		),
		'numbers' => array(
			array( 'value' => 2018, 'suffix' => '', 'label' => 'Serving clients since', 'plain' => true ),
			array( 'value' => 50, 'suffix' => '+', 'label' => 'Brands and businesses served' ),
			array( 'value' => 100, 'suffix' => '+', 'label' => 'Client projects delivered' ),
			array( 'value' => 4, 'suffix' => '', 'label' => 'Countries with clients' ),
			array( 'value' => 13, 'suffix' => '', 'label' => 'US states' ),
		),
	);
}

/**
 * Working with us: the contract promises (owner, 22 Dec 2026).
 *
 * @return array<int, array<string, string>>
 */
function sln_about_contract() {
	return array(
		array( 'icon' => 'shield', 'title' => 'A US-registered LLC', 'text' => 'Every agreement is a contract with Smart Leading Solutions LLC, a company registered in the United States. Our terms follow US law (the State of Texas) and the local laws where your business operates.' ),
		array( 'icon' => 'calendar', 'title' => 'Milestones with dates, in writing', 'text' => 'Before work starts, we agree the milestones and the date each one is due, and we put them in your contract. You can check our progress against them every month.' ),
		array( 'icon' => 'badge', 'title' => 'Guaranteed milestones', 'text' => 'We guarantee the milestones in your contract are delivered on time. If we miss one, we refund that month\'s fee. Search rankings depend on Google, so we don\'t promise a #1 spot.' ),
		array( 'icon' => 'users', 'title' => 'A team in your region', 'text' => 'We have staff in the USA, the UK, Europe and Australia. The regional head manages the local team and is your direct contact.' ),
	);
}

/**
 * Platforms we work with (Envato removed).
 *
 * @return array<int, array<string, string>>
 */
function sln_about_platforms() {
	return array(
		array( 'file' => 'google-ads.svg', 'name' => 'Google Ads' ),
		array( 'file' => 'meta.svg', 'name' => 'Meta' ),
		array( 'file' => 'wordpress.png', 'name' => 'WordPress' ),
		array( 'file' => 'shopify.svg', 'name' => 'Shopify' ),
		array( 'file' => 'google.svg', 'name' => 'Google Digital Garage' ),
	);
}

/**
 * FAQ (also printed as FAQPage schema).
 *
 * @return array<int, array<string, string>>
 */
function sln_about_faq() {
	return array(
		array(
			'q' => 'Who is behind Smart Leading Solutions?',
			'a' => 'Smart Leading Solutions LLC is a US-registered digital marketing agency, founded in 2018. A regional head leads our team in each market: Muhammed Erenay in the United States, Recep Kırkıl in Australia, Usama Zaid in the UK, and Farooq Saleh in Europe and international markets.',
		),
		array(
			'q' => 'Where is Smart Leading Solutions based?',
			'a' => 'We are a US-based agency, registered as an LLC in the United States. Our US team works with Muhammed Erenay, our Managing Partner for the United States, in Austin, Texas. Our UK, European and Australian teams are led by their regional heads.',
		),
		array(
			'q' => 'Which countries do you work in?',
			'a' => 'We work with businesses in the United States, the United Kingdom, Europe and Australia, and we\'ve delivered projects for clients in 4 countries and 13 US states.',
		),
		array(
			'q' => 'Are you an AI agency?',
			'a' => 'We\'re an AI-powered digital marketing agency. We use AI for research, audits, AI search optimization and automation, and our specialists review every plan and result before it reaches you.',
		),
		array(
			'q' => 'What does the contract include?',
			'a' => 'Your contract is with Smart Leading Solutions LLC, follows US law and the local laws where you operate, and lists every milestone with the date it\'s due. We guarantee those milestones are delivered on time, and if we miss one, we refund that month\'s fee.',
		),
		array(
			'q' => 'Do you guarantee rankings?',
			'a' => 'No. Nobody controls Google\'s or AI platforms\' results, so we don\'t promise a #1 spot. What we guarantee is the work: the milestones and dates written into your contract, with that month\'s fee refunded if we miss one.',
		),
		array(
			'q' => 'How do you report results?',
			'a' => 'Every client gets reporting in leads and sales, not just clicks and rankings, through Lead Analytics, our own reporting dashboard, and a monthly review with their regional head.',
		),
		array(
			'q' => 'How do I get started?',
			'a' => 'Book a free call with the head of your region. We\'ll look at your current marketing and show you where the next lead can come from.',
		),
	);
}

/**
 * Styles and script for the rebuilt sections, plus the reused homepage
 * logo strip and case study fan.
 */
function sln_about_page_assets() {
	if ( ! function_exists( 'sln_is_about_page' ) || ! sln_is_about_page() ) {
		return;
	}

	$css = SLN_THEME_DIR . '/assets/css/about-v2.css';
	$js  = SLN_THEME_DIR . '/assets/js/about-v2.js';

	wp_enqueue_style( 'sln-about-v2', SLN_THEME_URI . '/assets/css/about-v2.css', array( 'sln-main' ), file_exists( $css ) ? (string) filemtime( $css ) : SLN_THEME_VERSION );
	wp_enqueue_script( 'sln-about-v2', SLN_THEME_URI . '/assets/js/about-v2.js', array(), file_exists( $js ) ? (string) filemtime( $js ) : SLN_THEME_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	// Proof: homepage logo strip + case study fan.
	wp_enqueue_style( 'sln-home-trust', SLN_THEME_URI . '/assets/css/home-trust.css', array( 'sln-main' ), SLN_THEME_VERSION );
	wp_enqueue_style( 'sln-home-cases', SLN_THEME_URI . '/assets/css/home-cases.css', array( 'sln-main' ), SLN_THEME_VERSION );
	wp_enqueue_script( 'sln-home-cases', SLN_THEME_URI . '/assets/js/home-cases.js', array(), SLN_THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'sln_about_page_assets', 30 );

/**
 * FAQPage schema for the About FAQ.
 */
function sln_about_faq_schema() {
	if ( ! function_exists( 'sln_is_about_page' ) || ! sln_is_about_page() ) {
		return;
	}

	$items = array();
	foreach ( sln_about_faq() as $faq ) {
		$items[] = array(
			'@type'          => 'Question',
			'name'           => $faq['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['a'],
			),
		);
	}

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'@id'        => get_permalink() . '#faq',
		'mainEntity' => $items,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'sln_about_faq_schema', 30 );

<?php
/**
 * LeadLeak Chrome extension page (/tools/leadleak/).
 *
 * Copy comes from the extension's Chrome Web Store listing. Images are the
 * listing's screenshots, stored in assets/images/leadleak/.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_LL_TEMPLATE', 'leadleak-page-template.php' );
define( 'SLN_LL_STORE_URL', 'https://chromewebstore.google.com/detail/leadleak-conversion-track/hbmadklmpfohclimjfioeokcjjkejaei' );
define( 'SLN_LL_VIDEO_ID', 'efJ0X1WpgTw' );

/**
 * Is the current request the LeadLeak page?
 *
 * @return bool
 */
function sln_ll_is_page() {
	if ( ! is_page() ) {
		return false;
	}

	if ( is_page_template( SLN_LL_TEMPLATE ) ) {
		return true;
	}

	$post = get_queried_object();

	return $post instanceof WP_Post && 'leadleak' === $post->post_name;
}

/**
 * Use the LeadLeak template for the "leadleak" page when no template is chosen.
 *
 * @param string $template Template path.
 * @return string
 */
function sln_ll_template_include( $template ) {
	$post = get_queried_object();

	if ( is_page() && $post instanceof WP_Post && 'leadleak' === $post->post_name && '' === get_page_template_slug( $post ) ) {
		$file = locate_template( SLN_LL_TEMPLATE );

		if ( $file ) {
			return $file;
		}
	}

	return $template;
}
add_filter( 'template_include', 'sln_ll_template_include', 20 );

/**
 * /tools/ has no page of its own yet: send it to LeadLeak, the only tool.
 */
function sln_ll_tools_redirect() {
	if ( ! is_page() ) {
		return;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || 'tools' !== $post->post_name || 0 !== (int) $post->post_parent ) {
		return;
	}

	$tool = get_page_by_path( 'tools/leadleak' );

	if ( $tool instanceof WP_Post && 'publish' === $tool->post_status ) {
		wp_safe_redirect( get_permalink( $tool ), 302 );
		exit;
	}
}
add_action( 'template_redirect', 'sln_ll_tools_redirect' );

/**
 * Body class.
 *
 * @param array<int, string> $classes Classes.
 * @return array<int, string>
 */
function sln_ll_body_class( $classes ) {
	if ( sln_ll_is_page() ) {
		$classes[] = 'sln-ll';
	}

	return $classes;
}
add_filter( 'body_class', 'sln_ll_body_class' );

/**
 * Enqueue page assets.
 */
function sln_ll_enqueue_assets() {
	if ( ! sln_ll_is_page() ) {
		return;
	}

	$css = SLN_THEME_DIR . '/assets/css/leadleak-page.css';
	$js  = SLN_THEME_DIR . '/assets/js/leadleak-page.js';

	wp_enqueue_style(
		'sln-leadleak-page',
		SLN_THEME_URI . '/assets/css/leadleak-page.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION . '.' . ( file_exists( $css ) ? filemtime( $css ) : '0' )
	);

	wp_enqueue_script(
		'sln-leadleak-page',
		SLN_THEME_URI . '/assets/js/leadleak-page.js',
		array(),
		SLN_THEME_VERSION . '.' . ( file_exists( $js ) ? filemtime( $js ) : '0' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sln_ll_enqueue_assets' );

/**
 * Preload the hero image.
 */
function sln_ll_preload_hero() {
	if ( sln_ll_is_page() ) {
		printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( sln_ll_img( 'popup-lead-leaks.webp' ) ) );
	}
}
add_action( 'wp_head', 'sln_ll_preload_hero', 3 );

/**
 * Image URL.
 *
 * @param string $file File name in assets/images/leadleak/.
 * @return string
 */
function sln_ll_img( $file ) {
	return SLN_THEME_URI . '/assets/images/leadleak/' . $file;
}

/**
 * Icon: page-specific icons, falling back to the trust-page icon set.
 *
 * @param string $key   Icon key.
 * @param string $class Extra class.
 * @return string
 */
function sln_ll_icon( $key, $class = '' ) {
	$paths = array(
		'activity'  => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
		'copy'      => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
		'repeat'    => '<path d="m17 2 4 4-4 4"/><path d="M3 11v-1a4 4 0 0 1 4-4h14"/><path d="m7 22-4-4 4-4"/><path d="M21 13v1a4 4 0 0 1-4 4H3"/>',
		'phone-off' => '<path d="M10.7 13.3a16 16 0 0 0 3.4 2.6l1.3-1.3a2 2 0 0 1 2.1-.4c.8.3 1.7.5 2.6.6A2 2 0 0 1 22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 4.1 4.2 2 2 0 0 1 6.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.4 2.1L10 9.7"/><path d="M22 2 2 22"/>',
		'form'      => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 8h10M7 12h10M7 16h5"/>',
		'zap'       => '<path d="M13 2 3 14h9l-1 8 10-12h-9z"/>',
		'bot'       => '<rect x="4" y="8" width="16" height="12" rx="2"/><path d="M12 8V4M8 4h8M9 13v2M15 13v2"/>',
		'code'      => '<path d="m16 18 6-6-6-6M8 6l-6 6 6 6"/>',
		'eye-off'   => '<path d="M10.7 5.1A10.9 10.9 0 0 1 12 5c7 0 10 7 10 7a13 13 0 0 1-1.7 2.7"/><path d="M6.6 6.6A13.5 13.5 0 0 0 2 12s3 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/><path d="M2 2l20 20"/>',
		'play'      => '<path d="m7 4 13 8-13 8z"/>',
		'download'  => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5M12 15V3"/>',
		'click'     => '<path d="m9 9 5 12 1.8-5.2L21 14z"/><path d="M7.2 2.2 8 5.1M5.1 8l-2.9-.8M14 4.1 12 6M6 12l-1.9 2"/>',
		'search'    => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
		'user-x'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m17 8 5 5M22 8l-5 5"/>',
		'check'     => '<path d="M20 6 9 17l-5-5"/>',
		'x'         => '<path d="M18 6 6 18M6 6l12 12"/>',
	);

	if ( ! isset( $paths[ $key ] ) ) {
		return function_exists( 'sln_legal_icon' ) ? sln_legal_icon( $key, $class ) : '';
	}

	return sprintf(
		'<svg class="sln-legal-icon %1$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		esc_attr( $class ),
		$paths[ $key ]
	);
}

/**
 * Page copy (from the Chrome Web Store listing).
 *
 * @return array<string, mixed>
 */
function sln_ll_content() {
	return array(
		'hero'    => array(
			'eyebrow' => __( 'Free Chrome extension', 'smart-leading-net' ),
			'title'   => __( 'Free AI Visibility & Conversion Tracking Checker', 'smart-leading-net' ),
			'lede'    => __( 'Is your website quietly losing leads? And can AI search tools find and recommend your business? LeadLeak checks any website in one click and explains the problems in plain English.', 'smart-leading-net' ),
			'chips'   => array(
				array( 'check', __( 'Free to install', 'smart-leading-net' ) ),
				array( 'user-x', __( 'No account needed', 'smart-leading-net' ) ),
				array( 'lock', __( 'Runs in your browser', 'smart-leading-net' ) ),
			),
		),
		'scores'  => array(
			array(
				'key'    => 'leads',
				'tab'    => __( 'Lead leaks', 'smart-leading-net' ),
				'kicker' => __( 'Lead Leak Scanner', 'smart-leading-net' ),
				'title'  => __( 'See why a website is losing leads in one click', 'smart-leading-net' ),
				'text'   => __( 'Get a Lead Health score from 0 to 100 and see where leads slip through.', 'smart-leading-net' ),
				'points' => array(
					__( 'Checks GA4, Google Ads, Meta Pixel, GTM and call tracking, and whether they actually send data', 'smart-leading-net' ),
					__( 'Finds tags that fire twice and double-count your conversions', 'smart-leading-net' ),
					__( 'Flags phone numbers that can’t be tapped, missing or long forms, and no clear call to action', 'smart-leading-net' ),
					__( 'Checks chat, online booking, reviews and trust signals', 'smart-leading-net' ),
					__( 'Measures page speed and layout stability', 'smart-leading-net' ),
				),
				'image'  => 'popup-lead-leaks.webp',
				'alt'    => __( 'LeadLeak popup showing a Lead Health score of 65 with tracking, lead capture and experience scores', 'smart-leading-net' ),
				'score'  => 65,
			),
			array(
				'key'    => 'ai',
				'tab'    => __( 'AI visibility', 'smart-leading-net' ),
				'kicker' => __( 'AI Visibility Checker', 'smart-leading-net' ),
				'title'  => __( 'Can ChatGPT, Gemini and Perplexity find and cite you?', 'smart-leading-net' ),
				'text'   => __( 'Get an AI Visibility score from 0 to 100, with a plain-English fix for every issue.', 'smart-leading-net' ),
				'points' => array(
					__( 'Checks whether AI search crawlers are blocked by your robots.txt', 'smart-leading-net' ),
					__( 'Finds content that crawlers can’t read without JavaScript', 'smart-leading-net' ),
					__( 'Reviews schema, FAQs and other signals that mark up your business information', 'smart-leading-net' ),
					__( 'Checks whether your pages give direct answers, facts and sources that AI tools like to quote', 'smart-leading-net' ),
				),
				'image'  => 'popup-ai-visibility.webp',
				'alt'    => __( 'LeadLeak popup showing an AI Visibility score of 89 with AI access checks', 'smart-leading-net' ),
				'score'  => 89,
			),
		),
		'leaks'   => array(
			array( 'activity', __( 'Tracking that isn’t sending data', 'smart-leading-net' ), __( 'Analytics or ad conversion tags installed, but no hits are reaching them.', 'smart-leading-net' ) ),
			array( 'repeat', __( 'Conversions counted twice', 'smart-leading-net' ), __( 'Tags that fire twice and make your results look better than they are.', 'smart-leading-net' ) ),
			array( 'phone-off', __( 'Phone numbers you can’t tap', 'smart-leading-net' ), __( 'Mobile visitors can’t tap to call, and those calls can’t be tracked.', 'smart-leading-net' ) ),
			array( 'form', __( 'Missing or long forms', 'smart-leading-net' ), __( 'No form, a form that asks too much, or no clear call to action.', 'smart-leading-net' ) ),
			array( 'message', __( 'Weak trust signals', 'smart-leading-net' ), __( 'No chat, online booking or reviews where visitors look for them.', 'smart-leading-net' ) ),
			array( 'zap', __( 'Slow, jumpy pages', 'smart-leading-net' ), __( 'Page speed and layout shifts that push visitors away.', 'smart-leading-net' ) ),
			array( 'bot', __( 'AI crawlers blocked', 'smart-leading-net' ), __( 'A robots.txt rule that keeps AI search bots off your site.', 'smart-leading-net' ) ),
			array( 'code', __( 'Content hidden behind JavaScript', 'smart-leading-net' ), __( 'Text crawlers can’t read, so AI tools can’t quote it.', 'smart-leading-net' ) ),
		),
		'live'    => array(
			array( 'click', __( 'Start the test', 'smart-leading-net' ), __( 'Open LeadLeak on your page and click “Start live test”.', 'smart-leading-net' ) ),
			array( 'phone', __( 'Call or send a test form', 'smart-leading-net' ), __( 'Tap the phone number or submit a test enquiry, just like a customer would.', 'smart-leading-net' ) ),
			array( 'activity', __( 'See what really fired', 'smart-leading-net' ), __( 'Reopen LeadLeak to see which tracking events fired. If nothing fired, you found a leak.', 'smart-leading-net' ) ),
		),
		'tracker' => array(
			__( 'Works on ChatGPT, Gemini, Perplexity and Google AI Overviews', 'smart-leading-net' ),
			__( 'Shows every website the AI answer cites', 'smart-leading-net' ),
			__( 'Tracks your brand and your competitors', 'smart-leading-net' ),
			__( 'Builds your AI share-of-voice log over time', 'smart-leading-net' ),
		),
		'privacy' => array(
			array( 'lock', __( 'Runs in your browser', 'smart-leading-net' ), __( 'Every check happens on your own computer.', 'smart-leading-net' ) ),
			array( 'user-x', __( 'No account needed', 'smart-leading-net' ), __( 'Install it and start scanning. No sign-up.', 'smart-leading-net' ) ),
			array( 'eye-off', __( 'Nothing sent to a server', 'smart-leading-net' ), __( 'What you scan is never sent to us or anyone else.', 'smart-leading-net' ) ),
			array( 'click', __( 'Reads only when you click', 'smart-leading-net' ), __( 'A page is read only when you click the LeadLeak icon.', 'smart-leading-net' ) ),
		),
		'faq'     => array(
			array(
				__( 'Is LeadLeak free?', 'smart-leading-net' ),
				__( 'Yes. LeadLeak is free to install from the Chrome Web Store, and you don’t need an account to use it.', 'smart-leading-net' ),
			),
			array(
				__( 'Which tracking tools does it check?', 'smart-leading-net' ),
				__( 'LeadLeak checks Google Analytics 4, Google Ads conversion tags, the Meta Pixel, Google Tag Manager and call tracking. It shows whether each one is installed, whether it is actually sending data, and whether any tag fires twice.', 'smart-leading-net' ),
			),
			array(
				__( 'How does the AI visibility check work?', 'smart-leading-net' ),
				__( 'It checks whether AI search crawlers are allowed by your robots.txt, whether your content can be read without JavaScript, whether your business information is marked up with schema, and whether your pages give direct answers that AI tools can quote. It also reads your llms.txt file if you have one. You get an AI Visibility score from 0 to 100 and a plain-English fix for each issue.', 'smart-leading-net' ),
			),
			array(
				__( 'Which AI tools does the AI Answer Tracker work with?', 'smart-leading-net' ),
				__( 'ChatGPT, Gemini, Perplexity and Google AI Overviews. Open an AI answer, click LeadLeak, and see which websites were cited and whether your brand appears.', 'smart-leading-net' ),
			),
			array(
				__( 'Can I scan a competitor’s website?', 'smart-leading-net' ),
				__( 'Yes. LeadLeak checks any website you open in Chrome, so you can compare your site with competitors.', 'smart-leading-net' ),
			),
			array(
				__( 'Does LeadLeak send my data anywhere?', 'smart-leading-net' ),
				__( 'No. LeadLeak runs entirely in your browser. Nothing you scan is sent to our servers or to anyone else, and your settings are saved only on your device.', 'smart-leading-net' ),
			),
		),
	);
}

/**
 * Structured data: SoftwareApplication + FAQPage.
 */
function sln_ll_schema() {
	if ( ! sln_ll_is_page() ) {
		return;
	}

	$content = sln_ll_content();
	$faq     = array();

	foreach ( $content['faq'] as $item ) {
		$faq[] = array(
			'@type'          => 'Question',
			'name'           => $item[0],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $item[1],
			),
		);
	}

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'               => 'SoftwareApplication',
				'name'                => 'LeadLeak: Conversion Tracking Checker & AI SEO Visibility Scanner',
				'applicationCategory' => 'BrowserApplication',
				'operatingSystem'     => 'Google Chrome',
				'description'         => $content['hero']['lede'],
				'url'                 => get_permalink(),
				'downloadUrl'         => SLN_LL_STORE_URL,
				'image'               => sln_ll_img( 'leadleak-icon.webp' ),
				'screenshot'          => sln_ll_img( 'full-report.webp' ),
				'offers'              => array(
					'@type'         => 'Offer',
					'price'         => '0',
					'priceCurrency' => 'USD',
				),
				'publisher'           => array(
					'@type' => 'Organization',
					'name'  => 'Smart Leading Solutions',
					'url'   => home_url( '/' ),
				),
			),
			array(
				'@type'      => 'FAQPage',
				'mainEntity' => $faq,
			),
		),
	);

	printf( '<script type="application/ld+json">%s</script>' . "\n", wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) );
}
add_action( 'wp_head', 'sln_ll_schema', 30 );

<?php
/**
 * Trust pages (Privacy Policy, Terms, Cookie Policy, Disclaimer, Editorial Policy).
 *
 * The policy text lives in the page's normal WordPress content. Each H2 becomes
 * a numbered section card and a table-of-contents entry. A paragraph with the
 * CSS class "legal-plain" is shown as an "In plain English" summary, and a group
 * with the class "legal-callout" as a highlighted block.
 *
 * Page-specific extras (hero line, "at a glance" cards, section icons) are set
 * in sln_legal_definitions(), keyed by page slug.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_LEGAL_TEMPLATE', 'legal-page-template.php' );

/**
 * Per-page settings, keyed by page slug.
 *
 * @return array<string, array<string, mixed>>
 */
function sln_legal_definitions() {
	return array(
		'privacy-policy' => array(
			'key'     => 'privacy',
			'label'   => __( 'Privacy Policy', 'smart-leading-net' ),
			'lede'    => __( 'What we collect when you use our website, forms, AI chat and text messages, why we collect it, and how you stay in control.', 'smart-leading-net' ),
			'updated' => '2026-12-17',
			'glance'  => array(
				array(
					'icon'  => 'inbox',
					'title' => __( 'What we collect', 'smart-leading-net' ),
					'text'  => __( 'Only what you type into our forms or chat, plus basic visit data from cookies.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'target',
					'title' => __( 'Why we use it', 'smart-leading-net' ),
					'text'  => __( 'To reply to you, prepare audits and proposals, and run the services you ask for.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'ban',
					'title' => __( 'We never sell it', 'smart-leading-net' ),
					'text'  => __( 'Your details are never sold, and your phone number is never shared for marketing.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'sliders',
					'title' => __( 'You stay in control', 'smart-leading-net' ),
					'text'  => __( 'Ask to see, fix or delete your data, or reply STOP to end text messages.', 'smart-leading-net' ),
				),
			),
			'icons'   => array(
				'who-we-are'                     => 'building',
				'information-we-collect'         => 'inbox',
				'how-we-use-your-information'    => 'target',
				'ai-chat-assistant'              => 'message',
				'text-messages-sms'              => 'smartphone',
				'cookies-and-tracking'           => 'cookie',
				'who-we-share-it-with'           => 'share',
				'how-long-we-keep-it'            => 'clock',
				'how-we-protect-it'              => 'lock',
				'your-rights-and-choices'        => 'sliders',
				'childrens-privacy'              => 'users',
				'leadleak-chrome-extension'      => 'puzzle',
				'cabinet-visualizer-app'         => 'palette',
				'catazilo-wordpress-plugin'      => 'list',
				'changes-to-this-policy'         => 'refresh',
			),
		),
		'terms-conditions' => array(
			'key'     => 'terms',
			'label'   => __( 'Terms & Conditions', 'smart-leading-net' ),
			'lede'    => __( 'The ground rules for using our website, forms, AI chat and SMS messages, written so you can actually read them.', 'smart-leading-net' ),
			'updated' => '2026-12-17',
			'glance'  => array(
				array(
					'icon'  => 'smartphone',
					'title' => __( 'Texts only with consent', 'smart-leading-net' ),
					'text'  => __( 'We text only people who opt in. Reply STOP to stop or HELP for help.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'handshake',
					'title' => __( 'No-obligation audits', 'smart-leading-net' ),
					'text'  => __( 'Free audits and proposals don’t commit you to anything. Paid work has its own agreement.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'copyright',
					'title' => __( 'Our content is ours', 'smart-leading-net' ),
					'text'  => __( 'Read and print it for yourself, but ask before you copy or reuse it.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'scale',
					'title' => __( 'Texas law applies', 'smart-leading-net' ),
					'text'  => __( 'These terms are governed by the laws of the State of Texas, USA.', 'smart-leading-net' ),
				),
			),
			'icons'   => array(
				'sms-messaging-terms'               => 'smartphone',
				'using-our-website'                 => 'globe',
				'our-services-audits-and-proposals' => 'handshake',
				'intellectual-property'             => 'copyright',
				'disclaimers'                       => 'alert',
				'third-party-purchases'             => 'cart',
				'catazilo-open-source-wordpress-plugin' => 'file-text',
				'accounts-and-passwords'            => 'key',
				'ending-access'                     => 'ban',
				'governing-law'                     => 'scale',
				'changes-to-these-terms'            => 'refresh',
			),
		),
		'cookie-policy'    => array(
			'key'     => 'cookies',
			'label'   => __( 'Cookie Policy', 'smart-leading-net' ),
			'lede'    => __( 'Every cookie and browser storage item our website uses, what each one does, and how to switch them off.', 'smart-leading-net' ),
			'updated' => '2026-12-07',
			'glance'  => array(
				array(
					'icon'  => 'line-chart',
					'title' => __( 'Analytics only', 'smart-leading-net' ),
					'text'  => __( 'Google Analytics counts visits with a random ID, not your name.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'ban',
					'title' => __( 'No ad cookies', 'smart-leading-net' ),
					'text'  => __( 'We don’t use advertising or retargeting cookies on this website.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'message',
					'title' => __( 'Chat stays on your device', 'smart-leading-net' ),
					'text'  => __( 'Your AI chat history is saved in your own browser.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'sliders',
					'title' => __( 'Switch them off', 'smart-leading-net' ),
					'text'  => __( 'Block cookies in your browser. The website still works.', 'smart-leading-net' ),
				),
			),
			'icons'   => array(
				'what-cookies-are'         => 'cookie',
				'cookies-we-use'           => 'list',
				'third-party-content'      => 'globe',
				'how-to-control-cookies'   => 'sliders',
				'changes-to-this-policy'   => 'refresh',
			),
		),
		'disclaimer'       => array(
			'key'     => 'disclaimer',
			'label'   => __( 'Disclaimer', 'smart-leading-net' ),
			'lede'    => __( 'How to read the results, case studies, reviews and advice on our website, honestly and in context.', 'smart-leading-net' ),
			'updated' => '2026-12-07',
			'glance'  => array(
				array(
					'icon'  => 'shield',
					'title' => __( 'Real results only', 'smart-leading-net' ),
					'text'  => __( 'Our figures come from real client work, never made-up numbers.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'trending-up',
					'title' => __( 'Results vary', 'smart-leading-net' ),
					'text'  => __( 'Every business is different. Past results aren’t a promise.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'ban',
					'title' => __( 'No ranking guarantees', 'smart-leading-net' ),
					'text'  => __( 'Nobody controls Google, so we never promise a #1 spot.', 'smart-leading-net' ),
				),
				array(
					'icon'  => 'book',
					'title' => __( 'General information', 'smart-leading-net' ),
					'text'  => __( 'Guides and AI chat answers aren’t advice for your exact situation.', 'smart-leading-net' ),
				),
			),
			'icons'   => array(
				'results-and-case-studies'                 => 'trending-up',
				'no-guaranteed-rankings-or-results'        => 'ban',
				'reviews-and-testimonials'                 => 'star',
				'general-information-not-professional-advice' => 'book',
				'partner-badges-and-trademarks'            => 'award',
				'links-to-other-websites'                  => 'link',
				'changes-to-this-disclaimer'               => 'refresh',
			),
		),
	);
}

/**
 * Definition for the current (or given) page, or null when it is not a trust page.
 *
 * @param int|WP_Post|null $post Page.
 * @return array<string, mixed>|null
 */
function sln_legal_get_definition( $post = null ) {
	$post = get_post( $post );

	if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
		return null;
	}

	$defs = sln_legal_definitions();

	return $defs[ $post->post_name ] ?? null;
}

/**
 * Which trust pages use the new design. Others keep their current look until
 * their content is rewritten (the Privacy Policy is the pilot).
 *
 * @return array<int, string>
 */
function sln_legal_enabled_slugs() {
	return array( 'privacy-policy', 'terms-conditions', 'terms-of-service', 'cookie-policy', 'disclaimer', 'editorial-policy' );
}

/**
 * Is the current request a trust page in the new design?
 *
 * @return bool
 */
function sln_legal_is_page() {
	if ( ! is_page() ) {
		return false;
	}

	if ( is_page_template( SLN_LEGAL_TEMPLATE ) ) {
		return true;
	}

	$post = get_queried_object();

	return $post instanceof WP_Post && in_array( $post->post_name, sln_legal_enabled_slugs(), true );
}

/**
 * Use the trust-page template for enabled slugs that have no template chosen.
 *
 * @param string $template Template path.
 * @return string
 */
function sln_legal_template_include( $template ) {
	if ( ! is_page() || is_page_template( SLN_LEGAL_TEMPLATE ) ) {
		return $template;
	}

	$post   = get_queried_object();
	$chosen = $post instanceof WP_Post ? get_page_template_slug( $post ) : '';

	if ( $post instanceof WP_Post && '' === $chosen && in_array( $post->post_name, sln_legal_enabled_slugs(), true ) ) {
		$file = locate_template( SLN_LEGAL_TEMPLATE );

		if ( $file ) {
			return $file;
		}
	}

	return $template;
}
add_filter( 'template_include', 'sln_legal_template_include', 20 );

/**
 * Body class for styling hooks.
 *
 * @param array<int, string> $classes Classes.
 * @return array<int, string>
 */
function sln_legal_body_class( $classes ) {
	if ( sln_legal_is_page() ) {
		$classes[] = 'sln-legal';
	}

	return $classes;
}
add_filter( 'body_class', 'sln_legal_body_class' );

/**
 * Enqueue trust-page assets.
 */
function sln_legal_enqueue_assets() {
	if ( ! sln_legal_is_page() ) {
		return;
	}

	if ( function_exists( 'sln_enqueue_page_banner_assets' ) ) {
		sln_enqueue_page_banner_assets();
	}

	$css = SLN_THEME_DIR . '/assets/css/legal-page.css';
	$js  = SLN_THEME_DIR . '/assets/js/legal-page.js';

	wp_enqueue_style(
		'sln-legal-page',
		SLN_THEME_URI . '/assets/css/legal-page.css',
		array( 'sln-page-banner' ),
		SLN_THEME_VERSION . '.' . ( file_exists( $css ) ? filemtime( $css ) : '0' )
	);

	wp_enqueue_script(
		'sln-legal-page',
		SLN_THEME_URI . '/assets/js/legal-page.js',
		array(),
		SLN_THEME_VERSION . '.' . ( file_exists( $js ) ? filemtime( $js ) : '0' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sln_legal_enqueue_assets' );

/**
 * URL of a trust page by key, or '' when that page does not exist yet.
 *
 * @param string $key privacy|terms|cookies|disclaimer|editorial.
 * @return string
 */
function sln_legal_page_url( $key ) {
	$slugs = array(
		'privacy'    => array( 'privacy-policy' ),
		'terms'      => array( 'terms-conditions', 'terms-of-service' ),
		'cookies'    => array( 'cookie-policy' ),
		'disclaimer' => array( 'disclaimer' ),
		'editorial'  => array( 'editorial-policy' ),
	);

	foreach ( $slugs[ $key ] ?? array() as $slug ) {
		$page = get_page_by_path( $slug );

		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}

	return '';
}

/**
 * Related trust pages for the strip at the bottom of each page.
 *
 * @param string $current Current page key.
 * @return array<int, array<string, string>>
 */
function sln_legal_related_pages( $current ) {
	$pages = array(
		'privacy'    => array( 'shield', __( 'Privacy Policy', 'smart-leading-net' ), __( 'How we handle your personal information.', 'smart-leading-net' ) ),
		'terms'      => array( 'file-text', __( 'Terms & Conditions', 'smart-leading-net' ), __( 'The rules for using our website and SMS program.', 'smart-leading-net' ) ),
		'cookies'    => array( 'cookie', __( 'Cookie Policy', 'smart-leading-net' ), __( 'The cookies and tags our website uses.', 'smart-leading-net' ) ),
		'disclaimer' => array( 'alert', __( 'Disclaimer', 'smart-leading-net' ), __( 'How to read our results and examples.', 'smart-leading-net' ) ),
		'editorial'  => array( 'pen', __( 'Editorial Policy', 'smart-leading-net' ), __( 'Who writes and checks our content.', 'smart-leading-net' ) ),
	);

	$out = array();

	foreach ( $pages as $key => $page ) {
		if ( $key === $current ) {
			continue;
		}

		$url = sln_legal_page_url( $key );

		if ( '' === $url ) {
			continue;
		}

		$out[] = array(
			'icon'  => $page[0],
			'title' => $page[1],
			'text'  => $page[2],
			'url'   => $url,
		);
	}

	return $out;
}

/**
 * Split rendered content into an intro and H2 sections.
 *
 * @param string $html Rendered content.
 * @return array{intro:string,sections:array<int,array{id:string,title:string,body:string}>}
 */
function sln_legal_split_sections( $html ) {
	$parts    = preg_split( '/(<h2\b[^>]*>.*?<\/h2>)/is', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$intro    = '';
	$sections = array();
	$used     = array();
	$count    = count( $parts );

	for ( $i = 0; $i < $count; $i++ ) {
		$part = $parts[ $i ];

		if ( ! preg_match( '/^<h2\b([^>]*)>(.*?)<\/h2>$/is', $part, $m ) ) {
			if ( empty( $sections ) ) {
				$intro .= $part;
			}
			continue;
		}

		$title = trim( wp_strip_all_tags( $m[2] ) );
		$id    = '';

		if ( preg_match( '/\bid=["\']([^"\']+)["\']/i', $m[1], $idm ) ) {
			$id = sanitize_title( $idm[1] );
		}

		if ( '' === $id ) {
			$id = sanitize_title( str_replace( array( '’', "'" ), '', $title ) );
		}

		$base = $id;
		$n    = 2;

		while ( isset( $used[ $id ] ) ) {
			$id = $base . '-' . $n++;
		}

		$used[ $id ] = true;

		$sections[] = array(
			'id'    => $id,
			'title' => $title,
			'body'  => $parts[ $i + 1 ] ?? '',
		);

		++$i;
	}

	return array(
		'intro'    => $intro,
		'sections' => $sections,
	);
}

/**
 * Minutes to read the given HTML.
 *
 * @param string $html HTML.
 * @return int
 */
function sln_legal_reading_minutes( $html ) {
	$words = str_word_count( wp_strip_all_tags( (string) $html ) );

	return max( 1, (int) ceil( $words / 230 ) );
}

/**
 * Inline SVG icon (Lucide-style line icons).
 *
 * @param string $key   Icon key.
 * @param string $class Extra class.
 * @return string
 */
function sln_legal_icon( $key, $class = '' ) {
	$paths = array(
		'inbox'      => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.7 4H7.3a2 2 0 0 0-1.8 1.1z"/>',
		'target'     => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
		'ban'        => '<circle cx="12" cy="12" r="9"/><path d="m5.6 5.6 12.8 12.8"/>',
		'sliders'    => '<path d="M4 21v-7"/><path d="M4 10V3"/><path d="M12 21v-9"/><path d="M12 8V3"/><path d="M20 21v-5"/><path d="M20 12V3"/><path d="M1 14h6"/><path d="M9 8h6"/><path d="M17 16h6"/>',
		'building'   => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/>',
		'message'    => '<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/>',
		'smartphone' => '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/>',
		'cookie'     => '<path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5"/><path d="M8.5 8.5h.01M16 15.5h.01M12 12h.01M11 17h.01M7 14h.01"/>',
		'share'      => '<circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"/>',
		'clock'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'lock'       => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
		'users'      => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>',
		'palette'    => '<path d="M12 2a10 10 0 0 0 0 20c.9 0 1.6-.7 1.6-1.7 0-.4-.2-.8-.4-1.1-.3-.3-.4-.7-.4-1.1a1.7 1.7 0 0 1 1.7-1.7h2c3 0 5.5-2.5 5.5-5.5C22 6 17.5 2 12 2z"/><circle cx="13.5" cy="6.5" r="1"/><circle cx="17.5" cy="10.5" r="1"/><circle cx="8.5" cy="7.5" r="1"/><circle cx="6.5" cy="12.5" r="1"/>',
		'puzzle'     => '<path d="M19.4 14.6a2.4 2.4 0 1 0 0-4.6H18V7a1 1 0 0 0-1-1h-3V4.6a2.4 2.4 0 1 0-4.6 0V6H6a1 1 0 0 0-1 1v3h1.4a2.4 2.4 0 1 1 0 4.6H5V18a1 1 0 0 0 1 1h3v-1.4a2.4 2.4 0 1 1 4.6 0V19H17a1 1 0 0 0 1-1v-3.4z"/>',
		'refresh'    => '<path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/>',
		'mail'       => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
		'phone'      => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.4 2.1L8 9.7a16 16 0 0 0 6.3 6.3l1.3-1.3a2 2 0 0 1 2.1-.4c.8.3 1.7.5 2.6.6a2 2 0 0 1 1.7 2z"/>',
		'map-pin'    => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
		'shield'     => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
		'file-text'  => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8M8 9h2"/>',
		'alert'      => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
		'pen'        => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
		'calendar'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
		'book'       => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V2H6.5A2.5 2.5 0 0 0 4 4.5z"/><path d="M4 19.5A2.5 2.5 0 0 0 6.5 22H20v-5"/>',
		'printer'    => '<path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
		'list'       => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
		'arrow-up'   => '<path d="m18 15-6-6-6 6"/>',
		'arrow'      => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'chevron'    => '<path d="m6 9 6 6 6-6"/>',
		'handshake'  => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.9-3.9a3 3 0 0 0-4.2 0l-.9.9a1 1 0 1 1-3-3l2.8-2.8a5.8 5.8 0 0 1 7.1-.9l.5.3a4 4 0 0 0 2.6.6H21"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
		'copyright'  => '<circle cx="12" cy="12" r="9"/><path d="M14.8 9.2a4 4 0 1 0 0 5.6"/>',
		'scale'      => '<path d="m16 16 3-8 3 8c-.9.6-1.9 1-3 1s-2.1-.4-3-1z"/><path d="m2 16 3-8 3 8c-.9.6-1.9 1-3 1s-2.1-.4-3-1z"/><path d="M7 21h10M12 3v18M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>',
		'globe'      => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'cart'       => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 2-1.5L21 8H6"/>',
		'key'        => '<circle cx="7.5" cy="15.5" r="4.5"/><path d="m10.7 12.3 9.3-9.3M16 7l3 3M19 4l2 2"/>',
		'line-chart' => '<path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/>',
		'trending-up' => '<path d="m22 7-8.5 8.5-5-5L2 17"/><path d="M16 7h6v6"/>',
		'star'       => '<path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/>',
		'award'      => '<circle cx="12" cy="8" r="6"/><path d="M15.5 13 17 22l-5-3-5 3 1.5-9"/>',
		'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
		'bot'        => '<rect x="4" y="8" width="16" height="12" rx="2"/><path d="M12 8V4M8 4h8M9 13v2M15 13v2"/>',
		'link'       => '<path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/>',
	);

	if ( ! isset( $paths[ $key ] ) ) {
		$key = 'file-text';
	}

	return sprintf(
		'<svg class="sln-legal-icon %1$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		esc_attr( $class ),
		$paths[ $key ]
	);
}

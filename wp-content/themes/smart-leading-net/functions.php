<?php
/**
 * Smart Leading Net theme functions and definitions.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

	define( 'SLN_THEME_VERSION', '1.8.43' );
define( 'SLN_THEME_DIR', get_template_directory() );
define( 'SLN_THEME_URI', get_template_directory_uri() );
// Google Business Profile listing, linked from the business address.
define( 'SLN_GOOGLE_MAPS_URL', 'https://www.google.com/maps?cid=6751251059214295279' );

require SLN_THEME_DIR . '/inc/theme-setup.php';
require SLN_THEME_DIR . '/inc/template-tags.php';
require SLN_THEME_DIR . '/inc/enqueue-assets.php';
require SLN_THEME_DIR . '/inc/lead-analytics-section.php';
require SLN_THEME_DIR . '/inc/blog-post-helpers.php';
require SLN_THEME_DIR . '/inc/blog-post-meta.php';
require SLN_THEME_DIR . '/inc/blog-block-patterns.php';
require SLN_THEME_DIR . '/inc/ai-seo-helpers.php';
require SLN_THEME_DIR . '/inc/ai-seo-blocks.php';
require SLN_THEME_DIR . '/inc/ai-seo-gutenberg.php';
require SLN_THEME_DIR . '/inc/ai-seo-block-patterns.php';
require SLN_THEME_DIR . '/inc/locel-seo-helpers.php';
require SLN_THEME_DIR . '/inc/locel-seo-gutenberg.php';
require SLN_THEME_DIR . '/inc/locel-seo-block-patterns.php';
require SLN_THEME_DIR . '/inc/founders-behind-helpers.php';
require SLN_THEME_DIR . '/inc/founders-page-data.php';
require SLN_THEME_DIR . '/inc/founders-page-render.php';
require SLN_THEME_DIR . '/inc/founders-page-admin.php';
require SLN_THEME_DIR . '/inc/founders-behind-gutenberg.php';
require SLN_THEME_DIR . '/inc/founders-behind-block-patterns.php';

/**
 * Create Gutenberg landing pages after blocks register.
 * Runs on front-end and admin so a theme file deploy still publishes the pages.
 */
function sln_bootstrap_gutenberg_landing_pages() {
	if ( wp_installing() ) {
		return;
	}

	$created = false;
	if ( function_exists( 'sln_maybe_ensure_ai_seo_page' ) ) {
		$created = sln_maybe_ensure_ai_seo_page() || $created;
	}
	if ( function_exists( 'sln_maybe_ensure_locel_seo_page' ) ) {
		$created = sln_maybe_ensure_locel_seo_page() || $created;
	}
	if ( function_exists( 'sln_maybe_ensure_founders_behind_page' ) ) {
		$created = sln_maybe_ensure_founders_behind_page() || $created;
	}

	if ( $created ) {
		flush_rewrite_rules( false );
	}
}
add_action( 'init', 'sln_bootstrap_gutenberg_landing_pages', 30 );
require SLN_THEME_DIR . '/inc/performance.php';
require SLN_THEME_DIR . '/inc/class-bootstrap-nav-walker.php';
require SLN_THEME_DIR . '/inc/upload-restrictions.php';
require SLN_THEME_DIR . '/inc/our-services-settings.php';
require SLN_THEME_DIR . '/inc/our-services-admin-fields.php';
require SLN_THEME_DIR . '/inc/our-services-admin.php';
require SLN_THEME_DIR . '/inc/our-projects-settings.php';
require SLN_THEME_DIR . '/inc/our-projects-admin.php';
require SLN_THEME_DIR . '/inc/credibility-settings.php';
require SLN_THEME_DIR . '/inc/credibility-admin.php';
require SLN_THEME_DIR . '/inc/settings-save-helpers.php';
require SLN_THEME_DIR . '/inc/growth-pages-cpt.php';
require SLN_THEME_DIR . '/inc/growth-pages-sections.php';
require SLN_THEME_DIR . '/inc/growth-pages-editor.php';
require SLN_THEME_DIR . '/inc/growth-pages-save-helpers.php';
// Debug-only — enable in wp-config: define( 'SLN_GP_SAVE_DEBUG', true );
if ( defined( 'SLN_GP_SAVE_DEBUG' ) && SLN_GP_SAVE_DEBUG ) {
	require SLN_THEME_DIR . '/inc/growth-pages-save-debug.php';
}
require SLN_THEME_DIR . '/inc/growth-pages-meta.php';
require SLN_THEME_DIR . '/inc/growth-pages-growth-metrics-meta.php';
require SLN_THEME_DIR . '/inc/growth-pages-services-meta.php';
require SLN_THEME_DIR . '/inc/growth-pages-client-story-meta.php';
require SLN_THEME_DIR . '/inc/growth-pages-how-work-meta.php';
require SLN_THEME_DIR . '/inc/growth-pages-growth-services-meta.php';
require SLN_THEME_DIR . '/inc/growth-pages-case-studies-meta.php';
require SLN_THEME_DIR . '/inc/growth-pages-why-choose-meta.php';
require SLN_THEME_DIR . '/inc/growth-pages-price-plan-meta.php';
require SLN_THEME_DIR . '/inc/growth-pages-testimonials-meta.php';
require SLN_THEME_DIR . '/inc/growth-pages-cta-banner-meta.php';
require SLN_THEME_DIR . '/inc/ghl-settings.php';
require SLN_THEME_DIR . '/inc/ghl-api.php';
require SLN_THEME_DIR . '/inc/ghl-form-handler.php';
require SLN_THEME_DIR . '/inc/seo-page-data.php';
require SLN_THEME_DIR . '/inc/page-template-admin-helpers.php';
require SLN_THEME_DIR . '/inc/seo-services-helpers.php';
require SLN_THEME_DIR . '/inc/seo-services-save.php';
require SLN_THEME_DIR . '/inc/seo-services-admin-fields.php';
require SLN_THEME_DIR . '/inc/seo-services-admin.php';
require SLN_THEME_DIR . '/inc/seo-services-sections.php';
require SLN_THEME_DIR . '/inc/seo-subpages.php';
require SLN_THEME_DIR . '/inc/digital-marketing-page-data.php';
require SLN_THEME_DIR . '/inc/digital-marketing-helpers.php';
require SLN_THEME_DIR . '/inc/digital-marketing-save.php';
require SLN_THEME_DIR . '/inc/digital-marketing-admin-fields.php';
require SLN_THEME_DIR . '/inc/digital-marketing-admin.php';
require SLN_THEME_DIR . '/inc/web-development-page-data.php';
require SLN_THEME_DIR . '/inc/web-development-helpers.php';
require SLN_THEME_DIR . '/inc/web-development-save.php';
require SLN_THEME_DIR . '/inc/web-development-admin-fields.php';
require SLN_THEME_DIR . '/inc/web-development-admin.php';
require SLN_THEME_DIR . '/inc/careers-page-data.php';
require SLN_THEME_DIR . '/inc/aeo-page-data.php';
require SLN_THEME_DIR . '/inc/aeo-helpers.php';
require SLN_THEME_DIR . '/inc/aeo-save.php';
require SLN_THEME_DIR . '/inc/aeo-admin-fields.php';
require SLN_THEME_DIR . '/inc/aeo-admin.php';
require SLN_THEME_DIR . '/inc/ppc-google-ads-helpers.php';
require SLN_THEME_DIR . '/inc/ppc-google-ads-save.php';
require SLN_THEME_DIR . '/inc/ppc-google-ads-admin-fields.php';
require SLN_THEME_DIR . '/inc/ppc-google-ads-admin.php';
require SLN_THEME_DIR . '/inc/ppc-subpages.php';
require SLN_THEME_DIR . '/inc/ppc-subpage-ui.php';
require SLN_THEME_DIR . '/inc/seo-subpages-v2.php';
require SLN_THEME_DIR . '/inc/seo-hub.php';
require SLN_THEME_DIR . '/inc/portfolio-page-helpers.php';
require SLN_THEME_DIR . '/inc/portfolio-page-save.php';
require SLN_THEME_DIR . '/inc/portfolio-page-admin-fields.php';
require SLN_THEME_DIR . '/inc/portfolio-page-admin.php';
require SLN_THEME_DIR . '/inc/case-study-cpt.php';
require SLN_THEME_DIR . '/inc/case-study-admin.php';
require SLN_THEME_DIR . '/inc/case-study-watermark.php';
require SLN_THEME_DIR . '/inc/case-study-hub-admin.php';
require SLN_THEME_DIR . '/inc/demo-package.php';
require SLN_THEME_DIR . '/inc/demo-importer.php';
require SLN_THEME_DIR . '/inc/demo-exporter.php';
require SLN_THEME_DIR . '/inc/ai-chat-api.php';
require SLN_THEME_DIR . '/inc/home-helpers.php';
require SLN_THEME_DIR . '/inc/home-content-admin.php';
require SLN_THEME_DIR . '/inc/referral-partners.php';
require SLN_THEME_DIR . '/inc/legal-pages.php';
require SLN_THEME_DIR . '/inc/team-page.php';
require SLN_THEME_DIR . '/inc/regional-leads.php';
require SLN_THEME_DIR . '/inc/about-page.php';
require SLN_THEME_DIR . '/inc/leadleak-page.php';
require SLN_THEME_DIR . '/inc/plugin-pages.php';
require SLN_THEME_DIR . '/inc/home-pages-seed.php';
require SLN_THEME_DIR . '/inc/content-sync.php';
require SLN_THEME_DIR . '/inc/content-sync-founders.php';
require SLN_THEME_DIR . '/inc/content-sync-2026-12-07.php';
require SLN_THEME_DIR . '/inc/content-sync-2026-12-16.php';
require SLN_THEME_DIR . '/inc/content-sync-2026-12-17.php';
require SLN_THEME_DIR . '/inc/seo-meta-sync.php';
require SLN_THEME_DIR . '/inc/mega-menu.php';

/**
 * Pages that render the previous homepage sections (template-parts/sections/):
 * the front page and the "Previous Homepage" draft kept for reference.
 *
 * @return bool
 */
function sln_is_home_sections_page() {
	return is_front_page() || is_page_template( 'previous-homepage-template.php' );
}

/**
 * Enqueue hero banner assets on the front page only.
 */
function sln_enqueue_hero_banner_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-hero-banner',
		SLN_THEME_URI . '/assets/css/hero-banner.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-hero-banner',
		SLN_THEME_URI . '/assets/js/hero-banner.js',
		array(),
		SLN_THEME_VERSION,
		true
	);

	$contact_page = get_page_by_path( 'contact-us' );
	$contact_url  = $contact_page ? get_permalink( $contact_page ) : home_url( '/contact-us/' );

	wp_localize_script(
		'sln-hero-banner',
		'slnHeroBanner',
		array(
			'contactUrl' => $contact_url,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_hero_banner_assets' );

/**
 * Enqueue accomplishments section assets on the front page only.
 */
function sln_enqueue_accomplishments_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-accomplishments',
		SLN_THEME_URI . '/assets/css/accomplishments.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-accomplishments',
		SLN_THEME_URI . '/assets/js/accomplishments.js',
		array(),
		SLN_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_accomplishments_assets' );

/**
 * Enqueue businesses choose section assets on the front page only.
 */
function sln_enqueue_businesses_choose_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-businesses-choose',
		SLN_THEME_URI . '/assets/css/businesses-choose.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-businesses-choose',
		SLN_THEME_URI . '/assets/js/businesses-choose.js',
		array(),
		SLN_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_businesses_choose_assets' );

/**
 * Enqueue Why Choose Us section styles on the front page only.
 */
function sln_enqueue_why_choose_us_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-why-choose-us',
		SLN_THEME_URI . '/assets/css/why-choose-us.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_why_choose_us_assets' );

/**
 * Enqueue our services section assets on the front page only.
 */
function sln_enqueue_our_services_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-our-services',
		SLN_THEME_URI . '/assets/css/our-services.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-our-services',
		SLN_THEME_URI . '/assets/js/our-services.js',
		array(),
		SLN_THEME_VERSION,
		true
	);

	$our_services_settings = sln_get_our_services_settings();

	wp_localize_script(
		'sln-our-services',
		'slnOurServices',
		array(
			'counterEnabled'  => ! empty( $our_services_settings['counter']['enabled'] ),
			'counterDuration' => absint( $our_services_settings['counter']['duration'] ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_our_services_assets' );

/**
 * Enqueue case studies section assets on the front page only.
 */
function sln_enqueue_case_studies_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-case-studies',
		SLN_THEME_URI . '/assets/css/case-studies.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_case_studies_assets' );

/**
 * Enqueue workflow section assets on the front page, About Us, and Digital Marketing pages.
 */
function sln_enqueue_workflow_assets() {
	if (
		! sln_is_home_sections_page()
		&& ! is_page_template(
			array(
				'about-us-template.php',
				'about-template.php',
				'digital-marketing-page-template.php',
			)
		)
	) {
		return;
	}

	wp_enqueue_style(
		'sln-workflow',
		SLN_THEME_URI . '/assets/css/workflow.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	// Workflow critical CSS only on About — homepage workflow CSS is deferred.
	if ( is_page_template( array( 'about-us-template.php', 'about-template.php' ) ) ) {
		wp_add_inline_style( 'sln-main', sln_get_workflow_critical_css() );
	}
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_workflow_assets' );

/**
 * Enqueue new section assets on the front page only.
 */
function sln_enqueue_new_section_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-new-section',
		SLN_THEME_URI . '/assets/css/new-section.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_new_section_assets' );

/**
 * Enqueue starts CTA section assets on the front page only.
 */
function sln_enqueue_starts_cta_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-starts-cta',
		SLN_THEME_URI . '/assets/css/starts-cta.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-starts-cta',
		SLN_THEME_URI . '/assets/js/starts-cta.js',
		array(),
		SLN_THEME_VERSION,
		true
	);

	$contact_page = get_page_by_path( 'contact-us' );
	$contact_url  = $contact_page ? get_permalink( $contact_page ) : home_url( '/contact-us/' );

	wp_localize_script(
		'sln-starts-cta',
		'slnStartsCta',
		array(
			'contactUrl' => $contact_url,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_starts_cta_assets' );

/**
 * Enqueue Swiper assets once for homepage sliders.
 */
function sln_enqueue_swiper_assets() {
	wp_enqueue_style(
		'swiper',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
		array(),
		'11.2.10'
	);

	wp_enqueue_script(
		'swiper',
		'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
		array(),
		'11.2.10',
		true
	);

	wp_enqueue_style(
		'sln-swiper-overrides',
		SLN_THEME_URI . '/assets/css/swiper-overrides.css',
		array( 'swiper' ),
		SLN_THEME_VERSION
	);
}

/**
 * Enqueue expertise section assets on the front page only.
 */
function sln_enqueue_expertise_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-expertise',
		SLN_THEME_URI . '/assets/css/expertise.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_expertise_assets' );

/**
 * Enqueue growing section assets on the front page only.
 */
function sln_enqueue_growing_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-growing',
		SLN_THEME_URI . '/assets/css/growing.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-growing',
		SLN_THEME_URI . '/assets/js/growing.js',
		array(),
		SLN_THEME_VERSION,
		true
	);

	wp_localize_script(
		'sln-growing',
		'slnGrowingForm',
		array(
			'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
			'action'           => SLN_GROWING_FORM_AJAX_ACTION,
			'nonce'            => wp_create_nonce( SLN_GROWING_FORM_NONCE_ACTION ),
			'sendingLabel'     => __( 'Sending…', 'smart-leading-net' ),
			'successTitle'     => __( 'Thank You!', 'smart-leading-net' ),
			'successLines'     => array(
				__( 'Your request has been submitted successfully.', 'smart-leading-net' ),
				__( 'A Smart Leading team member will review your information and contact you shortly to discuss your business goals and growth opportunities.', 'smart-leading-net' ),
			),
			'successVisibleMs' => 10000,
			'errorMessage'     => __( 'Something went wrong. Please try again or contact us directly.', 'smart-leading-net' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_growing_assets' );

/**
 * Enqueue our projects section assets on the front page only.
 */
function sln_enqueue_our_project_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	sln_enqueue_swiper_assets();

	wp_enqueue_style(
		'sln-our-project',
		SLN_THEME_URI . '/assets/css/our-project.css',
		array( 'sln-main', 'swiper' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-our-project',
		SLN_THEME_URI . '/assets/js/our-project.js',
		array( 'swiper' ),
		SLN_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_our_project_assets' );

/**
 * Enqueue testimonials section assets on the front page only.
 */
function sln_enqueue_testimonials_assets() {
	if ( ! sln_is_home_sections_page() ) {
		return;
	}

	wp_enqueue_style(
		'sln-testimonials',
		SLN_THEME_URI . '/assets/css/testimonials.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_testimonials_assets' );

/**
 * Enqueue credibility section assets on the front page and Portfolio template.
 */
function sln_enqueue_credibility_assets() {
	if ( ! sln_is_home_sections_page() && ! is_page_template( SLN_PORTFOLIO_TEMPLATE ) ) {
		return;
	}

	wp_enqueue_style(
		'sln-credibility',
		SLN_THEME_URI . '/assets/css/credibility.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_credibility_assets' );

/**
 * Enqueue reusable inner page banner styles.
 */
function sln_enqueue_page_banner_assets() {
	wp_enqueue_style(
		'sln-page-banner',
		SLN_THEME_URI . '/assets/css/page-banner.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);
}

/**
 * Enqueue Contact page template assets.
 */
function sln_enqueue_contact_page_assets() {
	if ( ! is_page_template( array( 'contact-template.php', 'thank-you-template.php' ) ) ) {
		return;
	}

	sln_enqueue_page_banner_assets();

	wp_enqueue_style(
		'sln-contact-page',
		SLN_THEME_URI . '/assets/css/contact-page.css',
		array( 'sln-page-banner' ),
		SLN_THEME_VERSION
	);

	if ( ! is_page_template( 'contact-template.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'intl-tel-input',
		'https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/css/intlTelInput.min.css',
		array(),
		'23.8.0'
	);

	wp_enqueue_script(
		'intl-tel-input',
		'https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/js/intlTelInput.min.js',
		array(),
		'23.8.0',
		true
	);

	wp_enqueue_script(
		'sln-contact-form',
		SLN_THEME_URI . '/assets/js/contact.js',
		array( 'intl-tel-input' ),
		SLN_THEME_VERSION,
		true
	);

	wp_localize_script(
		'sln-contact-form',
		'slnContactForm',
		array(
			'ajaxUrl'          => admin_url( 'admin-ajax.php' ),
			'action'           => SLN_CONTACT_FORM_AJAX_ACTION,
			'nonce'            => wp_create_nonce( SLN_CONTACT_FORM_NONCE_ACTION ),
			'thankYouUrl'      => sln_get_thank_you_page_url(),
			'submitLabel'      => __( 'Submit', 'smart-leading-net' ),
			'submittingLabel'  => __( 'Submitting...', 'smart-leading-net' ),
			'errorMessage'     => __( 'Sorry, something went wrong. Please try again.', 'smart-leading-net' ),
			'utilsScript'      => 'https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/js/utils.js',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_contact_page_assets' );

/**
 * Enqueue About Us page template assets.
 */
function sln_enqueue_about_page_assets() {
	if ( ! is_page_template( array( 'about-us-template.php', 'about-template.php' ) ) ) {
		return;
	}

	// The rebuilt sections load their own assets (inc/about-page.php).
	sln_enqueue_workflow_assets();
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_about_page_assets' );

/**
 * Enqueue SEO Services page template assets.
 */
function sln_enqueue_seo_page_assets() {
	if ( ! is_page_template( 'seo-page-template.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'sln-seo-page',
		SLN_THEME_URI . '/assets/css/seo-page.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_style(
		'sln-case-studies',
		SLN_THEME_URI . '/assets/css/case-studies.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-case-studies',
		SLN_THEME_URI . '/assets/js/case-studies.js',
		array(),
		SLN_THEME_VERSION,
		true
	);

	wp_enqueue_style(
		'sln-price-plan',
		SLN_THEME_URI . '/assets/css/price-plan.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-price-plan',
		SLN_THEME_URI . '/assets/js/price-plan.js',
		array(),
		SLN_THEME_VERSION,
		true
	);

	wp_enqueue_style(
		'sln-testimonials',
		SLN_THEME_URI . '/assets/css/testimonials.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-testimonials',
		SLN_THEME_URI . '/assets/js/testimonials.js',
		array(),
		SLN_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'sln-seo-page',
		SLN_THEME_URI . '/assets/js/seo-page.js',
		array(),
		SLN_THEME_VERSION,
		true
	);

	wp_localize_script(
		'sln-seo-page',
		'slnSeoForm',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'action'       => SLN_SEO_FORM_AJAX_ACTION,
			'nonce'        => wp_create_nonce( SLN_SEO_FORM_NONCE_ACTION ),
			'sendingLabel' => __( 'Sending…', 'smart-leading-net' ),
			'errorMessage' => __( 'Something went wrong. Please try again or contact us directly.', 'smart-leading-net' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_seo_page_assets' );

/**
 * Enqueue Digital Marketing Services page template assets.
 */
function sln_enqueue_digital_marketing_page_assets() {
	if ( ! is_page_template( 'digital-marketing-page-template.php' ) ) {
		return;
	}

	// Reuse homepage workflow + button systems.
	sln_enqueue_workflow_assets();

	wp_enqueue_style(
		'sln-digital-marketing-page',
		SLN_THEME_URI . '/assets/css/digital-marketing-page.css',
		array( 'sln-main', 'sln-buttons', 'sln-workflow' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-digital-marketing-page',
		SLN_THEME_URI . '/assets/js/digital-marketing-page.js',
		array(),
		SLN_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_digital_marketing_page_assets' );

/**
 * Enqueue Web Development Services page template assets.
 */
function sln_enqueue_web_development_page_assets() {
	if ( ! is_page_template( 'web-development-page-template.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'sln-web-development-page',
		SLN_THEME_URI . '/assets/css/web-development-page.css',
		array( 'sln-main', 'sln-buttons' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_style(
		'sln-web-development-sections',
		SLN_THEME_URI . '/assets/css/web-development-sections.css',
		array( 'sln-web-development-page', 'sln-home-cases' ),
		SLN_THEME_VERSION
	);

	// Case studies use the homepage fan (template-parts/home/cases.php).
	wp_enqueue_style( 'sln-home-cases', SLN_THEME_URI . '/assets/css/home-cases.css', array( 'sln-main' ), SLN_THEME_VERSION );
	wp_enqueue_script( 'sln-home-cases', SLN_THEME_URI . '/assets/js/home-cases.js', array(), SLN_THEME_VERSION, true );

	wp_enqueue_script(
		'sln-web-development-page',
		SLN_THEME_URI . '/assets/js/web-development-page.js',
		array(),
		SLN_THEME_VERSION,
		true
	);

	wp_localize_script(
		'sln-web-development-page',
		'slnWebDevForm',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'action'       => defined( 'SLN_WD_FORM_AJAX_ACTION' ) ? SLN_WD_FORM_AJAX_ACTION : 'sln_wd_submit_lead',
			'nonce'        => wp_create_nonce( defined( 'SLN_WD_FORM_NONCE_ACTION' ) ? SLN_WD_FORM_NONCE_ACTION : 'sln_wd_form' ),
			'sendingLabel' => __( 'Sending…', 'smart-leading-net' ),
			'errorMessage' => __( 'Something went wrong. Please try again or contact us directly.', 'smart-leading-net' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_web_development_page_assets' );

/**
 * Enqueue Careers page template assets.
 */
function sln_enqueue_careers_page_assets() {
	if ( ! is_page_template( 'careers-page-template.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'sln-careers-page',
		SLN_THEME_URI . '/assets/css/careers.css',
		array( 'sln-main', 'sln-buttons' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-careers-page',
		SLN_THEME_URI . '/assets/js/careers.js',
		array(),
		SLN_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_careers_page_assets' );

/**
 * Enqueue PPC & Google Ads Management page template assets.
 */
function sln_enqueue_ppc_google_ads_page_assets() {
	if ( ! is_page_template( 'ppc-google-ads-page-template.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'sln-ppc-google-ads-page',
		SLN_THEME_URI . '/assets/css/ppc-google-ads-page.css',
		array( 'sln-main', 'sln-buttons' ),
		(string) filemtime( SLN_THEME_DIR . '/assets/css/ppc-google-ads-page.css' )
	);

	wp_enqueue_script(
		'sln-ppc-google-ads-page',
		SLN_THEME_URI . '/assets/js/ppc-google-ads-page.js',
		array(),
		(string) filemtime( SLN_THEME_DIR . '/assets/js/ppc-google-ads-page.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_ppc_google_ads_page_assets' );

/**
 * Enqueue Portfolio page template assets.
 */
function sln_enqueue_portfolio_page_assets() {
	if ( ! is_page_template( SLN_PORTFOLIO_TEMPLATE ) ) {
		return;
	}

	wp_enqueue_style(
		'sln-page-banner',
		SLN_THEME_URI . '/assets/css/page-banner.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_style(
		'sln-our-project',
		SLN_THEME_URI . '/assets/css/our-project.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_style(
		'sln-portfolio-page',
		SLN_THEME_URI . '/assets/css/portfolio-page.css',
		array( 'sln-page-banner', 'sln-our-project' ),
		SLN_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_portfolio_page_assets' );

/**
 * Enqueue AEO Services page template assets.
 */
function sln_enqueue_aeo_page_assets() {
	if ( ! is_page_template( defined( 'SLN_AEO_TEMPLATE' ) ? SLN_AEO_TEMPLATE : 'aeo-page-template.php' ) ) {
		return;
	}

	wp_enqueue_style(
		'sln-aeo-page',
		SLN_THEME_URI . '/assets/css/aeo-page.css',
		array( 'sln-main', 'sln-buttons' ),
		SLN_THEME_VERSION
	);

	wp_enqueue_script(
		'sln-aeo-page',
		SLN_THEME_URI . '/assets/js/aeo-page.js',
		array(),
		SLN_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sln_enqueue_aeo_page_assets' );

<?php
/**
 * Template Name: PPC & Google Ads Management
 *
 * PPC & Google Ads Management landing page.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	// Main SEO page, rebuilt 22 Dec 2026 (inc/seo-hub.php).
	if ( function_exists( 'sln_seo_hub_active' ) && sln_seo_hub_active() ) {
		get_template_part( 'template-parts/seo-hub/page' );
		continue;
	}
	?>

<main id="primary" class="site-main sln-ppc-page<?php echo esc_attr( function_exists( 'sln_ppc_main_class' ) ? sln_ppc_main_class() : '' ); ?>">
	<?php
	get_template_part( 'template-parts/ppc-google-ads/hero' );
	get_template_part( 'template-parts/ppc-google-ads/keyword-marquee' );
	if ( function_exists( 'sln_ppc_render_home_section' ) ) {
		sln_ppc_render_home_section( 'accomplishments' );
	}
	get_template_part( 'template-parts/ppc-google-ads/stats' );
	get_template_part( 'template-parts/ppc-google-ads/trust-bar' );
	get_template_part( 'template-parts/ppc-google-ads/reality' );
	$sln_is_hub  = function_exists( 'sln_ppc_is_hub' ) && sln_ppc_new_design() && sln_ppc_is_hub();
	$sln_seo_hub = $sln_is_hub && function_exists( 'sln_seo_v2_is_hub' ) && sln_seo_v2_is_hub();
	if ( $sln_is_hub && ! $sln_seo_hub ) {
		get_template_part( 'template-parts/ppc-google-ads/services-hub' );
	}
	// SEO pages: "What is [service]?" comes before "How does it work?"
	// (owner, 2 Dec 2026): problem → definition → how it works.
	$sln_truth_first = function_exists( 'sln_seo_v2_slug' ) && '' !== sln_seo_v2_slug();
	if ( $sln_truth_first ) {
		get_template_part( 'template-parts/ppc-google-ads/quick-truth' );
	}
	// SEO hub: the services grid follows "What are SEO services?".
	if ( $sln_seo_hub ) {
		get_template_part( 'template-parts/ppc-google-ads/services-hub' );
	}
	// SEO Audit: "We check your customer" comes before "What our audit covers" (approved copy, 4 Dec 2026).
	$sln_why_first = function_exists( 'sln_seo_v2_slug' ) && 'seo-audit' === sln_seo_v2_slug();
	if ( $sln_why_first ) {
		get_template_part( 'template-parts/ppc-google-ads/why-flip' );
	}
	if ( function_exists( 'sln_ppc_new_design' ) && sln_ppc_new_design() && sln_ppc_guide_steps() ) {
		get_template_part( 'template-parts/ppc-google-ads/guide' );
	} else {
		get_template_part( 'template-parts/ppc-google-ads/approach' );
	}
	if ( $sln_seo_hub ) {
		get_template_part( 'template-parts/ppc-google-ads/seo-vs-ppc', null, sln_seo_v2_seo_vs_ppc_args() );
	} elseif ( $sln_is_hub ) {
		get_template_part( 'template-parts/ppc-google-ads/guide', null, sln_ppc_explainer() );
		get_template_part( 'template-parts/ppc-google-ads/seo-vs-ppc' );
	} else {
		if ( ! $sln_truth_first ) {
			get_template_part( 'template-parts/ppc-google-ads/quick-truth' );
		}
		if ( function_exists( 'sln_ppc_page_extras' ) && sln_ppc_new_design() ) {
			foreach ( sln_ppc_page_extras() as $sln_extra ) {
				if ( 'before-related' === ( $sln_extra[2] ?? '' ) ) {
					continue;
				}
				get_template_part( 'template-parts/ppc-google-ads/' . $sln_extra[0], null, $sln_extra[1] );
			}
		}
	}
	if ( ! $sln_why_first ) {
		get_template_part( 'template-parts/ppc-google-ads/' . ( function_exists( 'sln_ppc_new_design' ) && sln_ppc_new_design() ? 'why-flip' : 'why-sls' ) );
	}
	get_template_part( 'template-parts/ppc-google-ads/services' );
	if ( function_exists( 'sln_ppc_render_home_section' ) ) {
		sln_ppc_render_home_section( 'expertise' );
	}
	get_template_part( 'template-parts/ppc-google-ads/process' );
	// SEO pages show the audit CTA after Industries instead, so it doesn't sit
	// between two dark-blue blocks (owner, 2 Dec 2026).
	$sln_seo_page = function_exists( 'sln_seo_v2_slug' ) && '' !== sln_seo_v2_slug();
	if ( ! $sln_seo_page ) {
		get_template_part( 'template-parts/ppc-google-ads/mid-cta' );
	}
	if ( function_exists( 'sln_ppc_render_home_section' ) ) {
		sln_ppc_render_home_section( 'case-studies' );
	}
	get_template_part( 'template-parts/ppc-google-ads/proof' );
	get_template_part( 'template-parts/ppc-google-ads/industries' );
	if ( $sln_seo_page ) {
		get_template_part( 'template-parts/ppc-google-ads/mid-cta' );
	}
	get_template_part( 'template-parts/ppc-google-ads/roi-estimator' );
	sln_render_lead_analytics_section();
	get_template_part( 'template-parts/ppc-google-ads/pricing' );
	if ( function_exists( 'sln_ppc_page_extras' ) && sln_ppc_new_design() && ! $sln_is_hub ) {
		foreach ( sln_ppc_page_extras() as $sln_extra ) {
			if ( 'before-related' === ( $sln_extra[2] ?? '' ) ) {
				get_template_part( 'template-parts/ppc-google-ads/' . $sln_extra[0], null, $sln_extra[1] );
			}
		}
	}
	if ( function_exists( 'sln_team_strip' ) ) {
		sln_team_strip( array( 'dept' => function_exists( 'sln_seo_v2_is_page' ) && sln_seo_v2_is_page() ? 'seo' : 'ppc' ) );
	}
	get_template_part( 'template-parts/ppc-google-ads/related' );
	get_template_part( 'template-parts/ppc-google-ads/faq' );
	if ( function_exists( 'sln_ppc_render_audit_form' ) ) {
		sln_ppc_render_audit_form();
	}
	get_template_part( 'template-parts/ppc-google-ads/final-cta' );
	?>

	<?php if ( get_the_content() ) : ?>
		<section class="sln-ppc-section">
			<div class="sls-container">
				<div class="sln-ppc-editor-content">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

	<?php
endwhile;

get_footer();

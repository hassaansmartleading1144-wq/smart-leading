<?php
/**
 * PPC & Google Ads page — mid-page CTA.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

// Redesigned SEO pages: animated "audit being generated" banner.
if ( function_exists( 'sln_seo_v2_slug' ) && '' !== sln_seo_v2_slug() ) {
	get_template_part( 'template-parts/ppc-google-ads/mid-cta-audit' );
	return;
}

$cta = sln_get_ppc_mid_cta();

if ( ! sln_ppc_row_is_active( $cta ) ) {
	return;
}
?>

<section class="sln-ppc-section sln-ppc-midcta" aria-label="<?php echo esc_attr( $cta['heading'] ?? __( 'PPC audit call to action', 'smart-leading-net' ) ); ?>">
	<div class="sls-container">
		<div class="sln-ppc-midcta-card sln-ppc-reveal">
			<div>
				<?php if ( ! empty( $cta['heading'] ) ) : ?>
					<h2><?php echo esc_html( $cta['heading'] ); ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $cta['description'] ) ) : ?>
					<p><?php echo esc_html( $cta['description'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php sln_ppc_part_render_button( $cta['button_text'] ?? '', $cta['button_url'] ?? '#contact', 'white', true ); ?>
		</div>
	</div>
</section>

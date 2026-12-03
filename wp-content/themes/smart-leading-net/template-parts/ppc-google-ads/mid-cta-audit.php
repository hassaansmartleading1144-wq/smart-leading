<?php
/**
 * Redesigned SEO pages — mid-page CTA as an animated "audit being generated"
 * banner. A report card scans, ticks off each audit area and ends on
 * "Audit ready", in a loop while on screen. Audit areas, PDF and optional
 * call are owner-confirmed. Reduced motion: shows the finished report.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

$cta   = sln_get_ppc_mid_cta();
$areas = isset( $cta['areas'] ) && is_array( $cta['areas'] ) ? $cta['areas'] : array();

if ( ! sln_ppc_row_is_active( $cta ) ) {
	return;
}

$sln_hub = function_exists( 'sln_seo_v2_is_hub' ) && sln_seo_v2_is_hub();
?>

<section class="sln-ppc-section sln-acta-section" aria-labelledby="sln-acta-heading">
	<div class="sls-container">
		<div class="sln-acta sln-ppc-reveal" data-sln-acta>
			<span class="sln-acta-blob sln-acta-blob--a" aria-hidden="true"></span>
			<span class="sln-acta-blob sln-acta-blob--b" aria-hidden="true"></span>
			<span class="sln-acta-pins" aria-hidden="true">
				<?php for ( $i = 0; $i < 5; $i++ ) : ?>
					<i style="--i:<?php echo (int) $i; ?>"><?php echo sln_ppc_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></i>
				<?php endfor; ?>
			</span>

			<div class="sln-acta-copy">
				<span class="sln-acta-kicker"><i aria-hidden="true"></i><?php echo esc_html( $sln_hub ? __( 'Free SEO Proposal', 'smart-leading-net' ) : __( 'Free Local SEO Audit', 'smart-leading-net' ) ); ?></span>
				<?php if ( ! empty( $cta['heading'] ) ) : ?>
					<h2 id="sln-acta-heading"><?php echo esc_html( $cta['heading'] ); ?></h2>
				<?php endif; ?>
				<?php if ( ! empty( $cta['description'] ) ) : ?>
					<p><?php echo esc_html( $cta['description'] ); ?></p>
				<?php endif; ?>
				<?php if ( $areas ) : ?>
					<ul class="screen-reader-text">
						<?php foreach ( $areas as $area ) : ?>
							<li><?php echo esc_html( $area ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="sln-acta-actions">
					<span class="sln-acta-btn"><?php sln_ppc_part_render_button( $cta['button_text'] ?? '', $cta['button_url'] ?? '#contact', 'secondary', true ); ?></span>
					<?php if ( ! empty( $cta['note'] ) ) : ?>
						<span class="sln-acta-note"><?php echo sln_ppc_icon( 'clipboard-check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $cta['note'] ); ?></span>
					<?php endif; ?>
				</div>
			</div>

			<div class="sln-acta-visual" aria-hidden="true">
				<div class="sln-acta-report">
					<div class="sln-acta-head">
						<span class="sln-acta-pdf">PDF</span>
						<div><b><?php echo esc_html( $sln_hub ? __( 'SEO Review', 'smart-leading-net' ) : __( 'Local SEO Audit', 'smart-leading-net' ) ); ?></b><em><?php esc_html_e( 'Your Business', 'smart-leading-net' ); ?></em></div>
						<span class="sln-acta-status"><span class="is-scan"><?php esc_html_e( 'Checking…', 'smart-leading-net' ); ?></span><span class="is-done"><?php esc_html_e( 'Ready', 'smart-leading-net' ); ?></span></span>
					</div>
					<span class="sln-acta-beam"></span>
					<ul class="sln-acta-checks">
						<?php foreach ( $areas as $i => $area ) : ?>
							<li style="--i:<?php echo (int) $i; ?>">
								<span class="sln-acta-tick"><?php echo sln_ppc_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span class="sln-acta-label"><?php echo esc_html( $area ); ?></span>
								<span class="sln-acta-bar"><s></s></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<div class="sln-acta-ready"><?php echo sln_ppc_icon( 'shield-check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Your audit is ready', 'smart-leading-net' ); ?></div>
				</div>
				<span class="sln-acta-mag"><?php echo sln_ppc_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</div>
		</div>
	</div>
</section>

<?php
/**
 * Redesigned SEO pages — "The Problem" as a customer-journey map.
 *
 * A stage track (Search → Profile → Listings → Reviews → Website → Results)
 * sits above one card per stage. Each stage has a "break" in the line where
 * customers drop off. Desktop: 3 × 2 grid, track and cards highlight each
 * other. Mobile: cards become a swipe slider and the track is its pager.
 * All text stays in the HTML; motion respects prefers-reduced-motion.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

$section    = sln_get_ppc_reality_section();
$challenges = array_values( sln_get_ppc_reality_challenges() );

if ( ! sln_ppc_row_is_active( $section ) || empty( $challenges ) ) {
	return;
}

$total = count( $challenges );
?>

<section id="reality" class="sln-ppc-section sln-jrny sln-jrny--<?php echo (int) $total; ?>" aria-labelledby="sln-ppc-reality-heading">
	<span class="sln-jrny-glow" aria-hidden="true"></span>
	<div class="sls-container">
		<?php sln_ppc_part_render_heading( $section, 'sln-ppc-reality-heading', true, 'azure' ); ?>

		<div class="sln-jrny-wrap" data-sln-jrny>
			<nav class="sln-jrny-track sln-ppc-reveal" aria-label="<?php esc_attr_e( 'Customer journey stages', 'smart-leading-net' ); ?>">
				<span class="sln-jrny-line" aria-hidden="true"><span class="sln-jrny-line-fill"></span></span>
				<ol>
					<?php foreach ( $challenges as $i => $row ) : ?>
						<li class="sln-jrny-node<?php echo 0 === $i ? ' is-active' : ''; ?>" style="--i:<?php echo (int) $i; ?>">
							<button type="button" data-go="<?php echo (int) $i; ?>" aria-controls="sln-jrny-card-<?php echo (int) $i; ?>" aria-current="<?php echo 0 === $i ? 'step' : 'false'; ?>">
								<span class="sln-jrny-dot"><?php echo sln_ppc_icon( $row['stage_icon'] ?? 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span class="sln-jrny-label"><?php echo esc_html( $row['stage'] ?? sprintf( '%02d', $i + 1 ) ); ?></span>
							</button>
							<?php if ( $i < $total - 1 ) : ?>
								<span class="sln-jrny-break" aria-hidden="true"></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</nav>

			<div class="sln-jrny-cards sln-ppc-reveal" data-sln-jrny-cards tabindex="0" aria-label="<?php esc_attr_e( 'Where the journey breaks down', 'smart-leading-net' ); ?>">
				<?php foreach ( $challenges as $i => $row ) : ?>
					<article id="sln-jrny-card-<?php echo (int) $i; ?>" class="sln-jrny-card<?php echo 0 === $i ? ' is-active' : ''; ?>" data-i="<?php echo (int) $i; ?>" style="--i:<?php echo (int) $i; ?>">
						<?php // Simplified (owner, 2 Dec 2026): one stage label, no repeated numbers; impact at the bottom. ?>
						<div class="sln-jrny-card-head">
							<span class="sln-jrny-icon"><?php sln_ppc_icon_or_text( $row['icon_text'] ?? '!', '!' ); ?></span>
							<div>
								<span class="sln-jrny-stage"><?php echo esc_html( $row['stage'] ?? '' ); ?></span>
								<?php if ( ! empty( $row['title'] ) ) : ?>
									<h3><?php echo esc_html( $row['title'] ); ?></h3>
								<?php endif; ?>
							</div>
						</div>
						<?php if ( ! empty( $row['description'] ) ) : ?>
							<p><?php echo esc_html( $row['description'] ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="sln-jrny-nav" hidden>
				<button type="button" class="sln-jrny-arrow" data-dir="-1" aria-label="<?php esc_attr_e( 'Previous problem', 'smart-leading-net' ); ?>">‹</button>
				<span class="sln-jrny-count" aria-live="polite"><b data-sln-jrny-current>1</b> / <?php echo (int) $total; ?></span>
				<button type="button" class="sln-jrny-arrow" data-dir="1" aria-label="<?php esc_attr_e( 'Next problem', 'smart-leading-net' ); ?>">›</button>
			</div>
		</div>

		<?php if ( sln_ppc_plain_text( $section['bottom_note'] ?? '' ) ) : ?>
			<div class="sln-ppc-reality-note sln-jrny-note sln-ppc-reveal"><?php echo sln_ppc_format_content( $section['bottom_note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>
	</div>
</section>

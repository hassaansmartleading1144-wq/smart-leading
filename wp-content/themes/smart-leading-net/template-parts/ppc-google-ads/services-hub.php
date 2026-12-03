<?php
/**
 * PPC hub — services grid linking to every PPC sub-page.
 *
 * Cards show the service and a one-line summary; on hover (or always on
 * touch screens) three inclusions slide up with the link.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

$sln_seo = function_exists( 'sln_seo_v2_is_hub' ) && sln_seo_v2_is_hub();
$sln_hub = $sln_seo ? sln_seo_v2_hub_services() : array();
$cards   = $sln_seo ? $sln_hub['cards'] : sln_ppc_hub_services();
$chips   = $sln_seo ? $sln_hub['chips'] : array();

if ( ! $cards ) {
	return;
}

$section = $sln_seo ? $sln_hub['section'] : array(
	'small_heading'    => __( 'Our PPC Services', 'smart-leading-net' ),
	'main_heading'     => __( 'PPC Services for', 'smart-leading-net' ),
	'highlighted_text' => __( 'Every Paid Channel.', 'smart-leading-net' ),
	'description'      => __( 'Choose one channel or combine them. Every PPC service is managed by the same team and tracked in the same Lead Analytics dashboard, so you can compare cost per lead across platforms.', 'smart-leading-net' ),
);
?>

<section id="<?php echo $sln_seo ? 'seo-services-list' : 'ppc-services'; ?>" class="sln-ppc-section sln-hubsvc<?php echo $sln_seo ? ' sln-hubsvc--seo' : ''; ?>" aria-labelledby="sln-hubsvc-heading"<?php echo $chips ? ' data-sln-hubsvc' : ''; ?>>
	<div class="sls-container">
		<?php sln_ppc_part_render_heading( $section, 'sln-hubsvc-heading', true, 'azure' ); ?>

		<?php if ( $chips ) : ?>
			<div class="sln-hubsvc-chips sln-ppc-reveal" role="group" aria-label="<?php esc_attr_e( 'Which sounds like you?', 'smart-leading-net' ); ?>">
				<?php foreach ( $chips as $sln_key => $sln_chip ) : ?>
					<button type="button" class="sln-hubsvc-chip" data-fit="<?php echo esc_attr( $sln_key ); ?>" aria-pressed="false"><?php echo esc_html( $sln_chip ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="sln-hubsvc-grid<?php echo $sln_seo ? ' sln-mslider' : ''; ?>"<?php echo $sln_seo ? ' data-sln-mslider tabindex="0" aria-label="' . esc_attr__( 'Our SEO services', 'smart-leading-net' ) . '"' : ''; ?>>
			<?php foreach ( $cards as $index => $card ) : ?>
				<a class="sln-hubsvc-card sln-ppc-reveal<?php echo 0 === $index && ! $sln_seo ? ' sln-hubsvc-card--feature' : ''; ?>" href="<?php echo esc_url( $card['url'] ); ?>" style="--i:<?php echo (int) $index; ?>"<?php echo ! empty( $card['fits'] ) ? ' data-fits="' . esc_attr( implode( ' ', $card['fits'] ) ) . '"' : ''; ?>>
					<span class="sln-hubsvc-icon"><?php echo sln_ppc_icon( $card['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<?php if ( ! $sln_seo ) : ?>
						<span class="sln-hubsvc-num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
					<?php endif; ?>
					<h3 class="sln-hubsvc-title"><?php echo esc_html( $card['title'] ); ?></h3>
					<p class="sln-hubsvc-text"><?php echo esc_html( $card['text'] ); ?></p>
					<span class="sln-hubsvc-more">
						<ul>
							<?php foreach ( $card['points'] as $point ) : ?>
								<li><?php echo sln_ppc_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $point ); ?></li>
							<?php endforeach; ?>
						</ul>
						<span class="sln-hubsvc-cta"><?php echo $card['live'] ? esc_html__( 'Explore service', 'smart-leading-net' ) : esc_html__( 'Ask about this service', 'smart-leading-net' ); ?> <span aria-hidden="true">→</span></span>
					</span>
				</a>
			<?php endforeach; ?>
			<?php if ( $sln_seo ) : ?>
				<a class="sln-hubsvc-card sln-hubsvc-card--cta sln-ppc-reveal" href="#contact" style="--i:<?php echo (int) count( $cards ); ?>">
					<span class="sln-hubsvc-icon"><?php echo sln_ppc_icon( 'message' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3 class="sln-hubsvc-title"><?php esc_html_e( 'Not Sure Which One?', 'smart-leading-net' ); ?></h3>
					<p class="sln-hubsvc-text"><?php esc_html_e( 'Send us your website. We\'ll tell you where to start.', 'smart-leading-net' ); ?></p>
					<span class="sln-hubsvc-cta"><?php esc_html_e( 'Get My Free SEO Proposal', 'smart-leading-net' ); ?> <span aria-hidden="true">→</span></span>
				</a>
			<?php endif; ?>
		</div>
		<?php if ( $sln_seo ) : ?>
			<?php $sln_total = count( $cards ) + 1; ?>
			<div class="sln-mslider-nav" data-sln-mslider-nav hidden>
				<button type="button" class="sln-mslider-arrow" data-dir="-1" aria-label="<?php esc_attr_e( 'Previous', 'smart-leading-net' ); ?>">‹</button>
				<span class="sln-mslider-dots" aria-hidden="true">
					<?php for ( $sln_di = 0; $sln_di < $sln_total; $sln_di++ ) : ?>
						<i class="<?php echo 0 === $sln_di ? 'is-on' : ''; ?>"></i>
					<?php endfor; ?>
				</span>
				<span class="sln-mslider-count" aria-live="polite"><b data-sln-mslider-current>1</b> / <?php echo (int) $sln_total; ?></span>
				<button type="button" class="sln-mslider-arrow" data-dir="1" aria-label="<?php esc_attr_e( 'Next', 'smart-leading-net' ); ?>">›</button>
			</div>
		<?php endif; ?>
	</div>
</section>

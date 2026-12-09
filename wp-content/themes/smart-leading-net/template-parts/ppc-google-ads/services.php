<?php
/**
 * PPC & Google Ads page — services/modules section.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

// Redesigned SEO pages with a self-check: render that instead of the cards.
if ( function_exists( 'sln_seo_v2_self_check' ) && sln_seo_v2_self_check() ) {
	get_template_part( 'template-parts/ppc-google-ads/self-check' );
	return;
}

$section = sln_get_ppc_services_section();
$items   = sln_get_ppc_services_items();

if ( ! sln_ppc_row_is_active( $section ) ) {
	return;
}

// Redesigned SEO pages: the cards become a swipe slider on mobile.
$sln_slider = function_exists( 'sln_seo_v2_slug' ) && '' !== sln_seo_v2_slug() && count( $items ) > 1;
?>

<section id="services" class="sln-ppc-section sln-ppc-grid-bg" aria-labelledby="sln-ppc-services-heading">
	<div class="sls-container">
		<?php sln_ppc_part_render_heading( $section, 'sln-ppc-services-heading', function_exists( 'sln_ppc_new_design' ) && sln_ppc_new_design(), 'azure' ); ?>

		<?php if ( ! empty( $items ) ) : ?>
			<div class="sln-ppc-modules<?php echo $sln_slider ? ' sln-mslider' : ''; ?>"<?php echo $sln_slider ? ' data-sln-mslider tabindex="0" aria-label="' . esc_attr__( 'What\'s included', 'smart-leading-net' ) . '"' : ''; ?>>
				<?php foreach ( $items as $item ) : ?>
					<div class="sln-ppc-module sln-ppc-reveal">
						<div class="sln-ppc-module-head">
							<div class="sln-ppc-module-icon">
								<?php
								$image = '';

								if ( ! empty( $item['icon_id'] ) ) {
									$image = wp_get_attachment_image(
										absint( $item['icon_id'] ),
										'thumbnail',
										false,
										array(
											'class' => 'sln-ppc-module-icon-img',
											'alt'   => '',
										)
									);
								}

								if ( $image ) {
									echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								} elseif ( ! empty( $item['icon_key'] ) ) {
									sln_ppc_part_svg_icon( (string) $item['icon_key'] );
								} else {
									echo esc_html( $item['icon_text'] ?? '•' );
								}
								?>
							</div>

							<?php if ( ! empty( $item['tag'] ) ) : ?>
								<span class="sln-ppc-module-tag"><?php echo esc_html( $item['tag'] ); ?></span>
							<?php endif; ?>
						</div>

						<?php if ( ! empty( $item['title'] ) ) : ?>
							<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $item['description'] ) ) : ?>
							<p><?php echo wp_kses( $item['description'], array( 'a' => array( 'href' => true ), 'b' => array() ) ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( $sln_slider ) : ?>
				<div class="sln-mslider-nav" data-sln-mslider-nav hidden>
					<button type="button" class="sln-mslider-arrow" data-dir="-1" aria-label="<?php esc_attr_e( 'Previous', 'smart-leading-net' ); ?>">‹</button>
					<span class="sln-mslider-dots" aria-hidden="true">
						<?php foreach ( $items as $sln_di => $sln_unused ) : ?>
							<i class="<?php echo 0 === $sln_di ? 'is-on' : ''; ?>"></i>
						<?php endforeach; ?>
					</span>
					<span class="sln-mslider-count" aria-live="polite"><b data-sln-mslider-current>1</b> / <?php echo (int) count( $items ); ?></span>
					<button type="button" class="sln-mslider-arrow" data-dir="1" aria-label="<?php esc_attr_e( 'Next', 'smart-leading-net' ); ?>">›</button>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<?php if ( sln_ppc_plain_text( $section['bottom_note'] ?? '' ) ) : ?>
			<div class="sln-ppc-reality-note sln-ppc-services-note sln-ppc-reveal"><?php echo sln_ppc_format_content( $section['bottom_note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php endif; ?>
	</div>
</section>

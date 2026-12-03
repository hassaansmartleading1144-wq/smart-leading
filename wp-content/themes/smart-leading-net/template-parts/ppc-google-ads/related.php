<?php
/**
 * Redesigned SEO pages — "Related services": 2–3 sibling services plus one
 * PPC page, each with a one-line reason. Reuses the PPC hub service cards.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

$data = function_exists( 'sln_seo_v2_related' ) ? sln_seo_v2_related() : array();

if ( ! $data ) {
	return;
}

$section = array(
	'small_heading'    => __( 'Related Services', 'smart-leading-net' ),
	'main_heading'     => $data['heading'][0],
	'highlighted_text' => $data['heading'][1],
	'description'      => $data['intro'],
);
?>

<section id="related-services" class="sln-ppc-section sln-hubsvc sln-hubsvc--related" aria-labelledby="sln-related-heading">
	<div class="sls-container">
		<?php sln_ppc_part_render_heading( $section, 'sln-related-heading', true, 'azure' ); ?>

		<div class="sln-hubsvc-grid">
			<?php foreach ( $data['cards'] as $index => $card ) : ?>
				<a class="sln-hubsvc-card sln-ppc-reveal" href="<?php echo esc_url( $card['url'] ); ?>" style="--i:<?php echo (int) $index; ?>">
					<span class="sln-hubsvc-icon"><?php echo sln_ppc_icon( $card['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="sln-hubsvc-num"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
					<h3 class="sln-hubsvc-title"><?php echo esc_html( $card['title'] ); ?></h3>
					<p class="sln-hubsvc-text"><?php echo esc_html( $card['text'] ); ?></p>
					<span class="sln-hubsvc-more">
						<span class="sln-hubsvc-cta"><?php esc_html_e( 'Explore service', 'smart-leading-net' ); ?> <span aria-hidden="true">→</span></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

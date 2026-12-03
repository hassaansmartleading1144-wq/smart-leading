<?php
/**
 * Redesigned SEO pages — Industries as a switcher with a phone preview.
 *
 * Left: the six owner-confirmed industries as tabs. Right: the chosen
 * industry's copy plus a phone showing an example "near me" search, the
 * business in the map results and a new-lead alert. Rotates while on screen
 * until the visitor picks one. Illustrative only: no rankings or results.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

$section = sln_get_ppc_industries_section();
$items   = array_values( sln_get_ppc_industries_items() );

if ( ! sln_ppc_row_is_active( $section ) || empty( $items ) ) {
	return;
}

$sln_ind_cta = function_exists( 'sln_seo_v2_is_hub' ) && sln_seo_v2_is_hub() ? __( 'Get My Free SEO Proposal', 'smart-leading-net' ) : __( 'Get My Free Local SEO Audit', 'smart-leading-net' );
?>

<section id="industries" class="sln-ppc-section sln-ind" aria-labelledby="sln-ppc-industries-heading">
	<div class="sls-container">
		<?php sln_ppc_part_render_heading( $section, 'sln-ppc-industries-heading', true, 'azure' ); ?>

		<div class="sln-ind-wrap sln-ppc-reveal" data-sln-ind>
			<div class="sln-ind-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Industries', 'smart-leading-net' ); ?>">
				<?php foreach ( $items as $i => $item ) : ?>
					<button type="button" role="tab" class="sln-ind-tab<?php echo 0 === $i ? ' is-on' : ''; ?>" id="sln-ind-tab-<?php echo (int) $i; ?>" aria-controls="sln-ind-panel-<?php echo (int) $i; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>">
						<span class="sln-ind-tab-icon"><?php sln_ppc_icon_or_text( $item['icon_text'] ?? '•' ); ?></span>
						<span class="sln-ind-tab-label"><?php echo esc_html( $item['title'] ?? '' ); ?></span>
						<span class="sln-ind-tab-bar" aria-hidden="true"><i></i></span>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="sln-ind-panels">
				<?php foreach ( $items as $i => $item ) : ?>
					<div class="sln-ind-panel<?php echo 0 === $i ? ' is-on' : ''; ?>" role="tabpanel" id="sln-ind-panel-<?php echo (int) $i; ?>" aria-labelledby="sln-ind-tab-<?php echo (int) $i; ?>">
						<div class="sln-ind-copy">
							<span class="sln-ind-icon"><?php sln_ppc_icon_or_text( $item['icon_text'] ?? '•' ); ?></span>
							<h3><?php echo esc_html( $item['title'] ?? '' ); ?></h3>
							<p><?php echo esc_html( $item['description'] ?? '' ); ?></p>
							<dl class="sln-ind-facts">
								<?php if ( ! empty( $item['query'] ) ) : ?>
									<div><dt><?php echo sln_ppc_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Customers search', 'smart-leading-net' ); ?></dt><dd>"<?php echo esc_html( $item['query'] ); ?>"</dd></div>
								<?php endif; ?>
								<?php if ( ! empty( $item['lead'] ) ) : ?>
									<div><dt><?php echo sln_ppc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'You get', 'smart-leading-net' ); ?></dt><dd><?php echo esc_html( $item['lead'] ); ?></dd></div>
								<?php endif; ?>
							</dl>
							<?php sln_ppc_part_render_button( $sln_ind_cta, '#contact', 'secondary', true ); ?>
						</div>

						<div class="sln-ind-phone" aria-hidden="true">
							<span class="sln-ind-notch"></span>
							<div class="sln-ind-search"><?php echo sln_ppc_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="sln-ind-query"><?php echo esc_html( $item['query'] ?? '' ); ?></span></div>
							<div class="sln-ind-map">
								<i class="sln-ind-pin"></i><i class="sln-ind-pin"></i><i class="sln-ind-pin is-you"></i>
							</div>
							<div class="sln-ind-results">
								<div class="sln-ind-res"><b></b><s></s></div>
								<div class="sln-ind-res is-you">
									<strong><?php echo esc_html( $item['business'] ?? __( 'Your Business', 'smart-leading-net' ) ); ?></strong>
									<span class="sln-ind-stars">★★★★★</span>
									<em><?php echo esc_html( $item['category'] ?? '' ); ?> · <?php esc_html_e( 'Open now', 'smart-leading-net' ); ?></em>
									<span class="sln-ind-call"><?php echo sln_ppc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Call', 'smart-leading-net' ); ?></span>
								</div>
								<div class="sln-ind-res"><b></b><s></s></div>
							</div>
							<div class="sln-ind-toast"><span><?php echo sln_ppc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><div><b><?php echo esc_html( $item['lead'] ?? '' ); ?></b><em><?php esc_html_e( 'from Google Maps · tracked', 'smart-leading-net' ); ?></em></div></div>
							<span class="sln-ind-example"><?php esc_html_e( 'Example', 'smart-leading-net' ); ?></span>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

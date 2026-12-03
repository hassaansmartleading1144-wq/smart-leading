<?php
/**
 * Redesigned SEO pages — "What's Included" as an interactive self-check.
 *
 * Left: a Google Business Profile mock that fills in with every "Yes" and a
 * completeness ring. Right: 10 Yes / Not yet questions; "Not yet" reveals how
 * we fix it. The result links each gap to Local SEO, Web Development or Lead
 * Analytics. Answers stay in the browser; nothing is stored or sent.
 * All questions and fixes are in the HTML (shown in full without JS).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

$section = sln_get_ppc_services_section();
$check   = function_exists( 'sln_seo_v2_self_check' ) ? sln_seo_v2_self_check() : array();

if ( ! sln_ppc_row_is_active( $section ) || empty( $check['items'] ) ) {
	return;
}

$items = $check['items'];
$total = count( $items );
?>

<section id="services" class="sln-ppc-section sln-chk" aria-labelledby="sln-ppc-services-heading">
	<div class="sls-container">
		<?php sln_ppc_part_render_heading( $section, 'sln-ppc-services-heading', true, 'azure' ); ?>

		<div class="sln-chk-wrap sln-ppc-reveal" data-sln-chk>
			<aside class="sln-chk-side" aria-hidden="true">
				<div class="sln-chk-meter">
					<svg class="sln-chk-ring" viewBox="0 0 44 44"><circle class="sln-chk-ring-bg" cx="22" cy="22" r="19"/><circle class="sln-chk-ring-fg" cx="22" cy="22" r="19" pathLength="100"/></svg>
					<span class="sln-chk-pct"><b data-sln-chk-pct>0</b>%</span>
					<span class="sln-chk-meter-text"><?php esc_html_e( 'Ready for local customers', 'smart-leading-net' ); ?></span>
					<span class="sln-chk-mini">
						<?php foreach ( $items as $item ) : ?>
							<i class="sln-chk-part" data-part="<?php echo esc_attr( $item['part'] ); ?>"></i>
						<?php endforeach; ?>
					</span>
				</div>

				<div class="sln-chk-profile">
					<div class="sln-chk-map">
						<span class="sln-chk-pin"><?php echo sln_ppc_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="sln-chk-part sln-chk-linkdots" data-part="links"><i></i><i></i><i></i></span>
					</div>
					<div class="sln-chk-body">
						<div class="sln-chk-name">
							<b><?php esc_html_e( 'Your Business', 'smart-leading-net' ); ?></b>
							<span class="sln-chk-part sln-chk-verified" data-part="verified"><?php echo sln_ppc_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</div>
						<div class="sln-chk-part sln-chk-info" data-part="info">
							<span><?php esc_html_e( 'Your type of business', 'smart-leading-net' ); ?></span> · <span class="is-open"><?php esc_html_e( 'Open now', 'smart-leading-net' ); ?></span>
							<span class="sln-chk-photos"><i></i><i></i><i></i><i></i></span>
						</div>
						<div class="sln-chk-part sln-chk-stars" data-part="reviews"><span>★★★★★</span> <em><?php esc_html_e( 'New review this month', 'smart-leading-net' ); ?></em></div>
						<div class="sln-chk-part sln-chk-reply" data-part="replies"><?php echo sln_ppc_icon( 'message' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Owner replied', 'smart-leading-net' ); ?></div>
						<div class="sln-chk-part sln-chk-listings" data-part="listings"><span>Maps</span><span>Apple</span><span>Bing</span><span>Yelp</span><span>+96</span></div>
						<div class="sln-chk-btns-mock">
							<span class="sln-chk-part" data-part="speed"><?php echo sln_ppc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Call', 'smart-leading-net' ); ?></span>
							<span class="sln-chk-part" data-part="pages"><?php echo sln_ppc_icon( 'layout' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Website', 'smart-leading-net' ); ?></span>
							<span class="sln-chk-part" data-part="design"><?php echo sln_ppc_icon( 'sparkles' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Modern site', 'smart-leading-net' ); ?></span>
						</div>
						<div class="sln-chk-part sln-chk-leads" data-part="tracking"><?php echo sln_ppc_icon( 'line-chart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Calls and enquiries tracked', 'smart-leading-net' ); ?></div>
					</div>
					<span class="sln-chk-example"><?php esc_html_e( 'Example Google listing', 'smart-leading-net' ); ?></span>
				</div>
			</aside>

			<div class="sln-chk-main">
				<div class="sln-chk-progress"><span data-sln-chk-answered>0</span> / <?php echo (int) $total; ?> <?php esc_html_e( 'answered', 'smart-leading-net' ); ?></div>

				<ol class="sln-chk-list" data-sln-chk-list data-sln-mslider tabindex="0" aria-label="<?php esc_attr_e( 'Quick check: is your business ready for local customers?', 'smart-leading-net' ); ?>">
					<?php foreach ( $items as $i => $item ) : ?>
						<li class="sln-chk-item" data-part="<?php echo esc_attr( $item['part'] ); ?>" data-service="<?php echo esc_attr( $item['service'] ); ?>">
							<span class="sln-chk-group"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?> · <?php echo esc_html( $item['group'] ); ?></span>
							<h3 class="sln-chk-q" id="sln-chk-q-<?php echo (int) $i; ?>"><?php echo esc_html( $item['q'] ); ?></h3>
							<div class="sln-chk-answers" role="group" aria-labelledby="sln-chk-q-<?php echo (int) $i; ?>">
								<button type="button" class="sln-chk-ans sln-chk-ans--yes" data-ans="yes" aria-pressed="false"><?php echo sln_ppc_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Yes', 'smart-leading-net' ); ?></button>
								<button type="button" class="sln-chk-ans sln-chk-ans--no" data-ans="no" aria-pressed="false"><?php esc_html_e( 'Not yet', 'smart-leading-net' ); ?></button>
							</div>
							<p class="sln-chk-fix"><b><?php esc_html_e( 'How we fix it:', 'smart-leading-net' ); ?></b> <?php echo esc_html( $item['fix'] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>

				<div class="sln-mslider-nav sln-chk-nav" data-sln-mslider-nav hidden>
					<button type="button" class="sln-mslider-arrow" data-dir="-1" aria-label="<?php esc_attr_e( 'Previous question', 'smart-leading-net' ); ?>">‹</button>
					<span class="sln-mslider-dots" aria-hidden="true">
						<?php foreach ( $items as $sln_di => $sln_unused ) : ?>
							<i class="<?php echo 0 === $sln_di ? 'is-on' : ''; ?>"></i>
						<?php endforeach; ?>
					</span>
					<span class="sln-mslider-count" aria-live="polite"><b data-sln-mslider-current>1</b> / <?php echo (int) $total; ?></span>
					<button type="button" class="sln-mslider-arrow" data-dir="1" aria-label="<?php esc_attr_e( 'Next question', 'smart-leading-net' ); ?>">›</button>
				</div>

				<button type="button" class="sln-chk-see" data-sln-chk-see hidden><?php esc_html_e( 'See my result', 'smart-leading-net' ); ?> <span aria-hidden="true">→</span></button>

				<div class="sln-chk-result" data-sln-chk-result hidden aria-live="polite">
					<p class="sln-chk-score"><?php esc_html_e( 'Ready for local customers:', 'smart-leading-net' ); ?> <b><span data-sln-chk-score>0</span>%</b></p>
					<p class="sln-chk-perfect" data-sln-chk-perfect hidden><?php esc_html_e( 'You\'re ahead of most local businesses. Let\'s keep it that way.', 'smart-leading-net' ); ?></p>
					<div class="sln-chk-steps">
						<?php foreach ( $check['services'] as $key => $service ) : ?>
							<a class="sln-chk-step sln-chk-step--<?php echo esc_attr( $key ); ?>" href="<?php echo esc_url( $service['url'] ); ?>" data-step="<?php echo esc_attr( $key ); ?>" hidden>
								<span class="sln-chk-step-count"><b data-step-count>0</b> <?php esc_html_e( 'to fix', 'smart-leading-net' ); ?></span>
								<b class="sln-chk-step-title"><?php echo esc_html( $service['title'] ); ?></b>
								<span class="sln-chk-step-text"><?php echo esc_html( $service['text'] ); ?></span>
								<span class="sln-chk-step-cta"><?php echo esc_html( $service['cta'] ); ?> <span aria-hidden="true">→</span></span>
							</a>
						<?php endforeach; ?>
					</div>
					<button type="button" class="sln-chk-reset" data-sln-chk-reset><?php esc_html_e( 'Start again', 'smart-leading-net' ); ?></button>
				</div>
			</div>
		</div>
	</div>
</section>

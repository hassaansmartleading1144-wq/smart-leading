<?php
/**
 * Homepage services — a dropping card deck beside a list of all nine
 * services. home.js drops the front card and brings the next one up
 * (autoplay, list, arrows, swipe). Without JS the cards show as a grid.
 * Each card keeps its real logo: Google, Google Ads, Meta, WordPress,
 * Shopify, Gmail, Lead Analytics, HighLevel and ChatGPT; a service without
 * a logo falls back to an SLS-made badge.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sc            = sln_home_content()['services'];
$home_services = sln_home_services();
foreach ( $sc['cards'] as $si => $row ) {
	if ( isset( $home_services[ $si ] ) ) {
		$home_services[ $si ] = array_merge( $home_services[ $si ], $row );
	}
}
$logo_base  = trailingslashit( SLN_THEME_URI ) . 'assets/images/partners/';
$card_tones = array( 'blue', 'white', 'sky' );
$svc_total  = count( $home_services );
?>

<section class="home-services" id="sls-services" aria-labelledby="home-services-heading" data-home-deck>
	<div class="sls-container">
		<header class="home-section-head" data-home-reveal>
			<h2 id="home-services-heading" class="home-section-head__title">
				<?php echo esc_html( $sc['title'] ); ?>
				<span class="home-accent"><?php echo esc_html( $sc['accent'] ); ?></span>
			</h2>
			<p class="home-section-head__text"><?php echo esc_html( $sc['text'] ); ?></p>
		</header>

		<div class="home-svc" data-home-reveal>
			<div class="home-svc__index" role="tablist" aria-label="<?php esc_attr_e( 'Our services', 'smart-leading-net' ); ?>" aria-orientation="vertical" hidden data-deck-tabs>
				<?php foreach ( $home_services as $i => $service ) : ?>
					<button
						type="button"
						class="home-svc__tab<?php echo 0 === $i ? ' is-active' : ''; ?>"
						role="tab"
						id="home-svc-tab-<?php echo esc_attr( (string) $i ); ?>"
						aria-controls="home-svc-card-<?php echo esc_attr( (string) $i ); ?>"
						aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
						tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>"
						data-deck-tab="<?php echo esc_attr( (string) $i ); ?>"
					>
						<span class="home-svc__tab-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<span class="home-svc__tab-name"><?php echo esc_html( $service['title'] ); ?></span>
						<span class="home-svc__tab-bar" aria-hidden="true"><span class="home-svc__tab-fill"></span></span>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="home-svc__stage">
				<ul class="home-svc__deck" data-deck>
					<?php foreach ( $home_services as $i => $service ) : ?>
						<li
							class="home-svc__card home-svc__card--<?php echo esc_attr( $card_tones[ $i % count( $card_tones ) ] ); ?>"
							id="home-svc-card-<?php echo esc_attr( (string) $i ); ?>"
							aria-labelledby="home-svc-title-<?php echo esc_attr( (string) $i ); ?>"
							data-deck-card="<?php echo esc_attr( (string) $i ); ?>"
						>
							<article class="home-svc__inner">
								<div class="home-svc__top">
									<?php if ( ! empty( $service['logo'] ) ) : ?>
										<?php $logo = $service['logo']; ?>
										<span class="home-services__logo<?php echo ! empty( $logo['square'] ) ? ' home-services__logo--square' : ''; ?><?php echo ! empty( $logo['padded'] ) ? ' home-services__logo--padded' : ''; ?>">
											<img
												src="<?php echo esc_url( $logo_base . $logo['file'] ); ?>"
												alt=""
												width="<?php echo esc_attr( (string) $logo['w'] ); ?>"
												height="<?php echo esc_attr( (string) $logo['h'] ); ?>"
												loading="lazy"
												decoding="async"
											>
										</span>
									<?php else : ?>
										<?php $badge = $service['badge']; ?>
										<span class="home-services__badge" style="--badge-from: <?php echo esc_attr( $badge['from'] ); ?>; --badge-to: <?php echo esc_attr( $badge['to'] ); ?>;" aria-hidden="true">
											<?php echo sln_home_icon( $badge['icon'], 'home-services__badge-main' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span class="home-services__badge-accent"><?php echo sln_home_icon( $badge['accent'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										</span>
									<?php endif; ?>

									<span class="home-svc__count" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?><small>/<?php echo esc_html( sprintf( '%02d', $svc_total ) ); ?></small></span>
								</div>

								<h3 class="home-svc__title" id="home-svc-title-<?php echo esc_attr( (string) $i ); ?>"><?php echo esc_html( $service['title'] ); ?></h3>
								<p class="home-svc__benefit"><?php echo esc_html( $service['benefit'] ); ?></p>

								<ul class="home-svc__chips">
									<?php foreach ( $service['details'] as $detail ) : ?>
										<li class="home-svc__chip"><?php echo esc_html( $detail ); ?></li>
									<?php endforeach; ?>
								</ul>

								<?php if ( ! empty( $service['note'] ) ) : ?>
									<p class="home-svc__note"><?php echo esc_html( $service['note'] ); ?></p>
								<?php endif; ?>

								<a class="home-svc__link" href="<?php echo esc_url( $service['url'] ); ?>">
									<span><?php echo esc_html( $sc['link_label'] ); ?></span>
									<span class="screen-reader-text"><?php echo esc_html( ': ' . $service['title'] ); ?></span>
									<span class="home-svc__link-icon" aria-hidden="true"><?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</a>
							</article>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="home-svc__controls" hidden data-deck-controls>
					<button type="button" class="home-svc__arrow home-svc__arrow--prev" data-deck-prev aria-label="<?php esc_attr_e( 'Previous service', 'smart-leading-net' ); ?>">
						<?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
					<span class="home-svc__counter" aria-live="polite"><strong data-deck-current>01</strong> / <?php echo esc_html( sprintf( '%02d', $svc_total ) ); ?></span>
					<button type="button" class="home-svc__arrow" data-deck-next aria-label="<?php esc_attr_e( 'Next service', 'smart-leading-net' ); ?>">
						<?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</div>
			</div>
		</div>
	</div>
</section>

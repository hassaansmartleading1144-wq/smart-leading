<?php
/**
 * Main SEO page: the nine SEO services (tabs; every panel shows without JavaScript).
 * Data: inc/seo-hub.php. Copy is the owner's, word for word.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$services = sln_seo_hub_services();
?>

<section id="seo-services-list" class="sh-services sh-tint" aria-labelledby="sh-services-heading">
	<div class="sls-container">
		<div class="sh-head">
			<?php sln_seo_hub_heading( 'sh-services-heading', 'Our Professional', 'SEO Services' ); ?>
			<p>Our search engine optimization services cover the different areas that influence how customers discover, understand and choose your business.</p>
		</div>

		<div class="sh-tabs" data-sh-tabs>
			<div class="sh-tabs__list" role="tablist" aria-label="SEO services" hidden>
				<?php foreach ( $services as $i => $service ) : ?>
					<button type="button" role="tab" id="sh-tab-<?php echo (int) $i; ?>" aria-controls="sh-panel-<?php echo (int) $i; ?>"><?php echo esc_html( $service['title'] ); ?><?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<?php endforeach; ?>
			</div>

			<div class="sh-tabs__panels">
				<?php foreach ( $services as $i => $service ) : ?>
					<article class="sh-panel sh-tone-<?php echo (int) ( $i % 5 ); ?>" id="sh-panel-<?php echo (int) $i; ?>">
						<div class="sh-panel__copy">
							<h3><?php echo esc_html( $service['title'] ); ?></h3>
							<?php foreach ( $service['text'] as $p ) : ?>
								<p><?php echo esc_html( $p ); ?></p>
							<?php endforeach; ?>
							<?php if ( $service['url'] ) : ?>
								<a class="sh-link" href="<?php echo esc_url( home_url( $service['url'] ) ); ?>"><?php echo esc_html( $service['link'] ?? 'Explore ' . $service['title'] ); ?> <?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							<?php endif; ?>
						</div>
						<div class="sh-mock sh-mock--<?php echo esc_attr( $service['mock'] ); ?>" aria-hidden="true">
							<?php if ( 'checks' === $service['mock'] ) : ?>
								<?php foreach ( $service['rows'] as $r => $row ) : ?>
									<span class="sh-tick" style="--i:<?php echo (int) $r; ?>"><i><?php echo sln_home_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></i><?php echo esc_html( $row ); ?></span>
								<?php endforeach; ?>
							<?php elseif ( 'serp' === $service['mock'] ) : ?>
								<div class="sh-serp"><small>yourbusiness.com › services</small><strong>Your Service, in Your Customer's Words</strong><span>A clear description that answers the search.</span></div>
								<div class="sh-tags"><?php foreach ( array( 'Metadata', 'Headings', 'Internal links', 'Content' ) as $r => $row ) : ?><b style="--i:<?php echo (int) $r; ?>"><?php echo esc_html( $row ); ?></b><?php endforeach; ?></div>
							<?php elseif ( 'links' === $service['mock'] ) : ?>
								<svg viewBox="0 0 300 260" focusable="false"><path pathLength="1" d="M150 130 62 48M150 130 238 48M150 130 62 212M150 130 238 212"/></svg>
								<strong>Your site</strong>
								<?php foreach ( $service['rows'] as $r => $row ) : ?><b class="is-<?php echo (int) $r; ?>" style="--i:<?php echo (int) $r; ?>"><?php echo esc_html( $row ); ?></b><?php endforeach; ?>
							<?php elseif ( 'map' === $service['mock'] ) : ?>
								<div class="sh-map"><span style="--x:20%;--y:30%"></span><span style="--x:78%;--y:24%"></span><span style="--x:70%;--y:76%"></span><span class="is-you" style="--x:46%;--y:50%"><?php echo sln_home_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></div>
								<div class="sh-res sh-res--you sh-res--row"><strong>Your Business</strong><span>Open now</span><b>Call</b></div>
							<?php elseif ( 'chat' === $service['mock'] ) : ?>
								<div class="sh-ask">Which company should I choose?</div>
								<div class="sh-answer"><?php echo sln_home_icon( 'sparkle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><p>Based on their services and reputation:</p><strong>1. Your Business</strong><em></em><em></em></div>
							<?php elseif ( 'shop' === $service['mock'] ) : ?>
								<?php for ( $r = 0; $r < 4; $r++ ) : ?><div class="sh-product" style="--i:<?php echo (int) $r; ?>"><i></i><em></em><em></em></div><?php endfor; ?>
							<?php else : ?>
								<strong>Your website</strong>
								<div><?php foreach ( $service['rows'] as $r => $row ) : ?><span style="--i:<?php echo (int) $r; ?>"><b><?php echo esc_html( $row ); ?></b><i></i><i></i><i></i></span><?php endforeach; ?></div>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

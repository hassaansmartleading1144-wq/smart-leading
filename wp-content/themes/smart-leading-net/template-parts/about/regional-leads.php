<?php
/**
 * About Us: regional leadership.
 *
 * Desktop: the intro and world map stay pinned on the left while the four
 * lead cards stack on the right as you scroll (same 3D stacking-card motion
 * as the homepage "Why us" and the location pages). The map lights the pin
 * of the card in front and draws the route to it (assets/js/regional-leads.js).
 * Without JavaScript the cards simply follow each other.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sln_leads = sln_regional_leads();
$sln_count = count( $sln_leads );
?>
<section class="sln-leads" id="leadership" aria-labelledby="sln-leads-heading" data-sln-leads>
	<div class="sls-container sln-leads__grid">
		<div class="sln-leads__aside">
			<h2 id="sln-leads-heading" class="sln-leads__title"><?php esc_html_e( 'A regional head who knows your market', 'smart-leading-net' ); ?></h2>
			<p class="sln-leads__intro"><?php esc_html_e( 'In the USA, UK, Europe and Australia, a regional head manages the Smart Leading Solutions LLC team and works with clients directly: same time zone, one named contact, and reporting in leads and sales.', 'smart-leading-net' ); ?></p>

			<div class="sln-leads__map">
				<img class="sln-leads__dots" src="<?php echo esc_url( SLN_THEME_URI . '/assets/images/world-dots.svg' ); ?>" alt="" width="360" height="136" loading="lazy" decoding="async">

				<svg class="sln-leads__links" viewBox="0 0 360 136" preserveAspectRatio="xMidYMid meet" aria-hidden="true" focusable="false">
					<?php
					for ( $i = 0; $i < $sln_count - 1; $i++ ) :
						$a  = $sln_leads[ $i ];
						$b  = $sln_leads[ $i + 1 ];
						$mx = ( $a['x'] + $b['x'] ) / 2;
						$my = min( $a['y'], $b['y'] ) - max( 6, abs( $b['x'] - $a['x'] ) * 0.28 );
						$d  = sprintf( 'M%s %s Q%s %s %s %s', $a['x'], $a['y'], $mx, $my, $b['x'], $b['y'] );
						?>
						<path class="sln-leads__arc" d="<?php echo esc_attr( $d ); ?>" />
						<path class="sln-leads__route" d="<?php echo esc_attr( $d ); ?>" pathLength="1" style="<?php echo esc_attr( '--c:' . $b['colour'] ); ?>" data-route="<?php echo esc_attr( $i + 1 ); ?>" />
					<?php endfor; ?>
				</svg>

				<?php foreach ( $sln_leads as $n => $lead ) : ?>
					<a
						class="sln-leads__pin"
						href="#sln-lead-<?php echo esc_attr( $lead['slug'] ); ?>"
						style="<?php echo esc_attr( sprintf( '--x:%s%%;--y:%s%%;--c:%s;--d:%sms', round( $lead['x'] / 360 * 100, 3 ), round( $lead['y'] / 136 * 100, 3 ), $lead['colour'], 150 + $n * 160 ) ); ?>"
						data-lead="<?php echo esc_attr( $lead['slug'] ); ?>"
						aria-label="<?php echo esc_attr( $lead['region'] . ': ' . $lead['name'] ); ?>"
					>
						<span class="sln-leads__pin-ring" aria-hidden="true"></span>
						<span class="sln-leads__pin-dot" aria-hidden="true"></span>
						<span class="sln-leads__pin-tag" aria-hidden="true"><?php echo esc_html( $lead['short'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>

			<ol class="sln-leads__legend">
				<?php foreach ( $sln_leads as $n => $lead ) : ?>
					<li>
						<a class="sln-leads__legend-item" href="#sln-lead-<?php echo esc_attr( $lead['slug'] ); ?>" style="<?php echo esc_attr( '--c:' . $lead['colour'] . ';--t:' . $lead['tint'] ); ?>" data-lead="<?php echo esc_attr( $lead['slug'] ); ?>">
							<span class="sln-leads__legend-code"><?php echo esc_html( $lead['short'] ); ?></span>
							<span class="sln-leads__legend-name"><?php echo esc_html( $lead['name'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>

		<ol class="sln-leads__stack">
			<?php foreach ( $sln_leads as $n => $lead ) : ?>
				<li class="sln-lead" id="sln-lead-<?php echo esc_attr( $lead['slug'] ); ?>" style="<?php echo esc_attr( sprintf( '--i:%d;--c:%s;--t:%s', $n, $lead['colour'], $lead['tint'] ) ); ?>" data-lead="<?php echo esc_attr( $lead['slug'] ); ?>">
					<article class="sln-lead__inner" aria-labelledby="sln-lead-name-<?php echo esc_attr( $lead['slug'] ); ?>">
						<div class="sln-lead__top">
							<span class="sln-lead__region"><span class="sln-lead__code"><?php echo esc_html( $lead['short'] ); ?></span><?php echo esc_html( $lead['region'] ); ?></span>
							<span class="sln-lead__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $n + 1 ) ); ?></span>
						</div>

						<div class="sln-lead__who">
							<span class="sln-lead__avatar" aria-hidden="true"><?php echo esc_html( sln_regional_lead_initials( $lead['name'] ) ); ?></span>
							<div>
								<h3 class="sln-lead__name" id="sln-lead-name-<?php echo esc_attr( $lead['slug'] ); ?>"><?php echo esc_html( $lead['name'] ); ?></h3>
								<p class="sln-lead__title"><?php echo esc_html( $lead['title'] ); ?></p>
							</div>
						</div>

						<p class="sln-lead__bio"><?php echo esc_html( $lead['bio'] ); ?></p>

						<ul class="sln-lead__list" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: first name */ __( 'What %s leads', 'smart-leading-net' ), strtok( $lead['name'], ' ' ) ) ); ?>">
							<?php foreach ( $lead['leads'] as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>

						<div class="sln-lead__actions">
							<a class="sln-lead__btn" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">
								<?php
								/* translators: %s: first name of the regional head */
								echo esc_html( sprintf( __( 'Talk to %s', 'smart-leading-net' ), strtok( $lead['name'], ' ' ) ) );
								?>
								<svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</a>
							<?php if ( '' !== $lead['linkedin'] ) : ?>
								<a class="sln-lead__in" href="<?php echo esc_url( $lead['linkedin'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person name */ __( '%s on LinkedIn (opens in a new tab)', 'smart-leading-net' ), $lead['name'] ) ); ?>">
									<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20.45 20.45h-3.56v-5.57c0-1.33-.02-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.06 2.06 0 1 1 0-4.13 2.06 2.06 0 0 1 0 4.13zM7.12 20.45H3.56V9h3.56v11.45zM22.22 0H1.77C.79 0 0 .77 0 1.72v20.56C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.72V1.72C24 .77 23.2 0 22.22 0z"/></svg>
								</a>
							<?php endif; ?>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

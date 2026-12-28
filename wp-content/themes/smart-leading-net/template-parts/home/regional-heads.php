<?php
/**
 * Homepage regional heads — four panels, one per market. The open panel
 * widens to show who runs that market, over a map zoomed to the region;
 * the others stay narrow with the name and the local time.
 * Without JavaScript all four panels are open.
 *
 * Data: sln_regional_leads() (inc/regional-leads.php), shared with the About page.
 * Styles: assets/css/home-regions.css · Motion: assets/js/home-regions.js
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$heads = function_exists( 'sln_regional_leads' ) ? sln_regional_leads() : array();

if ( ! $heads ) {
	return;
}

$about_url = function_exists( 'sln_about_url' ) ? sln_about_url( 'about-us' ) : home_url( '/about-us/' );
?>

<section class="home-regions" id="regional-heads" aria-labelledby="home-regions-heading" data-home-regions>
	<div class="sls-container">
		<div class="home-regions__head">
			<div data-home-reveal>
				<h2 id="home-regions-heading" class="home-section-head__title home-regions__title">
					<?php esc_html_e( 'Four markets.', 'smart-leading-net' ); ?>
					<span class="home-accent"><?php esc_html_e( 'A regional head in each.', 'smart-leading-net' ); ?></span>
				</h2>
				<p class="home-regions__lede"><?php esc_html_e( 'In the USA, UK, Europe and Australia, one person runs the local Smart Leading Solutions LLC team and works with you directly. You always know who to call.', 'smart-leading-net' ); ?></p>
			</div>
			<a class="home-regions__all" href="<?php echo esc_url( $about_url . '#leadership' ); ?>" data-home-reveal style="--reveal-delay: 120ms">
				<?php esc_html_e( 'Meet our leadership', 'smart-leading-net' ); ?>
				<?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>

		<ul class="home-regions__list">
			<?php foreach ( $heads as $i => $head ) : ?>
				<?php
				$first  = strtok( $head['name'], ' ' );
				$detail = 'home-region-' . $head['slug'];
				$style  = sprintf( '--i:%d;--c:%s;--t:%s;--fx:%s;--fy:%s', $i, $head['colour'], $head['tint'], round( $head['x'] / 360, 4 ), round( $head['y'] / 136, 4 ) );
				?>
				<li class="home-regions__panel home-regions__panel--<?php echo esc_attr( $head['slug'] ); ?>" style="<?php echo esc_attr( $style ); ?>" data-region="<?php echo esc_attr( $head['slug'] ); ?>">
					<span class="home-regions__map" aria-hidden="true"></span>
					<span class="home-regions__pin" aria-hidden="true"></span>

					<div class="home-regions__top">
						<span class="home-regions__region"><span class="home-regions__code" aria-hidden="true"><?php echo esc_html( $head['short'] ); ?></span><span class="home-regions__place"><?php echo esc_html( $head['region'] ); ?></span></span>
						<span class="home-regions__clock" data-region-clock="<?php echo esc_attr( $head['timezone'] ); ?>" hidden>
							<span class="home-regions__time"></span>
							<span class="home-regions__zone"><?php echo esc_html( $head['clock'] ); ?></span>
						</span>
					</div>

					<div class="home-regions__body">
						<span class="home-regions__avatar" aria-hidden="true"><?php echo esc_html( sln_regional_lead_initials( $head['name'] ) ); ?></span>
						<div class="home-regions__who">
							<h3 class="home-regions__name"><button class="home-regions__toggle" type="button" aria-controls="<?php echo esc_attr( $detail ); ?>" data-region-toggle><?php echo esc_html( $head['name'] ); ?></button></h3>
							<p class="home-regions__role"><?php echo esc_html( $head['title'] ); ?></p>
						</div>

						<div class="home-regions__detail" id="<?php echo esc_attr( $detail ); ?>">
							<div class="home-regions__clip">
								<div class="home-regions__inner">
									<p class="home-regions__text"><?php echo esc_html( $head['summary'] ); ?></p>
									<div class="home-regions__actions">
										<a class="home-regions__btn" href="<?php echo esc_url( sln_home_contact_url() ); ?>">
											<?php
											/* translators: %s: first name of the regional head */
											echo esc_html( sprintf( __( 'Talk to %s', 'smart-leading-net' ), $first ) );
											echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
											?>
										</a>
										<a class="home-regions__more" href="<?php echo esc_url( $about_url . '#sln-lead-' . $head['slug'] ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: person name */ __( 'Full profile of %s', 'smart-leading-net' ), $head['name'] ) ); ?>"><?php esc_html_e( 'Full profile', 'smart-leading-net' ); ?></a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

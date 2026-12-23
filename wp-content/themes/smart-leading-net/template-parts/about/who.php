<?php
/**
 * About Us: who we are. The statement lights up word by word as you
 * scroll (assets/js/about-v2.js wraps the words).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ticks = array(
	array( 'icon' => 'badge', 'text' => 'Google Partner' ),
	array( 'icon' => 'shield', 'text' => 'US-registered LLC' ),
	array( 'icon' => 'calendar', 'text' => 'Milestones and dates in your contract' ),
	array( 'icon' => 'users', 'text' => 'A team in your region' ),
);
?>

<section class="sln-about-who" aria-labelledby="about-who-heading">
	<div class="sls-container">
		<h2 id="about-who-heading" class="sln-about-label"><?php esc_html_e( 'Who we are', 'smart-leading-net' ); ?></h2>

		<p class="sln-about-who__statement" data-about-words>
			<?php esc_html_e( 'Smart Leading Solutions LLC is a US-based, AI-powered digital marketing agency and Google Partner, founded in 2018. We help service businesses grow with SEO, AI search optimization, Google and Meta Ads, and conversion-focused websites, and we report every result in leads and sales.', 'smart-leading-net' ); ?>
		</p>

		<div class="sln-about-who__foot">
			<p class="sln-about-who__text"><?php esc_html_e( 'Our specialists use AI to research faster, spot opportunities sooner and get our clients found in AI search, and a person checks every plan and every result. In the USA, UK, Europe and Australia, a regional head manages our team and works with clients directly.', 'smart-leading-net' ); ?></p>

			<ul class="sln-about-ticks">
				<?php foreach ( $ticks as $i => $tick ) : ?>
					<li class="sln-about-ticks__item" data-about-reveal style="--d: <?php echo (int) $i * 90; ?>ms">
						<span class="sln-about-ticks__icon"><?php echo sln_home_icon( $tick['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php echo esc_html( $tick['text'] ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<?php
/**
 * About Us: how we work differently (replaces "We're a Leader…" and the
 * WebFX numbers). Three points and a band of numbers that count up.
 * Data: sln_about_approach().
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$approach = sln_about_approach();
?>

<section class="sln-about-how" aria-labelledby="about-how-heading">
	<div class="sls-container">
		<div class="sln-about-head" data-about-reveal>
			<h2 id="about-how-heading" class="sln-about-title"><?php esc_html_e( 'Marketing that answers to', 'smart-leading-net' ); ?> <span class="sln-about-accent"><?php esc_html_e( 'leads and sales', 'smart-leading-net' ); ?></span></h2>
		</div>

		<div class="sln-about-how__points">
			<?php foreach ( $approach['points'] as $i => $point ) : ?>
				<article class="sln-about-how__point" data-about-reveal style="--d: <?php echo (int) $i * 110; ?>ms">
					<span class="sln-about-how__icon"><?php echo sln_home_icon( $point['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3 class="sln-about-how__name"><?php echo esc_html( $point['title'] ); ?></h3>
					<p class="sln-about-how__text"><?php echo esc_html( $point['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>

		<ul class="sln-about-numbers" data-about-numbers>
			<?php foreach ( $approach['numbers'] as $i => $number ) : ?>
				<li class="sln-about-numbers__item" style="--i: <?php echo (int) $i; ?>">
					<span class="sln-about-numbers__value">
						<span data-about-count="<?php echo (int) $number['value']; ?>"<?php echo empty( $number['plain'] ) ? '' : ' data-about-from="2010"'; ?>><?php echo esc_html( (string) $number['value'] ); ?></span><?php echo esc_html( $number['suffix'] ); ?>
					</span>
					<span class="sln-about-numbers__label"><?php echo esc_html( $number['label'] ); ?></span>
				</li>
			<?php endforeach; ?>
			<li class="sln-about-numbers__item sln-about-numbers__item--badge" style="--i: <?php echo count( $approach['numbers'] ); ?>">
				<img src="<?php echo esc_url( SLN_THEME_URI . '/assets/images/partners/google-partner.webp' ); ?>" alt="" width="316" height="70" loading="lazy" decoding="async">
				<span class="sln-about-numbers__label"><strong><?php esc_html_e( 'Google Partner', 'smart-leading-net' ); ?></strong> <?php esc_html_e( 'Google Ads certified agency', 'smart-leading-net' ); ?></span>
			</li>
		</ul>
	</div>
</section>

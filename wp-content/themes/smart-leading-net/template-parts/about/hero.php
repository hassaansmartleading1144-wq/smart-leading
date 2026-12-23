<?php
/**
 * About Us: hero with trust chips and a company facts card whose rows
 * tick in one by one. Data: sln_about_hero() (inc/about-page.php).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero = sln_about_hero();
?>

<section class="sln-about-hero" aria-labelledby="about-hero-heading">
	<div class="sls-container sln-about-hero__grid">
		<div class="sln-about-hero__copy">
			<nav class="sln-about-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'smart-leading-net' ); ?>">
				<ol>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'smart-leading-net' ); ?></a></li>
					<li aria-current="page"><?php esc_html_e( 'About Us', 'smart-leading-net' ); ?></li>
				</ol>
			</nav>

			<h1 id="about-hero-heading" class="sln-about-hero__title">
				<?php esc_html_e( 'About', 'smart-leading-net' ); ?>
				<span class="sln-about-accent"><?php esc_html_e( 'Smart Leading Solutions', 'smart-leading-net' ); ?></span>
			</h1>

			<p class="sln-about-hero__lede"><?php esc_html_e( 'A US-based, AI-powered digital marketing agency and Google Partner, helping service businesses grow since 2018.', 'smart-leading-net' ); ?></p>

			<ul class="sln-about-chips" data-about-chips>
				<?php foreach ( $hero['chips'] as $i => $chip ) : ?>
					<li class="sln-about-chips__item" style="--i: <?php echo (int) $i; ?>">
						<?php echo sln_home_icon( $chip['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo esc_html( $chip['text'] ); ?>
					</li>
				<?php endforeach; ?>
			</ul>

			<div class="sln-about-hero__actions">
				<a class="sln-about-btn sln-about-btn--primary" href="<?php echo esc_url( sln_about_url( 'contact-us' ) ); ?>">
					<?php esc_html_e( 'Book a free call', 'smart-leading-net' ); ?>
					<?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<a class="sln-about-btn sln-about-btn--ghost" href="#leadership"><?php esc_html_e( 'Meet our regional heads', 'smart-leading-net' ); ?></a>
			</div>
		</div>

		<div class="sln-about-facts" data-about-facts>
			<div class="sln-about-facts__head">
				<span class="sln-about-facts__dot" aria-hidden="true"></span>
				<p class="sln-about-facts__title"><?php esc_html_e( 'Company facts', 'smart-leading-net' ); ?></p>
				<img class="sln-about-facts__badge" src="<?php echo esc_url( SLN_THEME_URI . '/assets/images/partners/google-partner.webp' ); ?>" alt="<?php esc_attr_e( 'Google Partner badge', 'smart-leading-net' ); ?>" width="316" height="70" decoding="async">
			</div>
			<dl class="sln-about-facts__list">
				<?php foreach ( $hero['facts'] as $i => $fact ) : ?>
					<div class="sln-about-facts__row" style="--i: <?php echo (int) $i; ?>">
						<dt>
							<?php echo sln_home_icon( $fact['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo esc_html( $fact['label'] ); ?>
						</dt>
						<dd><?php echo esc_html( $fact['value'] ); ?></dd>
						<span class="sln-about-facts__tick" aria-hidden="true">
							<svg viewBox="0 0 24 24" width="16" height="16"><path d="M5 12.5 10 17 19 7.5" pathLength="1"/></svg>
						</span>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	</div>
</section>

<?php
/**
 * Main SEO page: client work.
 * Data: inc/seo-hub.php. Stacked project deck in the spirit of the homepage
 * case studies fan (owner, 23 Dec 2026).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cases = sln_seo_hub_cases();

if ( ! $cases ) {
	return;
}

$hub_page = get_page_by_path( 'case-studies' );
$hub_url  = $hub_page ? get_permalink( $hub_page ) : home_url( '/case-studies/' );
?>

<section id="our-work" class="sh-work sh-dark" aria-labelledby="sh-work-heading">
	<div class="sls-container">
		<div class="sh-work__head">
			<?php sln_seo_hub_heading( 'sh-work-heading', 'Real Brands. Real Work.', 'Measurable Results.' ); ?>
			<?php sln_seo_hub_button( 'View Our Case Studies', $hub_url ); ?>
		</div>

		<div class="sh-deck" data-sh-deck>
			<ul class="sh-deck__list">
				<?php foreach ( $cases as $case ) : ?>
					<li class="sh-proj">
						<div class="sh-proj__info">
							<p class="sh-proj__result">
								<strong><?php echo esc_html( $case['result']['after'] ); ?></strong>
								<span><?php echo esc_html( $case['result']['label'] ); ?></span>
								<small><?php echo esc_html( ( $case['result']['before'] ? 'up from ' . $case['result']['before'] . ', ' : '' ) . $case['result']['period'] ); ?></small>
							</p>
							<h3><?php echo esc_html( $case['name'] ); ?></h3>
							<p><?php echo esc_html( $case['text'] ); ?></p>
							<a class="sh-link" href="<?php echo esc_url( $case['url'] ); ?>">Read the case study<span class="screen-reader-text">: <?php echo esc_html( $case['name'] ); ?></span> <?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						</div>
						<div class="sh-proj__shot" aria-hidden="true"><img src="<?php echo esc_url( $case['shot'] ); ?>" alt="" loading="lazy" decoding="async"></div>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="sh-deck__nav" role="group" aria-label="Choose a project" hidden>
				<?php foreach ( $cases as $i => $case ) : ?>
					<button type="button" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"><?php echo esc_html( $case['name'] ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

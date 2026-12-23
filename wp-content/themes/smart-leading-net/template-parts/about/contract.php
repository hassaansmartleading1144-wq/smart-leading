<?php
/**
 * About Us: working with us. Four promises along a contract timeline; the
 * line fills as you scroll and each milestone ticks when it's reached
 * (--fill, set by about-v2.js). Data: sln_about_contract().
 *
 * Only milestones are guaranteed, never rankings or results (owner, 22 Dec 2026).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = sln_about_contract();
?>

<section class="sln-about-deal" id="working-with-us" aria-labelledby="about-deal-heading">
	<div class="sls-container">
		<div class="sln-about-head" data-about-reveal>
			<h2 id="about-deal-heading" class="sln-about-title"><?php esc_html_e( 'A US company, a written contract,', 'smart-leading-net' ); ?> <span class="sln-about-accent"><?php esc_html_e( 'a team near you', 'smart-leading-net' ); ?></span></h2>
			<p class="sln-about-intro"><?php esc_html_e( 'You know who you\'re working with, what you\'ll get and when you\'ll get it.', 'smart-leading-net' ); ?></p>
		</div>

		<div class="sln-about-deal__track" data-about-timeline>
			<span class="sln-about-deal__line" aria-hidden="true"><span class="sln-about-deal__fill"></span></span>
			<ol class="sln-about-deal__list">
			<?php foreach ( $items as $i => $item ) : ?>
				<li class="sln-about-deal__item<?php echo 2 === $i ? ' sln-about-deal__item--key' : ''; ?>" data-about-milestone style="--i: <?php echo (int) $i; ?>">
					<span class="sln-about-deal__node" aria-hidden="true">
						<span class="sln-about-deal__step"><?php echo (int) $i + 1; ?></span>
						<svg class="sln-about-deal__check" viewBox="0 0 24 24" width="18" height="18"><path d="M5 12.5 10 17 19 7.5" pathLength="1"/></svg>
					</span>
					<article class="sln-about-deal__card">
						<span class="sln-about-deal__icon"><?php echo sln_home_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="sln-about-deal__name"><?php echo esc_html( $item['title'] ); ?></h3>
						<p class="sln-about-deal__text"><?php echo esc_html( $item['text'] ); ?></p>
					</article>
				</li>
			<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

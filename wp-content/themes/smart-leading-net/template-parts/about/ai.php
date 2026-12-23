<?php
/**
 * About Us: AI-powered agency. A scanning beam moves down the four steps as
 * you scroll and lights each one it passes (--scan, set by about-v2.js).
 * Data: sln_about_ai_steps().
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$steps = sln_about_ai_steps();
?>

<section class="sln-about-ai" aria-labelledby="about-ai-heading">
	<div class="sls-container sln-about-ai__grid">
		<div class="sln-about-ai__head">
			<p class="sln-about-ai__tag">
				<?php echo sln_home_icon( 'cpu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( 'AI-powered agency', 'smart-leading-net' ); ?>
			</p>
			<h2 id="about-ai-heading" class="sln-about-title sln-about-title--light">
				<?php esc_html_e( 'An AI-powered agency,', 'smart-leading-net' ); ?>
				<span class="sln-about-ai__accent"><?php esc_html_e( 'with people in charge', 'smart-leading-net' ); ?></span>
			</h2>
			<p class="sln-about-intro sln-about-intro--light"><?php esc_html_e( 'We use AI where it makes your marketing faster and smarter. Our specialists make the decisions.', 'smart-leading-net' ); ?></p>
		</div>

		<div class="sln-about-ai__steps" data-about-scan>
			<span class="sln-about-ai__rail" aria-hidden="true"></span>
			<span class="sln-about-ai__beam" aria-hidden="true"></span>
			<ol class="sln-about-ai__list">
				<?php foreach ( $steps as $i => $step ) : ?>
					<li class="sln-about-ai__step" data-about-scan-item>
						<span class="sln-about-ai__icon"><?php echo sln_home_icon( $step['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div>
							<h3 class="sln-about-ai__name"><span class="sln-about-ai__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><?php echo esc_html( $step['title'] ); ?></h3>
							<p class="sln-about-ai__text"><?php echo esc_html( $step['text'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<?php
/**
 * About Us: FAQ accordion. The same questions print as FAQPage schema
 * (sln_about_faq_schema() in inc/about-page.php).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$faqs = sln_about_faq();
?>

<section class="sln-about-faq" id="faq" aria-labelledby="about-faq-heading">
	<div class="sls-container sln-about-faq__grid">
		<div class="sln-about-faq__head" data-about-reveal>
			<h2 id="about-faq-heading" class="sln-about-title"><?php esc_html_e( 'Questions about', 'smart-leading-net' ); ?> <span class="sln-about-accent"><?php esc_html_e( 'Smart Leading', 'smart-leading-net' ); ?></span></h2>
			<p class="sln-about-intro"><?php esc_html_e( 'Who we are, where we work and how we work with you.', 'smart-leading-net' ); ?></p>
			<a class="sln-about-link" href="<?php echo esc_url( sln_about_url( 'contact-us' ) ); ?>">
				<?php esc_html_e( 'Ask us something else', 'smart-leading-net' ); ?>
				<?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>

		<div class="sln-about-faq__list">
			<?php foreach ( $faqs as $i => $faq ) : ?>
				<details class="sln-about-faq__item" data-about-faq<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary class="sln-about-faq__q">
						<?php echo esc_html( $faq['q'] ); ?>
						<span class="sln-about-faq__toggle" aria-hidden="true"></span>
					</summary>
					<div class="sln-about-faq__a"><p><?php echo esc_html( $faq['a'] ); ?></p></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

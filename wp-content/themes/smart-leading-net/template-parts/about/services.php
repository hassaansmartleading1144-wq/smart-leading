<?php
/**
 * About Us: what we do. A list of services; hovering a row fills it with
 * blue from the left and slides its arrow in. Data: sln_about_services().
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$services = sln_about_services();
?>

<section class="sln-about-what" aria-labelledby="about-what-heading">
	<div class="sls-container sln-about-what__grid">
		<div class="sln-about-what__head" data-about-reveal>
			<h2 id="about-what-heading" class="sln-about-title"><?php esc_html_e( 'What we', 'smart-leading-net' ); ?> <span class="sln-about-accent"><?php esc_html_e( 'do', 'smart-leading-net' ); ?></span></h2>
			<p class="sln-about-intro"><?php esc_html_e( 'Every service is built to bring in enquiries and sales, and each one links to its own page.', 'smart-leading-net' ); ?></p>
		</div>

		<ol class="sln-about-what__list">
			<?php foreach ( $services as $i => $service ) : ?>
				<li data-about-reveal style="--d: <?php echo (int) $i * 70; ?>ms">
					<a class="sln-about-what__row" href="<?php echo esc_url( $service['url'] ); ?>">
						<span class="sln-about-what__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<span class="sln-about-what__icon"><?php echo sln_home_icon( $service['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="sln-about-what__body">
							<span class="sln-about-what__name"><?php echo esc_html( $service['title'] ); ?></span>
							<span class="sln-about-what__text"><?php echo esc_html( $service['text'] ); ?></span>
						</span>
						<span class="sln-about-what__go"><?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

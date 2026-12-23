<?php
/**
 * About Us: closing call to action. One button per region, each in its
 * regional head's colour (data: sln_regional_leads()).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$leads   = function_exists( 'sln_regional_leads' ) ? sln_regional_leads() : array();
$contact = sln_about_url( 'contact-us' );
?>

<section class="sln-about-cta" aria-labelledby="about-cta-heading">
	<div class="sls-container">
		<div class="sln-about-cta__panel">
			<div class="sln-about-cta__copy" data-about-reveal>
				<h2 id="about-cta-heading" class="sln-about-title sln-about-title--light"><?php esc_html_e( 'Talk to the head of your region', 'smart-leading-net' ); ?></h2>
				<p class="sln-about-intro sln-about-intro--light"><?php esc_html_e( 'Book a free call. We\'ll look at your current marketing and show you where the next lead can come from.', 'smart-leading-net' ); ?></p>
			</div>

			<ul class="sln-about-cta__regions">
				<?php foreach ( $leads as $i => $lead ) : ?>
					<li data-about-reveal style="--d: <?php echo (int) $i * 80; ?>ms">
						<a class="sln-about-cta__region" href="<?php echo esc_url( $contact ); ?>" style="--c: <?php echo esc_attr( $lead['colour'] ); ?>; --t: <?php echo esc_attr( $lead['tint'] ); ?>">
							<span class="sln-about-cta__avatar" aria-hidden="true"><?php echo esc_html( sln_regional_lead_initials( $lead['name'] ) ); ?></span>
							<span class="sln-about-cta__who">
								<span class="sln-about-cta__place"><?php echo esc_html( $lead['region'] ); ?></span>
								<span class="sln-about-cta__name"><?php echo esc_html( $lead['name'] ); ?></span>
							</span>
							<span class="sln-about-cta__go"><?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

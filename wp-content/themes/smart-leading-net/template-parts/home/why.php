<?php
/**
 * Homepage "Why Smart Leading Solutions?" — intro panel plus four reasons.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wc           = sln_home_content()['why'];
$reason_icons = array( 'users', 'target', 'wallet', 'key' );
$home_reasons = array();
foreach ( $wc['reasons'] as $ri => $row ) {
	$home_reasons[] = array_merge( array( 'icon' => $reason_icons[ $ri % count( $reason_icons ) ] ), $row );
}
?>

<section class="home-why" id="sls-why" aria-labelledby="home-why-heading">
	<div class="sls-container">
		<div class="home-why__panel">
			<div class="home-why__intro" data-home-reveal>
				<p class="home-eyebrow home-eyebrow--light"><?php echo esc_html( $wc['eyebrow'] ); ?></p>
				<h2 id="home-why-heading" class="home-why__heading">
					<span><?php echo esc_html( $wc['title'] ); ?></span>
					<span class="home-why__accent"><?php echo esc_html( $wc['accent'] ); ?></span>
				</h2>
				<p class="home-why__text"><?php echo esc_html( $wc['text'] ); ?></p>
				<?php
				sln_render_cta_button(
					array(
						'text'    => $wc['btn'],
						'url'     => sln_home_contact_url(),
						'variant' => 'secondary',
					)
				);
				?>
			</div>

			<ul class="home-why__reasons">
				<?php foreach ( $home_reasons as $i => $reason ) : ?>
					<li class="home-why__reason" data-home-reveal style="--reveal-delay: <?php echo esc_attr( (string) ( 120 + $i * 90 ) ); ?>ms">
						<span class="home-why__icon"><?php echo sln_home_icon( $reason['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div>
							<h3 class="home-why__reason-title"><?php echo esc_html( $reason['title'] ); ?></h3>
							<p class="home-why__reason-text"><?php echo esc_html( $reason['text'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

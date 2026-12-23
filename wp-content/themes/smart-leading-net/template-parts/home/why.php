<?php
/**
 * Homepage "Why Smart Leading Solutions?" — the intro stays fixed on the left
 * while the four reason cards stack on the right as you scroll; home.js tilts
 * each covered card back in 3D.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wc           = sln_home_content()['why'];
$reason_icons = array( 'users', 'target', 'wallet', 'key' );
$why_tones    = array( 'white', 'sky', 'white', 'peach' );
$home_reasons = array();
foreach ( $wc['reasons'] as $ri => $row ) {
	$home_reasons[] = array_merge( array( 'icon' => $reason_icons[ $ri % count( $reason_icons ) ] ), $row );
}
?>

<section class="home-why" id="sls-why" aria-labelledby="home-why-heading" data-home-why>
	<div class="sls-container">
		<div class="home-why__panel">
			<div class="home-why__intro" data-home-reveal>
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

			<ol class="home-why__stack">
				<?php foreach ( $home_reasons as $i => $reason ) : ?>
					<li class="home-why__card home-why__card--<?php echo esc_attr( $why_tones[ $i % count( $why_tones ) ] ); ?>" style="--i: <?php echo esc_attr( (string) $i ); ?>" data-why-card>
						<div class="home-why__card-inner">
							<div class="home-why__card-top">
								<span class="home-why__icon"><?php echo sln_home_icon( $reason['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span class="home-why__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							</div>
							<h3 class="home-why__reason-title"><?php echo esc_html( $reason['title'] ); ?></h3>
							<p class="home-why__reason-text"><?php echo esc_html( $reason['text'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

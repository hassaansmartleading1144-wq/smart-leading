<?php
/**
 * Homepage offer band — "No sales growth? No covered agency fee."
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$oc = sln_home_content()['offer'];
?>

<section class="home-offer" aria-labelledby="home-offer-heading">
	<div class="sls-container">
		<div class="home-offer__card" data-home-reveal>
			<?php
			$seal_text = trim( $oc['title'] ) . ' • ' . trim( $oc['accent'] ) . ' • ';
			$seal_text = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $seal_text ) : strtoupper( $seal_text );
			?>
			<div class="home-offer__seal" aria-hidden="true" data-offer-seal>
				<svg class="home-offer__orbit" viewBox="0 0 200 200" focusable="false">
					<defs>
						<path id="home-offer-orbit-path" d="M100,100 m-80,0 a80,80 0 1,1 160,0 a80,80 0 1,1 -160,0"></path>
					</defs>
					<text class="home-offer__orbit-text"><textPath href="#home-offer-orbit-path" textLength="498" lengthAdjust="spacing"><?php echo esc_html( $seal_text ); ?></textPath></text>
				</svg>
				<span class="home-offer__core"><?php echo sln_home_icon( 'shield', 'home-offer__seal-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</div>

			<div class="home-offer__content">
				<h2 id="home-offer-heading" class="home-offer__heading">
					<?php echo esc_html( $oc['title'] ); ?>
					<span class="home-offer__accent"><?php echo esc_html( $oc['accent'] ); ?></span>
				</h2>
				<p class="home-offer__text"><?php echo esc_html( $oc['text'] ); ?></p>
				<p class="home-offer__note"><?php echo esc_html( $oc['note'] ); ?></p>
			</div>

			<div class="home-offer__action">
				<?php
				sln_render_cta_button(
					array(
						'text'    => $oc['btn'],
						'url'     => sln_home_contact_url(),
						'variant' => 'secondary',
					)
				);
				?>
			</div>
		</div>
	</div>
</section>

<?php
/**
 * Homepage hero visual — three numbered USP cards, one per hero slide.
 * home.js bounces the matching card onto the stack as the slide changes
 * (on desktop the hero pins and scrolling moves through the three).
 * Card text is edited with the slides in the "Homepage — text" box.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$usp_slides = isset( $args['slides'] ) ? $args['slides'] : array();
$card_slots = isset( $args['card_slots'] ) ? $args['card_slots'] : array();
$usp_tones  = array( 'white', 'blue', 'sky' );
$usp_icons  = array( 'trend', 'funnel', 'search' );
?>

<div class="hero-banner__visual home-usp-wrap">
	<ol class="home-usp" data-usp>
		<?php foreach ( $usp_slides as $i => $slide ) : ?>
			<?php
			// Keep one card per slide (home.js matches them by number), so a
			// slide added without a card title still gets a card.
			if ( empty( $slide['card_title'] ) ) {
				$slide['card_title'] = $slide['accent'];
			}
			?>
			<li
				class="home-usp__card home-usp__card--<?php echo esc_attr( $usp_tones[ $i % count( $usp_tones ) ] ); ?><?php echo 0 === $i ? ' is-top' : ' is-waiting'; ?>"
				style="--tilt: <?php echo esc_attr( 0 === $i % 2 ? '-3deg' : '3deg' ); ?>"
				data-usp-card="<?php echo esc_attr( (string) $i ); ?>"
				<?php echo 0 === $i ? '' : 'aria-hidden="true"'; ?>
			>
				<div class="home-usp__top">
					<span class="home-usp__num"><?php echo esc_html( ( $i + 1 ) . '.' ); ?></span>
					<span class="home-usp__icon" aria-hidden="true"><?php echo sln_home_icon( $usp_icons[ $i % count( $usp_icons ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</div>
				<p class="home-usp__title"><?php echo esc_html( $slide['card_title'] ); ?></p>
				<?php if ( ! empty( $slide['card_text'] ) ) : ?>
					<p class="home-usp__text"><?php echo esc_html( $slide['card_text'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $slide['card_tags'] ) ) : ?>
					<ul class="home-usp__tags">
						<?php foreach ( (array) $slide['card_tags'] as $tag ) : ?>
							<li class="home-usp__tag"><?php echo sln_home_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $tag ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>

	<?php if ( $card_slots ) : ?>
		<div class="home-hero__cards" aria-hidden="true">
			<?php foreach ( $card_slots as $slot => $face ) : ?>
				<div class="home-hero__card home-hero__card--<?php echo esc_attr( $slot ); ?>">
					<span class="home-hero__card-icon home-hero__card-icon--<?php echo esc_attr( $face['tone'] ); ?>"><?php echo sln_home_icon( $face['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="home-hero__card-text">
						<strong class="home-hero__card-value"><?php echo esc_html( $face['value'] ); ?></strong>
						<span class="home-hero__card-label"><?php echo esc_html( $face['label'] ); ?></span>
					</span>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>

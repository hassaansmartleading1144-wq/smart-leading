<?php
/**
 * Web Development — Figma hero (node 16731:34).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero = sln_get_wd_hero();

if ( ! sln_wd_row_is_active( $hero ) ) {
	return;
}

$trust_items = array();
if ( ! empty( $hero['rating_line'] ) ) {
	$parts = preg_split( '/\s*[·|]\s*/u', (string) $hero['rating_line'] );
	foreach ( (array) $parts as $part ) {
		$part = trim( (string) $part );
		if ( '' !== $part ) {
			$trust_items[] = $part;
		}
	}
}

// The quote form shares its labels with the "final form" fields in wp-admin.
$quote     = sln_get_wd_final();
$show_form = sln_wd_row_is_active( $quote );
?>

<section class="wd-hero" aria-labelledby="wd-hero-heading">
	<div class="wd-wrap">
		<div class="wd-hero__inner<?php echo $show_form ? ' wd-hero__inner--form' : ''; ?>">
			<div class="wd-hero__copy wd-animate">
				<h1 id="wd-hero-heading" class="wd-hero__title">
					<?php
					echo esc_html( $hero['main_heading'] ?? '' );
					if ( ! empty( $hero['highlighted_text'] ) ) {
						echo ' <span class="wd-hl">' . esc_html( $hero['highlighted_text'] ) . '</span>';
					}
					?>
				</h1>

				<?php if ( sln_wd_plain_text( $hero['description'] ?? '' ) ) : ?>
					<div class="wd-lead"><?php echo sln_wd_format_content( $hero['description'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>

				<?php if ( ! empty( $hero['primary_button_text'] ) || ! empty( $hero['secondary_button_text'] ) ) : ?>
					<div class="wd-hero__cta">
						<?php
						if ( ! $show_form && ! empty( $hero['primary_button_text'] ) ) {
							sln_render_wd_page_button(
								array(
									'text'    => $hero['primary_button_text'],
									'url'     => $hero['primary_button_url'] ?? '#wd-contact',
									'variant' => 'primary',
									'arrow'   => true,
									'class'   => 'wd-cta--hero',
								)
							);
						}
						if ( ! empty( $hero['secondary_button_text'] ) ) {
							sln_render_wd_page_button(
								array(
									'text'    => $hero['secondary_button_text'],
									'url'     => $hero['secondary_button_url'] ?? '#wd-cases',
									'variant' => 'outline',
									'arrow'   => false,
									'class'   => 'wd-cta--hero-secondary',
								)
							);
						}
						?>
					</div>
				<?php endif; ?>

				<?php
				// Stars only sit beside a real rating (e.g. "4.9 average rating"), never beside a plain trust line.
				$first_is_rating = ! empty( $trust_items ) && preg_match( '/\d(\.\d)?\s*(★|stars?|rating|reviews?)/iu', $trust_items[0] );
				?>
				<?php if ( ! empty( $trust_items ) ) : ?>
					<ul class="wd-hero__trust">
						<?php if ( $first_is_rating ) : ?>
						<li class="wd-hero__trust-item wd-hero__trust-item--rating">
							<span class="wd-hero__stars" aria-hidden="true">★★★★★</span>
							<span><?php echo esc_html( $trust_items[0] ); ?></span>
						</li>
						<?php endif; ?>
						<?php foreach ( $first_is_rating ? array_slice( $trust_items, 1 ) : $trust_items as $item ) : ?>
							<li class="wd-hero__trust-item"><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<?php
			if ( $show_form ) {
				get_template_part( 'template-parts/web-development/quote-form', null, array( 'quote' => $quote ) );
			}
			?>
		</div>
	</div>
</section>

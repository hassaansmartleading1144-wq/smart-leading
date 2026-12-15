<?php
/**
 * Web Development — what a good website needs, shown on a labelled page drawing.
 * Pointing at a need lights up that part of the drawing.
 * Styles: assets/css/web-development-sections.css
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section = sln_get_wd_matters_section();
$cards   = sln_get_wd_matters_cards();

if ( ! sln_wd_row_is_active( $section ) ) {
	return;
}

$parts = array(
	'search'   => 'search',
	'speed'    => 'speed',
	'redirect' => 'refresh',
	'phone'    => 'mobile',
	'action'   => 'convert',
	'track'    => 'chart',
);
$keys  = array_keys( $parts );
$half  = (int) ceil( count( $cards ) / 2 );
?>

<section class="wd-anatomy" aria-labelledby="wd-matters-heading">
	<div class="wd-wrap">
		<header class="wd-anatomy__head wd-animate">
			<h2 id="wd-matters-heading" class="wd-title wd-title--light"><?php echo esc_html( trim( ( $section['main_heading'] ?? '' ) . ' ' . ( $section['highlighted_text'] ?? '' ) ) ); ?></h2>
			<?php if ( sln_wd_plain_text( $section['description'] ?? '' ) ) : ?>
				<div class="wd-anatomy__lead"><?php echo sln_wd_format_content( $section['description'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
		</header>

		<?php if ( ! empty( $cards ) ) : ?>
			<div class="wd-anatomy__stage" data-wd-anatomy>
				<?php foreach ( array( array_slice( $cards, 0, $half ), array_slice( $cards, $half ) ) as $side => $group ) : ?>
					<?php if ( 1 === $side ) : ?>
						<div class="wd-anatomy__mock" aria-hidden="true">
							<div class="wd-mock__part wd-mock__search" data-part="search">
								<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.200" stroke-linecap="round"><circle cx="11" cy="11" r="6.500"/><path d="M20 20l-4-4"/></svg>
								<span><b><?php esc_html_e( 'Your business', 'smart-leading-net' ); ?></b><i></i><i></i></span>
							</div>
							<div class="wd-mock__page">
								<div class="wd-mock__bar">
									<span class="wd-mock__dots"><i></i><i></i><i></i></span>
									<span class="wd-mock__part wd-mock__url" data-part="redirect"><s>/old-page</s><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.400" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg><b>/new-page</b></span>
								</div>
								<div class="wd-mock__hero">
									<div>
										<span class="wd-mock__line wd-mock__line--h"></span>
										<span class="wd-mock__line wd-mock__line--h wd-mock__line--s"></span>
										<span class="wd-mock__line"></span>
										<div class="wd-mock__part wd-mock__btns" data-part="action"><span><?php esc_html_e( 'Call', 'smart-leading-net' ); ?></span><span><?php esc_html_e( 'Book', 'smart-leading-net' ); ?></span></div>
									</div>
									<div class="wd-mock__part wd-mock__photo" data-part="speed">
										<svg viewBox="0 0 160 130" preserveAspectRatio="none"><path d="M0 110l42-38 30 24 34-42 54 52v24H0z"/></svg>
										<em></em>
									</div>
								</div>
								<div class="wd-mock__part wd-mock__lead" data-part="track">
									<svg viewBox="0 0 24 24" width="22" height="22" fill="none"><circle cx="12" cy="12" r="11" fill="var(--secondary-color)"/><path d="M7.500 12.300l3.100 3.100 6-6.300" stroke="#fff" stroke-width="2.300" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<b><?php esc_html_e( 'New enquiry', 'smart-leading-net' ); ?></b>
									<span><?php esc_html_e( 'Contact form', 'smart-leading-net' ); ?></span>
								</div>
							</div>
							<div class="wd-mock__part wd-mock__phone" data-part="phone">
								<span class="wd-mock__line wd-mock__line--h"></span>
								<span class="wd-mock__line"></span>
								<span class="wd-mock__line wd-mock__line--s"></span>
								<span class="wd-mock__phone-btn"></span>
								<span class="wd-mock__phone-btn wd-mock__phone-btn--line"></span>
							</div>
						</div>
					<?php endif; ?>

					<ul class="wd-anatomy__needs wd-anatomy__needs--<?php echo 0 === $side ? 'left' : 'right'; ?>">
						<?php foreach ( $group as $i => $card ) : ?>
							<?php
							$index = $side * $half + $i;
							$part  = isset( $parts[ $card['part'] ?? '' ] ) ? $card['part'] : ( $keys[ $index ] ?? 'search' );
							?>
							<li class="wd-anatomy__need" data-need="<?php echo esc_attr( $part ); ?>">
								<span class="wd-anatomy__icon" aria-hidden="true"><?php sln_wd_render_icon( absint( $card['icon_id'] ?? 0 ), $parts[ $part ] ); ?></span>
								<div>
									<h3 class="wd-anatomy__title"><?php echo esc_html( $card['title'] ?? '' ); ?></h3>
									<p class="wd-anatomy__text"><?php echo esc_html( sln_wd_plain_text( $card['description'] ?? '' ) ); ?></p>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

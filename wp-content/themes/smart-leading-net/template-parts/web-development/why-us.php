<?php
/**
 * Web Development — three reasons to choose us, beside a drawing of how leads are traced.
 * Styles: assets/css/web-development-sections.css
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section = sln_get_wd_compare_section();

if ( ! sln_wd_row_is_active( $section ) ) {
	return;
}

$flow = array(
	array( 'search', __( 'Google search', 'smart-leading-net' ), __( 'Phone call', 'smart-leading-net' ) ),
	array( 'convert', __( 'Google Ads', 'smart-leading-net' ), __( 'Quote form', 'smart-leading-net' ) ),
	array( 'browser', __( 'Landing page', 'smart-leading-net' ), __( 'Booking', 'smart-leading-net' ) ),
);
?>

<section class="wd-why" aria-labelledby="wd-why-heading">
	<div class="wd-wrap wd-why__layout">
		<div class="wd-why__intro wd-animate">
			<h2 id="wd-why-heading" class="wd-title">
				<?php
				echo esc_html( $section['main_heading'] ?? '' );
				if ( ! empty( $section['highlighted_text'] ) ) {
					echo ' <span class="wd-hl">' . esc_html( $section['highlighted_text'] ) . '</span>';
				}
				?>
			</h2>
			<div class="wd-why__flow" aria-hidden="true">
				<?php foreach ( $flow as $i => $row ) : ?>
					<div class="wd-why__trace" style="--b: <?php echo esc_attr( (string) $i ); ?>">
						<span class="wd-why__from"><?php echo sln_wd_fallback_icon( $row[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $row[1] ); ?></span>
						<i class="wd-why__wire"></i>
						<span class="wd-why__lead"><svg viewBox="0 0 24 24" width="22" height="22" fill="none"><circle cx="12" cy="12" r="11" fill="var(--secondary-color)"/><path d="M7.500 12.300l3.100 3.100 6-6.300" stroke="#fff" stroke-width="2.300" stroke-linecap="round" stroke-linejoin="round"/></svg><?php echo esc_html( $row[2] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<ul class="wd-why__list wd-animate">
			<?php foreach ( sln_wd_why_reasons() as $reason ) : ?>
				<li class="wd-why__item">
					<span class="wd-do__icon" aria-hidden="true"><?php echo sln_wd_fallback_icon( $reason['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div>
						<h3 class="wd-why__title"><?php echo esc_html( $reason['title'] ); ?></h3>
						<p class="wd-why__text"><?php echo esc_html( $reason['text'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

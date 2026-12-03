<?php
/**
 * Redesigned SEO pages — "How It Starts" as a road to your next customer.
 *
 * A map road runs down the middle (left edge on mobile). A pin travels down
 * it as the visitor scrolls; each step is a milestone card on alternating
 * sides that lights up when the pin reaches it, ending at a destination flag.
 * Without JS or with reduced motion, everything shows as reached.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

$section = sln_get_ppc_process_section();
$steps   = array_values( sln_get_ppc_process_steps() );
$icons   = function_exists( 'sln_ppc_process_icons' ) ? sln_ppc_process_icons() : array();

if ( ! sln_ppc_row_is_active( $section ) || empty( $steps ) ) {
	return;
}
?>

<section id="process" class="sln-ppc-section sln-ppc-section--dark sln-road-section" aria-labelledby="sln-ppc-process-heading">
	<div class="sls-container">
		<?php sln_ppc_part_render_heading( $section, 'sln-ppc-process-heading', true, 'azure' ); ?>

		<div class="sln-road" data-sln-road>
			<div class="sln-road-track" aria-hidden="true">
				<span class="sln-road-fill"></span>
				<span class="sln-road-car"><?php echo sln_ppc_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</div>

			<ol class="sln-road-steps">
				<?php foreach ( $steps as $i => $step ) : ?>
					<li class="sln-road-step sln-road-step--<?php echo 0 === $i % 2 ? 'left' : 'right'; ?>" style="--i:<?php echo (int) $i; ?>">
						<span class="sln-road-mark" aria-hidden="true"><?php echo esc_html( $step['number'] ?? sprintf( '%02d', $i + 1 ) ); ?></span>
						<div class="sln-road-card">
							<div class="sln-road-card-head">
								<?php if ( ! empty( $icons[ $i ] ) ) : ?>
									<span class="sln-road-icon"><?php echo sln_ppc_icon( $icons[ $i ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<?php endif; ?>
								<span class="sln-road-stepno"><?php echo esc_html( sprintf( /* translators: %s: step number. */ __( 'Step %s', 'smart-leading-net' ), $step['number'] ?? sprintf( '%02d', $i + 1 ) ) ); ?></span>
							</div>
							<?php if ( ! empty( $step['title'] ) ) : ?>
								<h3><?php echo esc_html( $step['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $step['bullets'] ) && is_array( $step['bullets'] ) ) : ?>
								<ul>
									<?php foreach ( $step['bullets'] as $bullet ) : ?>
										<?php if ( '' === (string) $bullet ) : ?>
											<?php continue; ?>
										<?php endif; ?>
										<li><?php echo sln_ppc_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $bullet ); ?></span></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<?php if ( ! empty( $step['outcome'] ) ) : ?>
								<p class="sln-road-outcome"><b><?php esc_html_e( 'You get:', 'smart-leading-net' ); ?></b> <?php echo esc_html( $step['outcome'] ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>

			<?php if ( ! empty( $section['goal_title'] ) ) : ?>
				<div class="sln-road-goal">
					<span class="sln-road-flag" aria-hidden="true"><?php echo sln_ppc_icon( 'target' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div>
						<b><?php echo esc_html( $section['goal_title'] ); ?></b>
						<?php if ( ! empty( $section['goal_text'] ) ) : ?>
							<span><?php echo esc_html( $section['goal_text'] ); ?></span>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $section['bottom_note'] ) ) : ?>
			<div class="sln-ppc-process-note"><?php echo esc_html( $section['bottom_note'] ); ?></div>
		<?php endif; ?>
	</div>
</section>

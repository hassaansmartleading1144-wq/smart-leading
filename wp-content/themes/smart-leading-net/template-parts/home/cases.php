<?php
/**
 * Homepage case studies — a fanned row of project cards. Hover (or focus)
 * a card to see its headline number, the project name and what grew.
 * Data: sln_home_case_studies() (inc/home-helpers.php).
 * Also used by the Web Development page, which passes its own cases and heading
 * ($args: cases, heading, accent, id, button_below).
 * Styles: assets/css/home-cases.css · Motion: assets/js/home-cases.js
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cases   = $args['cases'] ?? ( function_exists( 'sln_home_case_studies' ) ? sln_home_case_studies( 5 ) : array() );
$heading = $args['heading'] ?? __( 'Real businesses.', 'smart-leading-net' );
$accent  = $args['accent'] ?? __( 'Real numbers.', 'smart-leading-net' );

if ( ! $cases ) {
	return;
}

$hub     = get_page_by_path( 'case-studies' );
$hub_url = $hub ? get_permalink( $hub ) : home_url( '/case-studies/' );
$total   = count( $cases );
$middle  = ( $total - 1 ) / 2;
?>

<section class="home-cases"<?php echo empty( $args['id'] ) ? '' : ' id="' . esc_attr( $args['id'] ) . '"'; ?> aria-labelledby="home-cases-heading">
	<div class="home-cases__band" aria-hidden="true"></div>

	<div class="sls-container">
		<div class="home-cases__head">
			<div data-home-reveal>
				<?php if ( empty( $args['heading'] ) && ! is_front_page() ) : ?>
					<p class="home-eyebrow home-eyebrow--light"><?php esc_html_e( 'Case studies', 'smart-leading-net' ); ?></p>
				<?php endif; ?>
				<h2 id="home-cases-heading" class="home-section-head__title home-cases__title">
					<?php echo esc_html( $heading ); ?>
					<span class="home-cases__accent"><?php echo esc_html( $accent ); ?></span>
				</h2>
			</div>
			<?php if ( empty( $args['button_below'] ) ) : ?>
				<a class="home-cases__all" href="<?php echo esc_url( $hub_url ); ?>" data-home-reveal style="--reveal-delay: 120ms">
					<?php esc_html_e( 'See all case studies', 'smart-leading-net' ); ?>
					<?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endif; ?>
		</div>

		<ul class="home-cases__fan" style="--n: <?php echo (int) $total; ?>">
			<?php foreach ( $cases as $i => $case ) : ?>
				<?php
				$pos    = $i - $middle; // -2 … 2: left to right.
				$metric = $case['metrics'] ? $case['metrics'][0] : null;
				?>
				<li class="home-cases__item" style="--p: <?php echo esc_attr( (string) $pos ); ?>; --a: <?php echo esc_attr( (string) abs( $pos ) ); ?>; --i: <?php echo (int) $i; ?>; --z: <?php echo (int) round( 10 - abs( $pos ) * 2 ); ?>">
					<a class="home-cases__card" href="<?php echo esc_url( $case['url'] ); ?>">
						<span class="home-cases__shot">
							<img src="<?php echo esc_url( $case['shot'] ); ?>" alt="" width="768" loading="lazy" decoding="async">
						</span>

						<span class="home-cases__foot">
							<?php if ( $case['logo'] ) : ?>
								<span class="home-cases__logo"><img src="<?php echo esc_url( $case['logo'] ); ?>" alt="" loading="lazy" decoding="async"></span>
							<?php endif; ?>
							<span class="home-cases__name"><?php echo esc_html( $case['name'] ); ?></span>
							<?php if ( $case['industry'] ) : ?>
								<span class="home-cases__industry"><?php echo esc_html( $case['industry'] ); ?></span>
							<?php endif; ?>
						</span>

						<?php if ( $metric ) : ?>
							<span class="home-cases__reveal">
								<span class="home-cases__value" data-case-count><?php echo esc_html( $metric['value'] ); ?></span>
								<span class="home-cases__label"><?php echo esc_html( $metric['label'] ); ?></span>
								<?php if ( '' !== $metric['before'] ) : ?>
									<span class="home-cases__before">
										<?php
										/* translators: %s: value before the project */
										echo esc_html( sprintf( __( 'up from %s', 'smart-leading-net' ), $metric['before'] ) );
										?>
									</span>
								<?php endif; ?>
								<span class="home-cases__project"><?php echo esc_html( $case['name'] ); ?></span>
								<span class="home-cases__go">
									<?php esc_html_e( 'Read the case study', 'smart-leading-net' ); ?>
									<?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</span>
							</span>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php if ( empty( $args['button_below'] ) ) : ?>
			<p class="home-cases__hint"><?php esc_html_e( 'Hover a project to see what we grew', 'smart-leading-net' ); ?></p>
		<?php else : ?>
			<?php // Location pages: the button sits under the cards instead of the hint. ?>
			<div class="home-cases__below">
				<a class="home-cases__all" href="<?php echo esc_url( $hub_url ); ?>">
					<?php esc_html_e( 'See all case studies', 'smart-leading-net' ); ?>
					<?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>

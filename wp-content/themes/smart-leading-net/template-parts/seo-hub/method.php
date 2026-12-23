<?php
/**
 * Main SEO page: project schedule, industries, tools.
 * Data: inc/seo-hub.php. Schedule built from the owner's checklist.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


?>

<section class="sh-method" aria-labelledby="sh-method-heading">
	<div class="sls-container">
		<div class="sh-split">
			<?php sln_seo_hub_heading( 'sh-method-heading', 'How Your SEO Project Runs,', 'Step by Step' ); ?>
			<p data-sh-reveal>Pick a phase to see what we check and what you receive. This is a typical schedule. Yours depends on the package you choose and the size and condition of your website.</p>
		</div>
		<div class="sh-plan">
			<div class="sh-plan__scale" aria-hidden="true">
				<?php foreach ( array( 'Week 1', 'Week 2', 'Weeks 3–4', 'Month 2', 'Month 3', 'Month 4+' ) as $label ) : ?>
					<span><?php echo esc_html( $label ); ?></span>
				<?php endforeach; ?>
			</div>
			<ol class="sh-phases" data-sh-leaks>
				<?php foreach ( sln_seo_hub_phases() as $i => $phase ) : ?>
					<li class="sh-phase">
						<h3><button type="button" aria-controls="sh-phase-<?php echo (int) $i; ?>">
							<span class="sh-phase__name"><b><?php echo (int) $i + 1; ?></b><?php echo esc_html( $phase['name'] ); ?></span>
							<span class="sh-phase__track"><span class="sh-phase__bar" style="--from:<?php echo (int) $phase['from']; ?>;--to:<?php echo (int) $phase['to'] + 1; ?>;--i:<?php echo (int) $i; ?>"><?php echo esc_html( $phase['when'] ); ?></span></span>
						</button></h3>
						<div class="sh-phase__card" id="sh-phase-<?php echo (int) $i; ?>">
							<p class="sh-phase__title"><strong><?php echo esc_html( $phase['name'] ); ?></strong> <?php echo esc_html( $phase['when'] ); ?></p>
							<ul>
								<?php foreach ( $phase['checks'] as $n => $check ) : ?>
									<li style="--n:<?php echo (int) $n; ?>"><?php echo sln_home_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $check ); ?></li>
								<?php endforeach; ?>
							</ul>
							<p class="sh-phase__get"><strong>You receive</strong><?php echo esc_html( $phase['get'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>

<section class="sh-industries sh-tint" aria-labelledby="sh-industries-heading">
	<div class="sls-container">
		<div class="sh-head">
			<?php sln_seo_hub_heading( 'sh-industries-heading', 'Industries', 'We Help Grow' ); ?>
		</div>
		<ul class="sh-inds" data-sh-inds>
			<?php foreach ( sln_seo_hub_industries() as $name => $drawing ) : ?>
				<li>
					<span class="sh-inds__icon"><svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><?php echo str_replace( '<path ', '<path pathLength="1" ', $drawing ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></svg></span>
					<span><?php echo esc_html( $name ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="sh-tools" aria-labelledby="sh-tools-heading">
	<div class="sls-container sh-tools__head">
		<?php sln_seo_hub_heading( 'sh-tools-heading', 'Technology and Intelligence Behind', 'Our SEO Strategy' ); ?>
		<div>
			<p>We use marketing data, competitive research and website performance analysis to make informed decisions.</p>
			<p>Our approach combines human expertise with established search, analytics and marketing tools.</p>
			<p>We select tools based on the requirements of each project. Technology supports our decisions, but our strategy is guided by your business objectives.</p>
		</div>
	</div>
	<div class="sh-tools__slider">
		<?php // The second list is a copy, so the row loops without a jump. ?>
		<?php foreach ( array( false, true ) as $is_copy ) : ?>
			<ul<?php echo $is_copy ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( sln_seo_hub_tools() as $tool ) : ?>
					<li>
						<?php if ( $tool['logo'] ) : ?>
							<img src="<?php echo esc_url( $tool['logo'] ); ?>" alt="" width="52" height="52" decoding="async">
						<?php endif; ?>
						<?php echo esc_html( $tool['name'] ); ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endforeach; ?>
	</div>
</section>

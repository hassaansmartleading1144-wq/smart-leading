<?php
/**
 * Homepage lead tracking & sales management — three connected steps,
 * built on the workflow card design.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lc              = sln_home_content()['leads'];
$step_icons      = array( 'pin', 'reply', 'revenue' );
$home_lead_steps = array();
foreach ( $lc['steps'] as $li => $row ) {
	$home_lead_steps[] = array_merge( array( 'icon' => $step_icons[ $li % count( $step_icons ) ] ), $row );
}
?>

<section class="home-leads" aria-labelledby="home-leads-heading">
	<div class="sls-container">
		<header class="home-section-head" data-home-reveal>
			<h2 id="home-leads-heading" class="home-section-head__title">
				<?php echo esc_html( $lc['title'] ); ?>
				<span class="home-accent"><?php echo esc_html( $lc['accent'] ); ?></span>
			</h2>
			<p class="home-section-head__text"><?php echo esc_html( $lc['text'] ); ?></p>
		</header>

		<div class="home-leads__flow" data-lead-steps>
		<div class="home-leads__track" aria-hidden="true">
			<span class="home-leads__progress"></span>
			<span class="home-leads__dot"></span>
		</div>
		<ol class="home-leads__steps">
			<?php foreach ( $home_lead_steps as $i => $step ) : ?>
				<li class="home-leads__step" data-lead-step data-home-reveal style="--reveal-delay: <?php echo esc_attr( (string) ( $i * 140 ) ); ?>ms">
					<span class="home-leads__badge" aria-hidden="true"><?php echo sln_home_icon( $step['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<div class="home-leads__card">
						<h3 class="home-leads__title"><?php echo esc_html( $step['title'] ); ?></h3>
						<p class="home-leads__text"><?php echo esc_html( $step['text'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		</div>

		<div class="home-leads__action">
			<?php
			sln_render_cta_button(
				array(
					'text'    => $lc['btn'],
					'url'     => sln_home_contact_url(),
					'variant' => 'primary',
				)
			);
			?>
		</div>
	</div>
</section>

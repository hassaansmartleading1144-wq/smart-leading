<?php
/**
 * Founder profile (owner, 28 Dec 2026): portrait, bio, mission, career
 * highlights and expertise. Used on the About page and the Founders page.
 * Content: sln_about_founder() in inc/about-page.php.
 *
 * Args: 'id' (section anchor), 'label' (line above the name) and 'expertise'
 * (show the Professional expertise list; Founders page only, owner removed it
 * from the About page on 28 Dec 2026).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$founder = sln_about_founder();
$part_id = isset( $args['id'] ) ? $args['id'] : 'founder';
$label   = isset( $args['label'] ) ? $args['label'] : __( 'Meet our founder', 'smart-leading-net' );
?>

<section class="sln-about-founder" id="<?php echo esc_attr( $part_id ); ?>" aria-labelledby="about-founder-heading">
	<div class="sls-container">

		<div class="sln-about-founder__intro">
			<div class="sln-about-founder__side">
				<figure class="sln-about-founder__photo" data-about-founder-photo>
					<img src="<?php echo esc_url( content_url( '/uploads/2026/10/aqib-khan-ceo-smart-leading-solutions-768x1024.webp' ) ); ?>" alt="<?php esc_attr_e( 'Portrait of Aqib Khan, Founder and CEO of Smart Leading Solutions', 'smart-leading-net' ); ?>" width="768" height="1024" loading="lazy" decoding="async">
				</figure>

				<ul class="sln-about-founder__socials">
					<?php foreach ( $founder['socials'] as $key => $social ) : ?>
						<li>
							<a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: person, 2: network */ __( '%1$s on %2$s (opens in a new tab)', 'smart-leading-net' ), $founder['name'], $social['label'] ) ); ?>">
								<?php sln_founders_icon( $key ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="sln-about-founder__copy">
				<p class="sln-about-label"><?php echo esc_html( $label ); ?></p>
				<h2 id="about-founder-heading" class="sln-about-title sln-about-founder__name"><?php echo esc_html( $founder['name'] ); ?></h2>

				<ul class="sln-about-founder__roles">
					<?php foreach ( $founder['roles'] as $i => $founder_role ) : ?>
						<li data-about-reveal style="--d: <?php echo (int) $i * 110; ?>ms"><?php echo sln_home_icon( $founder_role['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $founder_role['text'] ); ?></span></li>
					<?php endforeach; ?>
				</ul>

				<?php foreach ( $founder['bio'] as $i => $paragraph ) : ?>
					<p class="<?php echo 0 === $i ? 'sln-about-founder__lede' : 'sln-about-founder__text'; ?>"><?php echo esc_html( $paragraph ); ?></p>
				<?php endforeach; ?>
				<p class="sln-about-founder__text sln-about-founder__text--last"><?php echo esc_html( $founder['approach'] ); ?></p>
			</div>
		</div>

		<div class="sln-about-founder__beliefs">
			<div class="sln-about-founder__belief sln-about-founder__belief--mission" data-about-reveal>
				<h3><?php esc_html_e( 'Mission', 'smart-leading-net' ); ?></h3>
				<p><?php echo esc_html( $founder['mission'] ); ?></p>
				<ul class="sln-about-founder__goals" aria-hidden="true">
					<?php foreach ( $founder['goals'] as $i => $goal ) : ?>
						<li style="--i: <?php echo (int) $i; ?>"><?php echo sln_home_icon( $goal['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $goal['text'] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="sln-about-founder__belief" data-about-reveal style="--d: 120ms">
				<h3><?php esc_html_e( 'Belief', 'smart-leading-net' ); ?></h3>
				<p><?php echo esc_html( $founder['belief'] ); ?></p>
				<div class="sln-about-founder__measure" aria-hidden="true">
					<?php foreach ( $founder['metrics'] as $i => $metric ) : ?>
						<span style="--i: <?php echo (int) $i; ?>"><?php echo esc_html( $metric ); ?></span>
					<?php endforeach; ?>
					<?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<strong><?php echo sln_home_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Real value', 'smart-leading-net' ); ?></strong>
				</div>
			</div>
		</div>

		<h3 class="sln-about-founder__sub"><?php esc_html_e( 'Career highlights', 'smart-leading-net' ); ?></h3>
		<div class="sln-about-founder__stats" data-about-founder-stats>
			<div class="sln-about-founder__growth" style="--i: 0">
				<p>
					<span class="sln-about-founder__growth-value"><span data-about-count="<?php echo (int) $founder['growth']['value']; ?>" data-about-from="1"><?php echo (int) $founder['growth']['value']; ?></span>X</span>
					<span class="sln-about-founder__growth-label"><?php echo esc_html( $founder['growth']['label'] ); ?></span>
				</p>
				<?php /* Two bars drawn to scale: 1 against 15. */ ?>
				<div class="sln-about-founder__bars" aria-hidden="true">
					<span class="sln-about-founder__bar"><i style="--h: <?php echo esc_attr( round( 100 / $founder['growth']['value'], 2 ) ); ?>%"></i><b><?php esc_html_e( 'Start', 'smart-leading-net' ); ?></b></span>
					<span class="sln-about-founder__bar sln-about-founder__bar--now"><i style="--h: 100%"></i><b><?php esc_html_e( 'After 5 years', 'smart-leading-net' ); ?></b></span>
				</div>
			</div>

			<ul class="sln-about-founder__tiles">
				<?php foreach ( $founder['stats'] as $i => $stat ) : ?>
					<li class="sln-about-founder__tile" style="--i: <?php echo (int) $i + 1; ?>">
						<span class="sln-about-founder__tile-icon"><?php echo sln_home_icon( $stat['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="sln-about-founder__tile-value"><span data-about-count="<?php echo (int) $stat['value']; ?>"><?php echo (int) $stat['value']; ?></span><?php echo esc_html( $stat['suffix'] ); ?></span>
						<span class="sln-about-founder__tile-label"><?php echo esc_html( $stat['label'] ); ?></span>
					</li>
				<?php endforeach; ?>
				<li class="sln-about-founder__tile sln-about-founder__tile--since" style="--i: 5">
					<span>
						<span class="sln-about-founder__tile-value"><span data-about-count="<?php echo (int) $founder['since']['value']; ?>" data-about-from="2000"><?php echo (int) $founder['since']['value']; ?></span></span>
						<span class="sln-about-founder__tile-label"><?php echo esc_html( $founder['since']['label'] ); ?></span>
					</span>
					<span class="sln-about-founder__journey" aria-hidden="true"><i></i><b><?php esc_html_e( 'Today', 'smart-leading-net' ); ?></b></span>
				</li>
			</ul>
		</div>

		<?php if ( ! empty( $args['expertise'] ) ) : ?>
		<h3 class="sln-about-founder__sub"><?php esc_html_e( 'Professional expertise', 'smart-leading-net' ); ?></h3>
		<ul class="sln-about-founder__skills">
			<?php foreach ( $founder['expertise'] as $i => $skill ) : ?>
				<li class="sln-about-founder__skill" data-about-reveal style="--d: <?php echo (int) ( $i % 3 ) * 90; ?>ms">
					<span class="sln-about-founder__skill-icon"><?php echo sln_home_icon( $skill['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="sln-about-founder__skill-copy">
						<strong><?php echo esc_html( $skill['area'] ); ?></strong>
						<span><?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $skill['value'] ); ?></span>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>
	</div>
</section>

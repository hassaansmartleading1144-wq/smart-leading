<?php
/**
 * Web Development — Figma dark-blue helpful extras panel.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section = sln_get_wd_extras_section();
$extras  = sln_get_wd_extras();

if ( ! sln_wd_row_is_active( $section ) || empty( $extras ) ) {
	return;
}
?>

<section class="wd-extras" aria-labelledby="wd-extras-heading">
	<div class="wd-wrap">
		<div class="wd-extras__panel wd-animate">
			<?php if ( ! empty( $section['heading'] ) ) : ?>
				<h2 id="wd-extras-heading" class="wd-title wd-title--light"><?php echo esc_html( $section['heading'] ); ?></h2>
			<?php endif; ?>
			<?php if ( sln_wd_plain_text( $section['description'] ?? '' ) ) : ?>
				<div class="wd-extras__intro"><?php echo sln_wd_format_content( $section['description'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>

			<ul class="wd-extras__grid">
				<?php
				$extra_icons = array(
					'track'     => 'chart',
					'analytic'  => 'chart',
					'mobile'    => 'mobile',
					'app'       => 'mobile',
					'report'    => 'report',
					'personal'  => 'personal',
					'integrat'  => 'integrate',
					'automat'   => 'integrate',
				);
				?>
				<?php foreach ( $extras as $extra_index => $extra ) : ?>
					<?php
					$extra_key   = 'generic';
					$extra_title = strtolower( (string) ( $extra['title'] ?? '' ) );
					foreach ( $extra_icons as $needle => $icon ) {
						if ( false !== strpos( $extra_title, $needle ) ) {
							$extra_key = $icon;
							break;
						}
					}
					?>
					<li class="wd-extras__item" style="--wd-i: <?php echo esc_attr( (string) $extra_index ); ?>">
						<span class="wd-extras__bullet wd-extras__icon" aria-hidden="true"><?php sln_wd_render_icon( absint( $extra['icon_id'] ?? 0 ), $extra_key ); ?></span>
						<div>
							<?php if ( ! empty( $extra['title'] ) ) : ?>
								<h3 class="wd-extras__item-title"><?php echo esc_html( $extra['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( sln_wd_plain_text( $extra['description'] ?? '' ) ) : ?>
								<p class="wd-extras__item-text"><?php echo esc_html( sln_wd_plain_text( $extra['description'] ) ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

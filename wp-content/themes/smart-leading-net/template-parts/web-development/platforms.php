<?php
/**
 * Web Development — Figma platforms section.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section   = sln_get_wd_platforms_section();
$platforms = sln_get_wd_platforms();
$finder    = sln_wd_platform_finder();

if ( ! sln_wd_row_is_active( $section ) || empty( $platforms ) ) {
	return;
}
?>

<section class="wd-platforms" aria-labelledby="wd-platforms-heading">
	<div class="wd-wrap">
		<div class="wd-platforms__layout">
			<div class="wd-platforms__copy wd-animate">
				<?php if ( ! empty( $section['small_heading'] ) ) : ?>
					<p class="wd-eyebrow"><?php echo esc_html( $section['small_heading'] ); ?></p>
				<?php endif; ?>
				<h2 id="wd-platforms-heading" class="wd-title">
					<?php
					echo esc_html( $section['main_heading'] ?? '' );
					if ( ! empty( $section['highlighted_text'] ) ) {
						echo ' <span class="wd-hl">' . esc_html( $section['highlighted_text'] ) . '</span>';
					}
					?>
				</h2>
				<?php if ( sln_wd_plain_text( $section['description'] ?? '' ) ) : ?>
					<div class="wd-lead"><?php echo sln_wd_format_content( $section['description'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>

				<div class="wd-finder" data-wd-finder>
					<div class="wd-finder__needs" role="group" aria-label="<?php esc_attr_e( 'What does your website need to do?', 'smart-leading-net' ); ?>">
						<?php foreach ( $finder as $i => $row ) : ?>
							<button type="button" class="wd-finder__need<?php echo 0 === $i ? ' is-active' : ''; ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-match="<?php echo esc_attr( implode( ' ', $row['match'] ) ); ?>">
								<span class="wd-finder__need-icon" aria-hidden="true"><?php echo sln_wd_fallback_icon( $row['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<?php echo esc_html( $row['need'] ); ?>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="wd-finder__results">
						<?php foreach ( $finder as $i => $row ) : ?>
							<div class="wd-finder__result<?php echo 0 === $i ? ' is-active' : ''; ?>">
								<span class="wd-finder__logos" aria-hidden="true">
									<?php
									$finder_logos = array_filter( array_map( 'sln_wd_tool_logo_url', $row['match'] ) );
									if ( $finder_logos ) {
										foreach ( $finder_logos as $logo_url ) {
											echo '<img src="' . esc_url( $logo_url ) . '" alt="" width="30" height="30" loading="lazy" decoding="async">';
										}
									} else {
										echo sln_wd_fallback_icon( $row['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									}
									?>
								</span>
								<div>
									<p class="wd-finder__label"><?php esc_html_e( 'We would usually suggest', 'smart-leading-net' ); ?></p>
									<p class="wd-finder__answer"><?php echo esc_html( $row['answer'] ); ?></p>
									<p class="wd-finder__why"><?php echo esc_html( $row['why'] ); ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					<p class="screen-reader-text" aria-live="polite" data-wd-finder-live></p>
				</div>

				<?php if ( sln_wd_plain_text( $section['bottom_note'] ?? '' ) ) : ?>
					<p class="wd-finder__note"><?php echo esc_html( sln_wd_plain_text( $section['bottom_note'] ) ); ?></p>
				<?php endif; ?>
			</div>

			<div class="wd-platforms__grid">
				<?php foreach ( $platforms as $platform ) : ?>
					<?php
					// Real brand logos: the row's own list, or matched from the title (admin saves keep only titles).
					$logo_slugs = array();
					if ( isset( $platform['logos'] ) ) {
						$logo_slugs = array_filter( array_map( 'trim', explode( ',', (string) $platform['logos'] ) ) );
					} else {
						$title_lc = strtolower( (string) ( $platform['title'] ?? '' ) );
						foreach ( array( 'wordpress', 'woocommerce', 'shopify', 'webflow', 'squarespace', 'wix', 'react' ) as $brand ) {
							if ( false !== strpos( $title_lc, $brand ) ) {
								$logo_slugs[] = $brand;
							}
						}
					}
					$logo_urls = array_filter( array_map( 'sln_wd_tool_logo_url', $logo_slugs ) );
					?>
					<article class="wd-platforms__card wd-animate<?php echo $logo_urls ? ' has-logo' : ''; ?>" data-platform="<?php echo esc_attr( $logo_slugs ? implode( ' ', $logo_slugs ) : 'move' ); ?>">
						<?php if ( $logo_urls ) : ?>
							<span class="wd-platforms__logos" aria-hidden="true">
								<?php foreach ( $logo_urls as $logo_url ) : ?>
									<img class="wd-platforms__logo" src="<?php echo esc_url( $logo_url ); ?>" alt="" width="28" height="28" loading="lazy" decoding="async">
								<?php endforeach; ?>
							</span>
						<?php else : ?>
							<span class="wd-platforms__logos wd-platforms__logos--icon" aria-hidden="true"><?php echo sln_wd_fallback_icon( 'move' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php endif; ?>
						<div class="wd-platforms__card-body">
							<h3 class="wd-platforms__card-title"><?php echo esc_html( $platform['title'] ?? '' ); ?></h3>
							<?php if ( sln_wd_plain_text( $platform['description'] ?? '' ) ) : ?>
								<p class="wd-platforms__card-text"><?php echo esc_html( sln_wd_plain_text( $platform['description'] ) ); ?></p>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

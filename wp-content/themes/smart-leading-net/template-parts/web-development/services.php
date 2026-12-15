<?php
/**
 * Web Development — services, grouped by stage: build, improve, keep running.
 * Styles: assets/css/web-development-sections.css
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section  = sln_get_wd_services_section();
$services = sln_get_wd_services();

if ( ! sln_wd_row_is_active( $section ) || empty( $services ) ) {
	return;
}

$groups = array();
foreach ( sln_wd_service_groups() as $key => $label ) {
	$groups[ $key ] = array(
		'label' => $label,
		'items' => array(),
	);
}
foreach ( $services as $service ) {
	$meta            = sln_wd_service_meta( $service );
	$service['icon'] = $meta['icon'];
	$groups[ isset( $groups[ $meta['group'] ] ) ? $meta['group'] : 'build' ]['items'][] = $service;
}

// A real redesign for the "improve" panel: before/after screenshots from one of the case studies.
$redesign = array();
foreach ( sln_get_wd_cases() as $case ) {
	$info = sln_wd_case_info( $case['project_url'] ?? '' );
	if ( $info['pair'] ) {
		$redesign = array(
			'pair'   => $info['pair'],
			'domain' => preg_replace( '#^www\.#', '', (string) wp_parse_url( $info['website'], PHP_URL_HOST ) ),
		);
		break;
	}
}
?>

<section class="wd-do" id="wd-services" aria-labelledby="wd-services-heading">
	<div class="wd-wrap">
		<header class="wd-do__head wd-animate">
			<h2 id="wd-services-heading" class="wd-title">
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
		</header>

		<div class="wd-do__grid">
			<?php foreach ( $groups as $key => $group ) : ?>
				<?php
				if ( ! $group['items'] ) {
					continue;
				}
				$has_art = 'improve' !== $key || $redesign;
				?>
				<article class="wd-do__panel wd-do__panel--<?php echo esc_attr( $key ); ?> wd-animate">
					<div class="wd-do__copy">
						<h3 class="wd-do__stage"><?php echo esc_html( $group['label'] ); ?></h3>
						<ul class="wd-do__list">
							<?php foreach ( $group['items'] as $service ) : ?>
								<li class="wd-do__item">
									<span class="wd-do__icon" aria-hidden="true"><?php sln_wd_render_icon( absint( $service['icon_id'] ?? 0 ), $service['icon'] ); ?></span>
									<div>
										<h4 class="wd-do__title"><?php echo esc_html( $service['title'] ?? '' ); ?></h4>
										<?php if ( sln_wd_plain_text( $service['description'] ?? '' ) ) : ?>
											<p class="wd-do__text"><?php echo esc_html( sln_wd_plain_text( $service['description'] ) ); ?></p>
										<?php endif; ?>
										<?php if ( ! empty( $service['url'] ) ) : ?>
											<a class="wd-do__link" href="<?php echo esc_url( 0 === strpos( $service['url'], '/' ) ? home_url( $service['url'] ) : $service['url'] ); ?>">
												<?php echo esc_html( $service['link_text'] ?? sprintf( /* translators: %s: service name */ __( 'More about %s', 'smart-leading-net' ), $service['title'] ) ); ?>
												<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
											</a>
										<?php endif; ?>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
						<?php
						if ( 'build' === $key ) {
							sln_render_wd_page_button(
								array(
									'text'    => __( 'Get My Free Website Quote', 'smart-leading-net' ),
									'url'     => '#wd-contact',
									'variant' => 'secondary',
									'arrow'   => true,
									'class'   => 'wd-do__cta',
								)
							);
						}
						?>
					</div>

					<?php if ( $has_art ) : ?>
					<div class="wd-do__art wd-do__art--<?php echo esc_attr( $key ); ?>" aria-hidden="true">
						<?php if ( 'build' === $key ) : ?>
							<svg viewBox="0 0 480 400" fill="none">
								<g class="wd-art-browser">
									<rect x="16" y="28" width="372" height="322" rx="18" fill="#fff"/>
									<path d="M16 46a18 18 0 0 1 18-18h336a18 18 0 0 1 18 18v16H16z" fill="var(--light-blue-1)"/>
									<circle cx="38" cy="45" r="5" fill="var(--secondary-color)"/><circle cx="55" cy="45" r="5" fill="var(--light-blue-3)"/><circle cx="72" cy="45" r="5" fill="var(--light-blue-3)"/>
								</g>
								<g class="wd-art-b" style="--b:0"><rect x="36" y="78" width="54" height="10" rx="5" fill="var(--primary-color)"/><rect x="244" y="78" width="34" height="8" rx="4" fill="var(--light-blue-3)"/><rect x="288" y="78" width="34" height="8" rx="4" fill="var(--light-blue-3)"/><rect x="332" y="78" width="34" height="8" rx="4" fill="var(--light-blue-3)"/></g>
								<g class="wd-art-b" style="--b:1"><rect x="36" y="110" width="138" height="14" rx="7" fill="var(--heading-color)"/><rect x="36" y="132" width="104" height="14" rx="7" fill="var(--heading-color)"/><rect x="36" y="158" width="128" height="7" rx="3.5" fill="var(--light-blue-3)"/><rect x="36" y="171" width="96" height="7" rx="3.5" fill="var(--light-blue-3)"/></g>
								<g class="wd-art-b" style="--b:2"><rect x="200" y="106" width="166" height="116" rx="12" fill="var(--light-blue-1)"/><circle cx="238" cy="140" r="13" fill="var(--light-orange-1)" stroke="var(--secondary-color)" stroke-width="3"/><path d="M200 206l46-38 34 26 34-42 52 48v10a12 12 0 0 1-12 12H212a12 12 0 0 1-12-12z" fill="var(--primary-color)" opacity=".28"/></g>
								<g class="wd-art-b wd-art-btn" style="--b:3"><rect x="36" y="192" width="92" height="30" rx="15" fill="var(--secondary-color)"/><rect x="58" y="204" width="48" height="6" rx="3" fill="#fff"/></g>
								<g class="wd-art-b" style="--b:4"><rect x="36" y="244" width="102" height="86" rx="10" fill="var(--light-blue-2)"/><rect x="46" y="254" width="82" height="38" rx="6" fill="var(--light-blue-3)"/><rect x="46" y="302" width="56" height="6" rx="3" fill="var(--primary-color)"/><rect x="46" y="314" width="36" height="6" rx="3" fill="var(--light-blue-3)"/></g>
								<g class="wd-art-b" style="--b:5"><rect x="150" y="244" width="102" height="86" rx="10" fill="var(--light-blue-2)"/><rect x="160" y="254" width="82" height="38" rx="6" fill="var(--light-blue-3)"/><rect x="160" y="302" width="56" height="6" rx="3" fill="var(--primary-color)"/><rect x="160" y="314" width="36" height="6" rx="3" fill="var(--light-blue-3)"/></g>
								<g class="wd-art-b" style="--b:6"><rect x="264" y="244" width="102" height="86" rx="10" fill="var(--light-blue-2)"/><rect x="274" y="254" width="82" height="38" rx="6" fill="var(--light-blue-3)"/></g>
								<g class="wd-art-phone">
									<rect x="344" y="132" width="122" height="244" rx="22" fill="var(--heading-color)"/><rect x="352" y="140" width="106" height="228" rx="15" fill="#fff"/>
									<rect x="390" y="147" width="30" height="6" rx="3" fill="var(--heading-color)"/>
									<rect x="364" y="168" width="82" height="52" rx="8" fill="var(--light-blue-1)"/><path d="M364 210l24-20 18 14 16-19 24 23v4a8 8 0 0 1-8 8h-66a8 8 0 0 1-8-8z" fill="var(--primary-color)" opacity=".28"/>
									<rect x="364" y="232" width="74" height="9" rx="4.5" fill="var(--heading-color)"/><rect x="364" y="249" width="82" height="6" rx="3" fill="var(--light-blue-3)"/><rect x="364" y="261" width="60" height="6" rx="3" fill="var(--light-blue-3)"/>
									<rect x="364" y="280" width="82" height="26" rx="13" fill="var(--secondary-color)"/><rect x="364" y="314" width="82" height="26" rx="13" fill="none" stroke="var(--primary-color)" stroke-width="2"/>
								</g>
								<path class="wd-art-cursor" d="M112 212l7 24 5.500-9.500 10-4z" fill="var(--heading-color)" stroke="#fff" stroke-width="2.500" stroke-linejoin="round"/>
							</svg>
						<?php elseif ( 'improve' === $key ) : ?>
							<div class="wd-redo">
								<div class="wd-redo__bar"><i></i><i></i><i></i><span><?php echo esc_html( $redesign['domain'] ); ?></span></div>
								<div class="wd-redo__screen">
									<div class="wd-redo__layer wd-redo__layer--new">
										<?php echo wp_get_attachment_image( $redesign['pair'][1], 'large', false, array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(min-width: 992px) 560px, 90vw' ) ); ?>
										<b><?php esc_html_e( 'After', 'smart-leading-net' ); ?></b>
									</div>
									<div class="wd-redo__layer wd-redo__layer--old">
										<?php echo wp_get_attachment_image( $redesign['pair'][0], 'large', false, array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(min-width: 992px) 560px, 90vw' ) ); ?>
										<b><?php esc_html_e( 'Before', 'smart-leading-net' ); ?></b>
									</div>
									<span class="wd-redo__line"></span>
								</div>
							</div>
						<?php else : ?>
							<?php
							$checks = array(
								array( 'folder', __( 'Backup saved', 'smart-leading-net' ) ),
								array( 'refresh', __( 'Updates installed', 'smart-leading-net' ) ),
								array( 'shield-check', __( 'Security checked', 'smart-leading-net' ) ),
							);
							?>
							<?php foreach ( $checks as $i => $check ) : ?>
								<div class="wd-art-check" style="--b: <?php echo esc_attr( (string) $i ); ?>">
									<span class="wd-art-check__icon"><?php echo sln_wd_fallback_icon( $check[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span><?php echo esc_html( $check[1] ); ?></span>
									<svg class="wd-art-check__tick" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="11" fill="var(--secondary-color)"/><path d="M7.500 12.300l3.100 3.100 6-6.300" stroke="#fff" stroke-width="2.300" stroke-linecap="round" stroke-linejoin="round"/></svg>
								</div>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

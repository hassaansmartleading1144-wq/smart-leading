<?php
/**
 * Template Name: Team Member Profile
 *
 * One team member's profile at /our-team/<slug>/. The page is a child of the
 * Our Team page; its slug picks the member from inc/team-data.json.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$member = sln_team_current_member();

if ( null === $member ) {
	// Template chosen by hand on a page that is not a team member.
	require get_query_template( 'page' ) ?: get_index_template();
	return;
}

get_header();

$dept       = sln_team_department( $member['dept'] );
$lead       = $dept ? sln_team_dept_lead( $dept ) : null;
$first      = sln_team_first_name( $member );
$photo      = sln_team_photo_url( $member );
$hub_url    = home_url( '/' . SLN_TEAM_SLUG . '/' );
$contact    = function_exists( 'sln_get_contact_page_url' ) ? sln_get_contact_page_url() : home_url( '/contact-us/' );
$skills     = array_values( (array) $member['skills'] );
// Only tools with a logo are shown.
$tools      = array_values(
	array_filter(
		(array) $member['tools'],
		static function ( $tool ) {
			return '' !== sln_team_tool_logo( $tool );
		}
	)
);
$certs      = array_values( (array) $member['certs'] );
$hobbies    = array_values( array_filter( array_map( 'trim', explode( ',', (string) $member['hobbies'] ) ) ) );
$founders   = 'leadership' === $member['dept'] && get_page_by_path( 'founders-behind' ) ? home_url( '/founders-behind/' ) : '';

$services = array();
foreach ( (array) ( $dept['services'] ?? array() ) as $service ) {
	$s_url = sln_team_page_link( $service['path'] );
	if ( '' !== $s_url ) {
		$services[] = array(
			'label' => $service['label'],
			'url'   => $s_url,
		);
	}
}
$dept_cta = $services ? $services[0]['url'] : $contact;

$facts = array();
if ( ! empty( $member['experience'] ) ) {
	/* translators: %s: years */
	$facts[] = array( 'clock', sprintf( __( '%s years experience', 'smart-leading-net' ), $member['experience'] ) );
}
if ( ! empty( $member['joined'] ) ) {
	/* translators: %s: year */
	$facts[] = array( 'calendar', sprintf( __( 'At SLS since %s', 'smart-leading-net' ), $member['joined'] ) );
}
?>

<div class="sln-team-page sln-member">

	<section class="page-banner sln-team-hero sln-member-hero" aria-labelledby="sln-member-title">
		<div class="page-banner__inner sls-container sln-member-hero__inner">
			<div class="sln-member-hero__text">
				<nav class="page-banner__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'smart-leading-net' ); ?>">
					<ol class="page-banner__breadcrumb-list">
						<li class="page-banner__breadcrumb-item">
							<a class="page-banner__breadcrumb-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'smart-leading-net' ); ?></a>
						</li>
						<li class="page-banner__breadcrumb-item">
							<span class="page-banner__breadcrumb-sep" aria-hidden="true">&raquo;</span>
							<a class="page-banner__breadcrumb-link" href="<?php echo esc_url( $hub_url ); ?>"><?php esc_html_e( 'Our Team', 'smart-leading-net' ); ?></a>
						</li>
						<li class="page-banner__breadcrumb-item" aria-current="page">
							<span class="page-banner__breadcrumb-sep" aria-hidden="true">&raquo;</span>
							<?php echo esc_html( $member['name'] ); ?>
						</li>
					</ol>
				</nav>

				<?php if ( $dept ) : ?>
					<a class="sln-member-hero__dept" href="<?php echo esc_url( $hub_url . '#team-' . $dept['key'] ); ?>">
						<?php echo sln_team_icon( $dept['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo esc_html( $dept['name'] ); ?>
					</a>
				<?php endif; ?>

				<h1 id="sln-member-title" class="sln-member-hero__name"><?php echo esc_html( $member['name'] ); ?></h1>
				<p class="sln-member-hero__role">
					<?php
					/* translators: %s: job title */
					echo esc_html( sprintf( __( '%s at Smart Leading Solutions', 'smart-leading-net' ), $member['title'] ) );
					?>
				</p>

				<?php if ( $facts ) : ?>
					<ul class="sln-member-hero__facts">
						<?php foreach ( $facts as $fact ) : ?>
							<li><?php echo sln_team_icon( $fact[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $fact[1] ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<div class="sln-member-hero__actions">
					<a class="sln-team-btn sln-member-btn--orange" href="<?php echo esc_url( $contact ); ?>">
						<?php
						/* translators: %s: first name */
						echo esc_html( sprintf( __( 'Work with %s', 'smart-leading-net' ), $first ) );
						?>
						<?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<?php if ( ! empty( $member['linkedin'] ) ) : ?>
						<a class="sln-team-btn sln-team-btn--ghost" href="<?php echo esc_url( $member['linkedin'] ); ?>" target="_blank" rel="noopener">
							<?php echo sln_team_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php esc_html_e( 'LinkedIn', 'smart-leading-net' ); ?>
							<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'smart-leading-net' ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<figure class="sln-member-hero__portrait">
				<?php if ( '' !== $photo ) : ?>
					<img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( sprintf( /* translators: 1: name, 2: job title */ __( '%1$s, %2$s at Smart Leading Solutions', 'smart-leading-net' ), $member['name'], $member['title'] ) ); ?>" width="800" height="1000" fetchpriority="high" decoding="async">
				<?php else : ?>
					<span class="sln-member-hero__initials" aria-hidden="true"><?php echo esc_html( sln_team_initials( $member['name'] ) ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $member['experience'] ) ) : ?>
					<figcaption class="sln-member-hero__badge">
						<strong><?php echo esc_html( $member['experience'] ); ?>+</strong>
						<span><?php esc_html_e( 'years of experience', 'smart-leading-net' ); ?></span>
					</figcaption>
				<?php endif; ?>
			</figure>
		</div>
	</section>

	<section class="sln-team-section sln-member-about" aria-labelledby="sln-member-about-title">
		<div class="sls-container sln-member-about__grid">
			<div class="sln-member-about__main sln-reveal">
				<h2 id="sln-member-about-title" class="sln-member-h2">
					<?php
					/* translators: %s: first name */
					echo esc_html( sprintf( __( 'About %s', 'smart-leading-net' ), $first ) );
					?>
				</h2>
				<p class="sln-member-about__bio"><?php echo esc_html( $member['bio'] ); ?></p>

				<?php if ( $skills ) : ?>
					<h3 class="sln-member-h3">
						<?php
						/* translators: %s: first name */
						echo esc_html( sprintf( __( 'What %s does best', 'smart-leading-net' ), $first ) );
						?>
					</h3>
					<ol class="sln-member-skills">
						<?php foreach ( $skills as $i => $skill ) : ?>
							<li style="--i:<?php echo (int) $i; ?>">
								<span class="sln-member-skills__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
								<span class="sln-member-skills__name"><?php echo esc_html( $skill ); ?></span>
							</li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>

				<?php if ( '' !== $founders ) : ?>
					<p class="sln-member-about__more">
						<a href="<?php echo esc_url( $founders ); ?>">
							<?php esc_html_e( 'Read the founders story', 'smart-leading-net' ); ?>
							<?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</p>
				<?php endif; ?>
			</div>

			<aside class="sln-member-glance sln-reveal" aria-labelledby="sln-member-glance-title">
				<h2 id="sln-member-glance-title" class="sln-member-glance__title"><?php esc_html_e( 'At a glance', 'smart-leading-net' ); ?></h2>
				<dl class="sln-member-glance__list">
					<div>
						<dt><?php esc_html_e( 'Role', 'smart-leading-net' ); ?></dt>
						<dd><?php echo esc_html( $member['title'] ); ?></dd>
					</div>
					<?php if ( $dept ) : ?>
						<div>
							<dt><?php esc_html_e( 'Team', 'smart-leading-net' ); ?></dt>
							<dd><?php echo esc_html( $dept['name'] ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $member['experience'] ) ) : ?>
						<div>
							<dt><?php esc_html_e( 'Experience', 'smart-leading-net' ); ?></dt>
							<dd>
								<?php
								/* translators: %s: years */
								echo esc_html( sprintf( __( '%s years', 'smart-leading-net' ), $member['experience'] ) );
								?>
							</dd>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $member['joined'] ) ) : ?>
						<div>
							<dt><?php esc_html_e( 'Joined SLS', 'smart-leading-net' ); ?></dt>
							<dd><?php echo esc_html( $member['joined'] ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( $lead && $lead['slug'] !== $member['slug'] && 'leadership' !== $member['dept'] ) : ?>
						<div>
							<dt><?php esc_html_e( 'Reports to', 'smart-leading-net' ); ?></dt>
							<dd>
								<?php $lead_url = sln_team_member_url( $lead ); ?>
								<?php if ( '' !== $lead_url ) : ?>
									<a href="<?php echo esc_url( $lead_url ); ?>"><?php echo esc_html( $lead['name'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $lead['name'] ); ?>
								<?php endif; ?>
							</dd>
						</div>
					<?php endif; ?>
				</dl>

				<?php if ( $hobbies ) : ?>
					<div class="sln-member-glance__hobbies">
						<p class="sln-member-glance__sub">
							<?php echo sln_team_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php esc_html_e( 'Outside work', 'smart-leading-net' ); ?>
						</p>
						<ul>
							<?php foreach ( $hobbies as $hobby ) : ?>
								<li><?php echo esc_html( ucfirst( $hobby ) ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</aside>
		</div>
	</section>

	<?php if ( $tools || $certs ) : ?>
		<section class="sln-team-section sln-member-kit" aria-labelledby="sln-member-kit-title">
			<div class="sls-container">
				<h2 id="sln-member-kit-title" class="sln-member-h2 sln-member-kit__title">
					<?php echo esc_html( $certs ? __( 'Tools and certifications', 'smart-leading-net' ) : __( 'Tools of the trade', 'smart-leading-net' ) ); ?>
				</h2>

				<div class="sln-member-kit__grid<?php echo $certs && $tools ? '' : ' is-single'; ?>">
					<?php if ( $tools ) : ?>
						<div class="sln-member-tools sln-reveal">
							<p class="sln-member-kit__lede">
								<?php
								/* translators: %s: first name */
								echo esc_html( sprintf( __( 'The platforms %s uses every day to plan, run and report on client work.', 'smart-leading-net' ), $first ) );
								?>
							</p>
							<ul class="sln-member-tools__list">
								<?php foreach ( $tools as $i => $tool ) : ?>
									<?php $logo = sln_team_tool_logo( $tool ); ?>
									<li style="--i:<?php echo (int) $i; ?>" data-name="<?php echo esc_attr( $tool ); ?>">
										<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $tool ); ?>" width="32" height="32" loading="lazy" decoding="async">
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php if ( $certs ) : ?>
						<div class="sln-member-certs sln-reveal">
							<ul class="sln-member-certs__list">
								<?php foreach ( $certs as $cert ) : ?>
									<li>
										<span class="sln-member-certs__icon"><?php echo sln_team_icon( 'badge' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
										<span class="sln-member-certs__name"><?php echo esc_html( $cert['name'] ); ?></span>
										<?php if ( ! empty( $cert['url'] ) ) : ?>
											<a class="sln-member-certs__verify" href="<?php echo esc_url( $cert['url'] ); ?>" target="_blank" rel="noopener">
												<?php esc_html_e( 'Verify', 'smart-leading-net' ); ?>
												<?php echo sln_team_icon( 'external' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
												<span class="screen-reader-text">
													<?php
													/* translators: %s: certificate name */
													echo esc_html( sprintf( __( '%s (opens in a new tab)', 'smart-leading-net' ), $cert['name'] ) );
													?>
												</span>
											</a>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $dept ) : ?>
		<section class="sln-team-section sln-member-dept" aria-labelledby="sln-member-dept-title">
			<div class="sls-container">
				<div class="sln-member-dept__panel sln-reveal">
					<div class="sln-member-dept__intro">
						<span class="sln-member-dept__icon"><?php echo sln_team_icon( $dept['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div>
							<h2 id="sln-member-dept-title" class="sln-member-h2">
								<?php
								/* translators: 1: first name, 2: department name */
								echo esc_html( sprintf( __( '%1$s works in our %2$s team', 'smart-leading-net' ), $first, $dept['name'] ) );
								?>
							</h2>
							<p><?php echo esc_html( $dept['summary'] ); ?></p>
						</div>
					</div>

					<div class="sln-member-dept__body">
						<div>
							<h3 class="sln-member-h3"><?php esc_html_e( 'Talk to this team when', 'smart-leading-net' ); ?></h3>
							<ul class="sln-team-panel__needs">
								<?php foreach ( (array) $dept['needs'] as $need ) : ?>
									<li><?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $need ); ?></span></li>
								<?php endforeach; ?>
							</ul>
							<?php if ( $services ) : ?>
								<p class="sln-team-panel__services">
									<span class="sln-team-panel__services-label"><?php esc_html_e( 'Related:', 'smart-leading-net' ); ?></span>
									<?php foreach ( array_slice( $services, 0, 4 ) as $service ) : ?>
										<a href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['label'] ); ?></a>
									<?php endforeach; ?>
								</p>
							<?php endif; ?>
						</div>

						<div class="sln-member-crew">
							<?php
							$is_lead = $lead && $lead['slug'] === $member['slug'];
							$others  = array_values(
								array_filter(
									$dept['members'],
									static function ( $m ) use ( $member, $lead ) {
										return $m['slug'] !== $member['slug'] && ( ! $lead || $m['slug'] !== $lead['slug'] );
									}
								)
							);
							?>
							<h3 class="sln-member-h3">
								<?php
								echo esc_html(
									$is_lead
										/* translators: %s: first name */
										? sprintf( __( '%s leads this team', 'smart-leading-net' ), $first )
										/* translators: %s: first name */
										: sprintf( __( 'Who %s works with', 'smart-leading-net' ), $first )
								);
								?>
							</h3>

							<?php if ( $lead && ! $is_lead ) : ?>
								<?php $lead_url = sln_team_member_url( $lead ); ?>
								<div class="sln-member-crew__lead">
									<?php echo sln_team_avatar( $lead, 'sln-team-avatar--md' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<div>
										<p class="sln-member-crew__name">
											<?php if ( '' !== $lead_url ) : ?>
												<a href="<?php echo esc_url( $lead_url ); ?>"><?php echo esc_html( $lead['name'] ); ?></a>
											<?php else : ?>
												<?php echo esc_html( $lead['name'] ); ?>
											<?php endif; ?>
										</p>
										<p class="sln-member-crew__role"><?php echo esc_html( 'leadership' === $dept['key'] ? $lead['title'] : __( 'Team lead', 'smart-leading-net' ) ); ?></p>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( $others ) : ?>
								<div class="sln-team-panel__crew">
									<span class="sln-team-panel__stack">
										<?php foreach ( array_slice( $others, 0, 5 ) as $m ) : ?>
											<?php echo sln_team_avatar( $m, 'sln-team-avatar--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<?php endforeach; ?>
										<?php if ( count( $others ) > 5 ) : ?>
											<span class="sln-team-avatar sln-team-avatar--sm sln-team-avatar--more">+<?php echo esc_html( (string) ( count( $others ) - 5 ) ); ?></span>
										<?php endif; ?>
									</span>
									<p class="sln-team-panel__crew-text">
										<?php
										$n_others = count( $others );
										echo esc_html(
											$is_lead
												/* translators: %d: number of people */
												? sprintf( _n( '%d specialist on the team', '%d specialists on the team', $n_others, 'smart-leading-net' ), $n_others )
												/* translators: %d: number of people */
												: sprintf( _n( 'plus %d more specialist', 'plus %d more specialists', $n_others, 'smart-leading-net' ), $n_others )
										);
										?>
									</p>
								</div>
							<?php endif; ?>

							<a class="sln-member-crew__all" href="<?php echo esc_url( $hub_url . '#team-' . $dept['key'] ); ?>">
								<?php
								/* translators: %s: department name */
								echo esc_html( sprintf( __( 'Meet the %s team', 'smart-leading-net' ), $dept['name'] ) );
								?>
								<?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="sln-team-section sln-team-cta" aria-labelledby="sln-member-cta-title">
		<div class="sls-container">
			<div class="sln-team-cta__panel">
				<h2 id="sln-member-cta-title">
					<?php
					if ( $dept ) {
						/* translators: 1: first name, 2: department name */
						echo esc_html( sprintf( __( 'Put %1$s and the %2$s team to work', 'smart-leading-net' ), $first, $dept['name'] ) );
					} else {
						/* translators: %s: first name */
						echo esc_html( sprintf( __( 'Put %s to work on your growth', 'smart-leading-net' ), $first ) );
					}
					?>
				</h2>
				<p><?php esc_html_e( 'Tell us about your business and goals. We will bring in the right people from each department.', 'smart-leading-net' ); ?></p>
				<div class="sln-team-cta__actions">
					<a class="sln-team-btn sln-team-btn--light" href="<?php echo esc_url( $contact ); ?>"><?php esc_html_e( 'Talk to our team', 'smart-leading-net' ); ?> <?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php if ( $services ) : ?>
						<a class="sln-team-btn sln-team-btn--ghost" href="<?php echo esc_url( $dept_cta ); ?>">
							<?php echo esc_html( $services[0]['label'] ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

</div>

<?php
get_footer();

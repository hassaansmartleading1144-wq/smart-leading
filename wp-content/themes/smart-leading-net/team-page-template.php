<?php
/**
 * Template Name: Our Team
 *
 * Team hub: departments and every team member. Data: inc/team-data.json,
 * logic: inc/team-page.php.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$departments = sln_team_departments();
$members     = sln_team_members();
$total       = count( $members );
$years       = sln_team_total_experience();
$contact     = function_exists( 'sln_get_contact_page_url' ) ? sln_get_contact_page_url() : home_url( '/contact-us/' );
$cases       = get_page_by_path( 'case-studies' ) ? home_url( '/case-studies/' ) : '';
$stack       = array_slice( $members, 0, 7 );
?>

<div class="sln-team-page">

	<section class="page-banner sln-team-hero" aria-labelledby="sln-team-title">
		<div class="page-banner__inner sls-container">
			<nav class="page-banner__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'smart-leading-net' ); ?>">
				<ol class="page-banner__breadcrumb-list">
					<li class="page-banner__breadcrumb-item">
						<a class="page-banner__breadcrumb-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'smart-leading-net' ); ?></a>
					</li>
					<li class="page-banner__breadcrumb-item" aria-current="page">
						<span class="page-banner__breadcrumb-sep" aria-hidden="true">&raquo;</span>
						<?php esc_html_e( 'Our Team', 'smart-leading-net' ); ?>
					</li>
				</ol>
			</nav>

			<h1 id="sln-team-title" class="sln-team-hero__title">
				<?php esc_html_e( 'Meet the team behind', 'smart-leading-net' ); ?>
				<span><?php esc_html_e( 'your growth', 'smart-leading-net' ); ?></span>
			</h1>

			<p class="sln-team-hero__lede">
				<?php
				/* translators: %d: number of people */
				echo esc_html( sprintf( __( '%d specialists in SEO, paid ads, social media, design and web development, working as one team on one goal: more leads for your business.', 'smart-leading-net' ), $total ) );
				?>
			</p>

			<div class="sln-team-hero__stack" aria-hidden="true">
				<?php foreach ( $stack as $i => $m ) : ?>
					<span class="sln-team-hero__stack-item" style="--i:<?php echo (int) $i; ?>" data-dept="<?php echo esc_attr( $m['dept'] ); ?>">
						<?php echo sln_team_avatar( $m ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
				<?php endforeach; ?>
				<span class="sln-team-hero__stack-more">+<?php echo (int) max( 0, $total - count( $stack ) ); ?></span>
			</div>

			<ul class="sln-team-stats">
				<li class="sln-team-stat">
					<?php echo sln_team_icon( 'users' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<strong data-count="<?php echo (int) $total; ?>"><?php echo (int) $total; ?></strong>
					<span><?php esc_html_e( 'Team members', 'smart-leading-net' ); ?></span>
				</li>
				<li class="sln-team-stat">
					<?php echo sln_team_icon( 'layers' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<strong data-count="<?php echo (int) count( $departments ); ?>"><?php echo (int) count( $departments ); ?></strong>
					<span><?php esc_html_e( 'Departments', 'smart-leading-net' ); ?></span>
				</li>
				<li class="sln-team-stat">
					<?php echo sln_team_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<strong data-count="<?php echo (int) $years; ?>" data-suffix="+"><?php echo (int) $years; ?>+</strong>
					<span><?php esc_html_e( 'Years of combined experience', 'smart-leading-net' ); ?></span>
				</li>
				<li class="sln-team-stat">
					<?php echo sln_team_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<strong>2018</strong>
					<span><?php esc_html_e( 'Growing businesses since', 'smart-leading-net' ); ?></span>
				</li>
			</ul>
		</div>
	</section>

	<section class="sln-team-section sln-team-depts" id="departments" aria-labelledby="sln-team-depts-title">
		<div class="sls-container">
			<header class="sln-team-head">
				<h2 id="sln-team-depts-title">
					<?php
					$words = array( 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight' );
					$n     = count( $departments );
					/* translators: %s: number of departments in words */
					echo esc_html( sprintf( __( '%s departments,', 'smart-leading-net' ), $words[ $n ] ?? (string) $n ) );
					?>
					<span><?php esc_html_e( 'one growth team', 'smart-leading-net' ); ?></span>
				</h2>
				<p><?php esc_html_e( 'Pick the problem you want solved. See who handles it, who leads the team, the tools they use and where to start.', 'smart-leading-net' ); ?></p>
			</header>

			<div class="sln-team-explorer" data-explorer>
				<div class="sln-team-explorer__rail" role="tablist" aria-label="<?php esc_attr_e( 'Departments', 'smart-leading-net' ); ?>">
					<?php foreach ( $departments as $d_index => $dept ) : ?>
						<button type="button" class="sln-team-tab<?php echo 0 === $d_index ? ' is-active' : ''; ?>" role="tab" id="sln-team-tab-<?php echo esc_attr( $dept['key'] ); ?>" aria-controls="sln-team-panel-<?php echo esc_attr( $dept['key'] ); ?>" aria-selected="<?php echo 0 === $d_index ? 'true' : 'false'; ?>" <?php echo 0 === $d_index ? '' : 'tabindex="-1"'; ?>>
							<span class="sln-team-tab__icon"><?php echo sln_team_icon( $dept['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="sln-team-tab__text">
								<span class="sln-team-tab__name"><?php echo esc_html( $dept['name'] ); ?></span>
								<span class="sln-team-tab__count">
									<?php
									$count = count( $dept['members'] );
									/* translators: %d: number of people */
									echo esc_html( sprintf( _n( '%d person', '%d people', $count, 'smart-leading-net' ), $count ) );
									?>
								</span>
							</span>
							<span class="sln-team-tab__arrow"><?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</button>
					<?php endforeach; ?>
				</div>

				<div class="sln-team-explorer__stage">
					<?php foreach ( $departments as $d_index => $dept ) : ?>
						<?php
						$lead     = sln_team_dept_lead( $dept );
						$tools    = sln_team_dept_tools( $dept, 8 );
						$d_years  = sln_team_dept_years( $dept );
						$d_count  = count( $dept['members'] );
						$services = array();
						foreach ( (array) ( $dept['services'] ?? array() ) as $service ) {
							$s_url = sln_team_page_link( $service['path'] );
							if ( '' !== $s_url ) {
								$services[] = array( 'label' => $service['label'], 'url' => $s_url );
							}
						}
						?>
						<div class="sln-team-panel<?php echo 0 === $d_index ? ' is-active' : ''; ?>" role="tabpanel" id="sln-team-panel-<?php echo esc_attr( $dept['key'] ); ?>" aria-labelledby="sln-team-tab-<?php echo esc_attr( $dept['key'] ); ?>" tabindex="0">
							<div class="sln-team-panel__intro">
								<span class="sln-team-panel__icon"><?php echo sln_team_icon( $dept['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<div>
									<h3 class="sln-team-panel__title"><?php echo esc_html( $dept['name'] ); ?></h3>
									<p class="sln-team-panel__summary"><?php echo esc_html( $dept['summary'] ); ?></p>
									<p class="sln-team-panel__facts">
										<span>
											<?php
											/* translators: %d: number of people */
											echo esc_html( sprintf( _n( '%d specialist', '%d specialists', $d_count, 'smart-leading-net' ), $d_count ) );
											?>
										</span>
										<?php if ( $d_years > 0 ) : ?>
											<span>
												<?php
												/* translators: %d: years */
												echo esc_html( sprintf( __( '%d+ years combined experience', 'smart-leading-net' ), $d_years ) );
												?>
											</span>
										<?php endif; ?>
									</p>
								</div>
							</div>

							<div class="sln-team-panel__body">
								<div class="sln-team-panel__col">
									<h4 class="sln-team-panel__label"><?php esc_html_e( 'Talk to this team when', 'smart-leading-net' ); ?></h4>
									<ul class="sln-team-panel__needs">
										<?php foreach ( (array) $dept['needs'] as $need ) : ?>
											<li><?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $need ); ?></span></li>
										<?php endforeach; ?>
									</ul>
								</div>

								<div class="sln-team-panel__col">
									<h4 class="sln-team-panel__label"><?php esc_html_e( 'Led by', 'smart-leading-net' ); ?></h4>
									<div class="sln-team-panel__lead">
										<?php echo sln_team_avatar( $lead, 'sln-team-avatar--md' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<div>
											<p class="sln-team-panel__lead-name">
												<?php $lead_url = sln_team_member_url( $lead ); ?>
												<?php if ( '' !== $lead_url ) : ?>
													<a href="<?php echo esc_url( $lead_url ); ?>"><?php echo esc_html( $lead['name'] ); ?></a>
												<?php else : ?>
													<?php echo esc_html( $lead['name'] ); ?>
												<?php endif; ?>
											</p>
											<p class="sln-team-panel__lead-title">
												<?php echo esc_html( $lead['title'] ); ?>
												<?php if ( ! empty( $lead['experience'] ) ) : ?>
													<?php
													/* translators: %s: years */
													echo esc_html( sprintf( __( '· %s yrs experience', 'smart-leading-net' ), $lead['experience'] ) );
													?>
												<?php endif; ?>
											</p>
										</div>
										<?php if ( ! empty( $lead['linkedin'] ) ) : ?>
											<a class="sln-team-panel__lead-in" href="<?php echo esc_url( $lead['linkedin'] ); ?>" target="_blank" rel="noopener">
												<?php echo sln_team_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
												<span class="screen-reader-text">
													<?php
													/* translators: %s: name */
													echo esc_html( sprintf( __( '%s on LinkedIn (opens in a new tab)', 'smart-leading-net' ), $lead['name'] ) );
													?>
												</span>
											</a>
										<?php endif; ?>
									</div>

									<?php
									$others = array_values(
										array_filter(
											$dept['members'],
											static function ( $m ) use ( $lead ) {
												return $m['slug'] !== $lead['slug'];
											}
										)
									);
									?>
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
												$first = wp_list_pluck( array_slice( $others, 0, 2 ), 'name' );
												$rest  = count( $others ) - count( $first );
												if ( $rest > 0 ) {
													/* translators: 1: two names, 2: number of other people */
													echo esc_html( sprintf( _n( 'With %1$s and %2$d more', 'With %1$s and %2$d more', $rest, 'smart-leading-net' ), implode( ', ', $first ), $rest ) );
												} else {
													/* translators: %s: names */
													echo esc_html( sprintf( __( 'With %s', 'smart-leading-net' ), implode( ' and ', $first ) ) );
												}
												?>
											</p>
										</div>
									<?php endif; ?>
								</div>
							</div>

							<div class="sln-team-panel__foot">
								<?php if ( $services ) : ?>
									<div class="sln-team-panel__services">
										<span class="sln-team-panel__services-label"><?php esc_html_e( 'Related:', 'smart-leading-net' ); ?></span>
										<?php foreach ( array_slice( $services, 0, 4 ) as $service ) : ?>
											<a href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $service['label'] ); ?></a>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
								<div class="sln-team-panel__actions">
									<a class="sln-team-btn sln-team-btn--primary" href="<?php echo esc_url( $contact ); ?>">
										<?php
										/* translators: %s: department name */
										echo esc_html( sprintf( __( 'Talk to our %s team', 'smart-leading-net' ), $dept['name'] ) );
										?>
										<?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
									<button type="button" class="sln-team-btn sln-team-btn--outline" data-filter="<?php echo esc_attr( $dept['key'] ); ?>">
										<?php esc_html_e( 'See their profiles', 'smart-leading-net' ); ?>
									</button>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="sln-team-section sln-team-people" id="team" aria-labelledby="sln-team-people-title">
		<div class="sls-container">
			<header class="sln-team-head">
				<h2 id="sln-team-people-title">
					<?php esc_html_e( 'The people', 'smart-leading-net' ); ?>
					<span><?php esc_html_e( 'you will work with', 'smart-leading-net' ); ?></span>
				</h2>
				<p><?php esc_html_e( 'Hover or tap a card to read about each person.', 'smart-leading-net' ); ?></p>
			</header>

			<div class="sln-team-filters" role="toolbar" aria-label="<?php esc_attr_e( 'Filter team by department', 'smart-leading-net' ); ?>">
				<button type="button" class="sln-team-filter is-active" data-filter="all" aria-pressed="true">
					<?php esc_html_e( 'Everyone', 'smart-leading-net' ); ?> <span><?php echo (int) $total; ?></span>
				</button>
				<?php foreach ( $departments as $dept ) : ?>
					<button type="button" class="sln-team-filter" data-filter="<?php echo esc_attr( $dept['key'] ); ?>" aria-pressed="false">
						<?php echo esc_html( $dept['name'] ); ?> <span><?php echo (int) count( $dept['members'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>

			<p class="screen-reader-text" aria-live="polite" data-team-status></p>

			<ul class="sln-team-grid">
				<?php foreach ( $members as $m_index => $m ) : ?>
					<?php
					$url    = sln_team_member_url( $m );
					$skills = array_slice( (array) $m['skills'], 0, 3 );
					$tools  = array_slice( (array) $m['tools'], 0, 4 );
					$is_led = 'leadership' === $m['dept'];
					?>
					<li class="sln-team-card sln-reveal" data-dept="<?php echo esc_attr( $m['dept'] ); ?>" style="--d:<?php echo (int) ( $m_index % 4 ); ?>">
						<div class="sln-team-card__inner">
							<div class="sln-team-card__face sln-team-card__front">
								<?php echo sln_team_avatar( $m, 'sln-team-avatar--portrait' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span class="sln-team-card__dept"><?php echo esc_html( $m['dept_name'] ); ?></span>
								<h3 class="sln-team-card__name"><?php echo esc_html( $m['name'] ); ?></h3>
								<p class="sln-team-card__title"><?php echo esc_html( $m['title'] ); ?></p>

								<?php if ( ! empty( $m['experience'] ) || ! empty( $m['joined'] ) ) : ?>
									<p class="sln-team-card__meta">
										<?php if ( ! empty( $m['experience'] ) ) : ?>
											<span>
												<?php
												/* translators: %s: years */
												echo esc_html( sprintf( __( '%s yrs experience', 'smart-leading-net' ), $m['experience'] ) );
												?>
											</span>
										<?php endif; ?>
										<?php if ( ! empty( $m['joined'] ) ) : ?>
											<span>
												<?php
												/* translators: %s: year */
												echo esc_html( sprintf( __( 'At SLS since %s', 'smart-leading-net' ), $m['joined'] ) );
												?>
											</span>
										<?php endif; ?>
									</p>
								<?php endif; ?>

								<?php if ( $skills ) : ?>
									<ul class="sln-team-card__skills">
										<?php foreach ( $skills as $skill ) : ?>
											<li><?php echo esc_html( $skill ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<button type="button" class="sln-team-card__flip" aria-expanded="false">
									<?php echo sln_team_icon( 'flip' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span>
										<?php
										/* translators: %s: first name */
										echo esc_html( sprintf( __( 'About %s', 'smart-leading-net' ), $m['name'] ) );
										?>
									</span>
								</button>
							</div>

							<div class="sln-team-card__face sln-team-card__back">
								<p class="sln-team-card__back-name"><?php echo esc_html( $m['name'] ); ?></p>
								<p class="sln-team-card__bio"><?php echo esc_html( $m['bio'] ); ?></p>

								<?php if ( $tools ) : ?>
									<p class="sln-team-card__tools-label"><?php esc_html_e( 'Works with', 'smart-leading-net' ); ?></p>
									<ul class="sln-team-card__tools">
										<?php foreach ( $tools as $tool ) : ?>
											<li><?php echo esc_html( $tool ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<div class="sln-team-card__actions">
									<?php if ( ! empty( $m['linkedin'] ) ) : ?>
										<a class="sln-team-card__linkedin" href="<?php echo esc_url( $m['linkedin'] ); ?>" target="_blank" rel="noopener">
											<?php echo sln_team_icon( 'linkedin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span class="screen-reader-text">
												<?php
												/* translators: %s: name */
												echo esc_html( sprintf( __( '%s on LinkedIn (opens in a new tab)', 'smart-leading-net' ), $m['name'] ) );
												?>
											</span>
										</a>
									<?php endif; ?>

									<?php if ( '' !== $url ) : ?>
										<a class="sln-team-card__profile" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'View profile', 'smart-leading-net' ); ?> <?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
									<?php elseif ( $is_led && get_page_by_path( 'founders-behind' ) ) : ?>
										<a class="sln-team-card__profile" href="<?php echo esc_url( home_url( '/founders-behind/' ) ); ?>"><?php esc_html_e( 'Founders page', 'smart-leading-net' ); ?> <?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="sln-team-section sln-team-cta" aria-labelledby="sln-team-cta-title">
		<div class="sls-container">
			<div class="sln-team-cta__panel">
				<div class="sln-team-cta__stack" aria-hidden="true">
					<?php foreach ( array_slice( $members, 2, 5 ) as $m ) : ?>
						<?php echo sln_team_avatar( $m, 'sln-team-avatar--sm' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endforeach; ?>
				</div>
				<h2 id="sln-team-cta-title"><?php esc_html_e( 'Put this team to work on your growth', 'smart-leading-net' ); ?></h2>
				<p><?php esc_html_e( 'Tell us about your business and goals. We will bring in the right people from each department.', 'smart-leading-net' ); ?></p>
				<div class="sln-team-cta__actions">
					<a class="sln-team-btn sln-team-btn--light" href="<?php echo esc_url( $contact ); ?>"><?php esc_html_e( 'Talk to our team', 'smart-leading-net' ); ?> <?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php if ( '' !== $cases ) : ?>
						<a class="sln-team-btn sln-team-btn--ghost" href="<?php echo esc_url( $cases ); ?>"><?php esc_html_e( 'See our case studies', 'smart-leading-net' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

</div>

<?php
get_footer();

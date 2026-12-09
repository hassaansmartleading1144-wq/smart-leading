<?php
/**
 * Reusable "Meet the team" section. Render with sln_team_strip() or the
 * [sln_team] shortcode (inc/team-page.php). Styles: assets/css/team-strip.css.
 *
 * Light warm section, full-photo cards; hover (or focus) wipes up an orange
 * panel with the person's role, team and a short intro.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args   = isset( $args ) && is_array( $args ) ? $args : array();
$people = (array) ( $args['people'] ?? array() );
$key    = (string) ( $args['dept'] ?? '' );
$dept   = '' !== $key ? sln_team_department( $key ) : null;
$total  = count( sln_team_members() );
$hub    = home_url( '/' . SLN_TEAM_SLUG . '/' );

// Two-line headings: plain first line, accent second line.
$titles = array(
	''           => array( __( 'Meet the team', 'smart-leading-net' ), __( 'behind your growth', 'smart-leading-net' ) ),
	'seo'        => array( __( 'Meet your', 'smart-leading-net' ), __( 'SEO & AI Search team', 'smart-leading-net' ) ),
	'ppc'        => array( __( 'Meet the team', 'smart-leading-net' ), __( 'behind your ads', 'smart-leading-net' ) ),
	'web'        => array( __( 'Meet the team that', 'smart-leading-net' ), __( 'builds your website', 'smart-leading-net' ) ),
	'social'     => array( __( 'Meet your', 'smart-leading-net' ), __( 'social media team', 'smart-leading-net' ) ),
	'design'     => array( __( 'Meet your', 'smart-leading-net' ), __( 'design team', 'smart-leading-net' ) ),
	'leadership' => array( __( 'Meet our', 'smart-leading-net' ), __( 'leadership', 'smart-leading-net' ) ),
);

$custom = (string) ( $args['title'] ?? '' );
if ( '' !== $custom ) {
	// "First line|Second line" or a single line.
	$title = array_pad( array_map( 'trim', explode( '|', $custom, 2 ) ), 2, '' );
} else {
	$title = $titles[ $dept ? $key : '' ] ?? $titles[''];
}

if ( '' !== (string) ( $args['lede'] ?? '' ) ) {
	$lede = (string) $args['lede'];
} elseif ( $dept ) {
	$lede = $dept['summary'];
} else {
	/* translators: %d: number of people */
	$lede = sprintf( __( '%d specialists in SEO, paid ads, social media, design and web development, working as one team on one goal: more leads for your business.', 'smart-leading-net' ), $total );
}

if ( $dept ) {
	$link_url = $hub . '#team-' . $dept['key'];
	/* translators: %s: department name */
	$link_txt = sprintf( __( 'Meet the whole %s team', 'smart-leading-net' ), $dept['name'] );
} else {
	$link_url = $hub;
	/* translators: %d: number of people */
	$link_txt = sprintf( __( 'Meet all %d specialists', 'smart-leading-net' ), $total );
}

$uid = wp_unique_id( 'sln-tstrip-' );
?>

<section class="sln-tstrip" aria-labelledby="<?php echo esc_attr( $uid ); ?>">
	<span class="sln-tstrip__arc" aria-hidden="true"></span>

	<div class="sls-container">
		<div class="sln-tstrip__head">
			<h2 id="<?php echo esc_attr( $uid ); ?>" class="sln-tstrip__title">
				<?php echo esc_html( $title[0] ); ?>
				<?php if ( '' !== $title[1] ) : ?>
					<span class="sln-tstrip__accent"><?php echo esc_html( $title[1] ); ?></span>
				<?php endif; ?>
			</h2>
			<p class="sln-tstrip__lede"><?php echo esc_html( $lede ); ?></p>
		</div>

		<div class="sln-tstrip__rail">
			<button type="button" class="sln-tstrip__nav sln-tstrip__nav--prev" aria-label="<?php esc_attr_e( 'Previous people', 'smart-leading-net' ); ?>" aria-controls="<?php echo esc_attr( $uid ); ?>-list" hidden>
				<?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<ul id="<?php echo esc_attr( $uid ); ?>-list" class="sln-tstrip__grid">
				<?php foreach ( $people as $i => $m ) : ?>
					<?php
					$url   = sln_team_member_url( $m );
					$photo = sln_team_photo_url( $m );
					$m_d   = sln_team_department( $m['dept'] );
					$intro = wp_trim_words( (string) $m['bio'], 24, '…' );
					$tag   = '' !== $url ? 'a' : 'div';
					?>
					<li class="sln-tstrip__card" style="--i:<?php echo (int) $i; ?>">
						<<?php echo esc_html( $tag ); ?> class="sln-tstrip__link"
							<?php if ( '' !== $url ) : ?>
								href="<?php echo esc_url( $url ); ?>"
							<?php else : ?>
								tabindex="0"
							<?php endif; ?>
						>
							<span class="sln-tstrip__media">
								<?php if ( '' !== $photo ) : ?>
									<img src="<?php echo esc_url( $photo ); ?>" alt="" width="800" height="1000" loading="lazy" decoding="async">
								<?php else : ?>
									<span class="sln-tstrip__initials" aria-hidden="true"><?php echo esc_html( sln_team_initials( $m['name'] ) ); ?></span>
								<?php endif; ?>
							</span>

							<span class="sln-tstrip__caption">
								<span class="sln-tstrip__name"><?php echo esc_html( $m['name'] ); ?></span>
								<span class="sln-tstrip__role"><?php echo esc_html( $m['title'] ); ?></span>
							</span>

							<span class="sln-tstrip__panel" aria-hidden="true">
								<span class="sln-tstrip__panel-top">
									<span class="sln-tstrip__panel-name"><?php echo esc_html( $m['name'] ); ?></span>
									<span class="sln-tstrip__panel-role"><?php echo esc_html( $m['title'] ); ?></span>
									<?php if ( $m_d ) : ?>
										<span class="sln-tstrip__dept"><?php echo esc_html( $m_d['name'] ); ?></span>
									<?php endif; ?>
								</span>
								<?php if ( '' !== $intro ) : ?>
									<span class="sln-tstrip__intro"><?php echo esc_html( $intro ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== $url ) : ?>
									<span class="sln-tstrip__more">
										<?php esc_html_e( 'View profile', 'smart-leading-net' ); ?>
										<?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</span>
								<?php endif; ?>
							</span>
						</<?php echo esc_html( $tag ); ?>>
					</li>
				<?php endforeach; ?>
			</ul>

			<button type="button" class="sln-tstrip__nav sln-tstrip__nav--next" aria-label="<?php esc_attr_e( 'More people', 'smart-leading-net' ); ?>" aria-controls="<?php echo esc_attr( $uid ); ?>-list" hidden>
				<?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>

		<div class="sln-tstrip__foot">
			<a class="sln-tstrip__all" href="<?php echo esc_url( $link_url ); ?>">
				<?php echo esc_html( $link_txt ); ?>
				<?php echo sln_team_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</div>
</section>

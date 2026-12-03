<?php
/**
 * Template Name: Case Studies
 *
 * Case studies hub: lists the published growth case studies (sls_case_study posts).
 * Website design case studies are linked from their growth case study card.
 * The full website list lives on the Portfolio page.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sln_dir = get_template_directory();
$sln_uri = get_template_directory_uri();
wp_enqueue_style( 'sln-case-study-hub', $sln_uri . '/assets/css/case-study-hub.css', array( 'sln-style' ), filemtime( $sln_dir . '/assets/css/case-study-hub.css' ) );
wp_enqueue_script( 'sln-case-study-hub', $sln_uri . '/assets/js/case-study-hub.js', array(), filemtime( $sln_dir . '/assets/js/case-study-hub.js' ), true );

// Growth case studies, newest first; web design case studies keyed by the growth post they belong to.
$all     = get_posts(
	array(
		'post_type'      => SLN_CASE_STUDY_POST_TYPE,
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'no_found_rows'  => true,
	)
);
$growth  = array();
$web_for = array();
foreach ( $all as $p ) {
	$pd = sln_get_case_study_data( $p->ID );
	if ( sln_case_study_is_web( $pd ) ) {
		if ( $pd['web_related'] ) {
			$web_for[ (int) $pd['web_related'] ] = $p;
		}
	} else {
		$growth[] = array( $p, $pd );
	}
}

$h           = sln_cs_hub_get( get_queried_object_id() );
$contact     = get_page_by_path( 'contact-us' );
$contact_url = $contact ? get_permalink( $contact ) : home_url( '/contact-us/' );
$portfolio   = get_page_by_path( 'portfolio' );

$logo_base  = $sln_uri . '/assets/images/lead-analytics/';
$src_logos  = array(
	'google-analytics.webp'        => array( 'Google Analytics 4', '/\bGA4\b|google analytics/i' ),
	'google-search-console.webp'   => array( 'Google Search Console', '/search console|\bGSC\b/i' ),
	'google-business-profile.webp' => array( 'Google Business Profile', '/business profile|\bGBP\b|\bGMB\b/i' ),
	'google-ads.webp'              => array( 'Google Ads', '/google ads/i' ),
	'gohighlevel.webp'             => array( 'GoHighLevel', '/highlevel|\bGHL\b/i' ),
);
$used_logos = array();
foreach ( $growth as $g ) {
	foreach ( (array) $g[1]['results'] as $r ) {
		foreach ( $src_logos as $file => $logo ) {
			if ( preg_match( $logo[1], (string) $r['source'] ) ) {
				$used_logos[ $file ] = $logo[0];
			}
		}
	}
}

get_header();
?>
<main id="primary" class="sls-csh">

	<header class="sls-csh__hero">
		<div class="sls-csh__wrap">
			<nav class="sls-csh__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'smart-leading-net' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php the_title(); ?></span>
			</nav>
			<div class="sls-csh__hero-grid">
				<div data-reveal="up">
					<p class="sls-csh__eyebrow"><?php echo esc_html( $h['eyebrow'] ); ?></p>
					<h1><?php echo esc_html( $h['title'] ); ?> <span><?php echo esc_html( $h['title_accent'] ); ?></span></h1>
					<p class="sls-csh__lead"><?php echo esc_html( $h['lead'] ); ?></p>
					<div class="sls-csh__actions">
						<a class="sls-csh__btn" href="#studies"><?php echo esc_html( $h['btn_label'] ); ?></a>
						<a class="sls-csh__btn sls-csh__btn--ghost" href="<?php echo esc_url( $h['btn2_url'] ? $h['btn2_url'] : $contact_url ); ?>"><?php echo esc_html( $h['btn2_label'] ); ?></a>
					</div>
				</div>
				<div class="sls-csh__promise" data-reveal="right">
					<h2><?php echo esc_html( $h['promise_title'] ); ?></h2>
					<ol>
						<?php
						$promise_icons = array( 'briefcase', 'settings', 'trending', 'report', 'check', 'star' );
						$promise_lines = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $h['promise_items'] ) ) ) );
						foreach ( $promise_lines as $pi => $line ) :
							?>
							<li><span aria-hidden="true"><?php echo sln_case_study_icon( $promise_icons[ $pi % count( $promise_icons ) ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php echo esc_html( $line ); ?></li>
						<?php endforeach; ?>
					</ol>
					<?php if ( $used_logos ) : ?>
						<div class="sls-csh__sources">
							<small><?php esc_html_e( 'Data from', 'smart-leading-net' ); ?></small>
							<?php foreach ( $used_logos as $file => $name ) : ?>
								<img src="<?php echo esc_url( $logo_base . $file ); ?>" alt="<?php echo esc_attr( $name ); ?>" title="<?php echo esc_attr( $name ); ?>" width="28" height="28" loading="lazy" decoding="async">
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</header>

	<section id="studies" class="sls-csh__studies" aria-label="<?php esc_attr_e( 'Case studies', 'smart-leading-net' ); ?>">
		<div class="sls-csh__wrap">
			<?php if ( ! $growth ) : ?>
				<p class="sls-csh__empty"><?php esc_html_e( 'New case studies are on the way.', 'smart-leading-net' ); ?></p>
			<?php endif; ?>
			<?php foreach ( $growth as $i => $g ) : ?>
				<?php
				list( $p, $d ) = $g;
				$url    = get_permalink( $p );
				$title  = get_the_title( $p );
				$domain = $d['website'] ? preg_replace( '#^www\.#', '', (string) wp_parse_url( $d['website'], PHP_URL_HOST ) ) : '';
				$stats  = array_slice( (array) $d['results'], 0, 3 );
				$svc    = sln_case_study_service_labels( $d );
				$web    = isset( $web_for[ $p->ID ] ) ? $web_for[ $p->ID ] : null;
				$live   = (bool) preg_match( '/[–—-]\s*(present|now|ongoing|today)$/iu', trim( (string) $d['period'] ) );
				?>
				<article class="sls-csh__study<?php echo $i % 2 ? ' sls-csh__study--flip' : ''; ?>" data-reveal="up">
					<a class="sls-csh__shot" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
						<span class="sls-csh__bar"><i></i><i></i><i></i><span><?php echo esc_html( $domain ); ?></span></span>
						<span class="sls-csh__view">
							<?php if ( $d['hero_image'] ) : ?>
								<?php echo wp_get_attachment_image( $d['hero_image'], 'medium_large', false, array( 'class' => 'sls-csh__shot-img', 'alt' => '', 'sizes' => '(max-width: 991px) 100vw, 560px' ) ); ?>
							<?php endif; ?>
						</span>
						<?php if ( has_post_thumbnail( $p ) ) : ?>
							<span class="sls-csh__logo"><?php echo get_the_post_thumbnail( $p, 'medium', array( 'alt' => '' ) ); ?></span>
						<?php endif; ?>
					</a>
					<div class="sls-csh__body">
						<p class="sls-csh__meta">
							<?php if ( $d['industry'] ) : ?><span><?php echo sln_case_study_icon( 'briefcase' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $d['industry'] ); ?></span><?php endif; ?>
							<?php if ( $d['location'] ) : ?><span><?php echo sln_case_study_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $d['location'] ); ?></span><?php endif; ?>
							<?php if ( $live ) : ?><span class="sls-csh__live"><i aria-hidden="true"></i><?php esc_html_e( 'Ongoing', 'smart-leading-net' ); ?></span><?php endif; ?>
						</p>
						<h2><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a></h2>
						<p class="sls-csh__headline"><?php echo esc_html( $d['headline'] ? $d['headline'] : $title ); ?></p>
						<?php if ( $stats ) : ?>
							<ul class="sls-csh__stats">
								<?php foreach ( $stats as $r ) : ?>
									<?php $big = sln_case_study_result_big( $r ); ?>
									<li>
										<strong data-count="<?php echo esc_attr( $big ); ?>"><?php echo esc_html( $big ); ?></strong>
										<span><?php echo esc_html( $r['label'] ); ?></span>
										<?php if ( '' !== $r['before'] && '' !== $r['after'] ) : ?>
											<small><?php echo esc_html( $r['before'] . ' → ' . $r['after'] ); ?></small>
										<?php elseif ( $r['period'] ) : ?>
											<small><?php echo esc_html( $r['period'] ); ?></small>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( $svc ) : ?>
							<ul class="sls-csh__tags" aria-label="<?php esc_attr_e( 'Services', 'smart-leading-net' ); ?>">
								<?php foreach ( $svc as $label ) : ?><li><?php echo esc_html( $label ); ?></li><?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<div class="sls-csh__links">
							<a class="sls-csh__btn" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $h['read_label'] ); ?> <span aria-hidden="true">→</span></a>
							<?php if ( $web ) : ?>
								<a class="sls-csh__web" href="<?php echo esc_url( get_permalink( $web ) ); ?>"><?php echo sln_case_study_icon( 'website' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $h['web_label'] ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="sls-csh__cta">
		<div class="sls-csh__wrap">
			<div class="sls-csh__cta-box" data-reveal="up">
				<div>
					<h2><?php echo esc_html( $h['cta_title'] ); ?></h2>
					<?php if ( $h['cta_text'] ) : ?><p><?php echo esc_html( $h['cta_text'] ); ?></p><?php endif; ?>
				</div>
				<div class="sls-csh__cta-actions">
					<a class="sls-csh__btn sls-csh__btn--light" href="<?php echo esc_url( $h['cta_url'] ? $h['cta_url'] : $contact_url ); ?>"><?php echo esc_html( $h['cta_label'] ); ?></a>
					<?php if ( $portfolio ) : ?>
						<a class="sls-csh__cta-link" href="<?php echo esc_url( get_permalink( $portfolio ) ); ?>"><?php echo esc_html( $h['cta_link'] ); ?> →</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php if ( $growth ) : ?>
		<?php
		$items = array();
		foreach ( $growth as $i => $g ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'url'      => get_permalink( $g[0] ),
				'name'     => get_the_title( $g[0] ),
			);
		}
		?>
		<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Smart Leading Solutions case studies', 'itemListElement' => $items ) ); ?></script>
	<?php endif; ?>
</main>
<?php
get_footer();

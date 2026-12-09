<?php
/**
 * Single Case Study template (reusable for every case study).
 *
 * Sections render only when they have content.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sln_cs_dir = get_template_directory();
$sln_cs_uri = get_template_directory_uri();
wp_enqueue_style( 'sln-case-study-single', $sln_cs_uri . '/assets/css/case-study-single.css', array( 'sln-style' ), filemtime( $sln_cs_dir . '/assets/css/case-study-single.css' ) );
wp_enqueue_script( 'sln-case-study-single', $sln_cs_uri . '/assets/js/case-study-single.js', array(), filemtime( $sln_cs_dir . '/assets/js/case-study-single.js' ), true );

if ( is_singular( SLN_CASE_STUDY_POST_TYPE ) && sln_case_study_is_web( sln_get_case_study_data( get_queried_object_id() ) ) ) {
	wp_enqueue_style( 'sln-case-study-web', $sln_cs_uri . '/assets/css/case-study-web.css', array( 'sln-case-study-single' ), filemtime( $sln_cs_dir . '/assets/css/case-study-web.css' ) );
	wp_enqueue_script( 'sln-case-study-web', $sln_cs_uri . '/assets/js/case-study-web.js', array(), filemtime( $sln_cs_dir . '/assets/js/case-study-web.js' ), true );
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id  = get_the_ID();
	$d        = sln_get_case_study_data( $post_id );
	$services = sln_case_study_service_labels( $d );
	$headline = $d['headline'] ? $d['headline'] : get_the_title();
	$hub      = get_page_by_path( 'case-studies' );
	$hub_url  = $hub ? get_permalink( $hub ) : home_url( '/case-studies/' );
	$cta_url  = sln_case_study_cta_url( $d );
	$domain   = $d['website'] ? preg_replace( '#^www\.#', '', (string) wp_parse_url( $d['website'], PHP_URL_HOST ) ) : '';
	$logo_id  = get_post_thumbnail_id();
	$is_web   = sln_case_study_is_web( $d );

	/**
	 * Paragraphs from plain textarea content.
	 */
	$paras = static function ( $text ) {
		return wpautop( esc_html( $text ) );
	};

	/**
	 * Headline change for a result: explicit value, else auto from numeric before/after.
	 */
	$change = static function ( $r ) {
		if ( '' !== $r['change'] ) {
			return $r['change'];
		}
		$num = static function ( $v ) {
			$v = str_replace( array( ',', '$', '£', '€', ' ' ), '', (string) $v );
			return is_numeric( rtrim( $v, '%' ) ) ? (float) rtrim( $v, '%' ) : null;
		};
		$b = $num( $r['before'] );
		$a = $num( $r['after'] );
		if ( null === $b || null === $a ) {
			return '';
		}
		$is_pct = '%' === substr( trim( $r['before'] ), -1 ) && '%' === substr( trim( $r['after'] ), -1 );
		if ( $is_pct ) {
			$diff = $a - $b;
			return ( $diff >= 0 ? '+' : '−' ) . rtrim( rtrim( number_format( abs( $diff ), 1 ), '0' ), '.' ) . ' pts';
		}
		if ( 0.0 === $b ) {
			return '';
		}
		$pct = ( $a - $b ) / $b * 100;
		return ( $pct >= 0 ? '+' : '−' ) . number_format( abs( $pct ) ) . '%';
	};

	// Table of contents (only sections that exist).
	$toc = array();
	if ( $d['results'] ) {
		$toc['results'] = __( 'Key results', 'smart-leading-net' );
	}
	$toc_items = array(
		'about'     => array( $d['about'], __( 'About the client', 'smart-leading-net' ) ),
		'scope'     => array( $d['scope'], __( 'Project scope', 'smart-leading-net' ) ),
		'challenge' => array( $d['challenge'], __( 'The challenge', 'smart-leading-net' ) ),
		'goals'     => array( $d['goals'], __( 'Goals', 'smart-leading-net' ) ),
		'approach'  => array( $d['approach'], __( 'How we did it', 'smart-leading-net' ) ),
		'keywords'  => array( $d['keywords'], __( 'Keyword rankings', 'smart-leading-net' ) ),
		'evidence'  => array( $d['evidence'], __( 'Results & evidence', 'smart-leading-net' ) ),
		'journey'   => array( $d['milestones'], __( 'The journey', 'smart-leading-net' ) ),
	);
	foreach ( $toc_items as $toc_id => $toc_item ) {
		if ( $toc_item[0] ) {
			$toc[ $toc_id ] = $toc_item[1];
		}
	}
	if ( $d['takeaways'] ) {
		$toc['takeaways'] = __( 'Key takeaways', 'smart-leading-net' );
	}
	if ( $d['next_intro'] || $d['next_steps'] ) {
		$toc['next'] = __( "What's next", 'smart-leading-net' );
	}
	// Platforms named in the results' sources, for the "real data" strip.
	$platforms = array(
		'Google Analytics 4'      => '/\bGA4\b|google analytics/i',
		'Google Search Console'   => '/search console|\bGSC\b/i',
		'Google Business Profile' => '/business profile|\bGBP\b|\bGMB\b/i',
		'Google Ads'              => '/google ads/i',
		'GoHighLevel'             => '/highlevel|\bGHL\b/i',
		'CallRail'                => '/callrail/i',
		'Semrush'                 => '/semrush/i',
		'Ahrefs'                  => '/ahrefs/i',
		'Meta Ads'                => '/meta ads|facebook ads/i',
	);
	$logo_base  = get_template_directory_uri() . '/assets/images/lead-analytics/';
	$logo_files = array(
		'Google Analytics 4'      => 'google-analytics.webp',
		'Google Search Console'   => 'google-search-console.webp',
		'Google Business Profile' => 'google-business-profile.webp',
		'Google Ads'              => 'google-ads.webp',
		'GoHighLevel'             => 'gohighlevel.webp',
		'Meta Ads'                => 'meta.webp',
	);
	/**
	 * Logo tile for a platform name ('' when there is no logo file).
	 */
	$logo_tile = static function ( $name ) use ( $logo_base, $logo_files ) {
		if ( ! isset( $logo_files[ $name ] ) ) {
			return '';
		}
		return '<span class="sls-csd__logo-tile" title="' . esc_attr( $name ) . '"><img src="' . esc_url( $logo_base . $logo_files[ $name ] ) . '" alt="' . esc_attr( $name ) . '" width="28" height="28" loading="lazy" decoding="async"></span>';
	};
	/**
	 * Split a free-text source into known platforms (with logos) and leftover text.
	 */
	$split_source = static function ( $src ) use ( $platforms, $logo_files ) {
		$found = array();
		foreach ( $platforms as $name => $re ) {
			if ( isset( $logo_files[ $name ] ) && preg_match( $re, $src ) ) {
				$found[] = $name;
			}
		}
		return $found;
	};
	$sources   = array();
	foreach ( (array) $d['results'] as $r ) {
		$src = trim( (string) $r['source'] );
		if ( '' === $src ) {
			continue;
		}
		$hit = false;
		foreach ( $platforms as $name => $re ) {
			if ( preg_match( $re, $src ) ) {
				$sources[ $name ] = $name;
				$hit              = true;
			}
		}
		if ( ! $hit ) {
			$sources[ $src ] = $src;
		}
	}
	$related = sln_case_study_related( $post_id, $d );
	$sec     = 0;
	?>
<main id="primary" class="sls-csd<?php echo $is_web ? ' sls-csd--web' : ''; ?>">

	<header class="sls-csd__hero">
		<div class="sls-csd__wrap">
			<nav class="sls-csd__crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'smart-leading-net' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( $hub_url ); ?>">Case Studies</a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php the_title(); ?></span>
			</nav>

			<div class="sls-csd__hero-grid">
				<div class="sls-csd__hero-copy" data-reveal="up">
					<?php if ( $services ) : ?>
						<ul class="sls-csd__tags" aria-label="<?php esc_attr_e( 'Services', 'smart-leading-net' ); ?>">
							<?php foreach ( $services as $label ) : ?>
								<li><?php echo esc_html( $label ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<h1><?php echo esc_html( $headline ); ?></h1>
					<?php if ( $d['summary'] ) : ?>
						<p class="sls-csd__lead"><?php echo esc_html( $d['summary'] ); ?></p>
					<?php endif; ?>
					<div class="sls-csd__actions">
						<?php if ( $d['results'] || $d['evidence'] ) : ?>
							<a class="sls-csd__btn" href="#<?php echo $d['results'] ? 'results' : 'evidence'; ?>"><?php esc_html_e( 'See the results', 'smart-leading-net' ); ?></a>
						<?php else : ?>
							<a class="sls-csd__btn" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $d['cta_label'] ); ?></a>
						<?php endif; ?>
						<?php if ( $d['website'] ) : ?>
							<a class="sls-csd__btn sls-csd__btn--ghost" href="<?php echo esc_url( $d['website'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Visit website', 'smart-leading-net' ); ?> <span aria-hidden="true">↗</span></a>
						<?php endif; ?>
					</div>
				</div>

				<div class="sls-csd__visual" data-reveal="right">
					<?php if ( $d['hero_image'] ) : ?>
						<?php
						$view_tag = $d['website'] ? 'a' : 'div';
						$view_att = $d['website'] ? ' href="' . esc_url( $d['website'] ) . '" target="_blank" rel="noopener"' : ' tabindex="0"';
						?>
						<<?php echo $view_tag . $view_att; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="sls-csd__project" aria-label="<?php echo esc_attr( sprintf( 'Preview of the %s website', get_the_title() ) ); ?>">
							<span class="sls-csd__browser-bar" aria-hidden="true"><i></i><i></i><i></i><span><?php echo esc_html( $domain ); ?></span></span>
							<span class="sls-csd__project-view">
								<?php echo wp_get_attachment_image( $d['hero_image'], 'medium_large', false, array( 'class' => 'sls-csd__project-img', 'loading' => 'eager', 'sizes' => '(max-width: 991px) 100vw, 600px', 'alt' => esc_attr( sprintf( '%s website, full page', get_the_title() ) ) ) ); ?>
								<span class="sls-csd__project-hint" aria-hidden="true"><?php esc_html_e( 'Hover to scroll', 'smart-leading-net' ); ?></span>
							</span>
							<span class="sls-csd__project-title"><?php the_title(); ?><?php if ( $d['website'] ) : ?> <span aria-hidden="true">↗</span><?php endif; ?></span>
						</<?php echo $view_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
						<?php $hero_phone = $is_web && ! empty( $d['mobile_shots'][0]['image'] ) ? (int) $d['mobile_shots'][0]['image'] : 0; ?>
						<?php if ( $hero_phone ) : ?>
							<span class="sls-csw__hero-phone" aria-hidden="true"><?php echo wp_get_attachment_image( $hero_phone, 'full', false, array( 'alt' => '', 'loading' => 'eager' ) ); ?></span>
						<?php endif; ?>
					<?php else : ?>
						<div class="sls-csd__logo-card">
							<?php if ( $logo_id ) : ?>
								<?php echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'loading' => 'eager', 'alt' => esc_attr( get_the_title() . ' logo' ) ) ); ?>
							<?php else : ?>
								<span class="sls-csd__logo-text"><?php the_title(); ?></span>
							<?php endif; ?>
							<?php if ( $domain ) : ?><small><?php echo esc_html( $domain ); ?></small><?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</header>

	<?php
	$snapshot = array();
	if ( $d['industry'] ) {
		$snapshot['Industry'] = array( 'briefcase', esc_html( $d['industry'] ) );
	}
	if ( $d['location'] ) {
		$snapshot['Location'] = array( 'map-pin', esc_html( $d['location'] ) );
	}
	if ( $is_web && $d['web_platform'] ) {
		$snapshot['Built on'] = array( 'code', esc_html( $d['web_platform'] ) );
	}
	if ( $d['services'] ) {
		$svc_icons = sln_case_study_service_icons();
		$all_svcs  = sln_case_study_services();
		$chips     = '';
		foreach ( (array) $d['services'] as $svc ) {
			if ( isset( $all_svcs[ $svc ] ) ) {
				$chips .= '<span class="sls-csd__chip">' . sln_case_study_icon( isset( $svc_icons[ $svc ] ) ? $svc_icons[ $svc ] : 'check' ) . esc_html( $all_svcs[ $svc ] ) . '</span>';
			}
		}
		if ( $chips ) {
			$snapshot['Services'] = array( 'settings', '<span class="sls-csd__chips">' . $chips . '</span>' );
		}
	}
	if ( $d['period'] ) {
		if ( preg_match( '/^(.+?)\s*[–—-]\s*(present|now|ongoing|today)$/iu', trim( $d['period'] ), $pm ) ) {
			$period_html = esc_html( sprintf( __( 'Since %s', 'smart-leading-net' ), $pm[1] ) ) . ' <span class="sls-csd__live"><i aria-hidden="true"></i>' . esc_html__( 'Ongoing', 'smart-leading-net' ) . '</span>';
		} else {
			$period_html = esc_html( $d['period'] );
		}
		$snapshot['Timeline'] = array( 'calendar', $period_html );
	}
	if ( $snapshot ) :
		?>
	<section class="sls-csd__snapshot" aria-label="<?php esc_attr_e( 'Project snapshot', 'smart-leading-net' ); ?>">
		<div class="sls-csd__wrap">
			<dl class="sls-csd__snap-grid" data-reveal-group>
				<?php $snap_i = 0; ?>
				<?php foreach ( $snapshot as $label => $cell ) : ?>
					<div class="sls-csd__snap sls-csd__snap--<?php echo ( $snap_i++ % 2 ) ? 'orange' : 'blue'; ?>" data-reveal="up">
						<dt><span class="sls-csd__snap-icon"><?php echo sln_case_study_icon( $cell[0], 'check', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php echo esc_html( $label ); ?></dt>
						<dd><?php echo $cell[1]; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $d['results'] ) : ?>
	<section id="results" class="sls-csd__results">
		<div class="sls-csd__wrap">
			<p class="sls-csd__eyebrow" data-reveal="up"><?php esc_html_e( 'The outcome', 'smart-leading-net' ); ?></p>
			<h2><?php echo esc_html( $d['results_title'] ? $d['results_title'] : __( 'Key results', 'smart-leading-net' ) ); ?></h2>
			<?php $stat_count = count( $d['results'] ); // 6 or 9 cards read better in rows of 3 than 4. ?>
			<div data-reveal-group class="sls-csd__stats sls-csd__stats--<?php echo (int) ( $stat_count > 4 && 0 === $stat_count % 3 ? 3 : min( 4, $stat_count ) ); ?>">
				<?php foreach ( $d['results'] as $r ) : ?>
					<?php $is_total = '' === $r['before'] && '' !== $r['after']; $big = ( $is_total && '' === $r['change'] ) ? $r['after'] : $change( $r ); ?>
					<article class="sls-csd__stat" data-reveal="up">
						<?php if ( $big ) : ?>
							<p class="sls-csd__stat-big" data-count="<?php echo esc_attr( $big ); ?>"><?php echo esc_html( $big ); ?></p>
						<?php endif; ?>
						<h3><?php echo esc_html( $r['label'] ); ?></h3>
						<?php if ( ! $is_total && ( '' !== $r['before'] || '' !== $r['after'] ) ) : ?>
							<p class="sls-csd__stat-ba">
								<span><small>Before</small><?php echo esc_html( '' !== $r['before'] ? $r['before'] : '—' ); ?></span>
								<span class="sls-csd__arrow" aria-hidden="true">→</span>
								<span><small>After</small><strong><?php echo esc_html( '' !== $r['after'] ? $r['after'] : '—' ); ?></strong></span>
							</p>
						<?php endif; ?>
						<?php
						$src_logos = $r['source'] ? $split_source( $r['source'] ) : array();
						$src_text  = ( $r['source'] && ! $src_logos ) ? 'Source: ' . $r['source'] : '';
						?>
						<?php if ( $src_logos ) : ?>
							<span class="sls-csd__stat-src" aria-label="<?php echo esc_attr( 'Source: ' . implode( ', ', $src_logos ) ); ?>">
								<?php foreach ( $src_logos as $lname ) : ?><?php echo $logo_tile( $lname ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php endforeach; ?>
							</span>
						<?php endif; ?>
						<?php if ( $r['period'] || $src_text ) : ?>
							<p class="sls-csd__stat-meta"><?php echo esc_html( implode( ' · ', array_filter( array( $r['period'], $src_text ) ) ) ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
			<?php if ( $d['metric_groups'] ) : ?>
				<div class="sls-csd__areas" data-reveal-group>
					<?php foreach ( $d['metric_groups'] as $g ) : ?>
						<?php $lines = array_filter( array_map( 'trim', preg_split( '/\R/', (string) $g['items'] ) ) ); ?>
						<article class="sls-csd__area" data-reveal="up">
							<header>
								<span class="sls-csd__area-icon"><?php echo sln_case_study_icon( $g['icon'], 'tracking' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<h3><?php echo esc_html( $g['title'] ); ?></h3>
							</header>
							<?php if ( $lines ) : ?>
								<ul>
									<?php foreach ( $lines as $line ) : ?>
										<?php $parts = array_map( 'trim', explode( ':', $line, 2 ) ); ?>
										<li>
											<?php if ( 2 === count( $parts ) && '' !== $parts[1] ) : ?>
												<span><?php echo esc_html( $parts[0] ); ?></span><strong><?php echo esc_html( $parts[1] ); ?></strong>
											<?php else : ?>
												<span><?php echo esc_html( $line ); ?></span>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( $sources ) : ?>
				<div class="sls-csd__sources" data-reveal="up">
					<span class="sls-csd__sources-label"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 2 4 5v6c0 5 3.4 9.7 8 11 4.6-1.3 8-6 8-11V5l-8-3Zm-1.2 14.2-3.5-3.5 1.4-1.4 2.1 2.1 4.6-4.6 1.4 1.4-6 6Z"/></svg><?php esc_html_e( 'Real data, no estimates. Every number comes from:', 'smart-leading-net' ); ?></span>
					<ul>
						<?php foreach ( $sources as $src ) : ?>
							<?php $tile = $logo_tile( $src ); ?>
							<li<?php echo $tile ? ' class="has-logo"' : ''; ?>><?php echo $tile ? $tile : esc_html( $src ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
			<?php if ( $d['results_note'] ) : ?>
				<p class="sls-csd__note" data-reveal="up"><?php echo esc_html( $d['results_note'] ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php
	if ( $is_web ) :
		get_template_part(
			'template-parts/case-study/web-body',
			null,
			array(
				'd'         => $d,
				'paras'     => $paras,
				'logo_tile' => $logo_tile,
			)
		);
	elseif ( $d['about'] || $d['challenge'] || $d['goals'] || $d['scope'] || $d['approach'] || $d['milestones'] || $d['evidence'] || $d['takeaways'] || $d['keywords'] || $d['next_intro'] || $d['next_steps'] || $d['quote'] ) : ?>
	<div class="sls-csd__body">
		<div class="sls-csd__wrap sls-csd__layout">
			<article class="sls-csd__story">

				<?php if ( $d['about'] ) : ?>
				<section id="about" class="sls-csd__block" data-reveal="up">
					<p class="sls-csd__eyebrow"><?php printf( "%02d", ++$sec ); ?></p>
					<h2><?php esc_html_e( 'About the client', 'smart-leading-net' ); ?></h2>
					<?php echo $paras( $d['about'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</section>
				<?php endif; ?>

				<?php if ( $d['scope'] ) : ?>
				<section id="scope" class="sls-csd__block" data-reveal="up">
					<p class="sls-csd__eyebrow"><?php printf( '%02d', ++$sec ); ?></p>
					<h2><?php esc_html_e( 'Project scope', 'smart-leading-net' ); ?></h2>
					<div class="sls-csd__scope" data-reveal-group>
						<?php foreach ( $d['scope'] as $i => $item ) : ?>
							<article class="sls-csd__scope-item" data-reveal="up">
								<span class="sls-csd__scope-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
								<h3><?php echo esc_html( $item['title'] ); ?></h3>
								<?php if ( $item['text'] ) : ?><p><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				</section>
				<?php endif; ?>

				<?php if ( $d['challenge'] ) : ?>
				<section id="challenge" class="sls-csd__block" data-reveal="up">
					<p class="sls-csd__eyebrow"><?php printf( "%02d", ++$sec ); ?></p>
					<h2><?php esc_html_e( 'The challenge', 'smart-leading-net' ); ?></h2>
					<?php echo $paras( $d['challenge'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php if ( $d['challenge_img'] ) : ?>
						<figure class="sls-csd__figure">
							<?php echo sln_cs_screenshot( $d['challenge_img'], get_the_title() . ' before SLS', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<figcaption><?php esc_html_e( 'Starting point', 'smart-leading-net' ); ?></figcaption>
						</figure>
					<?php endif; ?>
				</section>
				<?php endif; ?>

				<?php if ( $d['goals'] ) : ?>
				<section id="goals" class="sls-csd__block" data-reveal="up">
					<p class="sls-csd__eyebrow"><?php printf( "%02d", ++$sec ); ?></p>
					<h2><?php esc_html_e( 'Goals', 'smart-leading-net' ); ?></h2>
					<ul class="sls-csd__goals" data-reveal-group>
						<?php foreach ( $d['goals'] as $goal ) : ?>
							<li data-reveal="left"><?php echo esc_html( $goal ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>
				<?php endif; ?>

				<?php if ( $d['approach'] ) : ?>
				<section id="approach" class="sls-csd__block sls-csd__block--process">
					<p class="sls-csd__eyebrow" data-reveal="up"><?php printf( '%02d', ++$sec ); ?></p>
					<h2 data-reveal="up"><?php esc_html_e( 'How we did it', 'smart-leading-net' ); ?></h2>
					<?php
					$step_count = count( $d['approach'] );
					$shot_count = count( array_filter( wp_list_pluck( $d['approach'], 'image' ) ) );
					if ( $shot_count && $shot_count === $step_count ) {
						/* translators: %d: number of steps. */
						$process_intro = sprintf( _n( 'The work, step by step, with a screenshot from the project.', 'The work in %d steps, each with a screenshot from the project.', $step_count, 'smart-leading-net' ), $step_count );
					} elseif ( $shot_count ) {
						/* translators: %d: number of steps. */
						$process_intro = sprintf( _n( 'The work, step by step, with screenshots from the project.', 'The work in %d steps, with screenshots from the project.', $step_count, 'smart-leading-net' ), $step_count );
					} else {
						/* translators: %d: number of steps. */
						$process_intro = sprintf( _n( 'The work, step by step.', 'The work in %d steps.', $step_count, 'smart-leading-net' ), $step_count );
					}
					?>
					<p class="sls-csd__process-intro" data-reveal="up"><?php echo esc_html( $process_intro ); ?></p>
					<div class="sls-csd__process-wrap">
					<span class="sls-csd__process-rail" aria-hidden="true"><span class="sls-csd__process-fill"></span></span>
					<ol class="sls-csd__process">
						<?php foreach ( $d['approach'] as $i => $step ) : ?>
							<?php $has_shot = ! empty( $step['image'] ); ?>
							<li class="sls-csd__pstep<?php echo $has_shot ? ' has-shot' : ''; ?><?php echo $i % 2 ? ' is-flipped' : ''; ?>">
								<span class="sls-csd__pstep-icon"><?php echo sln_case_study_icon( isset( $step['icon'] ) ? $step['icon'] : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<div class="sls-csd__pstep-card" data-reveal="up">
									<div class="sls-csd__pstep-copy">
										<p class="sls-csd__pstep-num"><?php printf( esc_html__( 'Step %02d', 'smart-leading-net' ), (int) $i + 1 ); ?></p>
										<h3><?php echo esc_html( $step['title'] ); ?></h3>
										<?php if ( $step['text'] ) : ?><?php echo $paras( $step['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php endif; ?>
									</div>
									<?php if ( $has_shot ) : ?>
										<figure class="sls-csd__pstep-shot">
											<span class="sls-csd__zoomable">
												<?php echo sln_cs_screenshot( $step['image'], $step['caption'] ? $step['caption'] : $step['title'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
												<span class="sls-csd__zoom-hint" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.8-4.8M10.5 8v5M8 10.5h5"/></svg><?php esc_html_e( 'Enlarge', 'smart-leading-net' ); ?></span>
											</span>
											<?php if ( $step['caption'] ) : ?><figcaption><?php echo esc_html( $step['caption'] ); ?></figcaption><?php endif; ?>
										</figure>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
					</div>
				</section>
				<?php endif; ?>

				<?php if ( $d['keywords'] ) : ?>
				<?php
				// Position text -> int, or null when not ranking.
				$kw_pos = static function ( $v ) {
					$v = trim( (string) $v );
					if ( '' === $v || ! preg_match( '/^#?\s*(\d+)$/', $v, $m ) ) {
						return null;
					}
					$n = (int) $m[1];
					return ( $n >= 1 && $n <= 100 ) ? $n : null;
				};
				// Bar length on a log scale so moves inside page 1 stay visible.
				$kw_bar = static function ( $pos ) {
					return null === $pos ? 3 : max( 4, round( 100 - log( $pos ) / log( 101 ) * 96 ) );
				};
				$kw_rows  = array();
				$kw_top3  = 0;
				$kw_page1 = 0;
				$kw_up    = 0;
				$kw_one   = 0;
				$kw_base  = false; // True once any row has an earlier position (or "NR").
				foreach ( $d['keywords'] as $kw ) {
					$kw   = wp_parse_args( $kw, array( 'note' => '' ) );
					$b    = $kw_pos( $kw['before'] );
					$a    = $kw_pos( $kw['after'] );
					$known = '' !== trim( (string) $kw['before'] );
					$kw_base = $kw_base || $known;
					if ( 1 === $a ) {
						++$kw_one;
					}
					$tier = null === $a ? 'out' : ( $a <= 3 ? 'top' : ( $a <= 10 ? 'page1' : 'rest' ) );
					if ( null !== $a && $a <= 3 ) {
						++$kw_top3;
					}
					if ( null !== $a && $a <= 10 ) {
						++$kw_page1;
					}
					if ( $known && null !== $a && ( null === $b || $a < $b ) ) {
						++$kw_up;
					}
					$kw_rows[] = array( $kw, $b, $a, $tier, $known );
				}
				$kw_logos = $d['kw_source'] ? $split_source( $d['kw_source'] ) : array();
				?>
				<section id="keywords" class="sls-csd__block sls-csd__kw" data-reveal="up">
					<p class="sls-csd__eyebrow"><?php printf( '%02d', ++$sec ); ?></p>
					<h2><?php esc_html_e( 'Keyword rankings', 'smart-leading-net' ); ?></h2>
					<?php if ( $d['kw_intro'] ) : ?><?php echo $paras( $d['kw_intro'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php endif; ?>

					<div class="sls-csd__kw-summary" data-reveal-group>
						<div class="sls-csd__kw-stat sls-csd__kw-stat--top" data-reveal="up"><strong data-count="<?php echo (int) $kw_top3; ?>"><?php echo (int) $kw_top3; ?></strong><span><?php esc_html_e( 'in Google’s top 3', 'smart-leading-net' ); ?></span></div>
						<div class="sls-csd__kw-stat sls-csd__kw-stat--page1" data-reveal="up"><strong data-count="<?php echo (int) $kw_page1; ?>"><?php echo (int) $kw_page1; ?></strong><span><?php esc_html_e( 'on page 1', 'smart-leading-net' ); ?></span></div>
						<?php if ( $kw_base ) : ?>
						<div class="sls-csd__kw-stat sls-csd__kw-stat--up" data-reveal="up"><strong data-count="<?php echo (int) $kw_up; ?>"><?php echo (int) $kw_up; ?></strong><span><?php esc_html_e( 'moved up', 'smart-leading-net' ); ?></span></div>
						<?php else : ?>
						<div class="sls-csd__kw-stat sls-csd__kw-stat--up" data-reveal="up"><strong data-count="<?php echo (int) $kw_one; ?>"><?php echo (int) $kw_one; ?></strong><span><?php esc_html_e( 'at position #1', 'smart-leading-net' ); ?></span></div>
						<?php endif; ?>
						<p class="sls-csd__kw-of"><?php echo esc_html( sprintf( _n( 'of %d primary keyword', 'of %d primary keywords', count( $kw_rows ), 'smart-leading-net' ), count( $kw_rows ) ) ); ?></p>
					</div>

					<div class="sls-csd__kw-filters" role="group" aria-label="<?php esc_attr_e( 'Filter keywords', 'smart-leading-net' ); ?>">
						<button type="button" class="is-active" aria-pressed="true" data-kw-filter="all"><?php esc_html_e( 'All', 'smart-leading-net' ); ?> <span><?php echo count( $kw_rows ); ?></span></button>
						<?php if ( $kw_top3 ) : ?><button type="button" aria-pressed="false" data-kw-filter="top"><?php esc_html_e( 'Top 3', 'smart-leading-net' ); ?> <span><?php echo (int) $kw_top3; ?></span></button><?php endif; ?>
						<?php if ( $kw_page1 > $kw_top3 ) : ?><button type="button" aria-pressed="false" data-kw-filter="page1"><?php esc_html_e( 'Page 1', 'smart-leading-net' ); ?> <span><?php echo (int) $kw_page1; ?></span></button><?php endif; ?>
					</div>

					<ol class="sls-csd__kw-list" data-reveal-group>
						<?php foreach ( $kw_rows as $row ) : ?>
							<?php
							list( $kw, $b, $a, $tier, $known ) = $row;
							if ( null === $a || ! $known ) {
								$move = '';
							} elseif ( null === $b ) {
								$move = 'new';
							} else {
								$move = $b - $a;
							}
							?>
							<li class="sls-csd__kw-row sls-csd__kw-row--<?php echo esc_attr( $tier ); ?>" data-reveal="up" data-kw-tier="<?php echo esc_attr( $tier ); ?>" style="--from:<?php echo (int) $kw_bar( $b ); ?>%;--to:<?php echo (int) $kw_bar( $a ); ?>%">
								<span class="sls-csd__kw-rank" aria-label="<?php echo esc_attr( null === $a ? __( 'Not ranking', 'smart-leading-net' ) : sprintf( __( 'Position %d', 'smart-leading-net' ), $a ) ); ?>">
									<?php if ( null === $a ) : ?>–<?php else : ?><small>#</small><?php echo (int) $a; ?><?php endif; ?>
								</span>
								<div class="sls-csd__kw-main">
									<p class="sls-csd__kw-term"><?php echo sln_case_study_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $kw['keyword'] ); ?></span></p>
									<span class="sls-csd__kw-bar" aria-hidden="true"><i></i></span>
									<p class="sls-csd__kw-meta">
										<?php if ( $known ) : ?><span><?php echo null === $b ? esc_html__( 'Was not ranking', 'smart-leading-net' ) : esc_html( sprintf( __( 'Was #%d', 'smart-leading-net' ), $b ) ); ?></span><?php endif; ?>
										<?php if ( $kw['note'] ) : ?><span><?php echo esc_html( $kw['note'] ); ?></span><?php endif; ?>
										<?php if ( $kw['volume'] ) : ?><span><?php echo esc_html( sprintf( __( '%s searches / mo', 'smart-leading-net' ), $kw['volume'] ) ); ?></span><?php endif; ?>
									</p>
								</div>
								<?php if ( 'new' === $move ) : ?>
									<span class="sls-csd__kw-move is-new"><?php esc_html_e( 'New', 'smart-leading-net' ); ?></span>
								<?php elseif ( '' !== $move && $move > 0 ) : ?>
									<span class="sls-csd__kw-move is-up" aria-label="<?php echo esc_attr( sprintf( __( 'Up %d positions', 'smart-leading-net' ), $move ) ); ?>"><svg viewBox="0 0 12 12" width="10" height="10" aria-hidden="true"><path fill="currentColor" d="M6 1.5 11 9H1z"/></svg><?php echo (int) $move; ?></span>
								<?php elseif ( '' !== $move && $move < 0 ) : ?>
									<span class="sls-csd__kw-move is-down" aria-label="<?php echo esc_attr( sprintf( __( 'Down %d positions', 'smart-leading-net' ), abs( $move ) ) ); ?>"><svg viewBox="0 0 12 12" width="10" height="10" aria-hidden="true"><path fill="currentColor" d="M6 10.5 1 3h10z"/></svg><?php echo (int) abs( $move ); ?></span>
								<?php elseif ( 0 === $move ) : ?>
									<span class="sls-csd__kw-move is-same"><?php esc_html_e( 'Held', 'smart-leading-net' ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ol>
					<p class="sls-csd__kw-empty" hidden><?php esc_html_e( 'No keywords in this group yet.', 'smart-leading-net' ); ?></p>

					<?php if ( $d['kw_source'] || $d['kw_date'] ) : ?>
						<p class="sls-csd__kw-source">
							<?php if ( $kw_logos ) : ?>
								<span class="sls-csd__kw-logos" aria-label="<?php echo esc_attr( 'Source: ' . implode( ', ', $kw_logos ) ); ?>"><?php foreach ( $kw_logos as $lname ) : ?><?php echo $logo_tile( $lname ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php endforeach; ?></span>
							<?php elseif ( $d['kw_source'] ) : ?>
								<span><?php echo esc_html( 'Source: ' . $d['kw_source'] ); ?></span>
							<?php endif; ?>
							<?php if ( $d['kw_date'] ) : ?><span><?php echo esc_html( $d['kw_date'] ); ?></span><?php endif; ?>
						</p>
					<?php endif; ?>
				</section>
				<?php endif; ?>

				<?php if ( $d['evidence'] ) : ?>
				<section id="evidence" class="sls-csd__block">
					<p class="sls-csd__eyebrow"><?php printf( "%02d", ++$sec ); ?></p>
					<h2><?php esc_html_e( 'Results & evidence', 'smart-leading-net' ); ?></h2>
					<?php
					// Ranking proofs ("#1 for …") sit together in a 2-column grid.
					$ev_list = array_values( $d['evidence'] );
					$ev_rank = static function ( $e ) {
						return (bool) preg_match( '/^#\d/', trim( (string) $e['title'] ) );
					};
					?>
					<?php foreach ( $ev_list as $ev_i => $ev ) : ?>
						<?php
						$is_rank   = $ev_rank( $ev );
						$prev_rank = $ev_i > 0 && $ev_rank( $ev_list[ $ev_i - 1 ] );
						$next_rank = isset( $ev_list[ $ev_i + 1 ] ) && $ev_rank( $ev_list[ $ev_i + 1 ] );
						?>
						<?php if ( $is_rank && ! $prev_rank ) : ?><div class="sls-csd__ev-grid"><?php endif; ?>
						<figure class="sls-csd__evidence<?php echo $is_rank ? ' sls-csd__evidence--rank' : ''; ?>" data-reveal="zoom">
							<?php if ( $ev['title'] ) : ?><h3><?php echo esc_html( $ev['title'] ); ?></h3><?php endif; ?>
							<?php if ( $ev['before'] && $ev['after'] ) : ?>
								<?php
								$ev_meta = wp_get_attachment_metadata( $ev['after'] );
								$ev_tall = ! empty( $ev_meta['width'] ) && ! empty( $ev_meta['height'] ) && $ev_meta['height'] > 2 * $ev_meta['width'];
								?>
								<div class="sls-csd__compare<?php echo $ev_tall ? ' sls-csd__compare--tall' : ''; ?>">
									<div><span class="sls-csd__badge">Before</span><?php echo sln_cs_screenshot( $ev['before'], 'Before: ' . $ev['title'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
									<div><span class="sls-csd__badge sls-csd__badge--after">After</span><?php echo sln_cs_screenshot( $ev['after'], 'After: ' . $ev['title'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
								</div>
							<?php elseif ( $ev['after'] || $ev['before'] ) : ?>
								<?php $one = $ev['after'] ? $ev['after'] : $ev['before']; ?>
								<div class="sls-csd__shot"><?php echo sln_cs_screenshot( $one, $ev['title'], true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<?php endif; ?>
							<?php if ( $ev['text'] ) : ?><figcaption><?php echo esc_html( $ev['text'] ); ?></figcaption><?php endif; ?>
						</figure>
						<?php if ( $is_rank && ! $next_rank ) : ?></div><?php endif; ?>
					<?php endforeach; ?>
				</section>
				<?php endif; ?>

				<?php if ( $d['milestones'] ) : ?>
				<section id="journey" class="sls-csd__block" data-reveal="up">
					<p class="sls-csd__eyebrow"><?php printf( '%02d', ++$sec ); ?></p>
					<h2><?php esc_html_e( 'The journey', 'smart-leading-net' ); ?></h2>
					<ol class="sls-csd__journey" data-reveal-group>
						<?php foreach ( $d['milestones'] as $m ) : ?>
							<li class="sls-csd__milestone<?php echo $m['image'] ? ' has-image' : ''; ?>" data-reveal="up">
								<span class="sls-csd__milestone-dot" aria-hidden="true"></span>
								<div class="sls-csd__milestone-card">
									<?php if ( $m['label'] ) : ?><p class="sls-csd__milestone-when"><?php echo esc_html( $m['label'] ); ?></p><?php endif; ?>
									<div class="sls-csd__milestone-body">
										<div>
											<?php if ( $m['title'] ) : ?><h3><?php echo esc_html( $m['title'] ); ?></h3><?php endif; ?>
											<?php if ( $m['text'] ) : ?><?php echo $paras( $m['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php endif; ?>
										</div>
										<?php if ( $m['image'] ) : ?>
											<span class="sls-csd__milestone-img"><?php echo wp_get_attachment_image( $m['image'], 'medium', false, array( 'alt' => esc_attr( $m['title'] ) ) ); ?></span>
										<?php endif; ?>
									</div>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				</section>
				<?php endif; ?>

				<?php if ( $d['takeaways'] ) : ?>
				<section id="takeaways" class="sls-csd__block" data-reveal="up">
					<p class="sls-csd__eyebrow"><?php printf( '%02d', ++$sec ); ?></p>
					<h2><?php esc_html_e( 'Key takeaways', 'smart-leading-net' ); ?></h2>
					<ul class="sls-csd__takeaways" data-reveal-group>
						<?php foreach ( $d['takeaways'] as $t ) : ?>
							<li data-reveal="up">
								<span class="sls-csd__takeaway-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20"><path fill="currentColor" d="M9 21h6v-1H9v1Zm3-19a7 7 0 0 0-4 12.7V17a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-2.3A7 7 0 0 0 12 2Z"/></svg></span>
								<div>
									<h3><?php echo esc_html( $t['title'] ); ?></h3>
									<?php if ( $t['text'] ) : ?><p><?php echo esc_html( $t['text'] ); ?></p><?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
				<?php endif; ?>

				<?php if ( $d['next_intro'] || $d['next_steps'] ) : ?>
				<section id="next" class="sls-csd__block" data-reveal="up">
					<p class="sls-csd__eyebrow"><?php printf( '%02d', ++$sec ); ?></p>
					<h2><?php esc_html_e( "What's next", 'smart-leading-net' ); ?></h2>
					<?php if ( $d['next_intro'] ) : ?><?php echo $paras( $d['next_intro'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php endif; ?>
					<?php if ( $d['next_steps'] ) : ?>
						<ol class="sls-csd__next" data-reveal-group>
							<?php foreach ( $d['next_steps'] as $n ) : ?>
								<li data-reveal="up">
									<span class="sls-csd__next-icon" aria-hidden="true"><?php echo sln_case_study_icon( 'rocket' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
									<div>
										<h3><?php echo esc_html( $n['title'] ); ?></h3>
										<?php if ( $n['text'] ) : ?><p><?php echo esc_html( $n['text'] ); ?></p><?php endif; ?>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>
				</section>
				<?php endif; ?>

				<?php if ( $d['quote'] ) : ?>
				<blockquote class="sls-csd__quote" data-reveal="up">
					<p><?php echo esc_html( $d['quote'] ); ?></p>
					<?php if ( $d['quote_name'] ) : ?>
						<footer><strong><?php echo esc_html( $d['quote_name'] ); ?></strong><?php if ( $d['quote_role'] ) : ?><span><?php echo esc_html( $d['quote_role'] ); ?></span><?php endif; ?></footer>
					<?php endif; ?>
				</blockquote>
				<?php endif; ?>
			</article>

			<aside class="sls-csd__aside">
				<div class="sls-csd__aside-inner">
					<?php if ( count( $toc ) > 1 ) : ?>
					<nav class="sls-csd__toc" aria-label="<?php esc_attr_e( 'On this page', 'smart-leading-net' ); ?>">
						<p><?php esc_html_e( 'On this page', 'smart-leading-net' ); ?></p>
						<ul>
							<?php foreach ( $toc as $id => $label ) : ?>
								<li><a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</nav>
					<?php endif; ?>
					<div class="sls-csd__mini-cta">
						<p><strong><?php esc_html_e( 'Have a similar goal?', 'smart-leading-net' ); ?></strong></p>
						<p><?php esc_html_e( 'Share your website and we will tell you where the leads are.', 'smart-leading-net' ); ?></p>
						<a class="sls-csd__btn" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $d['cta_label'] ); ?></a>
					</div>
				</div>
			</aside>
		</div>
	</div>
	<?php endif; ?>

	<?php
	if ( function_exists( 'sln_team_strip' ) ) {
		$sln_cs_dept = sln_team_dept_for_case_study( $d );
		sln_team_strip(
			array(
				'dept'  => $sln_cs_dept,
				'title' => $sln_cs_dept ? '' : __( 'Meet the team|behind results like these', 'smart-leading-net' ),
			)
		);
	}
	?>

	<?php if ( $related ) : ?>
	<section class="sls-csd__related">
		<div class="sls-csd__wrap">
			<div class="sls-csd__related-head">
				<h2><?php esc_html_e( 'More case studies', 'smart-leading-net' ); ?></h2>
				<a href="<?php echo esc_url( $hub_url ); ?>"><?php esc_html_e( 'View all projects', 'smart-leading-net' ); ?> →</a>
			</div>
			<div class="sls-csd__cards" data-reveal-group>
				<?php foreach ( $related as $rel ) : ?>
					<?php $rd = sln_get_case_study_data( $rel->ID ); ?>
					<a class="sls-csd__card" data-reveal="up" href="<?php echo esc_url( get_permalink( $rel ) ); ?>">
						<span class="sls-csd__card-logo">
							<?php if ( has_post_thumbnail( $rel ) ) : ?>
								<?php echo get_the_post_thumbnail( $rel, 'medium', array( 'alt' => '' ) ); ?>
							<?php else : ?>
								<strong><?php echo esc_html( get_the_title( $rel ) ); ?></strong>
							<?php endif; ?>
						</span>
						<span class="sls-csd__card-body">
							<?php if ( $rd['industry'] ) : ?><small><?php echo esc_html( $rd['industry'] ); ?></small><?php endif; ?>
							<strong><?php echo esc_html( get_the_title( $rel ) ); ?></strong>
							<?php if ( has_excerpt( $rel ) ) : ?><span><?php echo esc_html( get_the_excerpt( $rel ) ); ?></span><?php endif; ?>
							<em><?php esc_html_e( 'Read case study', 'smart-leading-net' ); ?> →</em>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<div class="sls-csd__sticky-cta" aria-hidden="true">
		<span><?php esc_html_e( 'Want results like these?', 'smart-leading-net' ); ?></span>
		<a class="sls-csd__btn" href="<?php echo esc_url( $cta_url ); ?>" tabindex="-1"><?php esc_html_e( 'Talk to us', 'smart-leading-net' ); ?></a>
	</div>

	<section class="sls-csd__cta">
		<div class="sls-csd__wrap">
			<div class="sls-csd__cta-box" data-reveal="up">
				<div>
					<h2><?php echo esc_html( $d['cta_title'] ); ?></h2>
					<?php if ( $d['cta_text'] ) : ?><p><?php echo esc_html( $d['cta_text'] ); ?></p><?php endif; ?>
				</div>
				<a class="sls-csd__btn sls-csd__btn--light" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $d['cta_label'] ); ?></a>
			</div>
		</div>
	</section>
</main>
	<?php
endwhile;

get_footer();

<?php
/**
 * Case study body for website design & development projects (type = web).
 *
 * Order follows how a business owner judges a web design agency:
 * see the change, understand the brief, see who it was built for,
 * then the structure, design, conversion features, phone view, build and proof.
 *
 * @package Smart_Leading_Net
 *
 * @var array $args {
 *     @type array    $d          Case study data.
 *     @type callable $paras      Plain text to paragraphs.
 *     @type callable $logo_tile  Platform name to logo tile HTML.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$d         = $args['d'];
$paras     = $args['paras'];
$logo_tile = $args['logo_tile'];
$title     = get_the_title();

/**
 * Lines of a textarea, trimmed, empty lines dropped.
 */
$lines = static function ( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $text ) ) ) );
};

/**
 * "Label: text" split (label may be empty).
 */
$pair = static function ( $line ) {
	$parts = array_map( 'trim', explode( ':', $line, 2 ) );
	return 2 === count( $parts ) && '' !== $parts[1] && strlen( $parts[0] ) < 60 ? $parts : array( '', $line );
};

$has_compare = $d['compare_before'] && $d['compare_after'];
$growth      = $d['web_related'] ? get_post( $d['web_related'] ) : null;
if ( $growth && ( SLN_CASE_STUDY_POST_TYPE !== $growth->post_type || 'publish' !== $growth->post_status ) ) {
	$growth = null;
}

// In-page navigation (only sections that render).
$nav = array_filter(
	array(
		'before-after' => $has_compare ? __( 'Before & after', 'smart-leading-net' ) : '',
		'brief'        => ( $d['challenge'] || $d['goals'] || $d['about'] ) ? __( 'The brief', 'smart-leading-net' ) : '',
		'people'       => $d['personas'] ? __( 'Who it’s for', 'smart-leading-net' ) : '',
		'structure'    => $d['sitemap'] ? __( 'Site structure', 'smart-leading-net' ) : '',
		'design'       => ( $d['palette'] || $d['fonts'] ) ? __( 'Design', 'smart-leading-net' ) : '',
		'convert'      => $d['features'] ? __( 'Built to convert', 'smart-leading-net' ) : '',
		'mobile'       => $d['mobile_shots'] ? __( 'On a phone', 'smart-leading-net' ) : '',
		'process'      => $d['approach'] ? __( 'How we built it', 'smart-leading-net' ) : '',
		'growth'       => $growth ? __( 'After launch', 'smart-leading-net' ) : '',
	)
);
$sec = 0;

// Google Fonts subset for the font specimens (only the glyphs shown).
if ( $d['fonts'] ) {
	$families = array();
	foreach ( $d['fonts'] as $f ) {
		if ( preg_match( '/^[A-Za-z0-9 ]{2,40}$/', $f['name'] ) ) {
			$families[] = 'family=' . str_replace( ' ', '+', $f['name'] ) . ':wght@400;700';
		}
	}
	if ( $families ) {
		$sample = rawurlencode( 'AaBbCcGgQq0123456789 Book a visit today' );
		echo '<link rel="stylesheet" href="' . esc_url( 'https://fonts.googleapis.com/css2?' . implode( '&', $families ) . '&display=swap&text=' . $sample ) . '">'; // phpcs:ignore WordPress.WP.EnqueuedResources
	}
}
?>
<div class="sls-csw">

	<?php if ( count( $nav ) > 2 ) : ?>
	<nav class="sls-csw__nav" aria-label="<?php esc_attr_e( 'On this page', 'smart-leading-net' ); ?>">
		<div class="sls-csd__wrap">
			<ul>
				<?php foreach ( $nav as $id => $label ) : ?>
					<li><a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</nav>
	<?php endif; ?>

	<?php if ( $has_compare ) : ?>
	<section id="before-after" class="sls-csw__sec sls-csw__sec--soft">
		<div class="sls-csd__wrap">
			<header class="sls-csw__head" data-reveal="up">
				<p class="sls-csd__eyebrow"><?php printf( '%02d · %s', ++$sec, esc_html__( 'Before & after', 'smart-leading-net' ) ); ?></p>
				<h2><?php esc_html_e( 'Drag to compare the old site with the new one', 'smart-leading-net' ); ?></h2>
			</header>
			<div class="sls-csw__compare-grid">
				<figure class="sls-csw__compare" data-reveal="zoom" style="--pos:50%">
					<div class="sls-csw__compare-stage">
						<?php echo wp_get_attachment_image( $d['compare_after'], 'full', false, array( 'class' => 'sls-csw__compare-after', 'alt' => esc_attr( sprintf( 'New %s homepage', $title ) ), 'sizes' => '(max-width: 1240px) 100vw, 820px' ) ); ?>
						<div class="sls-csw__compare-before" aria-hidden="true">
							<?php echo wp_get_attachment_image( $d['compare_before'], 'full', false, array( 'alt' => '', 'sizes' => '(max-width: 1240px) 100vw, 820px' ) ); ?>
						</div>
						<span class="sls-csw__compare-tag sls-csw__compare-tag--before"><?php esc_html_e( 'Before', 'smart-leading-net' ); ?></span>
						<span class="sls-csw__compare-tag sls-csw__compare-tag--after"><?php esc_html_e( 'After', 'smart-leading-net' ); ?></span>
						<span class="sls-csw__compare-handle" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6-6 6 6 6M15 6l6 6-6 6"/></svg></span>
						<input class="sls-csw__compare-range" type="range" min="0" max="100" value="50" aria-label="<?php esc_attr_e( 'Move to compare the old and new website', 'smart-leading-net' ); ?>">
					</div>
					<?php
					$cap_before = wp_get_attachment_caption( $d['compare_before'] );
					$cap_after  = wp_get_attachment_caption( $d['compare_after'] );
					?>
					<?php if ( $cap_before || $cap_after ) : ?>
						<figcaption><?php echo esc_html( implode( ' · ', array_filter( array( $cap_before, $cap_after ) ) ) ); ?></figcaption>
					<?php endif; ?>
				</figure>
				<?php $changes = $lines( $d['compare_note'] ); ?>
				<?php if ( $changes ) : ?>
					<div class="sls-csw__changes" data-reveal="up">
						<h3><?php esc_html_e( 'What changed', 'smart-leading-net' ); ?></h3>
						<ol data-reveal-group>
							<?php foreach ( $changes as $line ) : ?>
								<?php list( $label, $text ) = $pair( $line ); ?>
								<li data-reveal="up">
									<span class="sls-csw__tick" aria-hidden="true"><?php echo sln_case_study_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
									<p><?php if ( $label ) : ?><strong><?php echo esc_html( $label ); ?></strong> <?php endif; ?><?php echo esc_html( $text ); ?></p>
								</li>
							<?php endforeach; ?>
						</ol>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $d['challenge'] || $d['goals'] || $d['about'] ) : ?>
	<section id="brief" class="sls-csw__sec">
		<div class="sls-csd__wrap sls-csw__brief">
			<div class="sls-csw__brief-copy" data-reveal="up">
				<p class="sls-csd__eyebrow"><?php printf( '%02d · %s', ++$sec, esc_html__( 'The brief', 'smart-leading-net' ) ); ?></p>
				<h2><?php esc_html_e( 'Where the old website fell short', 'smart-leading-net' ); ?></h2>
				<?php if ( $d['about'] ) : ?><div class="sls-csw__about"><?php echo $paras( $d['about'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
				<?php if ( $d['challenge'] ) : ?><?php echo $paras( $d['challenge'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php endif; ?>
			</div>
			<?php if ( $d['goals'] ) : ?>
				<aside class="sls-csw__goals" data-reveal="right">
					<h3><span class="sls-csw__goals-icon" aria-hidden="true"><?php echo sln_case_study_icon( 'target' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php esc_html_e( 'What the new site had to do', 'smart-leading-net' ); ?></h3>
					<ol>
						<?php foreach ( $d['goals'] as $goal ) : ?>
							<li><?php echo esc_html( $goal ); ?></li>
						<?php endforeach; ?>
					</ol>
				</aside>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $d['personas'] ) : ?>
	<section id="people" class="sls-csw__sec sls-csw__sec--soft">
		<div class="sls-csd__wrap">
			<header class="sls-csw__head" data-reveal="up">
				<p class="sls-csd__eyebrow"><?php printf( '%02d · %s', ++$sec, esc_html__( 'Who it’s for', 'smart-leading-net' ) ); ?></p>
				<h2><?php esc_html_e( 'We designed every page for a real visitor', 'smart-leading-net' ); ?></h2>
				<?php if ( $d['persona_intro'] ) : ?><p class="sls-csw__intro"><?php echo esc_html( $d['persona_intro'] ); ?></p><?php endif; ?>
			</header>
			<div class="sls-csw__people" data-tabs data-reveal="up">
				<div class="sls-csw__people-list" role="tablist" aria-label="<?php esc_attr_e( 'Visitors the site was designed for', 'smart-leading-net' ); ?>">
					<?php foreach ( $d['personas'] as $i => $p ) : ?>
						<button type="button" role="tab" id="sls-csw-tab-<?php echo (int) $i; ?>" aria-controls="sls-csw-person-<?php echo (int) $i; ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>">
							<span class="sls-csw__person-icon" aria-hidden="true"><?php echo sln_case_study_icon( $p['icon'], 'users' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span><?php echo esc_html( $p['name'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
				<?php foreach ( $d['personas'] as $i => $p ) : ?>
					<article class="sls-csw__person" role="tabpanel" id="sls-csw-person-<?php echo (int) $i; ?>" aria-labelledby="sls-csw-tab-<?php echo (int) $i; ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
						<header>
							<span class="sls-csw__person-icon sls-csw__person-icon--lg" aria-hidden="true"><?php echo sln_case_study_icon( $p['icon'], 'users', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<div>
								<h3><?php echo esc_html( $p['name'] ); ?></h3>
								<?php if ( $p['moment'] ) : ?><p class="sls-csw__moment"><?php echo esc_html( $p['moment'] ); ?></p><?php endif; ?>
							</div>
						</header>
						<dl>
							<?php if ( $p['needs'] ) : ?>
								<div class="sls-csw__need"><dt><?php esc_html_e( 'Needs to see', 'smart-leading-net' ); ?></dt><dd><?php echo esc_html( $p['needs'] ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $p['worry'] ) : ?>
								<div class="sls-csw__worry"><dt><?php esc_html_e( 'Worries about', 'smart-leading-net' ); ?></dt><dd><?php echo esc_html( $p['worry'] ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $p['answer'] ) : ?>
								<div class="sls-csw__answer"><dt><?php esc_html_e( 'What we built for them', 'smart-leading-net' ); ?></dt><dd><?php echo esc_html( $p['answer'] ); ?></dd></div>
							<?php endif; ?>
						</dl>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $d['sitemap'] ) : ?>
		<?php
		$total = 0;
		foreach ( $d['sitemap'] as $branch ) {
			$total += (int) preg_replace( '/\D/', '', $branch['count'] );
		}
		$domain = $d['website'] ? preg_replace( '#^www\.#', '', (string) wp_parse_url( $d['website'], PHP_URL_HOST ) ) : $title;
		?>
	<section id="structure" class="sls-csw__sec">
		<div class="sls-csd__wrap">
			<header class="sls-csw__head" data-reveal="up">
				<p class="sls-csd__eyebrow"><?php printf( '%02d · %s', ++$sec, esc_html__( 'Site structure', 'smart-leading-net' ) ); ?></p>
				<h2><?php esc_html_e( 'A page for every question people search', 'smart-leading-net' ); ?></h2>
				<?php if ( $d['sitemap_intro'] ) : ?><p class="sls-csw__intro"><?php echo esc_html( $d['sitemap_intro'] ); ?></p><?php endif; ?>
			</header>
			<div class="sls-csw__tree">
				<div class="sls-csw__root" data-reveal="zoom">
					<span class="sls-csw__root-icon" aria-hidden="true"><?php echo sln_case_study_icon( 'website' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<strong><?php echo esc_html( $domain ); ?></strong>
					<?php if ( $total ) : ?><small><span data-count="<?php echo esc_attr( $total ); ?>"><?php echo esc_html( $total ); ?></span> <?php esc_html_e( 'pages in these sections', 'smart-leading-net' ); ?></small><?php endif; ?>
				</div>
				<div class="sls-csw__branches" data-reveal-group>
					<?php foreach ( $d['sitemap'] as $branch ) : ?>
						<?php $pages = $lines( $branch['pages'] ); ?>
						<article class="sls-csw__branch" data-reveal="up">
							<header>
								<span class="sls-csw__branch-icon" aria-hidden="true"><?php echo sln_case_study_icon( $branch['icon'], 'website' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<h3><?php echo esc_html( $branch['title'] ); ?></h3>
								<?php if ( '' !== $branch['count'] ) : ?><span class="sls-csw__count" data-count="<?php echo esc_attr( $branch['count'] ); ?>"><?php echo esc_html( $branch['count'] ); ?></span><?php endif; ?>
							</header>
							<?php if ( $branch['text'] ) : ?><p><?php echo esc_html( $branch['text'] ); ?></p><?php endif; ?>
							<?php if ( $pages ) : ?>
								<ul class="sls-csw__pages">
									<?php foreach ( $pages as $page ) : ?><li><?php echo esc_html( $page ); ?></li><?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $d['palette'] || $d['fonts'] ) : ?>
	<section id="design" class="sls-csw__sec sls-csw__sec--dark">
		<div class="sls-csd__wrap">
			<header class="sls-csw__head" data-reveal="up">
				<p class="sls-csd__eyebrow"><?php printf( '%02d · %s', ++$sec, esc_html__( 'Design system', 'smart-leading-net' ) ); ?></p>
				<h2><?php esc_html_e( 'Colours and type that build trust', 'smart-leading-net' ); ?></h2>
				<?php if ( $d['design_note'] ) : ?><div class="sls-csw__intro"><?php echo $paras( $d['design_note'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
			</header>
			<?php if ( $d['palette'] ) : ?>
				<ul class="sls-csw__swatches" data-reveal-group>
					<?php foreach ( $d['palette'] as $c ) : ?>
						<?php
						if ( ! $c['hex'] ) {
							continue;
						}
						?>
						<li data-reveal="up">
							<button type="button" class="sls-csw__swatch" style="--sw:<?php echo esc_attr( $c['hex'] ); ?>" data-copy="<?php echo esc_attr( $c['hex'] ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Copy %1$s %2$s', $c['name'], $c['hex'] ) ); ?>">
								<span class="sls-csw__swatch-chip" aria-hidden="true"></span>
								<span class="sls-csw__swatch-body">
									<strong><?php echo esc_html( $c['name'] ); ?></strong>
									<code><?php echo esc_html( strtoupper( $c['hex'] ) ); ?></code>
									<?php if ( $c['use'] ) : ?><small><?php echo esc_html( $c['use'] ); ?></small><?php endif; ?>
								</span>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $d['fonts'] ) : ?>
				<div class="sls-csw__fonts" data-reveal-group>
					<?php foreach ( $d['fonts'] as $f ) : ?>
						<article class="sls-csw__font" data-reveal="up" style="font-family:'<?php echo esc_attr( $f['name'] ); ?>',sans-serif">
							<span class="sls-csw__font-aa" aria-hidden="true">Aa</span>
							<div>
								<h3><?php echo esc_html( $f['name'] ); ?></h3>
								<?php if ( $f['role'] ) : ?><p><?php echo esc_html( $f['role'] ); ?></p><?php endif; ?>
								<span class="sls-csw__font-sample" aria-hidden="true">Book a visit today 0123456789</span>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $d['features'] ) : ?>
	<section id="convert" class="sls-csw__sec">
		<div class="sls-csd__wrap">
			<header class="sls-csw__head" data-reveal="up">
				<p class="sls-csd__eyebrow"><?php printf( '%02d · %s', ++$sec, esc_html__( 'Built to convert', 'smart-leading-net' ) ); ?></p>
				<h2><?php esc_html_e( 'Every page makes the next step easy', 'smart-leading-net' ); ?></h2>
			</header>
			<div class="sls-csw__features" data-reveal-group>
				<?php foreach ( $d['features'] as $f ) : ?>
					<article class="sls-csw__feature" data-reveal="up">
						<span class="sls-csw__feature-icon" aria-hidden="true"><?php echo sln_case_study_icon( $f['icon'], 'check', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<h3><?php echo esc_html( $f['title'] ); ?></h3>
						<?php if ( $f['text'] ) : ?><p><?php echo esc_html( $f['text'] ); ?></p><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $d['mobile_shots'] ) : ?>
	<section id="mobile" class="sls-csw__sec sls-csw__sec--soft">
		<div class="sls-csd__wrap">
			<header class="sls-csw__head" data-reveal="up">
				<p class="sls-csd__eyebrow"><?php printf( '%02d · %s', ++$sec, esc_html__( 'On a phone', 'smart-leading-net' ) ); ?></p>
				<h2><?php esc_html_e( 'Designed for the phone first', 'smart-leading-net' ); ?></h2>
				<?php if ( $d['mobile_intro'] ) : ?><p class="sls-csw__intro"><?php echo esc_html( $d['mobile_intro'] ); ?></p><?php endif; ?>
			</header>
			<div class="sls-csw__phones" data-reveal-group>
				<?php foreach ( $d['mobile_shots'] as $shot ) : ?>
					<?php
					if ( ! $shot['image'] ) {
						continue;
					}
					$full = wp_get_attachment_url( $shot['image'] );
					?>
					<figure class="sls-csw__phone-fig sls-csd__zoomable" data-reveal="up">
						<a class="sls-csw__phone" href="<?php echo esc_url( $full ); ?>">
							<?php echo wp_get_attachment_image( $shot['image'], 'full', false, array( 'alt' => esc_attr( $shot['caption'] ? $shot['caption'] : $title . ' on a phone' ) ) ); ?>
						</a>
						<?php if ( $shot['caption'] ) : ?><figcaption><?php echo esc_html( $shot['caption'] ); ?></figcaption><?php endif; ?>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $d['approach'] || $d['stack'] ) : ?>
	<section id="process" class="sls-csw__sec">
		<div class="sls-csd__wrap sls-csw__build">
			<div>
				<header class="sls-csw__head" data-reveal="up">
					<p class="sls-csd__eyebrow"><?php printf( '%02d · %s', ++$sec, esc_html__( 'How we built it', 'smart-leading-net' ) ); ?></p>
					<h2><?php esc_html_e( 'From research to launch', 'smart-leading-net' ); ?></h2>
				</header>
				<?php if ( $d['approach'] ) : ?>
					<ol class="sls-csw__steps" data-reveal-group>
						<?php foreach ( $d['approach'] as $i => $step ) : ?>
							<li data-reveal="up">
								<span class="sls-csw__step-num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
								<div>
									<h3><?php echo esc_html( $step['title'] ); ?></h3>
									<?php if ( $step['text'] ) : ?><?php echo $paras( $step['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>
			</div>
			<?php $tools = $lines( $d['stack'] ); ?>
			<?php if ( $tools ) : ?>
				<aside class="sls-csw__stack" data-reveal="right">
					<h3><span aria-hidden="true"><?php echo sln_case_study_icon( 'code' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php esc_html_e( 'Tools & tracking', 'smart-leading-net' ); ?></h3>
					<ul>
						<?php foreach ( $tools as $tool ) : ?>
							<?php
							list( $name, $what ) = $pair( $tool );
							$name                = $name ? $name : $what;
							$what                = $name === $what ? '' : $what;
							$tile                = $logo_tile( $name );
							?>
							<li>
								<?php echo $tile ? $tile : '<span class="sls-csw__stack-dot" aria-hidden="true"></span>'; // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<span><strong><?php echo esc_html( $name ); ?></strong><?php if ( $what ) : ?><small><?php echo esc_html( $what ); ?></small><?php endif; ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</aside>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $growth ) : ?>
		<?php
		$gd    = sln_get_case_study_data( $growth->ID );
		$gnums = array();
		foreach ( (array) $gd['results'] as $r ) {
			if ( '' !== $r['after'] && '' === $r['before'] ) {
				$gnums[] = $r;
			}
		}
		$gnums = array_slice( $gnums, 0, 2 );
		?>
	<section id="growth" class="sls-csw__sec sls-csw__sec--soft">
		<div class="sls-csd__wrap">
			<a class="sls-csw__growth" href="<?php echo esc_url( get_permalink( $growth ) ); ?>" data-reveal="up">
				<div>
					<p class="sls-csd__eyebrow"><?php printf( '%02d · %s', ++$sec, esc_html__( 'After launch', 'smart-leading-net' ) ); ?></p>
					<h2><?php esc_html_e( 'The new site became the base for search growth', 'smart-leading-net' ); ?></h2>
					<p><?php echo esc_html( $gd['headline'] ? $gd['headline'] : get_the_title( $growth ) ); ?></p>
					<span class="sls-csw__growth-link"><?php esc_html_e( 'Read the SEO & Local SEO case study', 'smart-leading-net' ); ?> <span aria-hidden="true">→</span></span>
				</div>
				<?php if ( $gnums ) : ?>
					<ul>
						<?php foreach ( $gnums as $r ) : ?>
							<li><strong data-count="<?php echo esc_attr( $r['after'] ); ?>"><?php echo esc_html( $r['after'] ); ?></strong><span><?php echo esc_html( $r['label'] ); ?></span><?php if ( $r['period'] ) : ?><small><?php echo esc_html( $r['period'] ); ?></small><?php endif; ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</a>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $d['takeaways'] || $d['quote'] ) : ?>
	<section id="takeaways" class="sls-csw__sec">
		<div class="sls-csd__wrap sls-csw__narrow">
			<?php if ( $d['takeaways'] ) : ?>
				<header class="sls-csw__head" data-reveal="up">
					<p class="sls-csd__eyebrow"><?php printf( '%02d · %s', ++$sec, esc_html__( 'Key takeaways', 'smart-leading-net' ) ); ?></p>
					<h2><?php esc_html_e( 'What you can take from this build', 'smart-leading-net' ); ?></h2>
				</header>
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
			<?php endif; ?>
			<?php if ( $d['quote'] ) : ?>
				<blockquote class="sls-csd__quote" data-reveal="up">
					<p><?php echo esc_html( $d['quote'] ); ?></p>
					<?php if ( $d['quote_name'] ) : ?>
						<footer><strong><?php echo esc_html( $d['quote_name'] ); ?></strong><?php if ( $d['quote_role'] ) : ?><span><?php echo esc_html( $d['quote_role'] ); ?></span><?php endif; ?></footer>
					<?php endif; ?>
				</blockquote>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>
</div>

<?php
/**
 * Template Name: Trust Page (Policies)
 *
 * Privacy Policy, Terms and other trust pages. Policy text comes from the
 * page content; see inc/legal-pages.php.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$def      = sln_legal_get_definition() ?? array();
	$key      = (string) ( $def['key'] ?? '' );
	$title    = get_the_title();
	$lede     = (string) ( $def['lede'] ?? '' );
	$icons    = (array) ( $def['icons'] ?? array() );
	$glance   = (array) ( $def['glance'] ?? array() );
	$updated  = ! empty( $def['updated'] ) ? strtotime( $def['updated'] ) : get_post_modified_time( 'U' );
	$content  = apply_filters( 'the_content', get_the_content() );
	$split    = sln_legal_split_sections( $content );
	$sections = $split['sections'];
	$minutes  = sln_legal_reading_minutes( $content );
	$related  = sln_legal_related_pages( $key );
	$contact  = function_exists( 'sln_get_contact_page_url' ) ? sln_get_contact_page_url() : home_url( '/contact-us/' );
	?>

<div class="sln-legal-page">
	<div class="sln-legal-progress" aria-hidden="true"><span class="sln-legal-progress__bar"></span></div>

	<section class="page-banner sln-legal-hero" aria-labelledby="sln-legal-title">
		<div class="page-banner__inner sls-container">
			<nav class="page-banner__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'smart-leading-net' ); ?>">
				<ol class="page-banner__breadcrumb-list">
					<li class="page-banner__breadcrumb-item">
						<a class="page-banner__breadcrumb-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'smart-leading-net' ); ?></a>
					</li>
					<li class="page-banner__breadcrumb-item" aria-current="page">
						<span class="page-banner__breadcrumb-sep" aria-hidden="true">&raquo;</span>
						<?php echo esc_html( $title ); ?>
					</li>
				</ol>
			</nav>

			<h1 id="sln-legal-title" class="page-banner__title"><?php echo esc_html( $title ); ?></h1>

			<?php if ( '' !== $lede ) : ?>
				<p class="sln-legal-hero__lede"><?php echo esc_html( $lede ); ?></p>
			<?php endif; ?>

			<ul class="sln-legal-hero__chips">
				<li class="sln-legal-chip">
					<?php echo sln_legal_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Last updated', 'smart-leading-net' ); ?> <time datetime="<?php echo esc_attr( gmdate( 'Y-m-d', $updated ) ); ?>"><?php echo esc_html( date_i18n( 'F j, Y', $updated ) ); ?></time></span>
				</li>
				<li class="sln-legal-chip">
					<?php echo sln_legal_icon( 'book' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span>
						<?php
						/* translators: %d: minutes */
						echo esc_html( sprintf( _n( '%d min read', '%d min read', $minutes, 'smart-leading-net' ), $minutes ) );
						?>
					</span>
				</li>
				<?php if ( $sections ) : ?>
					<li class="sln-legal-chip">
						<?php echo sln_legal_icon( 'list' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>
							<?php
							/* translators: %d: number of sections */
							echo esc_html( sprintf( _n( '%d section', '%d sections', count( $sections ), 'smart-leading-net' ), count( $sections ) ) );
							?>
						</span>
					</li>
				<?php endif; ?>
			</ul>
		</div>
	</section>

	<?php if ( $glance ) : ?>
		<section class="sln-legal-glance" aria-labelledby="sln-legal-glance-title">
			<div class="sls-container">
				<h2 id="sln-legal-glance-title" class="sln-legal-glance__title"><?php esc_html_e( 'At a glance', 'smart-leading-net' ); ?></h2>
				<ul class="sln-legal-glance__grid">
					<?php foreach ( $glance as $i => $card ) : ?>
						<li class="sln-legal-glance__card" data-reveal style="--i: <?php echo (int) $i; ?>">
							<span class="sln-legal-glance__icon"><?php echo sln_legal_icon( $card['icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3 class="sln-legal-glance__card-title"><?php echo esc_html( $card['title'] ?? '' ); ?></h3>
							<p class="sln-legal-glance__text"><?php echo esc_html( $card['text'] ?? '' ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<div class="sln-legal-body sls-container">
		<?php if ( $sections ) : ?>
			<aside class="sln-legal-toc" aria-label="<?php esc_attr_e( 'On this page', 'smart-leading-net' ); ?>">
				<details class="sln-legal-toc__box" open>
					<summary class="sln-legal-toc__head">
						<?php echo sln_legal_icon( 'list' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'On this page', 'smart-leading-net' ); ?></span>
						<?php echo sln_legal_icon( 'chevron', 'sln-legal-toc__chev' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</summary>
					<ol class="sln-legal-toc__list">
						<?php foreach ( $sections as $n => $section ) : ?>
							<li>
								<a class="sln-legal-toc__link" href="#<?php echo esc_attr( $section['id'] ); ?>">
									<span class="sln-legal-toc__num"><?php echo esc_html( str_pad( (string) ( $n + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
									<span class="sln-legal-toc__text"><?php echo esc_html( $section['title'] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ol>
				</details>
				<button type="button" class="sln-legal-toc__print" data-legal-print>
					<?php echo sln_legal_icon( 'printer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php esc_html_e( 'Print or save as PDF', 'smart-leading-net' ); ?></span>
				</button>
			</aside>
		<?php endif; ?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'sln-legal-article' ); ?>>
			<?php if ( '' !== trim( wp_strip_all_tags( $split['intro'] ) ) ) : ?>
				<div class="sln-legal-intro">
					<?php echo $split['intro']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content output. ?>
				</div>
			<?php endif; ?>

			<?php foreach ( $sections as $n => $section ) : ?>
				<section class="sln-legal-section" id="<?php echo esc_attr( $section['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $section['id'] ); ?>-title" data-reveal>
					<header class="sln-legal-section__head">
						<span class="sln-legal-section__icon"><?php echo sln_legal_icon( $icons[ $section['id'] ] ?? 'file-text' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="sln-legal-section__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $n + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<h2 id="<?php echo esc_attr( $section['id'] ); ?>-title" class="sln-legal-section__title"><?php echo esc_html( $section['title'] ); ?></h2>
						<a class="sln-legal-section__anchor" href="#<?php echo esc_attr( $section['id'] ); ?>" data-legal-copy aria-label="<?php echo esc_attr( sprintf( /* translators: %s: section title */ __( 'Copy link to %s', 'smart-leading-net' ), $section['title'] ) ); ?>">
							<?php echo sln_legal_icon( 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</header>
					<div class="sln-legal-section__body">
						<?php echo $section['body']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content output. ?>
					</div>
				</section>
			<?php endforeach; ?>

			<?php if ( ! $sections ) : ?>
				<div class="sln-legal-section__body"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>

			<section class="sln-legal-contact" aria-labelledby="sln-legal-contact-title" data-reveal>
				<div class="sln-legal-contact__text">
					<h2 id="sln-legal-contact-title" class="sln-legal-contact__title"><?php esc_html_e( 'Questions about this policy?', 'smart-leading-net' ); ?></h2>
					<p><?php esc_html_e( 'Talk to a real person at Smart Leading Solutions about your data or this page.', 'smart-leading-net' ); ?></p>
				</div>
				<ul class="sln-legal-contact__list">
					<li>
						<?php echo sln_legal_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<a href="mailto:business@smartleading.net">business@smartleading.net</a>
					</li>
					<li>
						<?php echo sln_legal_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<a href="tel:+15127647877">+1 512 764 7877</a>
					</li>
					<li>
						<?php echo sln_legal_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<a href="<?php echo esc_url( SLN_GOOGLE_MAPS_URL ); ?>" target="_blank" rel="noopener">Smart Leading Solutions LLC, 5900 Balcones Drive, Suite 58601, Austin, TX 78731, USA</a>
					</li>
				</ul>
				<a class="sln-legal-contact__btn" href="<?php echo esc_url( $contact ); ?>">
					<span><?php esc_html_e( 'Contact us', 'smart-leading-net' ); ?></span>
					<?php echo sln_legal_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</section>
		</article>
	</div>

	<?php if ( $related ) : ?>
		<section class="sln-legal-related" aria-labelledby="sln-legal-related-title">
			<div class="sls-container">
				<h2 id="sln-legal-related-title" class="sln-legal-related__title"><?php esc_html_e( 'Related policies', 'smart-leading-net' ); ?></h2>
				<ul class="sln-legal-related__grid">
					<?php foreach ( $related as $i => $page ) : ?>
						<li data-reveal style="--i: <?php echo (int) $i; ?>">
							<a class="sln-legal-related__card" href="<?php echo esc_url( $page['url'] ); ?>">
								<span class="sln-legal-related__icon"><?php echo sln_legal_icon( $page['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span class="sln-legal-related__name"><?php echo esc_html( $page['title'] ); ?></span>
								<span class="sln-legal-related__text"><?php echo esc_html( $page['text'] ); ?></span>
								<span class="sln-legal-related__go"><?php echo sln_legal_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<button type="button" class="sln-legal-top" data-legal-top aria-label="<?php esc_attr_e( 'Back to top', 'smart-leading-net' ); ?>" hidden>
		<?php echo sln_legal_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
</div>

	<?php
endwhile;

get_footer();

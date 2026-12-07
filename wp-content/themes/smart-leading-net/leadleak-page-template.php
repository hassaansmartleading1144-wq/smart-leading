<?php
/**
 * Template Name: LeadLeak Chrome Extension
 *
 * Copy and settings: inc/leadleak-page.php.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ll      = sln_ll_content();
$store   = SLN_LL_STORE_URL;
$audit   = home_url( '/contact-us/' );
$privacy = home_url( '/privacy-policy/#leadleak-chrome-extension' );
$new_tab = '<span class="screen-reader-text">' . esc_html__( '(opens in a new tab)', 'smart-leading-net' ) . '</span>';
?>

<div class="sln-ll-page">

	<!-- Hero -->
	<section class="sln-ll-hero" aria-labelledby="sln-ll-title">
		<div class="sln-ll-hero__glow" aria-hidden="true"></div>
		<div class="sls-container sln-ll-hero__inner">
			<div class="sln-ll-hero__copy">
				<nav class="sln-ll-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'smart-leading-net' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'smart-leading-net' ); ?></a>
					<span aria-hidden="true">&raquo;</span>
					<span aria-current="page"><?php esc_html_e( 'LeadLeak', 'smart-leading-net' ); ?></span>
				</nav>
				<p class="sln-ll-hero__eyebrow">
					<img src="<?php echo esc_url( sln_ll_img( 'leadleak-icon.webp' ) ); ?>" alt="" width="28" height="28">
					<span><?php echo esc_html( $ll['hero']['eyebrow'] ); ?></span>
				</p>
				<h1 id="sln-ll-title" class="sln-ll-hero__title"><?php echo esc_html( $ll['hero']['title'] ); ?></h1>
				<p class="sln-ll-hero__lede"><?php echo esc_html( $ll['hero']['lede'] ); ?></p>
				<div class="sln-ll-hero__actions">
					<a class="sln-ll-btn sln-ll-btn--primary" href="<?php echo esc_url( $store ); ?>" target="_blank" rel="noopener">
						<?php echo sln_ll_icon( 'download' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Add to Chrome, it’s free', 'smart-leading-net' ); ?></span>
						<?php echo $new_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<a class="sln-ll-btn sln-ll-btn--ghost" href="#sln-ll-video">
						<?php echo sln_ll_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Watch the demo', 'smart-leading-net' ); ?></span>
					</a>
				</div>
				<ul class="sln-ll-hero__chips">
					<?php foreach ( $ll['hero']['chips'] as $chip ) : ?>
						<li><?php echo sln_ll_icon( $chip[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $chip[1] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="sln-ll-hero__visual" aria-hidden="true">
				<img class="sln-ll-hero__popup sln-ll-hero__popup--back" src="<?php echo esc_url( sln_ll_img( 'popup-ai-visibility.webp' ) ); ?>" alt="" width="400" height="600" loading="eager">
				<img class="sln-ll-hero__popup sln-ll-hero__popup--front" src="<?php echo esc_url( sln_ll_img( 'popup-lead-leaks.webp' ) ); ?>" alt="" width="400" height="600" fetchpriority="high">
				<div class="sln-ll-hero__badge sln-ll-hero__badge--leads">
					<span class="sln-ll-dial" style="--value: 65; --tone: #c2550f;"><b data-count="65">65</b></span>
					<span><strong><?php esc_html_e( 'Lead Health', 'smart-leading-net' ); ?></strong><?php esc_html_e( 'Needs work', 'smart-leading-net' ); ?></span>
				</div>
				<div class="sln-ll-hero__badge sln-ll-hero__badge--ai">
					<span class="sln-ll-dial" style="--value: 89; --tone: #15803d;"><b data-count="89">89</b></span>
					<span><strong><?php esc_html_e( 'AI Visibility', 'smart-leading-net' ); ?></strong><?php esc_html_e( 'Strong', 'smart-leading-net' ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<!-- Video -->
	<section class="sln-ll-video sln-ll-section sln-ll-section--soft" id="sln-ll-video" aria-labelledby="sln-ll-video-title">
		<div class="sls-container">
			<header class="sln-ll-head" data-ll-reveal>
				<p class="sln-ll-kicker"><?php esc_html_e( 'See it in action', 'smart-leading-net' ); ?></p>
				<h2 id="sln-ll-video-title" class="sln-ll-h2"><?php esc_html_e( 'Watch LeadLeak scan a website', 'smart-leading-net' ); ?></h2>
			</header>
			<div class="sln-ll-player" data-ll-player data-video="<?php echo esc_attr( SLN_LL_VIDEO_ID ); ?>" data-ll-reveal>
				<button type="button" class="sln-ll-player__btn" aria-label="<?php esc_attr_e( 'Play the LeadLeak demo video', 'smart-leading-net' ); ?>">
					<img src="<?php echo esc_url( sln_ll_img( 'video-thumb.webp' ) ); ?>" alt="" width="1280" height="720" loading="lazy" decoding="async">
					<span class="sln-ll-player__play"><?php echo sln_ll_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
			</div>
		</div>
	</section>

	<!-- Two scores -->
	<section class="sln-ll-scores sln-ll-section" aria-labelledby="sln-ll-scores-title">
		<div class="sls-container">
			<header class="sln-ll-head" data-ll-reveal>
				<p class="sln-ll-kicker"><?php esc_html_e( 'Two scores, one click', 'smart-leading-net' ); ?></p>
				<h2 id="sln-ll-scores-title" class="sln-ll-h2"><?php esc_html_e( 'Find lost leads and AI blind spots on any page', 'smart-leading-net' ); ?></h2>
			</header>

			<div class="sln-ll-tabs" data-ll-tabs>
				<div class="sln-ll-tabs__list" role="tablist" aria-label="<?php esc_attr_e( 'LeadLeak scores', 'smart-leading-net' ); ?>">
					<?php foreach ( $ll['scores'] as $i => $score ) : ?>
						<button type="button" class="sln-ll-tabs__tab" role="tab" id="sln-ll-tab-<?php echo esc_attr( $score['key'] ); ?>" aria-controls="sln-ll-panel-<?php echo esc_attr( $score['key'] ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>">
							<span><?php echo esc_html( $score['tab'] ); ?></span>
							<b class="sln-ll-tabs__score sln-ll-tabs__score--<?php echo esc_attr( $score['key'] ); ?>"><?php echo (int) $score['score']; ?></b>
						</button>
					<?php endforeach; ?>
				</div>

				<?php foreach ( $ll['scores'] as $i => $score ) : ?>
					<div class="sln-ll-tabs__panel" role="tabpanel" id="sln-ll-panel-<?php echo esc_attr( $score['key'] ); ?>" aria-labelledby="sln-ll-tab-<?php echo esc_attr( $score['key'] ); ?>" <?php echo 0 === $i ? '' : 'hidden'; ?>>
						<div class="sln-ll-tabs__copy">
							<p class="sln-ll-kicker sln-ll-kicker--small"><?php echo esc_html( $score['kicker'] ); ?></p>
							<h3 class="sln-ll-h3"><?php echo esc_html( $score['title'] ); ?></h3>
							<p class="sln-ll-text"><?php echo esc_html( $score['text'] ); ?></p>
							<ul class="sln-ll-checks">
								<?php foreach ( $score['points'] as $n => $point ) : ?>
									<li style="--i: <?php echo (int) $n; ?>"><?php echo sln_ll_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $point ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						</div>
						<figure class="sln-ll-tabs__shot">
							<img src="<?php echo esc_url( sln_ll_img( $score['image'] ) ); ?>" alt="<?php echo esc_attr( $score['alt'] ); ?>" width="400" height="600" loading="lazy" decoding="async">
						</figure>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Leaks it catches -->
	<section class="sln-ll-leaks sln-ll-section sln-ll-section--soft" aria-labelledby="sln-ll-leaks-title">
		<div class="sls-container">
			<header class="sln-ll-head" data-ll-reveal>
				<p class="sln-ll-kicker"><?php esc_html_e( 'What it catches', 'smart-leading-net' ); ?></p>
				<h2 id="sln-ll-leaks-title" class="sln-ll-h2"><?php esc_html_e( '8 leaks that cost you enquiries', 'smart-leading-net' ); ?></h2>
				<p class="sln-ll-sub"><?php esc_html_e( 'Hover or tap a card to see what LeadLeak looks for.', 'smart-leading-net' ); ?></p>
			</header>
			<ul class="sln-ll-flip-grid">
				<?php foreach ( $ll['leaks'] as $i => $leak ) : ?>
					<li class="sln-ll-flip" data-ll-reveal style="--i: <?php echo (int) ( $i % 4 ); ?>">
						<button type="button" class="sln-ll-flip__inner" aria-pressed="false">
							<span class="sln-ll-flip__face sln-ll-flip__front">
								<span class="sln-ll-flip__icon"><?php echo sln_ll_icon( $leak[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span class="sln-ll-flip__title"><?php echo esc_html( $leak[1] ); ?></span>
								<span class="sln-ll-flip__hint" aria-hidden="true"><?php esc_html_e( 'What we check', 'smart-leading-net' ); ?> &rarr;</span>
							</span>
							<span class="sln-ll-flip__face sln-ll-flip__back">
								<span class="sln-ll-flip__back-title"><?php echo esc_html( $leak[1] ); ?></span>
								<span class="sln-ll-flip__text"><?php echo esc_html( $leak[2] ); ?></span>
							</span>
						</button>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<!-- Live conversion test -->
	<section class="sln-ll-live sln-ll-section" aria-labelledby="sln-ll-live-title">
		<div class="sls-container sln-ll-live__inner">
			<div class="sln-ll-live__copy">
				<header class="sln-ll-head sln-ll-head--left" data-ll-reveal>
					<p class="sln-ll-kicker"><?php esc_html_e( 'Live conversion test', 'smart-leading-net' ); ?></p>
					<h2 id="sln-ll-live-title" class="sln-ll-h2"><?php esc_html_e( 'Prove your conversions really fire', 'smart-leading-net' ); ?></h2>
				</header>
				<ol class="sln-ll-steps">
					<?php foreach ( $ll['live'] as $i => $step ) : ?>
						<li class="sln-ll-step" data-ll-reveal style="--i: <?php echo (int) $i; ?>">
							<span class="sln-ll-step__icon"><?php echo sln_ll_icon( $step[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="sln-ll-step__body">
								<strong><?php echo esc_html( $step[1] ); ?></strong>
								<span><?php echo esc_html( $step[2] ); ?></span>
							</span>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>

			<div class="sln-ll-console" data-ll-console aria-label="<?php esc_attr_e( 'Example live conversion test result', 'smart-leading-net' ); ?>" role="img">
				<div class="sln-ll-console__bar">
					<span></span><span></span><span></span>
					<b><?php esc_html_e( 'Live test · example', 'smart-leading-net' ); ?></b>
				</div>
				<div class="sln-ll-console__status">
					<span class="sln-ll-console__pulse"></span>
					<span data-ll-status><?php esc_html_e( 'Waiting for a test call or form…', 'smart-leading-net' ); ?></span>
				</div>
				<ul class="sln-ll-console__events">
					<li class="is-ok" style="--d: 0"><span class="sln-ll-console__mark"><?php echo sln_ll_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><b>GA4</b><code>generate_lead</code><em><?php esc_html_e( 'Fired', 'smart-leading-net' ); ?></em></li>
					<li class="is-ok" style="--d: 1"><span class="sln-ll-console__mark"><?php echo sln_ll_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><b>Google Ads</b><code>conversion</code><em><?php esc_html_e( 'Fired', 'smart-leading-net' ); ?></em></li>
					<li class="is-bad" style="--d: 2"><span class="sln-ll-console__mark"><?php echo sln_ll_icon( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><b>Meta Pixel</b><code>Lead</code><em><?php esc_html_e( 'Leak found', 'smart-leading-net' ); ?></em></li>
				</ul>
			</div>
		</div>
	</section>

	<!-- AI answer tracker -->
	<section class="sln-ll-tracker sln-ll-section sln-ll-section--soft" aria-labelledby="sln-ll-tracker-title">
		<div class="sls-container sln-ll-split">
			<figure class="sln-ll-split__media sln-ll-tracker__media" data-ll-reveal>
				<img src="<?php echo esc_url( sln_ll_img( 'popup-ai-answer.webp' ) ); ?>" alt="<?php esc_attr_e( 'LeadLeak AI answer tracker showing a site cited as source number 2 in a ChatGPT answer, with competitors and cited websites', 'smart-leading-net' ); ?>" width="400" height="600" loading="lazy" decoding="async">
				<span class="sln-ll-tracker__tag"><?php echo sln_ll_icon( 'award' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Cited as source #2', 'smart-leading-net' ); ?></span>
			</figure>
			<div class="sln-ll-split__copy">
				<header class="sln-ll-head sln-ll-head--left" data-ll-reveal>
					<p class="sln-ll-kicker"><?php esc_html_e( 'AI Answer Tracker', 'smart-leading-net' ); ?></p>
					<h2 id="sln-ll-tracker-title" class="sln-ll-h2"><?php esc_html_e( 'Is your brand in the AI answer?', 'smart-leading-net' ); ?></h2>
				</header>
				<p class="sln-ll-text"><?php esc_html_e( 'Open an AI chat assistant or an AI search result and click LeadLeak to see which websites were cited, whether your brand appears, and how you compare with competitors over time.', 'smart-leading-net' ); ?></p>
				<ul class="sln-ll-checks">
					<?php foreach ( $ll['tracker'] as $n => $point ) : ?>
						<li style="--i: <?php echo (int) $n; ?>"><?php echo sln_ll_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $point ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<!-- Report -->
	<section class="sln-ll-report sln-ll-section" aria-labelledby="sln-ll-report-title">
		<div class="sls-container">
			<header class="sln-ll-head" data-ll-reveal>
				<p class="sln-ll-kicker"><?php esc_html_e( 'Reports', 'smart-leading-net' ); ?></p>
				<h2 id="sln-ll-report-title" class="sln-ll-h2"><?php esc_html_e( 'Your top 5 fixes, ready to share', 'smart-leading-net' ); ?></h2>
				<p class="sln-ll-sub"><?php esc_html_e( 'Open a printable report with the top 5 fixes and every measurement, or copy a short summary to send to your team or developer.', 'smart-leading-net' ); ?></p>
			</header>
			<figure class="sln-ll-browser" data-ll-reveal>
				<div class="sln-ll-browser__bar" aria-hidden="true"><span></span><span></span><span></span><b><?php esc_html_e( 'Lead Leak & AI Visibility Report', 'smart-leading-net' ); ?></b></div>
				<div class="sln-ll-browser__view">
					<img src="<?php echo esc_url( sln_ll_img( 'full-report.webp' ) ); ?>" alt="<?php esc_attr_e( 'LeadLeak full report with Lead Health and AI Visibility scores and a list of the top 5 fixes', 'smart-leading-net' ); ?>" width="1280" height="800" loading="lazy" decoding="async">
				</div>
				<figcaption class="sln-ll-browser__chips">
					<span><?php echo sln_ll_icon( 'printer' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Save as PDF', 'smart-leading-net' ); ?></span>
					<span><?php echo sln_ll_icon( 'copy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Copy a summary', 'smart-leading-net' ); ?></span>
					<span><?php echo sln_ll_icon( 'list' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Every measurement', 'smart-leading-net' ); ?></span>
				</figcaption>
			</figure>
		</div>
	</section>

	<!-- Privacy -->
	<section class="sln-ll-privacy sln-ll-section sln-ll-section--soft" aria-labelledby="sln-ll-privacy-title">
		<div class="sls-container">
			<header class="sln-ll-head" data-ll-reveal>
				<p class="sln-ll-kicker"><?php esc_html_e( 'Private by design', 'smart-leading-net' ); ?></p>
				<h2 id="sln-ll-privacy-title" class="sln-ll-h2"><?php esc_html_e( 'Your scans never leave your browser', 'smart-leading-net' ); ?></h2>
			</header>
			<ul class="sln-ll-tiles">
				<?php foreach ( $ll['privacy'] as $i => $tile ) : ?>
					<li class="sln-ll-tile" data-ll-reveal style="--i: <?php echo (int) $i; ?>">
						<span class="sln-ll-tile__icon"><?php echo sln_ll_icon( $tile[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="sln-ll-tile__title"><?php echo esc_html( $tile[1] ); ?></h3>
						<p class="sln-ll-tile__text"><?php echo esc_html( $tile[2] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="sln-ll-privacy__link"><a href="<?php echo esc_url( $privacy ); ?>"><?php esc_html_e( 'Read the LeadLeak privacy policy', 'smart-leading-net' ); ?> &rarr;</a></p>
		</div>
	</section>

	<!-- FAQ -->
	<section class="sln-ll-faq sln-ll-section" aria-labelledby="sln-ll-faq-title">
		<div class="sls-container sln-ll-faq__inner">
			<header class="sln-ll-head sln-ll-head--left" data-ll-reveal>
				<p class="sln-ll-kicker"><?php esc_html_e( 'FAQ', 'smart-leading-net' ); ?></p>
				<h2 id="sln-ll-faq-title" class="sln-ll-h2"><?php esc_html_e( 'Questions about LeadLeak', 'smart-leading-net' ); ?></h2>
				<p class="sln-ll-sub"><?php esc_html_e( 'Something else? Email business@smartleading.net.', 'smart-leading-net' ); ?></p>
			</header>
			<div class="sln-ll-faq__list">
				<?php foreach ( $ll['faq'] as $i => $item ) : ?>
					<details class="sln-ll-faq__item" <?php echo 0 === $i ? 'open' : ''; ?>>
						<summary><span><?php echo esc_html( $item[0] ); ?></span><span class="sln-ll-faq__plus" aria-hidden="true"></span></summary>
						<p><?php echo esc_html( $item[1] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- CTA -->
	<section class="sln-ll-cta" aria-labelledby="sln-ll-cta-title">
		<div class="sls-container">
			<div class="sln-ll-cta__box" data-ll-reveal>
				<div class="sln-ll-cta__copy">
					<h2 id="sln-ll-cta-title" class="sln-ll-cta__title"><?php esc_html_e( 'Found leaks? We’ll help you fix them.', 'smart-leading-net' ); ?></h2>
					<p><?php esc_html_e( 'LeadLeak shows you the problems. Our team can fix the tracking, forms, speed and AI visibility issues for you.', 'smart-leading-net' ); ?></p>
				</div>
				<div class="sln-ll-cta__actions">
					<a class="sln-ll-btn sln-ll-btn--primary" href="<?php echo esc_url( $audit ); ?>"><span><?php esc_html_e( 'Get a free audit', 'smart-leading-net' ); ?></span><?php echo sln_ll_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<a class="sln-ll-btn sln-ll-btn--light" href="<?php echo esc_url( $store ); ?>" target="_blank" rel="noopener"><?php echo sln_ll_icon( 'download' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Add to Chrome', 'smart-leading-net' ); ?></span><?php echo $new_tab; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</div>
			</div>
		</div>
	</section>
</div>

<?php
get_footer();

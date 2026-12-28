<?php
/**
 * Main SEO page: hero and client logos.
 * Data: inc/seo-hub.php. Copy is the owner's, word for word.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logos = function_exists( 'sln_client_logos' ) ? sln_client_logos() : array();
$rows  = $logos ? array_chunk( $logos, (int) ceil( count( $logos ) / 2 ) ) : array();

?>

<section class="sh-hero" aria-labelledby="sh-hero-heading">
	<div class="sls-container sh-hero__grid">
		<div class="sh-hero__copy">
			<nav class="sh-crumbs" aria-label="Breadcrumb">
				<ol>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li aria-current="page">SEO Services</li>
				</ol>
			</nav>
			<h1 id="sh-hero-heading"><span class="sh-accent">SEO Services</span> Built for Visibility, Customers and Business Growth</h1>
			<p class="sh-hero__lede">Your business deserves to be found wherever customers search, research and make buying decisions.</p>
			<p>Smart Leading Solutions provides professional SEO services that connect search visibility, brand authority, website experience and customer acquisition. We help businesses improve their presence across Google, Google Maps and AI-powered search while building the digital infrastructure needed to support business growth.</p>
			<div class="sh-actions">
				<?php sln_seo_hub_button( 'Get Your Business Growth Audit', '#contact' ); ?>
				<a class="sh-btn sh-btn--ghost" href="#our-work">Explore Our Work</a>
			</div>
		</div>

		<div class="sh-finder" data-sh-finder aria-hidden="true">
			<div class="sh-finder__tabs">
				<span class="is-on">Google</span><span>Google Maps</span><span>AI search</span>
				<i></i>
			</div>
			<div class="sh-finder__bar"><?php echo sln_home_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><b data-sh-query>kitchen remodeling company</b></div>
			<div class="sh-finder__panes">
				<div class="sh-finder__pane is-on">
					<div class="sh-res sh-res--you"><small>yourbusiness.com</small><strong>Your Business: Kitchen Remodeling</strong><span>Services, projects and free estimates</span></div>
					<div class="sh-res"><em></em><em></em></div>
					<div class="sh-res"><em></em><em></em></div>
				</div>
				<div class="sh-finder__pane">
					<div class="sh-map"><span style="--x:22%;--y:34%"></span><span style="--x:76%;--y:26%"></span><span style="--x:66%;--y:72%"></span><span class="is-you" style="--x:46%;--y:52%"><?php echo sln_home_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></div>
					<div class="sh-res sh-res--you sh-res--row"><strong>Your Business</strong><span>Open now</span><b>Call</b></div>
				</div>
				<div class="sh-finder__pane">
					<div class="sh-ask">Who can remodel my kitchen?</div>
					<div class="sh-answer"><?php echo sln_home_icon( 'sparkle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><p>Here are companies to consider in your area:</p><strong>1. Your Business</strong><em></em><em></em></div>
				</div>
			</div>
			<p class="sh-finder__note">Example</p>
		</div>
	</div>
</section>

<section class="sh-trust" aria-labelledby="sh-trust-heading">
	<div class="sls-container">
		<div class="sh-head">
			<?php sln_seo_hub_heading( 'sh-trust-heading', 'Trusted by Businesses', 'Across Industries' ); ?>
		</div>
	</div>
	<?php if ( $rows ) : ?>
		<div class="home-trust__rows">
			<?php foreach ( $rows as $r => $row ) : ?>
				<div class="home-trust__row home-trust__row--<?php echo 0 === $r ? 'left' : 'right'; ?>">
					<div class="home-trust__track">
						<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
							<ul class="home-trust__set"<?php echo $copy ? ' aria-hidden="true"' : ''; ?>>
								<?php foreach ( $row as $logo ) : ?>
									<li class="home-trust__logo"><img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo $copy ? '' : esc_attr( $logo['alt'] ); ?>" loading="lazy" decoding="async"></li>
								<?php endforeach; ?>
							</ul>
						<?php endfor; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<div class="sls-container">
		<dl class="sh-stats">
			<div><dt>Agency credential</dt><dd><img src="<?php echo esc_url( SLN_THEME_URI . '/assets/images/partners/google-partner.webp' ); ?>" alt="Google Partner" width="316" height="70" loading="lazy" decoding="async"></dd></div>
			<div><dt>Helping businesses since</dt><dd>2018</dd></div>
			<div><dt>Projects completed</dt><dd>300+</dd></div>
			<div><dt>Brands and businesses</dt><dd>300+</dd></div>
		</dl>
	</div>
</section>

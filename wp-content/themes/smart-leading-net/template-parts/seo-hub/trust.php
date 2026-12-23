<?php
/**
 * Main SEO page: team, reasons, standards, reviews.
 * Data: inc/seo-hub.php. Copy is the owner's, word for word.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$why = array(
	array( 'We Start With Your Business', 'We study your customers, industry, competition and sales process before recommending a marketing strategy.' ),
	array( 'We Look Beyond Rankings', 'Search rankings matter, but we also focus on customer engagement, lead generation and conversion opportunities.' ),
	array( 'We Connect Marketing Channels', 'We combine search, content, advertising, branding and sales infrastructure rather than managing them as isolated activities.' ),
	array( 'We Prepare for New Search Experiences', 'Our approach considers traditional search engines, local search, AI discovery and emerging AI-assisted customer journeys.' ),
	array( 'We Focus on Evidence', 'Our recommendations are based on research, performance data and identified business opportunities.' ),
	array( 'We Believe in Transparent Management', 'We establish clear deliverables, communicate progress and explain the reasons behind our recommendations.' ),
);

$leads     = function_exists( 'sln_regional_leads' ) ? sln_regional_leads() : array();

// The SEO director comes first here, then the regional heads. Written here, not
// read from the team data, so this page doesn't depend on the hidden team pages.
array_unshift(
	$leads,
	array(
		'name'   => 'Ahmer Butt',
		'title'  => 'Director, SEO',
		'tint'   => '#eef0f4',
		'colour' => '#1f1f1f',
	)
);

$about     = get_page_by_path( 'about-us' );
$about_url = ( $about ? get_permalink( $about ) : home_url( '/about-us/' ) ) . '#leadership';
?>

<?php if ( $leads ) : ?>
<section class="sh-team" aria-labelledby="sh-team-heading">
	<div class="sls-container">
		<div class="sh-split">
			<?php sln_seo_hub_heading( 'sh-team-heading', 'Meet the Experts', 'Behind Your Growth' ); ?>
			<div data-sh-reveal>
				<p>Growing a business requires knowledge of marketing, technology, content, customer behavior and sales.</p>
				<p>Our approach brings these areas together to ensure your marketing strategy supports your broader business objectives.</p>
				<a class="sh-link" href="<?php echo esc_url( $about_url ); ?>">Meet Our Team <?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
		</div>
		<ul class="sh-people">
			<?php foreach ( array_values( $leads ) as $i => $lead ) : ?>
				<li data-sh-reveal style="--d:<?php echo (int) $i * 80; ?>ms;--tint:<?php echo esc_attr( $lead['tint'] ); ?>;--ink:<?php echo esc_attr( $lead['colour'] ); ?>">
					<span aria-hidden="true"><?php echo esc_html( sln_regional_lead_initials( $lead['name'] ) ); ?></span>
					<h3><?php echo esc_html( $lead['name'] ); ?></h3>
					<p><?php echo esc_html( $lead['title'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<section class="sh-why sh-tint" aria-labelledby="sh-why-heading">
	<div class="sls-container">
		<div class="sh-head"><?php sln_seo_hub_heading( 'sh-why-heading', 'Why Choose', 'Smart Leading Solutions?' ); ?></div>
		<ul class="sh-why__grid">
			<?php foreach ( $why as $i => $item ) : ?>
				<li data-sh-reveal style="--d:<?php echo (int) ( $i % 3 ) * 90; ?>ms">
					<?php get_template_part( 'template-parts/seo-hub/why-art', null, array( 'index' => $i ) ); ?>
					<h3><?php echo esc_html( $item[0] ); ?></h3>
					<p><?php echo esc_html( $item[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="sh-standards sh-dark" aria-labelledby="sh-standards-heading">
	<div class="sls-container">
		<?php sln_seo_hub_heading( 'sh-standards-heading', 'Our SEO Standards', 'and Commitment' ); ?>
		<p>Long-term business growth requires responsible marketing practices.</p>
		<p>We focus on useful content, accurate business information, relevant backlinks, accessible websites and transparent performance measurement.</p>
		<p class="sh-pledge" data-sh-words>We do not promise guaranteed rankings, artificial traffic or unsupported growth figures. Instead, we establish realistic goals and adjust our strategy based on performance.</p>
		<p>Our aim is to build a digital presence that provides value to your customers and supports your business over time.</p>
	</div>
</section>

<section class="sh-reviews" aria-labelledby="sh-reviews-heading">
	<div class="sls-container sh-reviews__grid">
		<div>
			<?php sln_seo_hub_heading( 'sh-reviews-heading', 'What Our Clients', 'Say About Us' ); ?>
			<p>The businesses we work with are an important part of our story.</p>
			<p>Explore their experiences of working with Smart Leading Solutions, the challenges we addressed and the support provided throughout their projects.</p>
		</div>
		<?php if ( defined( 'SLN_GOOGLE_MAPS_URL' ) ) : ?>
			<a class="sh-google" href="<?php echo esc_url( SLN_GOOGLE_MAPS_URL ); ?>" target="_blank" rel="noopener" data-sh-reveal>
				<img src="<?php echo esc_url( SLN_THEME_URI . '/assets/images/partners/google.svg' ); ?>" alt="" width="48" height="48" loading="lazy" decoding="async">
				<span><strong>100+</strong> reviews on Google</span>
				<b>Read our reviews <?php echo sln_home_icon( 'external' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text">(opens in a new tab)</span></b>
			</a>
		<?php endif; ?>
	</div>
</section>

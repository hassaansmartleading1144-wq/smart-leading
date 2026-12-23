<?php
/**
 * Main SEO page: four-layer framework and business goals.
 * Data: inc/seo-hub.php. Copy is the owner's, word for word.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$goals = array(
	array( 'Generate more qualified leads', 'Commercial keywords, service pages and conversion optimization', '' ),
	array( 'Increase online sales', 'Product visibility and e-commerce optimization', '/seo-services/ecommerce-seo/' ),
	array( 'Attract local customers', 'Google Business Profile and local SEO', '/seo-services/local-seo/' ),
	array( 'Expand into new markets', 'Location-based strategies and market research', '/seo-services/international-seo/' ),
	array( 'Build brand authority', 'Content, digital mentions and relevant backlinks', '/seo-services/link-building/' ),
	array( 'Improve AI visibility', 'GEO, AEO and structured brand information', '/ai-seo-services/' ),
	array( 'Recover lost organic traffic', 'Technical audits and content performance analysis', '/seo-services/seo-audit/' ),
	array( 'Improve marketing ROI', 'Conversion tracking and performance optimization', '' ),
);
?>

<section id="framework" class="sh-layers" aria-labelledby="sh-layers-heading">
	<div class="sls-container">
		<div class="sh-pinned sh-pinned--layers">
			<div class="sh-pinned__side">
				<?php sln_seo_hub_heading( 'sh-layers-heading', 'We Work Across', 'Four Layers of Modern SEO' ); ?>
				<p>Search optimization is no longer limited to keywords and website rankings. Your digital presence needs to serve people, communicate clearly with search engines and provide reliable information to AI systems.</p>
				<p>Our four-layer SEO framework brings these requirements together.</p>
				<div class="sh-plates" data-sh-plates aria-hidden="true"><i></i><i></i><i></i><i></i></div>
			</div>
			<div class="sh-stack" data-sh-stack>
				<?php foreach ( sln_seo_hub_layers() as $i => $layer ) : ?>
					<article class="sh-layer sh-tone-<?php echo (int) $i; ?>" style="--i:<?php echo (int) $i; ?>">
						<span class="sh-layer__num"><?php echo esc_html( sprintf( 'Layer %02d', $i + 1 ) ); ?></span>
						<h3><?php echo esc_html( $layer['title'] ); ?></h3>
						<p><strong><?php echo esc_html( $layer['lead'] ); ?></strong></p>
						<ul>
							<?php foreach ( $layer['items'] as $item ) : ?>
								<li><?php echo sln_home_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="sh-layers__end" data-sh-reveal>
			<p><strong>Together, these four layers help connect your business's online information, visibility, customer experience and conversion opportunities.</strong></p>
			<p>AI-assisted actions depend on compatible platforms, integrations and technical capabilities available to your business.</p>
		</div>
	</div>
</section>

<section class="sh-goals sh-tint" aria-labelledby="sh-goals-heading">
	<div class="sls-container">
		<div class="sh-split">
			<?php sln_seo_hub_heading( 'sh-goals-heading', 'SEO Strategies Built Around', 'Your Business Goals' ); ?>
			<p data-sh-reveal>Every business has a different reason for investing in SEO. Your strategy should reflect the results you want to achieve.</p>
		</div>
		<div class="sh-goals__cols" aria-hidden="true"><span>Your business goal</span><span>Our approach</span></div>
		<ul class="sh-goals__list">
			<?php foreach ( $goals as $goal ) : ?>
				<li data-sh-reveal>
					<?php $tag = $goal[2] ? 'a' : 'div'; ?>
					<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="sh-goal"<?php echo $goal[2] ? ' href="' . esc_url( home_url( $goal[2] ) ) . '"' : ''; ?>>
						<strong><?php echo esc_html( $goal[0] ); ?></strong>
						<i aria-hidden="true"></i>
						<span><?php echo esc_html( $goal[1] ); ?></span>
					</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="sh-note">We prioritize activities based on their relevance to your business rather than treating every SEO task as equally important.</p>
	</div>
</section>

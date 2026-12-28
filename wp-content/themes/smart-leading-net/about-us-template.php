<?php
/**
 * Template Name: About Us
 *
 * Sections follow the owner-approved plan (work/brand-foundation/03 + 04,
 * 22 Dec 2026). Content lives in inc/about-page.php and inc/regional-leads.php.
 * The founder profile was added on 28 Dec 2026 (owner). "Our story" (a
 * timeline) goes after "Who we are" once the owner sends it.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>

<div class="about-page sln-about">
	<?php
	get_template_part( 'template-parts/about/hero' );
	get_template_part( 'template-parts/about/who' );
	get_template_part( 'template-parts/about/founder' );
	get_template_part( 'template-parts/about/regional-leads' );
	get_template_part( 'template-parts/about/services' );
	get_template_part( 'template-parts/about/ai' );
	get_template_part( 'template-parts/about/approach' );
	get_template_part( 'template-parts/about/contract' );
	get_template_part( 'template-parts/home/trust' );
	get_template_part(
		'template-parts/home/cases',
		null,
		array(
			'heading' => __( 'Work we\'re', 'smart-leading-net' ),
			'accent'  => __( 'proud of', 'smart-leading-net' ),
		)
	);
	get_template_part( 'template-parts/sections/workflow' );
	get_template_part( 'template-parts/about/platforms' );
	get_template_part( 'template-parts/about/faq' );
	?>

	<?php if ( get_the_content() ) : ?>
	<div class="about-page__content sls-container">
		<?php the_content(); ?>
	</div>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/about/cta' ); ?>
</div>

	<?php
endwhile;

get_footer();

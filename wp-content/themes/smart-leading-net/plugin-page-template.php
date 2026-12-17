<?php
/**
 * Template Name: Plugin Landing Page
 *
 * Full-width page for a Smart Leading WordPress plugin (first: Catazilo).
 * Every section is ordinary Gutenberg blocks in the page content; styles and
 * behaviour: inc/plugin-pages.php, assets/css/plugin-page.css,
 * assets/js/plugin-page.js.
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
	<div class="pl-page">
		<div class="pl-page__crumbs"><?php sln_plugin_page_breadcrumb(); ?></div>
		<?php the_content(); ?>
	</div>
	<?php
endwhile;

get_footer();

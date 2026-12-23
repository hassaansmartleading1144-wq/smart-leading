<?php
/**
 * Main SEO page: section order.
 * Data: inc/seo-hub.php. Copy is the owner's, word for word.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<main id="primary" class="site-main sln-seohub">
	<?php
	foreach ( array( 'intro', 'proof', 'services', 'problem', 'framework', 'growth', 'method', 'trust', 'close' ) as $sh_part ) {
		get_template_part( 'template-parts/seo-hub/' . $sh_part );
	}
	?>
</main>

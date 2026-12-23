<?php
/**
 * About Us: platforms we work with (was "In-house technology"; Envato
 * removed). Data: sln_about_platforms().
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$platforms = sln_about_platforms();
?>

<section class="sln-about-tools" aria-labelledby="about-tools-heading">
	<div class="sls-container sln-about-tools__grid">
		<h2 id="about-tools-heading" class="sln-about-tools__title" data-about-reveal><?php esc_html_e( 'Platforms we work with', 'smart-leading-net' ); ?></h2>
		<ul class="sln-about-tools__list">
			<?php foreach ( $platforms as $i => $platform ) : ?>
				<li class="sln-about-tools__item" data-about-reveal style="--d: <?php echo (int) $i * 70; ?>ms">
					<img src="<?php echo esc_url( SLN_THEME_URI . '/assets/images/partners/' . $platform['file'] ); ?>" alt="" height="28" loading="lazy" decoding="async">
					<span><?php echo esc_html( $platform['name'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

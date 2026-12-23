<?php
/**
 * Homepage hero — three messages beside three numbered USP cards
 * (template-parts/home/hero-usp.php). On desktop the hero pins and scrolling
 * moves through the three; elsewhere they rotate on a timer (home.js).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_assets = trailingslashit( content_url( '/uploads/2026/05' ) );
$hero_cta    = sln_home_contact_url();

/*
 * Two fixed stat cards beside the USP cards (they stay put while the
 * slides change). 100k+ leads and 3x ROAS are owner-confirmed (17 Nov 2026).
 */
$hc = sln_home_content()['hero'];

// Two fixed stat cards beside the USP cards (100k+ and 3x owner-confirmed 17 Nov 2026).
$hero_card_slots = array(
	'a' => array( 'icon' => 'funnel', 'value' => $hc['card_a_value'], 'label' => $hc['card_a_label'], 'tone' => 'blue' ),
	'b' => array( 'icon' => 'trend', 'value' => $hc['card_b_value'], 'label' => $hc['card_b_label'], 'tone' => 'orange' ),
);

// Google reviews badge above the headline; stars show once a rating is filled in.
$hero_google_rating  = $hc['rating'];
$hero_google_reviews = $hc['reviews'];
$hero_google_url     = $hc['reviews_url'];

$hero_slides = $hc['slides'];
?>

<section class="hero-banner hero-banner--home" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Homepage banner', 'smart-leading-net' ); ?>" style="--hero-banner-pattern: url('<?php echo esc_url( $hero_assets . rawurlencode( 'banner background.webp' ) ); ?>');" data-home-hero>
	<div class="home-hero__pin" data-hero-pin>
	<div class="sls-container hero-banner__container">
		<div class="hero-banner__stage">
			<div class="hero-banner__content">

				<?php $hero_trust_tag = $hero_google_url ? 'a' : 'div'; ?>
				<<?php echo $hero_trust_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="home-hero__trust"<?php echo $hero_google_url ? ' href="' . esc_url( $hero_google_url ) . '" target="_blank" rel="noopener"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-animate="fade-up">
					<span class="home-hero__g" aria-hidden="true">
						<svg viewBox="0 0 48 48" width="22" height="22" focusable="false"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
					</span>
					<span class="home-hero__trust-text">
						<?php if ( $hero_google_rating ) : ?>
							<span class="home-hero__rating-line">
								<span class="home-hero__stars" aria-hidden="true">★★★★★</span>
								<strong><?php echo esc_html( $hero_google_rating ); ?></strong>
								<span class="screen-reader-text"><?php esc_html_e( 'out of 5', 'smart-leading-net' ); ?></span>
							</span>
							<span class="home-hero__trust-sub"><?php echo esc_html( sprintf( __( 'from %s Google reviews', 'smart-leading-net' ), $hero_google_reviews ) ); ?></span>
						<?php else : ?>
							<strong><?php echo esc_html( sprintf( __( '%s reviews on Google', 'smart-leading-net' ), $hero_google_reviews ) ); ?></strong>
							<span class="home-hero__trust-sub"><?php echo esc_html( $hc['trust_sub'] ); ?></span>
						<?php endif; ?>
					</span>
					<?php if ( $hero_google_url ) : ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'smart-leading-net' ); ?></span>
					<?php endif; ?>
				</<?php echo $hero_trust_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

				<div class="home-hero__slides" aria-live="polite">
					<?php foreach ( $hero_slides as $index => $slide ) : ?>
						<?php $tag = 0 === $index ? 'h1' : 'h2'; ?>
						<div
							class="home-hero__slide<?php echo 0 === $index ? ' is-active' : ''; ?>"
							id="home-hero-slide-<?php echo esc_attr( (string) $index ); ?>"
							role="group"
							aria-roledescription="slide"
							aria-label="<?php echo esc_attr( sprintf( '%d of %d', $index + 1, count( $hero_slides ) ) ); ?>"
							data-home-slide="<?php echo esc_attr( (string) $index ); ?>"
							<?php echo 0 === $index ? '' : 'aria-hidden="true" inert'; ?>
						>
							<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="hero-banner__heading home-hero__heading">
								<span class="hero-banner__heading-line"><?php echo esc_html( $slide['lead'] ); ?></span>
								<span class="home-hero__accent"><?php echo esc_html( $slide['accent'] ); ?></span>
							</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

							<p class="hero-banner__description home-hero__text"><?php echo esc_html( $slide['text'] ); ?></p>

							<?php
							sln_render_cta_button(
								array(
									'text'    => $slide['cta'],
									'url'     => $hero_cta,
									'variant' => 'secondary',
									'class'   => 'home-hero__cta',
								)
							);
							?>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="home-hero__dots" role="tablist" aria-label="<?php esc_attr_e( 'Choose banner', 'smart-leading-net' ); ?>">
					<?php foreach ( $hero_slides as $index => $slide ) : ?>
						<button
							type="button"
							class="home-hero__dot<?php echo 0 === $index ? ' is-active' : ''; ?>"
							role="tab"
							aria-controls="home-hero-slide-<?php echo esc_attr( (string) $index ); ?>"
							aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
							aria-label="<?php echo esc_attr( sprintf( __( 'Show banner %d', 'smart-leading-net' ), $index + 1 ) ); ?>"
							data-home-dot="<?php echo esc_attr( (string) $index ); ?>"
						><span class="home-hero__dot-fill"></span></button>
					<?php endforeach; ?>
				</div>
			</div>

			<?php get_template_part( 'template-parts/home/hero-usp', null, array( 'slides' => $hero_slides, 'card_slots' => $hero_card_slots ) ); ?>
		</div>
	</div>
	</div>
</section>

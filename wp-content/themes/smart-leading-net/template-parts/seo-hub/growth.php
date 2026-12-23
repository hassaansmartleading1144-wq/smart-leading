<?php
/**
 * Main SEO page: other services and packages.
 * Data: inc/seo-hub.php. Copy is the owner's, word for word.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tiles = array(
	array( 'Website Creation & Management', 'Create, update and maintain a website that reflects your brand and supports your sales goals.', 'layout', '/web-development-services/' ),
	array( 'PPC & Paid Advertising', 'Reach potential customers through targeted advertising campaigns and ongoing performance analysis.', 'target', '/ppc/' ),
	array( 'Brand Development', 'Build a consistent and recognizable business identity across relevant digital channels.', 'badge', '' ),
	array( 'Email Marketing', 'Stay connected with prospects and customers through relevant emails and automated follow-ups.', 'mail', '' ),
	array( 'GoHighLevel CRM Management', 'Organize leads, manage customer communications, build pipelines and automate sales workflows.', 'pipeline', '' ),
	array( 'Sales Funnel Creation', 'Develop customer journeys, landing pages and follow-up systems that support lead generation.', 'funnel', '' ),
	array( 'CallRail & Call Tracking', 'Understand which marketing channels generate phone inquiries and assess lead quality.', 'phone', '' ),
	array( 'YouTube & Video Marketing', 'Create and optimize video content that demonstrates your expertise, products and services.', 'play', '' ),
);
?>

<section class="sh-beyond" aria-labelledby="sh-beyond-heading">
	<div class="sls-container">
		<div class="sh-split">
			<?php sln_seo_hub_heading( 'sh-beyond-heading', 'Beyond SEO — One Partner for', 'Your Entire Digital Growth' ); ?>
			<div data-sh-reveal>
				<p>Marketing works best when discovery, customer experience and sales processes support each other.</p>
				<p>Smart Leading Solutions combines website management, SEO, paid advertising, branding, content, lead generation and customer management within one growth strategy.</p>
			</div>
		</div>
		<ul class="sh-bento">
			<?php foreach ( $tiles as $i => $tile ) : ?>
				<li class="sh-tile sh-tile--<?php echo (int) $i; ?>" data-sh-reveal>
					<h3><?php if ( $tile[3] ) : ?><a href="<?php echo esc_url( home_url( $tile[3] ) ); ?>"><?php echo esc_html( $tile[0] ); ?></a><?php else : ?><?php echo esc_html( $tile[0] ); ?><?php endif; ?></h3>
					<p><?php echo esc_html( $tile[1] ); ?></p>
					<span class="sh-tile__art" aria-hidden="true"><?php echo 'play' === $tile[2] ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3Z"/></svg>' : sln_home_icon( $tile[2] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section id="packages" class="sh-packs sh-dark" aria-labelledby="sh-packs-heading">
	<div class="sls-container">
		<div class="sh-head">
			<?php sln_seo_hub_heading( 'sh-packs-heading', 'Choose Your', 'Business Growth Package' ); ?>
			<p>Our marketing management packages are designed for different growth objectives. Each combines relevant marketing services under one strategy, with the level of implementation adjusted to your business requirements.</p>
		</div>
		<ul class="sh-packs__grid">
			<?php foreach ( sln_seo_hub_packages() as $i => $pack ) : ?>
				<li class="sh-pack" data-sh-reveal style="--d:<?php echo (int) $i * 110; ?>ms">
					<h3><?php echo esc_html( $pack['name'] ); ?></h3>
					<p class="sh-pack__tag"><?php echo esc_html( $pack['tag'] ); ?></p>
					<p class="sh-pack__price"><small><?php echo $pack['pre'] ? esc_html( $pack['pre'] ) : '&nbsp;'; ?></small><strong><?php echo esc_html( $pack['price'] ); ?></strong><span><?php echo esc_html( $pack['per'] ); ?></span></p>
					<div class="sh-pack__target">
						<p>Business growth target <strong><?php echo esc_html( $pack['target'] ); ?></strong></p>
						<span class="sh-range" aria-hidden="true" style="--from:<?php echo (float) $pack['from'] * 2.5; ?>%;--w:<?php echo (float) ( $pack['to'] - $pack['from'] ) * 2.5; ?>%"><i></i></span>
					</div>
					<ul>
						<?php if ( $pack['term'] ) : ?>
							<li class="is-term"><?php echo sln_home_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $pack['term'] ); ?></li>
						<?php endif; ?>
						<?php if ( ! empty( $pack['talk'] ) ) : ?>
							<li class="is-term"><a class="sh-link" href="#contact"><?php echo esc_html( $pack['talk'] ); ?> <?php echo sln_home_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
						<?php endif; ?>
						<?php foreach ( $pack['items'] as $item ) : ?>
							<li><?php echo sln_home_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<p class="sh-pack__best"><?php echo esc_html( $pack['best'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="sh-packs__end">
			<?php sln_seo_hub_button( 'Discuss Your Growth Package', '#contact' ); ?>
		</div>
	</div>
</section>

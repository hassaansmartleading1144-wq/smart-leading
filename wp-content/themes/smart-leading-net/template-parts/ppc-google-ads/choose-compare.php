<?php
/**
 * Redesigned SEO pages — "How to choose" as three option cards plus a
 * "questions to ask" picker.
 *
 * Desktop: Another Agency | Working With SLS (raised, featured) | DIY, each
 * row with a status chip. Mobile: swipe slider starting on SLS. Below, five
 * questions; tapping one shows our answer. All text is in the HTML.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

$sln_args  = isset( $args ) && is_array( $args ) ? $args : array();
$section   = $sln_args['section'] ?? array();
$rows      = $sln_args['rows'] ?? array();
$options   = $sln_args['options'] ?? array();
$questions = $sln_args['questions'] ?? array();
$sid       = sanitize_key( $sln_args['id'] ?? 'choose' );

if ( empty( $options ) || empty( $rows ) ) {
	return;
}

$status_icons = array(
	'good'   => 'check',
	'varies' => 'file-question',
	'you'    => 'users',
);
?>

<section id="<?php echo esc_attr( $sid ); ?>" class="sln-ppc-section sln-ppc-section--dark sln-cmp" aria-labelledby="<?php echo esc_attr( $sid ); ?>-heading">
	<span class="sln-cmp-glow" aria-hidden="true"></span>
	<div class="sls-container">
		<?php sln_ppc_part_render_heading( $section, $sid . '-heading', true, 'azure' ); ?>

		<div class="sln-cmp-cards" data-sln-mslider data-sln-mslider-start="0" tabindex="0" aria-label="<?php esc_attr_e( 'Compare your options', 'smart-leading-net' ); ?>">
			<?php foreach ( $options as $i => $option ) : ?>
				<?php $status = (string) ( $option['status'] ?? 'good' ); ?>
				<article class="sln-cmp-card sln-cmp-card--<?php echo esc_attr( $option['key'] ); ?><?php echo ! empty( $option['featured'] ) ? ' is-featured' : ''; ?>">
					<?php if ( ! empty( $option['badge'] ) ) : ?>
						<span class="sln-cmp-badge"><?php echo esc_html( $option['badge'] ); ?></span>
					<?php endif; ?>
					<div class="sln-cmp-head">
						<span class="sln-cmp-icon"><?php echo sln_ppc_icon( $option['icon'] ?? 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3><?php echo esc_html( $option['title'] ); ?></h3>
					</div>
					<span class="sln-cmp-status sln-cmp-status--<?php echo esc_attr( $status ); ?>"><?php echo sln_ppc_icon( $status_icons[ $status ] ?? 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $option['status_label'] ?? '' ); ?></span>
					<dl class="sln-cmp-rows">
						<?php foreach ( $rows as $r => $row ) : ?>
							<div class="sln-cmp-row" style="--i:<?php echo (int) $r; ?>">
								<dt><?php echo sln_ppc_icon( $row['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $row['label'] ); ?></dt>
								<dd><?php echo esc_html( $option['values'][ $r ] ?? '' ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="sln-mslider-nav sln-cmp-nav" data-sln-mslider-nav hidden>
			<button type="button" class="sln-mslider-arrow" data-dir="-1" aria-label="<?php esc_attr_e( 'Previous option', 'smart-leading-net' ); ?>">‹</button>
			<span class="sln-mslider-dots" aria-hidden="true">
				<?php foreach ( $options as $sln_di => $sln_unused ) : ?>
					<i class="<?php echo 0 === $sln_di ? 'is-on' : ''; ?>"></i>
				<?php endforeach; ?>
			</span>
			<span class="sln-mslider-count" aria-live="polite"><b data-sln-mslider-current>1</b> / <?php echo (int) count( $options ); ?></span>
			<button type="button" class="sln-mslider-arrow" data-dir="1" aria-label="<?php esc_attr_e( 'Next option', 'smart-leading-net' ); ?>">›</button>
		</div>

		<?php if ( ! empty( $questions['items'] ) ) : ?>
			<div class="sln-cmp-qs sln-ppc-reveal" data-sln-cmp-qs>
				<div class="sln-cmp-qs-head">
					<b><?php echo esc_html( $questions['title'] ?? '' ); ?></b>
					<?php if ( ! empty( $questions['intro'] ) ) : ?>
						<span><?php echo esc_html( $questions['intro'] ); ?></span>
					<?php endif; ?>
				</div>
				<div class="sln-cmp-qlist" role="tablist" aria-label="<?php echo esc_attr( $questions['title'] ?? '' ); ?>">
					<?php foreach ( $questions['items'] as $q => $item ) : ?>
						<button type="button" role="tab" class="sln-cmp-q<?php echo 0 === $q ? ' is-on' : ''; ?>" id="<?php echo esc_attr( $sid ); ?>-q-<?php echo (int) $q; ?>" aria-controls="<?php echo esc_attr( $sid ); ?>-a-<?php echo (int) $q; ?>" aria-selected="<?php echo 0 === $q ? 'true' : 'false'; ?>">
							<span class="sln-cmp-qnum"><?php echo (int) ( $q + 1 ); ?></span><?php echo esc_html( $item['q'] ); ?>
						</button>
					<?php endforeach; ?>
				</div>
				<div class="sln-cmp-answers">
					<?php foreach ( $questions['items'] as $q => $item ) : ?>
						<p class="sln-cmp-a<?php echo 0 === $q ? ' is-on' : ''; ?>" role="tabpanel" id="<?php echo esc_attr( $sid ); ?>-a-<?php echo (int) $q; ?>" aria-labelledby="<?php echo esc_attr( $sid ); ?>-q-<?php echo (int) $q; ?>">
							<span class="sln-cmp-a-label"><?php echo sln_ppc_icon( 'shield-check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Our answer', 'smart-leading-net' ); ?></span>
							<?php echo esc_html( $item['a'] ); ?>
						</p>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

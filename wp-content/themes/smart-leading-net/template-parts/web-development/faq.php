<?php
/**
 * Web Development — Figma FAQ accordion.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section   = sln_get_wd_faq_section();
$faq_items = sln_get_wd_faq_items();

if ( ! sln_wd_row_is_active( $section ) || empty( $faq_items ) ) {
	return;
}
?>

<?php
// Two topics: the first half of the questions is about planning, the rest about building and care.
$faq_split  = (int) ceil( count( $faq_items ) / 2 );
$faq_groups = array(
	array(
		'label' => __( 'Planning your website', 'smart-leading-net' ),
		'items' => array_slice( $faq_items, 0, $faq_split ),
	),
	array(
		'label' => __( 'Building & looking after it', 'smart-leading-net' ),
		'items' => array_slice( $faq_items, $faq_split ),
	),
);
$faq_groups = array_values(
	array_filter(
		$faq_groups,
		static function ( $group ) {
			return ! empty( $group['items'] );
		}
	)
);

// FAQPage structured data from the same questions.
$faq_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array(),
);
foreach ( $faq_items as $faq_item ) {
	if ( empty( $faq_item['question'] ) || ! sln_wd_plain_text( $faq_item['answer'] ?? '' ) ) {
		continue;
	}
	$faq_schema['mainEntity'][] = array(
		'@type'          => 'Question',
		'name'           => wp_strip_all_tags( (string) $faq_item['question'] ),
		'acceptedAnswer' => array(
			'@type' => 'Answer',
			'text'  => sln_wd_plain_text( $faq_item['answer'] ),
		),
	);
}
?>

<section class="wd-faq" id="wd-faq" aria-labelledby="wd-faq-heading">
	<div class="wd-wrap">
		<div class="wd-faq__layout">
			<div class="wd-faq__side wd-animate">
				<?php if ( ! empty( $section['small_heading'] ) ) : ?>
					<p class="wd-eyebrow"><?php echo esc_html( $section['small_heading'] ); ?></p>
				<?php endif; ?>
				<h2 id="wd-faq-heading" class="wd-title">
					<?php
					echo esc_html( $section['main_heading'] ?? '' );
					if ( ! empty( $section['highlighted_text'] ) ) {
						echo ' <span class="wd-hl">' . esc_html( $section['highlighted_text'] ) . '</span>';
					}
					?>
				</h2>
				<?php if ( sln_wd_plain_text( $section['description'] ?? '' ) ) : ?>
					<div class="wd-lead"><?php echo sln_wd_format_content( $section['description'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>

				<?php if ( count( $faq_groups ) > 1 ) : ?>
					<div class="wd-faq__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Question topics', 'smart-leading-net' ); ?>">
						<?php foreach ( $faq_groups as $g => $group ) : ?>
							<button
								type="button"
								class="wd-faq__tab<?php echo 0 === $g ? ' is-active' : ''; ?>"
								role="tab"
								id="wd-faq-tab-<?php echo esc_attr( (string) $g ); ?>"
								aria-controls="wd-faq-group-<?php echo esc_attr( (string) $g ); ?>"
								aria-selected="<?php echo 0 === $g ? 'true' : 'false'; ?>"
								tabindex="<?php echo 0 === $g ? '0' : '-1'; ?>"
								data-wd-faq-tab="<?php echo esc_attr( (string) $g ); ?>"
							>
								<span class="wd-faq__tab-label"><?php echo esc_html( $group['label'] ); ?></span>
								<span class="wd-faq__tab-count"><?php echo esc_html( (string) count( $group['items'] ) ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="wd-faq__help">
					<span class="wd-faq__help-icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a8.5 8.5 0 0 1-12.6 7.4L3 21l1.6-5.4A8.5 8.5 0 1 1 21 12z"/><path d="M9.6 9.4a2.5 2.5 0 0 1 4.8 1c0 1.7-2.4 2.1-2.4 3.4"/><path d="M12 16.8h.01"/></svg>
					</span>
					<p class="wd-faq__help-title"><?php esc_html_e( 'Still have a question?', 'smart-leading-net' ); ?></p>
					<p class="wd-faq__help-text"><?php esc_html_e( 'Tell us about your website and we\'ll give you a straight answer.', 'smart-leading-net' ); ?></p>
					<a class="wd-faq__help-link" href="#wd-contact">
						<?php esc_html_e( 'Ask us your question', 'smart-leading-net' ); ?>
						<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
					</a>
				</div>
			</div>

			<div class="wd-faq__list" data-wd-faq>
				<?php $faq_number = 0; ?>
				<?php foreach ( $faq_groups as $g => $group ) : ?>
					<div
						class="wd-faq__group<?php echo 0 === $g ? ' is-active' : ''; ?>"
						id="wd-faq-group-<?php echo esc_attr( (string) $g ); ?>"
						<?php if ( count( $faq_groups ) > 1 ) : ?>
							role="tabpanel"
							aria-labelledby="wd-faq-tab-<?php echo esc_attr( (string) $g ); ?>"
						<?php endif; ?>
						<?php echo 0 === $g ? '' : 'hidden'; ?>
					>
						<?php foreach ( $group['items'] as $i => $item ) : ?>
							<?php
							++$faq_number;
							$item_id   = 'wd-faq-item-' . $faq_number;
							$button_id = $item_id . '-button';
							$panel_id  = $item_id . '-panel';
							$is_open   = 0 === $i;
							?>
							<div class="wd-faq__item<?php echo $is_open ? ' is-open' : ''; ?>" id="<?php echo esc_attr( $item_id ); ?>" style="--wd-i: <?php echo esc_attr( (string) $i ); ?>">
								<h3 class="wd-faq__heading">
									<button
										type="button"
										class="wd-faq__button"
										id="<?php echo esc_attr( $button_id ); ?>"
										aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
										aria-controls="<?php echo esc_attr( $panel_id ); ?>"
									>
										<span class="wd-faq__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
										<span class="wd-faq__question"><?php echo esc_html( $item['question'] ?? '' ); ?></span>
										<span class="wd-faq__toggle" aria-hidden="true"></span>
									</button>
								</h3>
								<div
									class="wd-faq__panel"
									id="<?php echo esc_attr( $panel_id ); ?>"
									role="region"
									aria-labelledby="<?php echo esc_attr( $button_id ); ?>"
									<?php echo $is_open ? '' : 'hidden'; ?>
								>
									<div class="wd-faq__answer">
										<?php echo sln_wd_format_content( $item['answer'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<?php if ( ! empty( $faq_schema['mainEntity'] ) ) : ?>
		<script type="application/ld+json"><?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<?php endif; ?>
</section>

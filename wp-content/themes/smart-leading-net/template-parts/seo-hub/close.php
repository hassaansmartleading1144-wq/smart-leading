<?php
/**
 * Main SEO page: FAQ and request form.
 * Data: inc/seo-hub.php. Copy is the owner's, word for word.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section id="faq" class="sh-faq" aria-labelledby="sh-faq-heading">
	<div class="sls-container sh-faq__grid">
		<div class="sh-faq__side"><?php sln_seo_hub_heading( 'sh-faq-heading', 'Frequently Asked Questions About', 'SEO Services' ); ?></div>
		<div>
			<?php foreach ( sln_seo_hub_faq() as $i => $faq ) : ?>
				<details<?php echo 0 === $i ? ' open' : ''; ?>>
					<summary><h3><?php echo esc_html( $faq['question'] ); ?></h3><i aria-hidden="true"></i></summary>
					<p><?php echo esc_html( $faq['answer'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<div class="sln-ppc-page sln-ppc-subpage sh-form">
	<?php
	get_template_part(
		'template-parts/ppc-google-ads/audit-form',
		null,
		array(
			'type'     => 'seo',
			'section'  => array(
				'small_heading'    => '',
				'main_heading'     => 'Let\'s Find Your Next',
				'highlighted_text' => 'Business Growth Opportunity.',
				'description'      => 'Your competitors are working to reach the same customers you want to attract. Let us evaluate your current digital presence, identify missed opportunities and discuss how a connected SEO and digital marketing strategy can support your business goals.',
			),
			'points'   => array( 'Business research', 'Personalized recommendations', 'Clear next steps' ),
			'services' => function_exists( 'sln_seo_v2_service_names' ) ? sln_seo_v2_service_names() : array(),
			'submit'   => 'Schedule Your Growth Consultation',
		)
	);
	?>
</div>

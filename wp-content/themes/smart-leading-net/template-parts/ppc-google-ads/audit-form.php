<?php
/**
 * Free PPC Audit — request form (id="contact" so every "#contact" button lands here).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/_helpers.php';

$sln_args = isset( $args ) && is_array( $args ) ? $args : array();
$sln_type = (string) ( $sln_args['type'] ?? 'ppc' );
$sln_seo  = in_array( $sln_type, array( 'local-seo', 'seo', 'seo-audit' ), true );
$section  = $sln_args['section'] ?? array(
	'small_heading'    => __( 'Request Your Audit', 'smart-leading-net' ),
	'main_heading'     => __( 'Get Your', 'smart-leading-net' ),
	'highlighted_text' => __( 'Free PPC Audit.', 'smart-leading-net' ),
	'description'      => __( 'Tell us about your ads. We\'ll email simple steps for read-only access, then deliver your report, video and call within 2–3 business days.', 'smart-leading-net' ),
);
$points   = $sln_args['points'] ?? array( __( 'Free, with no obligation', 'smart-leading-net' ), __( 'Google Ads, Local Service Ads and Meta', 'smart-leading-net' ), __( 'Read-only access, never your password', 'smart-leading-net' ), __( 'For accounts currently spending on ads', 'smart-leading-net' ) );
$submit   = $sln_args['submit'] ?? __( 'Request My Free Audit', 'smart-leading-net' );
?>

<section id="contact" class="sln-ppc-section sln-ppc-section--dark sln-audform" aria-labelledby="sln-audform-heading">
	<span class="sln-ppc-final-glow sln-ppc-final-glow--azure" aria-hidden="true"></span>
	<div class="sls-container">
		<div class="sln-audform-grid">
			<div>
				<?php sln_ppc_part_render_heading( $section, 'sln-audform-heading', false, 'azure' ); ?>
				<ul class="sln-audform-points">
					<?php foreach ( $points as $point ) : ?>
						<li><?php echo sln_ppc_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $point ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="sln-audform-card">
				<form class="sln-audform-form" data-sln-audit-form action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" method="post" novalidate>
					<input type="hidden" name="action" value="<?php echo esc_attr( SLN_PPC_AUDIT_AJAX_ACTION ); ?>">
					<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( SLN_PPC_AUDIT_NONCE_ACTION ) ); ?>">
					<input type="text" name="company_fax" value="" tabindex="-1" autocomplete="off" class="sln-audform-hp" aria-hidden="true">
					<input type="hidden" name="audit_type" value="<?php echo esc_attr( $sln_type ); ?>">

					<div class="sln-audform-row">
						<label><span><?php esc_html_e( 'Your name', 'smart-leading-net' ); ?> *</span><input type="text" name="name" autocomplete="name" required></label>
						<label><span><?php esc_html_e( 'Email', 'smart-leading-net' ); ?> *</span><input type="email" name="email" autocomplete="email" required></label>
					</div>
					<div class="sln-audform-row">
						<label><span><?php esc_html_e( 'Phone', 'smart-leading-net' ); ?></span><input type="tel" name="phone" autocomplete="tel"></label>
						<label><span><?php esc_html_e( 'Website', 'smart-leading-net' ); ?><?php echo 'seo-audit' === $sln_type ? ' *' : ''; ?></span><input type="url" name="website" autocomplete="url" placeholder="yourbusiness.com"<?php echo 'seo-audit' === $sln_type ? ' required' : ''; ?>></label>
					</div>

					<?php if ( $sln_seo ) : ?>
					<div class="sln-audform-row">
						<label><span><?php esc_html_e( 'Business name', 'smart-leading-net' ); ?></span><input type="text" name="business" autocomplete="organization"></label>
						<?php if ( 'seo-audit' === $sln_type ) : ?>
							<label><span><?php esc_html_e( "What's worrying you?", 'smart-leading-net' ); ?></span>
								<select name="concern">
									<option value=""><?php esc_html_e( 'Choose one (optional)', 'smart-leading-net' ); ?></option>
									<?php foreach ( (array) ( $sln_args['concerns'] ?? array() ) as $sln_concern ) : ?>
										<option><?php echo esc_html( $sln_concern ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
						<?php elseif ( 'seo' === $sln_type ) : ?>
							<label><span><?php esc_html_e( 'Which service?', 'smart-leading-net' ); ?></span>
								<select name="service">
									<option value=""><?php esc_html_e( 'Not sure yet', 'smart-leading-net' ); ?></option>
									<?php foreach ( (array) ( $sln_args['services'] ?? array() ) as $sln_service ) : ?>
										<option><?php echo esc_html( $sln_service ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
						<?php else : ?>
							<label><span><?php esc_html_e( 'Main service area', 'smart-leading-net' ); ?></span><input type="text" name="area" placeholder="<?php esc_attr_e( 'e.g. your town or region', 'smart-leading-net' ); ?>"></label>
						<?php endif; ?>
					</div>
					<?php else : ?>
					<fieldset class="sln-audform-plat">
						<legend><?php esc_html_e( 'Which accounts should we audit?', 'smart-leading-net' ); ?> *</legend>
						<?php foreach ( array( array( 'Google Ads', 'search' ), array( 'Local Service Ads', 'shield-check' ), array( 'Meta Ads', 'users' ) ) as $p ) : ?>
							<label class="sln-audform-chip"><input type="checkbox" name="platforms[]" value="<?php echo esc_attr( $p[0] ); ?>"><span><?php echo sln_ppc_icon( $p[1] ); // phpcs:ignore ?><?php echo esc_html( $p[0] ); ?></span></label>
						<?php endforeach; ?>
					</fieldset>

					<label class="sln-audform-full"><span><?php esc_html_e( 'Monthly ad spend', 'smart-leading-net' ); ?></span>
						<select name="spend">
							<option value=""><?php esc_html_e( 'Choose one (optional)', 'smart-leading-net' ); ?></option>
							<option>Under $1,000</option>
							<option>$1,000 – $5,000</option>
							<option>$5,000 – $20,000</option>
							<option>$20,000+</option>
						</select>
					</label>
					<?php endif; ?>

					<label class="sln-audform-full"><span><?php esc_html_e( 'Anything we should know?', 'smart-leading-net' ); ?></span><textarea name="message" rows="3"></textarea></label>

					<button type="submit" class="sln-audform-submit"><?php echo esc_html( $submit ); ?> <span aria-hidden="true">→</span></button>
					<p class="sln-audform-msg" role="alert" aria-live="assertive" hidden></p>
				</form>

				<div class="sln-audform-success" hidden aria-live="polite">
					<span class="sln-audform-success-icon"><?php echo sln_ppc_icon( 'check' ); // phpcs:ignore ?></span>
					<p class="sln-audform-success-title" data-title></p>
					<p data-message></p>
					<p data-message-2></p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
/**
 * Web Development — short quote form in the hero: name, email, what they need.
 * Every "#wd-contact" button on the page lands here. Sent by sln_wd_form_submit_handler().
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$quote         = isset( $args['quote'] ) && is_array( $args['quote'] ) ? $args['quote'] : sln_get_wd_final();
$need_options  = is_array( $quote['need_options'] ?? null ) ? $quote['need_options'] : sln_wd_default_need_options();
$thank_you_url = (string) ( $quote['thank_you_url'] ?? '/thank-you/' );

if ( $thank_you_url && 0 !== strpos( $thank_you_url, 'http' ) ) {
	$thank_you_url = home_url( $thank_you_url );
}
?>

<div class="wd-quote wd-animate" id="wd-contact">
	<?php if ( ! empty( $quote['form_heading'] ) ) : ?>
		<h2 class="wd-quote__title"><?php echo esc_html( $quote['form_heading'] ); ?></h2>
	<?php endif; ?>

	<form class="wd-form" id="wd-page-form" method="post" novalidate data-thank-you-url="<?php echo esc_attr( $thank_you_url ); ?>">
		<div class="wd-form__row">
			<div class="wd-form__field">
				<label class="wd-form__label" for="wd-name"><?php echo esc_html( $quote['name_label'] ?? __( 'Your name', 'smart-leading-net' ) ); ?></label>
				<input class="wd-form__input" type="text" id="wd-name" name="name" autocomplete="name" required>
			</div>
			<div class="wd-form__field">
				<label class="wd-form__label" for="wd-email"><?php echo esc_html( $quote['email_label'] ?? __( 'Email', 'smart-leading-net' ) ); ?></label>
				<input class="wd-form__input" type="email" id="wd-email" name="email" autocomplete="email" required>
			</div>
		</div>

		<fieldset class="wd-quote__needs">
			<legend class="wd-form__label"><?php echo esc_html( $quote['need_label'] ?? __( 'What do you need?', 'smart-leading-net' ) ); ?></legend>
			<div class="wd-quote__options">
				<?php foreach ( $need_options as $option ) : ?>
					<label class="wd-quote__option">
						<input type="radio" name="need" value="<?php echo esc_attr( ucfirst( $option ) ); ?>" required>
						<span><?php echo esc_html( ucfirst( $option ) ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<?php
		sln_render_wd_page_button(
			array(
				'text'    => $quote['submit_text'] ?? __( 'Get My Free Website Quote', 'smart-leading-net' ),
				'type'    => 'submit',
				'variant' => 'secondary',
				'arrow'   => true,
				'class'   => 'web-development-cta--submit',
			)
		);
		?>

		<p class="wd-form__message" role="alert" aria-live="assertive" hidden></p>
	</form>

	<div class="wd-form__success" role="status" hidden>
		<p class="wd-form__success-title"><?php esc_html_e( 'Thank you!', 'smart-leading-net' ); ?></p>
		<p class="wd-form__success-text"><?php esc_html_e( 'We have your request and will be in touch by email.', 'smart-leading-net' ); ?></p>
	</div>

	<?php if ( ! empty( $quote['form_note'] ) ) : ?>
		<p class="wd-quote__note"><?php echo esc_html( $quote['form_note'] ); ?></p>
	<?php endif; ?>
</div>

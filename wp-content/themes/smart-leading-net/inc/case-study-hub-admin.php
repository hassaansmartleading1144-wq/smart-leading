<?php
/**
 * Case Studies page (template "Case Studies") — editable text in a meta box.
 *
 * The case study rows come from the published case studies themselves; this box
 * holds the page's own words: hero, "what every case study shows" card and CTA.
 * Empty fields fall back to the defaults below.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_CS_HUB_META', '_sln_cs_hub' );
define( 'SLN_CS_HUB_TEMPLATE', 'case-studies-page-template.php' );

/**
 * Default page text.
 *
 * @return array<string, string>
 */
function sln_cs_hub_defaults() {
	return array(
		'eyebrow'       => 'Case studies',
		'title'         => 'Real growth for real businesses.',
		'title_accent'  => 'Measured, not guessed.',
		'lead'          => 'See where each client started, what we changed and what happened next. Every number comes from the client’s own Google Analytics, Search Console or Business Profile, with the dates shown.',
		'btn_label'     => 'See the case studies',
		'btn2_label'    => 'Get my free audit',
		'btn2_url'      => '',
		'promise_title' => 'What every case study shows',
		'promise_items' => "Where the business started\nWhat we did, step by step\nResults with dates and sources\nScreenshots as proof",
		'read_label'    => 'Read the case study',
		'web_label'     => 'How we designed the website',
		'cta_title'     => 'Want to be our next case study?',
		'cta_text'      => 'Tell us about your business and goals. We will show you where your leads can grow.',
		'cta_label'     => 'Discuss My Project',
		'cta_url'       => '',
		'cta_link'      => 'See all websites in our portfolio',
	);
}

/**
 * Saved text merged with defaults (empty fields use the default).
 *
 * @param int $post_id Page ID.
 * @return array<string, string>
 */
function sln_cs_hub_get( $post_id ) {
	$saved = get_post_meta( $post_id, SLN_CS_HUB_META, true );
	$out   = sln_cs_hub_defaults();
	foreach ( is_array( $saved ) ? $saved : array() as $key => $value ) {
		if ( isset( $out[ $key ] ) && '' !== trim( (string) $value ) ) {
			$out[ $key ] = (string) $value;
		}
	}
	return $out;
}

/**
 * Field definitions: key => [label, type, help].
 *
 * @return array<string, array{0:string,1:string,2:string}>
 */
function sln_cs_hub_fields() {
	return array(
		'eyebrow'       => array( 'Small label above the headline', 'text', '' ),
		'title'         => array( 'Headline', 'text', '' ),
		'title_accent'  => array( 'Headline, blue second line', 'text', '' ),
		'lead'          => array( 'Intro text', 'textarea', '' ),
		'btn_label'     => array( 'Main button text', 'text', 'Scrolls to the case studies.' ),
		'btn2_label'    => array( 'Second button text', 'text', '' ),
		'btn2_url'      => array( 'Second button link', 'url', 'Blank = Contact Us page.' ),
		'promise_title' => array( 'Card heading (right side)', 'text', '' ),
		'promise_items' => array( 'Card points, one per line (4 work best)', 'textarea', '' ),
		'read_label'    => array( 'Button on each case study', 'text', '' ),
		'web_label'     => array( 'Link to the website design case study', 'text', 'Shown only when a website case study is linked.' ),
		'cta_title'     => array( 'Bottom box heading', 'text', '' ),
		'cta_text'      => array( 'Bottom box text', 'textarea', '' ),
		'cta_label'     => array( 'Bottom box button text', 'text', '' ),
		'cta_url'       => array( 'Bottom box button link', 'url', 'Blank = Contact Us page.' ),
		'cta_link'      => array( 'Bottom box portfolio link text', 'text', 'Links to the Portfolio page.' ),
	);
}

/**
 * Register the meta box on pages that use the Case Studies template.
 *
 * @param WP_Post $post Page.
 */
function sln_cs_hub_register_meta_box( $post ) {
	if ( SLN_CS_HUB_TEMPLATE !== get_page_template_slug( $post ) ) {
		return;
	}
	add_meta_box( 'sln-cs-hub', __( 'Case Studies Page — text', 'smart-leading-net' ), 'sln_cs_hub_render_meta_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes_page', 'sln_cs_hub_register_meta_box' );

/**
 * Render the meta box.
 *
 * @param WP_Post $post Page.
 */
function sln_cs_hub_render_meta_box( $post ) {
	$saved    = get_post_meta( $post->ID, SLN_CS_HUB_META, true );
	$saved    = is_array( $saved ) ? $saved : array();
	$defaults = sln_cs_hub_defaults();
	wp_nonce_field( 'sln_cs_hub_save', 'sln_cs_hub_nonce' );
	echo '<p>' . esc_html__( 'The case studies listed on this page are the published Case Studies (website design ones are linked from their growth case study). Leave a field empty to use the default text shown in grey.', 'smart-leading-net' ) . '</p>';
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( sln_cs_hub_fields() as $key => $field ) {
		$id    = 'sln-cs-hub-' . $key;
		$value = isset( $saved[ $key ] ) ? $saved[ $key ] : '';
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field[0] ) . '</label></th><td>';
		if ( 'textarea' === $field[1] ) {
			printf( '<textarea id="%1$s" name="sln_cs_hub[%2$s]" rows="4" class="large-text" placeholder="%3$s">%4$s</textarea>', esc_attr( $id ), esc_attr( $key ), esc_attr( $defaults[ $key ] ), esc_textarea( $value ) );
		} else {
			printf( '<input id="%1$s" type="%2$s" name="sln_cs_hub[%3$s]" value="%4$s" class="large-text" placeholder="%5$s">', esc_attr( $id ), esc_attr( $field[1] ), esc_attr( $key ), esc_attr( $value ), esc_attr( $defaults[ $key ] ) );
		}
		if ( $field[2] ) {
			echo '<p class="description">' . esc_html( $field[2] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Save the meta box.
 *
 * @param int $post_id Page ID.
 */
function sln_cs_hub_save( $post_id ) {
	if ( ! isset( $_POST['sln_cs_hub_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sln_cs_hub_nonce'] ) ), 'sln_cs_hub_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$raw = isset( $_POST['sln_cs_hub'] ) && is_array( $_POST['sln_cs_hub'] ) ? wp_unslash( $_POST['sln_cs_hub'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
	$out = array();
	foreach ( sln_cs_hub_fields() as $key => $field ) {
		$value = isset( $raw[ $key ] ) ? $raw[ $key ] : '';
		if ( 'url' === $field[1] ) {
			$out[ $key ] = esc_url_raw( $value );
		} elseif ( 'textarea' === $field[1] ) {
			$out[ $key ] = sanitize_textarea_field( $value );
		} else {
			$out[ $key ] = sanitize_text_field( $value );
		}
	}
	update_post_meta( $post_id, SLN_CS_HUB_META, $out );
}
add_action( 'save_post_page', 'sln_cs_hub_save' );

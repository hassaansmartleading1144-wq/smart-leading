<?php
/**
 * Homepage text — editable in a meta box on the page set as the front page.
 *
 * Every field has a default equal to the approved homepage copy
 * (25 Nov 2026), so an empty field shows the default text. Logos, images
 * and icons stay in the section templates (template-parts/home/).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_HOME_META', '_sln_home' );

/**
 * Section and field definitions.
 *
 * Field: key => [ label, type, default ] where type is text|textarea|url|lines.
 * Rows:  key => [ label, 'rows', sub-fields, default rows ] — a fixed number of rows.
 *
 * @return array<string, array{label:string, fields:array}>
 */
function sln_home_content_schema() {
	$services = array();
	foreach ( sln_home_services() as $s ) {
		$services[] = array(
			'title'   => $s['title'],
			'benefit' => $s['benefit'],
			'details' => implode( "\n", $s['details'] ),
			'note'    => isset( $s['note'] ) ? $s['note'] : '',
			'url'     => $s['url'],
		);
	}

	return array(
		'hero'     => array(
			'label'  => '1. Banner',
			'fields' => array(
				'reviews'      => array( 'Google reviews count', 'text', '100+' ),
				'rating'       => array( 'Google rating (e.g. 4.9). Shows stars when filled', 'text', '' ),
				'reviews_url'  => array( 'Google reviews link (optional)', 'url', '' ),
				'trust_sub'    => array( 'Line under the reviews (when no rating)', 'text', 'From clients in the USA & Australia' ),
				'card_a_value' => array( 'Stat card 1 number', 'text', '100k+' ),
				'card_a_label' => array( 'Stat card 1 label', 'text', 'Leads generated' ),
				'card_b_value' => array( 'Stat card 2 number', 'text', '3x' ),
				'card_b_label' => array( 'Stat card 2 label', 'text', 'Average ROAS improvement' ),
				'slides'       => array(
					'Rotating slides',
					'rows',
					array(
						'lead'   => array( 'Headline, first line', 'text' ),
						'accent' => array( 'Headline, orange line', 'text' ),
						'text'   => array( 'Text', 'textarea' ),
						'cta'    => array( 'Button text', 'text' ),
					),
					array(
						array( 'lead' => 'Want more customers,', 'accent' => 'sales and appointments?', 'text' => 'Get a dedicated team for SEO, paid ads, websites and sales automation. We work together to bring you more of the customers your business needs.', 'cta' => 'Let’s talk about your business' ),
						array( 'lead' => 'Spending on marketing but', 'accent' => 'not getting enough sales?', 'text' => 'We find where you are losing customers and improve your ads, website, tracking and follow ups.', 'cta' => 'Review my marketing' ),
						array( 'lead' => 'Want customers to find you', 'accent' => 'before your competitors?', 'text' => 'Build your presence on Google, Maps and AI search. Give buyers a reason to trust your business.', 'cta' => 'Improve my visibility' ),
					),
				),
			),
		),
		'partners' => array(
			'label'  => '2. Partner logos strip',
			'fields' => array(
				'items' => array(
					'Badges (logos stay the same)',
					'rows',
					array(
						'name' => array( 'Name', 'text' ),
						'note' => array( 'Small text', 'text' ),
						'url'  => array( 'Link (optional)', 'url' ),
					),
					array(
						array( 'name' => 'Google Premier Partner', 'note' => 'Ads, Search & Analytics', 'url' => 'https://www.google.com/partners/agency?id=7238450490' ),
						array( 'name' => 'Meta Certified', 'note' => 'Facebook & Instagram', 'url' => '' ),
						array( 'name' => 'IBM', 'note' => 'AI agent certification', 'url' => '' ),
						array( 'name' => 'Shopify Partner', 'note' => 'Store development', 'url' => '' ),
						array( 'name' => 'WordPress', 'note' => 'Custom development', 'url' => '' ),
					),
				),
			),
		),
		'why'      => array(
			'label'  => '3. Why Smart Leading Solutions',
			'fields' => array(
				'eyebrow' => array( 'Small label', 'text', 'Why Smart Leading Solutions?' ),
				'title'   => array( 'Headline, first line', 'text', 'Good people.' ),
				'accent'  => array( 'Headline, second line', 'text', 'Working for your business.' ),
				'text'    => array( 'Text', 'textarea', 'When you hire us, you get a team that knows your market, cares about your money and takes responsibility for the work.' ),
				'btn'     => array( 'Button text', 'text', 'Meet your marketing team' ),
				'reasons' => array(
					'Reasons (icons stay the same)',
					'rows',
					array(
						'title' => array( 'Title', 'text' ),
						'text'  => array( 'Text', 'textarea' ),
					),
					array(
						array( 'title' => 'Your own dedicated team', 'text' => 'Experienced specialists in SEO, ads, design, development and automation work on your project. You know who is doing the work.' ),
						array( 'title' => 'We know what makes your customers buy', 'text' => 'We study their needs, fears, interests and buying habits, so your marketing speaks to the right people.' ),
						array( 'title' => 'Your money is spent with a purpose', 'text' => 'We track real leads, bookings and sales. You can see what works and where your budget goes.' ),
						array( 'title' => 'Everything stays yours', 'text' => 'Your website, ad accounts and customer data remain under your ownership. You stay in control.' ),
					),
				),
			),
		),
		'services' => array(
			'label'  => '4. Services',
			'fields' => array(
				'eyebrow'    => array( 'Small label', 'text', 'Our services' ),
				'title'      => array( 'Headline, first line', 'text', 'What do you need to' ),
				'accent'     => array( 'Headline, blue line', 'text', 'grow your business?' ),
				'text'       => array( 'Text', 'textarea', 'Choose the service you need, or let us take care of your entire marketing and sales setup.' ),
				'link_label' => array( 'Link text on each card', 'text', 'Explore service' ),
				'cards'      => array(
					'Service cards (logos stay the same)',
					'rows',
					array(
						'title'   => array( 'Title', 'text' ),
						'benefit' => array( 'Benefit line', 'text' ),
						'details' => array( 'Tags, one per line', 'lines' ),
						'note'    => array( 'Note (optional)', 'text' ),
						'url'     => array( 'Link', 'url' ),
					),
					$services,
				),
			),
		),
		'offer'    => array(
			'label'  => '5. Offer band',
			'fields' => array(
				'title'  => array( 'Headline, first line', 'text', 'No sales growth?' ),
				'accent' => array( 'Headline, second line', 'text', 'No covered agency fee.' ),
				'text'   => array( 'Text', 'textarea', 'For eligible businesses, we agree on a sales target and measure the results together. If we miss the agreed target, the covered agency fee is waived.' ),
				'note'   => array( 'Small print', 'textarea', 'Subject to eligibility and written terms. Advertising and third party costs are separate.' ),
				'btn'    => array( 'Button text', 'text', 'See if you qualify' ),
			),
		),
		'leads'    => array(
			'label'  => '6. Lead tracking & sales',
			'fields' => array(
				'eyebrow' => array( 'Small label', 'text', 'Lead tracking & sales management' ),
				'title'   => array( 'Headline, first line', 'text', 'Never let a good lead' ),
				'accent'  => array( 'Headline, blue line', 'text', 'go to waste.' ),
				'text'    => array( 'Text', 'textarea', 'We connect your website, ads, phone calls and GoHighLevel CRM so your team can track every inquiry, follow up and manage sales in one place.' ),
				'btn'     => array( 'Button text', 'text', 'Improve my sales process' ),
				'steps'   => array(
					'Steps (icons stay the same)',
					'rows',
					array(
						'title' => array( 'Title', 'text' ),
						'text'  => array( 'Text', 'textarea' ),
					),
					array(
						array( 'title' => 'Know where every lead comes from', 'text' => 'Connect your Google Ads, Meta Ads, SEO and website to accurate call, form and sales tracking.' ),
						array( 'title' => 'Follow up while customers are interested', 'text' => 'Use automated emails, texts, calendars and AI agents to reply and book appointments faster.' ),
						array( 'title' => 'See what brings in revenue', 'text' => 'Manage pipelines, quotes and customer records, and connect closed sales to the campaigns that generated them.' ),
					),
				),
			),
		),
		'clients'  => array(
			'label'  => '7. Client work',
			'fields' => array(
				'eyebrow'     => array( 'Small label', 'text', 'Our client work' ),
				'title'       => array( 'Headline, first line', 'text', 'From their first customers to' ),
				'accent'      => array( 'Headline, blue line', 'text', 'million dollar businesses.' ),
				'count'       => array( 'Big number (digits only)', 'text', '30' ),
				'suffix'      => array( 'After the number', 'text', '+' ),
				'metric_text' => array( 'Text beside the number', 'textarea', 'Businesses helped to grow, with selected clients reaching over $1 million in annual sales.' ),
				'link_label'  => array( 'Link text on each card', 'text', 'Visit client website' ),
				'cards'       => array(
					'Client cards (screenshots stay the same)',
					'rows',
					array(
						'name' => array( 'Client name', 'text' ),
						'text' => array( 'Text', 'textarea' ),
						'url'  => array( 'Website', 'url' ),
					),
					array(
						array( 'name' => 'Kitchen Cabinet Design', 'text' => 'Built online demand and supported expansion into two locations.', 'url' => 'https://www.kitchencabinetdesign.us/' ),
						array( 'name' => 'Columbus Cabinets City', 'text' => 'Helped grow cabinet sales and expand into flooring.', 'url' => 'https://columbuscabinetscity.com/' ),
						array( 'name' => 'Badger Granite', 'text' => 'Helped build countertop demand and expand into cabinets.', 'url' => 'https://badgergranite.com/' ),
					),
				),
			),
		),
		'final'    => array(
			'label'  => '8. Final call to action',
			'fields' => array(
				'eyebrow'     => array( 'Small label', 'text', 'Let’s talk' ),
				'title'       => array( 'Headline, first line', 'text', 'Tell us what is' ),
				'accent'      => array( 'Headline, underlined line', 'text', 'holding your business back.' ),
				'text'        => array( 'Text', 'textarea', 'More customers? Poor lead quality? A website that does not sell? We will look at your business and discuss what needs to change.' ),
				'placeholder' => array( 'Website box placeholder', 'text', 'Enter your website' ),
				'btn'         => array( 'Button text', 'text', 'Get my free proposal' ),
			),
		),
	);
}

/**
 * Homepage text: saved values merged over the defaults (empty = default).
 *
 * @return array<string, array>
 */
function sln_home_content() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$page_id = (int) get_option( 'page_on_front' );
	$saved   = $page_id ? get_post_meta( $page_id, SLN_HOME_META, true ) : array();
	$saved   = is_array( $saved ) ? $saved : array();
	$cache   = array();

	foreach ( sln_home_content_schema() as $sec => $section ) {
		$in = isset( $saved[ $sec ] ) && is_array( $saved[ $sec ] ) ? $saved[ $sec ] : array();
		foreach ( $section['fields'] as $key => $field ) {
			if ( 'rows' === $field[1] ) {
				$rows = array();
				foreach ( $field[3] as $i => $default_row ) {
					$row_in = isset( $in[ $key ][ $i ] ) && is_array( $in[ $key ][ $i ] ) ? $in[ $key ][ $i ] : array();
					$row    = array();
					foreach ( $field[2] as $sub => $sub_field ) {
						$value       = isset( $row_in[ $sub ] ) ? trim( (string) $row_in[ $sub ] ) : '';
						$row[ $sub ] = '' !== $value ? $value : ( isset( $default_row[ $sub ] ) ? $default_row[ $sub ] : '' );
						if ( 'lines' === $sub_field[1] ) {
							$row[ $sub ] = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $row[ $sub ] ) ) ) );
						}
					}
					$rows[] = $row;
				}
				$cache[ $sec ][ $key ] = $rows;
			} else {
				$value                 = isset( $in[ $key ] ) ? trim( (string) $in[ $key ] ) : '';
				$cache[ $sec ][ $key ] = '' !== $value ? $value : $field[2];
			}
		}
	}
	return $cache;
}

/**
 * Register the meta box on the front page.
 *
 * @param WP_Post $post Page.
 */
function sln_home_register_meta_box( $post ) {
	if ( (int) get_option( 'page_on_front' ) !== (int) $post->ID ) {
		return;
	}
	add_meta_box( 'sln-home-content', __( 'Homepage — text', 'smart-leading-net' ), 'sln_home_render_meta_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes_page', 'sln_home_register_meta_box' );

/**
 * Render one input.
 *
 * @param string $name        Input name.
 * @param string $type        text|textarea|url|lines.
 * @param string $value       Saved value.
 * @param string $placeholder Default text.
 * @param string $label       Label.
 */
function sln_home_render_input( $name, $type, $value, $placeholder, $label ) {
	$id = 'sln-home-' . md5( $name );
	echo '<p class="sln-home-field"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
	if ( 'textarea' === $type || 'lines' === $type ) {
		printf( '<textarea id="%1$s" name="%2$s" rows="%3$d" class="large-text" placeholder="%4$s">%5$s</textarea>', esc_attr( $id ), esc_attr( $name ), 'lines' === $type ? 5 : 3, esc_attr( $placeholder ), esc_textarea( $value ) );
	} else {
		printf( '<input id="%1$s" type="%2$s" name="%3$s" value="%4$s" class="large-text" placeholder="%5$s">', esc_attr( $id ), 'url' === $type ? 'url' : 'text', esc_attr( $name ), esc_attr( $value ), esc_attr( $placeholder ) );
	}
	echo '</p>';
}

/**
 * Render the meta box.
 *
 * @param WP_Post $post Page.
 */
function sln_home_render_meta_box( $post ) {
	$saved = get_post_meta( $post->ID, SLN_HOME_META, true );
	$saved = is_array( $saved ) ? $saved : array();
	wp_nonce_field( 'sln_home_save', 'sln_home_nonce' );
	?>
	<style>
		#sln-home-content details{border:1px solid #dcdcde;border-radius:6px;margin:0 0 10px;background:#fff}
		#sln-home-content summary{cursor:pointer;padding:12px 14px;font-weight:600;font-size:14px}
		#sln-home-content .sln-home-sec{padding:4px 14px 14px}
		#sln-home-content .sln-home-field label{display:block;font-weight:600;margin-bottom:4px}
		#sln-home-content fieldset{border:1px solid #e5e5e5;border-radius:6px;padding:4px 12px 8px;margin:0 0 10px;background:#f9f9f9}
		#sln-home-content legend{font-weight:600;padding:0 6px}
	</style>
	<p><?php esc_html_e( 'Edit the homepage text here. Leave a field empty to use the default text shown in grey. Logos, images and icons stay the same.', 'smart-leading-net' ); ?></p>
	<?php
	foreach ( sln_home_content_schema() as $sec => $section ) {
		$in = isset( $saved[ $sec ] ) && is_array( $saved[ $sec ] ) ? $saved[ $sec ] : array();
		echo '<details><summary>' . esc_html( $section['label'] ) . '</summary><div class="sln-home-sec">';
		foreach ( $section['fields'] as $key => $field ) {
			if ( 'rows' === $field[1] ) {
				echo '<h4>' . esc_html( $field[0] ) . '</h4>';
				foreach ( $field[3] as $i => $default_row ) {
					echo '<fieldset><legend>' . esc_html( sprintf( '%d', $i + 1 ) ) . '</legend>';
					foreach ( $field[2] as $sub => $sub_field ) {
						$value = isset( $in[ $key ][ $i ][ $sub ] ) ? (string) $in[ $key ][ $i ][ $sub ] : '';
						$ph    = isset( $default_row[ $sub ] ) ? (string) $default_row[ $sub ] : '';
						sln_home_render_input( "sln_home[$sec][$key][$i][$sub]", $sub_field[1], $value, $ph, $sub_field[0] );
					}
					echo '</fieldset>';
				}
			} else {
				$value = isset( $in[ $key ] ) ? (string) $in[ $key ] : '';
				sln_home_render_input( "sln_home[$sec][$key]", $field[1], $value, $field[2], $field[0] );
			}
		}
		echo '</div></details>';
	}
}

/**
 * Sanitize one value by field type.
 *
 * @param mixed  $value Raw value.
 * @param string $type  Field type.
 * @return string
 */
function sln_home_sanitize_value( $value, $type ) {
	$value = is_scalar( $value ) ? (string) $value : '';
	if ( 'url' === $type ) {
		return esc_url_raw( $value );
	}
	if ( 'textarea' === $type || 'lines' === $type ) {
		return sanitize_textarea_field( $value );
	}
	return sanitize_text_field( $value );
}

/**
 * Save the meta box.
 *
 * @param int $post_id Page ID.
 */
function sln_home_save( $post_id ) {
	if ( ! isset( $_POST['sln_home_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sln_home_nonce'] ) ), 'sln_home_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$raw = isset( $_POST['sln_home'] ) && is_array( $_POST['sln_home'] ) ? wp_unslash( $_POST['sln_home'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field below.
	$out = array();
	foreach ( sln_home_content_schema() as $sec => $section ) {
		$in = isset( $raw[ $sec ] ) && is_array( $raw[ $sec ] ) ? $raw[ $sec ] : array();
		foreach ( $section['fields'] as $key => $field ) {
			if ( 'rows' === $field[1] ) {
				foreach ( $field[3] as $i => $default_row ) {
					foreach ( $field[2] as $sub => $sub_field ) {
						$out[ $sec ][ $key ][ $i ][ $sub ] = sln_home_sanitize_value( isset( $in[ $key ][ $i ][ $sub ] ) ? $in[ $key ][ $i ][ $sub ] : '', $sub_field[1] );
					}
				}
			} else {
				$out[ $sec ][ $key ] = sln_home_sanitize_value( isset( $in[ $key ] ) ? $in[ $key ] : '', $field[1] );
			}
		}
	}
	update_post_meta( $post_id, SLN_HOME_META, $out );
}
add_action( 'save_post_page', 'sln_home_save' );

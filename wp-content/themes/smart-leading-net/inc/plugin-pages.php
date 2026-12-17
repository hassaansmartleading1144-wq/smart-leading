<?php
/**
 * Plugin landing pages (first: Catazilo at /plugins/catazilo/).
 *
 * All visible copy lives in the page's Gutenberg blocks. This file only adds
 * what blocks cannot: the stylesheet and script, the breadcrumb, structured
 * data built from the page itself, and title/description/Open Graph tags when
 * no SEO plugin (Rank Math on live) is active.
 *
 * Section styles hang off CSS classes on core blocks (Group, Columns,
 * Gallery, Details). Icons are CSS classes such as "pl-ico-filter".
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SLN_PLUGIN_PAGE_TEMPLATE', 'plugin-page-template.php' );

/**
 * Per-plugin facts used for structured data, keyed by page slug.
 * Visible text is not taken from here.
 *
 * @return array<string, array<string, string>>
 */
function sln_plugin_page_definitions() {
	return array(
		'catazilo' => array(
			'name'         => 'Catazilo – Product Catalog Manager',
			'short'        => 'Catazilo',
			'download'     => 'https://wordpress.org/plugins/catazilo/',
			'support'      => 'https://wordpress.org/support/plugin/catazilo/',
			'requirements' => 'WordPress 6.4 or later, PHP 8.0 or later',
			'license'      => 'https://www.gnu.org/licenses/gpl-2.0.html',
			'logo'         => 'catazilo-logo.webp',
			'og_image'     => 'catazilo-og.webp',
		),
	);
}

/**
 * Is the current request a plugin landing page?
 *
 * @return bool
 */
function sln_plugin_page_is() {
	return is_page() && is_page_template( SLN_PLUGIN_PAGE_TEMPLATE );
}

/**
 * Facts for the current plugin page, or an empty array.
 *
 * @param int $post_id Page ID. Defaults to the queried page.
 * @return array<string, string>
 */
function sln_plugin_page_facts( $post_id = 0 ) {
	$post = get_post( $post_id ? $post_id : get_queried_object_id() );
	$defs = sln_plugin_page_definitions();

	return ( $post && isset( $defs[ $post->post_name ] ) ) ? $defs[ $post->post_name ] : array();
}

/**
 * URL of a Media Library file by its uploaded file name (any year/month folder).
 *
 * @param string $file File name, e.g. catazilo-logo.webp.
 * @return string
 */
function sln_plugin_page_media_url( $file ) {
	if ( '' === $file ) {
		return '';
	}

	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_wp_attached_file',
					'value'   => '/' . $file,
					'compare' => 'LIKE',
				),
			),
		)
	);

	return $found ? (string) wp_get_attachment_url( $found[0] ) : '';
}

/**
 * /plugins/ has no hub page yet: send it to the only plugin page.
 */
function sln_plugin_page_hub_redirect() {
	if ( ! is_page() ) {
		return;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || 'plugins' !== $post->post_name || 0 !== (int) $post->post_parent ) {
		return;
	}

	$children = get_pages(
		array(
			'parent'      => $post->ID,
			'post_status' => 'publish',
			'sort_column' => 'menu_order',
		)
	);

	if ( 1 === count( $children ) ) {
		wp_safe_redirect( get_permalink( $children[0] ), 302 );
		exit;
	}
}
add_action( 'template_redirect', 'sln_plugin_page_hub_redirect' );

/**
 * Body class.
 *
 * @param array<int, string> $classes Classes.
 * @return array<int, string>
 */
function sln_plugin_page_body_class( $classes ) {
	if ( sln_plugin_page_is() ) {
		$classes[] = 'sln-plugin-page';
	}

	return $classes;
}
add_filter( 'body_class', 'sln_plugin_page_body_class' );

/**
 * Front-end assets.
 */
function sln_plugin_page_enqueue() {
	if ( ! sln_plugin_page_is() ) {
		return;
	}

	$css = SLN_THEME_DIR . '/assets/css/plugin-page.css';
	$js  = SLN_THEME_DIR . '/assets/js/plugin-page.js';

	wp_enqueue_style(
		'sln-plugin-page',
		SLN_THEME_URI . '/assets/css/plugin-page.css',
		array( 'sln-main' ),
		SLN_THEME_VERSION . '.' . ( file_exists( $css ) ? filemtime( $css ) : '0' )
	);

	wp_enqueue_script(
		'sln-plugin-page',
		SLN_THEME_URI . '/assets/js/plugin-page.js',
		array(),
		SLN_THEME_VERSION . '.' . ( file_exists( $js ) ? filemtime( $js ) : '0' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sln_plugin_page_enqueue' );

/**
 * Show the same section styles inside the block editor, so editors see the
 * real layout while they change text. Animations are front-end only.
 */
function sln_plugin_page_editor_styles() {
	if ( ! is_admin() ) {
		return;
	}

	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! $post_id || SLN_PLUGIN_PAGE_TEMPLATE !== get_page_template_slug( $post_id ) ) {
		return;
	}

	$css = SLN_THEME_DIR . '/assets/css/plugin-page.css';

	wp_enqueue_style(
		'sln-plugin-page-editor',
		SLN_THEME_URI . '/assets/css/plugin-page.css',
		array(),
		SLN_THEME_VERSION . '.' . ( file_exists( $css ) ? filemtime( $css ) : '0' )
	);
}
add_action( 'enqueue_block_assets', 'sln_plugin_page_editor_styles' );

/**
 * Breadcrumb trail for the current page: Home, then each ancestor that is
 * published, then the page itself.
 *
 * @return array<int, array{name: string, url: string}>
 */
function sln_plugin_page_trail() {
	$post  = get_queried_object();
	$trail = array(
		array(
			'name' => __( 'Home', 'smart-leading-net' ),
			'url'  => home_url( '/' ),
		),
	);

	if ( ! $post instanceof WP_Post ) {
		return $trail;
	}

	foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor_id ) {
		$trail[] = array(
			'name' => get_the_title( $ancestor_id ),
			'url'  => 'publish' === get_post_status( $ancestor_id ) ? get_permalink( $ancestor_id ) : '',
		);
	}

	$facts   = sln_plugin_page_facts( $post->ID );
	$trail[] = array(
		'name' => ! empty( $facts['short'] ) ? $facts['short'] : get_the_title( $post ),
		'url'  => get_permalink( $post ),
	);

	return $trail;
}

/**
 * Print the breadcrumb.
 */
function sln_plugin_page_breadcrumb() {
	$trail = sln_plugin_page_trail();
	$last  = count( $trail ) - 1;

	echo '<nav class="pl-crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'smart-leading-net' ) . '"><ol>';

	foreach ( $trail as $i => $item ) {
		if ( $i === $last ) {
			echo '<li><span aria-current="page">' . esc_html( $item['name'] ) . '</span></li>';
		} elseif ( '' !== $item['url'] ) {
			echo '<li><a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['name'] ) . '</a></li>';
		} else {
			echo '<li><span>' . esc_html( $item['name'] ) . '</span></li>';
		}
	}

	echo '</ol></nav>';
}

/**
 * Plain text of a block's rendered HTML.
 *
 * @param string $html HTML.
 * @return string
 */
function sln_plugin_page_text( $html ) {
	return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( html_entity_decode( $html, ENT_QUOTES, 'UTF-8' ) ) ) );
}

/**
 * Questions and answers from the page's Details blocks, so the FAQ schema
 * always matches what visitors read.
 *
 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
 * @return array<int, array{q: string, a: string}>
 */
function sln_plugin_page_faq_items( $blocks ) {
	$items = array();

	foreach ( $blocks as $block ) {
		if ( 'core/details' === $block['blockName'] ) {
			// The question is the block's <summary> element (not a comment attribute).
			$question = preg_match( '#<summary[^>]*>(.*?)</summary>#s', (string) $block['innerHTML'], $m ) ? sln_plugin_page_text( $m[1] ) : '';
			$answer   = '';

			foreach ( $block['innerBlocks'] as $inner ) {
				$answer .= ' ' . render_block( $inner );
			}

			$answer = sln_plugin_page_text( $answer );

			if ( '' !== $question && '' !== $answer ) {
				$items[] = array(
					'q' => $question,
					'a' => $answer,
				);
			}
		} elseif ( ! empty( $block['innerBlocks'] ) ) {
			$items = array_merge( $items, sln_plugin_page_faq_items( $block['innerBlocks'] ) );
		}
	}

	return $items;
}

/**
 * Image URLs from the page's Gallery blocks (the screenshot gallery).
 *
 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
 * @return array<int, string>
 */
function sln_plugin_page_screenshots( $blocks ) {
	$urls = array();

	foreach ( $blocks as $block ) {
		if ( 'core/gallery' === $block['blockName'] ) {
			foreach ( $block['innerBlocks'] as $image ) {
				if ( ! empty( $image['attrs']['id'] ) ) {
					$urls[] = (string) wp_get_attachment_url( (int) $image['attrs']['id'] );
				}
			}
		} elseif ( ! empty( $block['innerBlocks'] ) ) {
			$urls = array_merge( $urls, sln_plugin_page_screenshots( $block['innerBlocks'] ) );
		}
	}

	return array_values( array_filter( $urls ) );
}

/**
 * Page description: Rank Math's, else the page excerpt.
 *
 * @param int $post_id Page ID.
 * @return string
 */
function sln_plugin_page_description( $post_id ) {
	$desc = (string) get_post_meta( $post_id, 'rank_math_description', true );

	return '' !== $desc ? $desc : sln_plugin_page_text( get_the_excerpt( $post_id ) );
}

/**
 * Structured data: SoftwareApplication, BreadcrumbList and FAQPage.
 * No ratings or reviews are included.
 */
function sln_plugin_page_schema() {
	if ( ! sln_plugin_page_is() ) {
		return;
	}

	$post_id = get_queried_object_id();
	$facts   = sln_plugin_page_facts( $post_id );

	if ( ! $facts ) {
		return;
	}

	$blocks = parse_blocks( (string) get_post_field( 'post_content', $post_id ) );
	$url    = get_permalink( $post_id );
	$org    = array(
		'@type' => 'Organization',
		'@id'   => home_url( '/#organization' ),
		'name'  => 'Smart Leading Solutions LLC',
		'url'   => home_url( '/' ),
	);

	$app = array(
		'@type'                => 'SoftwareApplication',
		'@id'                  => $url . '#software',
		'name'                 => $facts['name'],
		'alternateName'        => $facts['short'],
		'description'          => sln_plugin_page_description( $post_id ),
		'url'                  => $url,
		'downloadUrl'          => $facts['download'],
		'applicationCategory'  => 'BusinessApplication',
		'applicationSubCategory' => 'WordPress plugin',
		'operatingSystem'      => 'WordPress',
		'softwareRequirements' => $facts['requirements'],
		'license'              => $facts['license'],
		'isAccessibleForFree'  => true,
		'offers'               => array(
			'@type'         => 'Offer',
			'price'         => '0',
			'priceCurrency' => 'USD',
		),
		'author'               => $org,
		'publisher'            => $org,
	);

	$logo = sln_plugin_page_media_url( $facts['logo'] );
	if ( $logo ) {
		$app['image'] = $logo;
	}

	$shots = sln_plugin_page_screenshots( $blocks );
	if ( $shots ) {
		$app['screenshot'] = $shots;
	}

	$crumbs = array();
	foreach ( sln_plugin_page_trail() as $i => $item ) {
		$crumb = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $item['name'],
		);
		if ( '' !== $item['url'] ) {
			$crumb['item'] = $item['url'];
		}
		$crumbs[] = $crumb;
	}

	$graph = array(
		$app,
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $url . '#breadcrumb',
			'itemListElement' => $crumbs,
		),
	);

	$faq = array();
	foreach ( sln_plugin_page_faq_items( $blocks ) as $item ) {
		$faq[] = array(
			'@type'          => 'Question',
			'name'           => $item['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $item['a'],
			),
		);
	}
	if ( $faq ) {
		$graph[] = array(
			'@type'      => 'FAQPage',
			'@id'        => $url . '#faq',
			'mainEntity' => $faq,
		);
	}

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => $graph,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		)
	);
}
add_action( 'wp_head', 'sln_plugin_page_schema', 30 );

/**
 * Whether an SEO plugin prints titles, descriptions and Open Graph tags.
 *
 * @return bool
 */
function sln_plugin_page_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

/**
 * Document title from the Rank Math title field when Rank Math is not active.
 *
 * @param string $title Title.
 * @return string
 */
function sln_plugin_page_document_title( $title ) {
	if ( ! sln_plugin_page_is() || sln_plugin_page_seo_plugin_active() ) {
		return $title;
	}

	$custom = (string) get_post_meta( get_queried_object_id(), 'rank_math_title', true );

	return '' !== $custom ? $custom : $title;
}
add_filter( 'pre_get_document_title', 'sln_plugin_page_document_title', 20 );

/**
 * Description and Open Graph / Twitter tags when no SEO plugin prints them.
 * The canonical link comes from WordPress core (rel_canonical) or Rank Math.
 */
function sln_plugin_page_meta_tags() {
	if ( ! sln_plugin_page_is() || sln_plugin_page_seo_plugin_active() ) {
		return;
	}

	$post_id = get_queried_object_id();
	$facts   = sln_plugin_page_facts( $post_id );
	$title   = (string) get_post_meta( $post_id, 'rank_math_title', true );
	$title   = '' !== $title ? $title : get_the_title( $post_id );
	$desc    = sln_plugin_page_description( $post_id );
	$image   = (string) get_post_meta( $post_id, 'rank_math_facebook_image', true );

	if ( '' === $image && $facts ) {
		$image = sln_plugin_page_media_url( $facts['og_image'] );
	}

	$tags = array(
		array( 'name', 'description', $desc ),
		array( 'property', 'og:type', 'website' ),
		array( 'property', 'og:site_name', get_bloginfo( 'name' ) ),
		array( 'property', 'og:title', $title ),
		array( 'property', 'og:description', $desc ),
		array( 'property', 'og:url', get_permalink( $post_id ) ),
		array( 'property', 'og:image', $image ),
		array( 'property', 'og:image:width', $image ? '1200' : '' ),
		array( 'property', 'og:image:height', $image ? '630' : '' ),
		array( 'property', 'og:image:alt', $image ? $title : '' ),
		array( 'name', 'twitter:card', 'summary_large_image' ),
		array( 'name', 'twitter:title', $title ),
		array( 'name', 'twitter:description', $desc ),
		array( 'name', 'twitter:image', $image ),
	);

	foreach ( $tags as $tag ) {
		if ( '' !== $tag[2] ) {
			printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $tag[0] ), esc_attr( $tag[1] ), esc_attr( $tag[2] ) );
		}
	}
}
add_action( 'wp_head', 'sln_plugin_page_meta_tags', 2 );

/**
 * Preload the hero screenshot (the first image in the page content).
 */
function sln_plugin_page_preload_hero() {
	if ( ! sln_plugin_page_is() ) {
		return;
	}

	$blocks = parse_blocks( (string) get_post_field( 'post_content', get_queried_object_id() ) );
	$first  = sln_plugin_page_first_image( $blocks, 'pl-hero__shot' );

	if ( $first ) {
		$src = wp_get_attachment_image_src( $first, 'full' );
		$set = wp_get_attachment_image_srcset( $first, 'full' );

		if ( $src ) {
			printf(
				'<link rel="preload" as="image" href="%s"%s fetchpriority="high">' . "\n",
				esc_url( $src[0] ),
				$set ? ' imagesrcset="' . esc_attr( $set ) . '" imagesizes="(max-width: 900px) 100vw, 640px"' : ''
			);
		}
	}
}
add_action( 'wp_head', 'sln_plugin_page_preload_hero', 3 );

/**
 * Attachment ID of the first Image block with the given class.
 *
 * @param array<int, array<string, mixed>> $blocks Parsed blocks.
 * @param string                           $class  CSS class.
 * @return int
 */
function sln_plugin_page_first_image( $blocks, $class ) {
	foreach ( $blocks as $block ) {
		if ( 'core/image' === $block['blockName'] && ! empty( $block['attrs']['id'] ) && false !== strpos( (string) ( $block['attrs']['className'] ?? '' ), $class ) ) {
			return (int) $block['attrs']['id'];
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			$found = sln_plugin_page_first_image( $block['innerBlocks'], $class );

			if ( $found ) {
				return $found;
			}
		}
	}

	return 0;
}

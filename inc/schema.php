<?php
/**
 * Structured data (JSON-LD).
 *
 * Skipped automatically when Yoast SEO or Rank Math are handling schema.
 *
 * @package Bagheri_Tools
 */

defined( 'ABSPATH' ) || exit;

/**
 * Should the theme print its own schema?
 *
 * @return bool
 */
function bt_schema_enabled() {
	$enabled = ! ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) );

	/**
	 * Filter whether the theme prints JSON-LD.
	 *
	 * @param bool $enabled Enabled.
	 */
	return (bool) apply_filters( 'bt_print_schema', $enabled );
}

/**
 * Print organisation + website schema on every page.
 *
 * @return void
 */
function bt_schema_organization() {
	if ( ! bt_schema_enabled() ) {
		return;
	}

	$options = bt_options();

	$organization = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Store',
		'@id'         => home_url( '/#organization' ),
		'name'        => get_bloginfo( 'name' ),
		'url'         => home_url( '/' ),
		'description' => get_bloginfo( 'description' ),
		'currenciesAccepted' => 'IRR',
		'paymentAccepted'    => 'کارت بانکی، پرداخت اینترنتی',
		'areaServed'         => 'IR',
	);

	if ( $options['phone'] ) {
		$organization['telephone'] = bt_to_latin_digits( $options['phone'] );
	}

	if ( $options['email'] ) {
		$organization['email'] = $options['email'];
	}

	if ( $options['address'] ) {
		$organization['address'] = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $options['address'],
			'addressCountry'  => 'IR',
		);
	}

	if ( $options['work_hours'] ) {
		$organization['openingHours'] = $options['work_hours'];
	}

	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$logo = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( $logo ) {
			$organization['logo'] = $logo[0];
			$organization['image'] = $logo[0];
		}
	}

	$social = array();
	foreach ( bt_social_links() as $link ) {
		$social[] = $link['url'];
	}
	if ( $social ) {
		$organization['sameAs'] = $social;
	}

	$website = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'WebSite',
		'@id'             => home_url( '/#website' ),
		'url'             => home_url( '/' ),
		'name'            => get_bloginfo( 'name' ),
		'description'     => get_bloginfo( 'description' ),
		'inLanguage'      => 'fa-IR',
		'publisher'       => array( '@id' => home_url( '/#organization' ) ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}&post_type=product' ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( array( $organization, $website ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
	);
}
add_action( 'wp_head', 'bt_schema_organization', 20 );

/**
 * Blog posting schema on single posts.
 *
 * @return void
 */
function bt_schema_article() {
	if ( ! is_singular( 'post' ) || ! bt_schema_enabled() ) {
		return;
	}

	$post_id = get_the_ID();

	$article = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'BlogPosting',
		'@id'           => get_permalink( $post_id ) . '#article',
		'mainEntityOfPage' => array( '@type' => 'WebPage', '@id' => get_permalink( $post_id ) ),
		'headline'      => wp_strip_all_tags( get_the_title( $post_id ) ),
		'datePublished' => get_the_date( 'c', $post_id ),
		'dateModified'  => get_the_modified_date( 'c', $post_id ),
		'inLanguage'    => 'fa-IR',
		'author'        => array(
			'@type' => 'Person',
			'name'  => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ),
		),
		'publisher'     => array( '@id' => home_url( '/#organization' ) ),
		'description'   => wp_strip_all_tags( get_the_excerpt( $post_id ) ),
	);

	if ( has_post_thumbnail( $post_id ) ) {
		$image = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'bt-blog' );
		if ( $image ) {
			$article['image'] = $image[0];
		}
	}

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $article, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES )
	);
}
add_action( 'wp_head', 'bt_schema_article', 21 );

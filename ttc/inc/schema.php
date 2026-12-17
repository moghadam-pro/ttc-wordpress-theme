<?php
/**
 * Structured data (JSON-LD). Skipped when Rank Math is active, which handles it.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	function () {
		if ( ttc_has_rank_math() ) {
			return;
		}
		$data = array();

		if ( is_front_page() ) {
			$org = array(
				'@context' => 'https://schema.org',
				'@type'    => 'EducationalOrganization',
				'name'     => get_bloginfo( 'name' ),
				'url'      => home_url( '/' ),
				'slogan'   => get_bloginfo( 'description' ),
			);
			if ( has_custom_logo() ) {
				$org['logo'] = wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' );
			}
			$same = array_values( wp_list_pluck( ttc_social_links(), 'url' ) );
			if ( $same ) {
				$org['sameAs'] = $same;
			}
			$data[] = $org;
		}

		if ( is_singular( 'ttc_course' ) ) {
			$data[] = array(
				'@context'    => 'https://schema.org',
				'@type'       => 'Course',
				'name'        => get_the_title(),
				'description' => wp_strip_all_tags( get_the_excerpt() ),
				'url'         => get_permalink(),
				'inLanguage'  => 'en',
				'provider'    => array(
					'@type' => 'EducationalOrganization',
					'name'  => get_bloginfo( 'name' ),
					'sameAs' => home_url( '/' ),
				),
			);
		}

		if ( is_singular( 'ttc_teacher' ) ) {
			$person = array(
				'@context' => 'https://schema.org',
				'@type'    => 'Person',
				'name'     => get_the_title(),
				'url'      => get_permalink(),
				'jobTitle' => get_post_meta( get_the_ID(), '_ttc_role', true ),
				'worksFor' => array(
					'@type' => 'EducationalOrganization',
					'name'  => get_bloginfo( 'name' ),
				),
			);
			if ( has_post_thumbnail() ) {
				$person['image'] = get_the_post_thumbnail_url( null, 'large' );
			}
			$data[] = $person;
		}

		if ( is_singular( 'post' ) ) {
			$data[] = array(
				'@context'      => 'https://schema.org',
				'@type'         => 'Article',
				'headline'      => get_the_title(),
				'datePublished' => get_the_date( 'c' ),
				'dateModified'  => get_the_modified_date( 'c' ),
				'author'        => array(
					'@type' => 'Person',
					'name'  => get_the_author(),
				),
				'image'         => has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : null,
				'mainEntityOfPage' => get_permalink(),
			);
		}

		foreach ( $data as $item ) {
			echo '<script type="application/ld+json">' . wp_json_encode( array_filter( $item ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
		}
	}
);

/** Without an SEO plugin, give pages a meta description from their excerpt. */
add_action(
	'wp_head',
	function () {
		if ( ttc_has_rank_math() || defined( 'WPSEO_VERSION' ) ) {
			return;
		}
		$desc = '';
		if ( is_singular() ) {
			$desc = get_the_excerpt();
		} elseif ( is_front_page() ) {
			$desc = ttc_text( 'hero_text' );
		}
		$desc = trim( wp_strip_all_tags( (string) $desc ) );
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( wp_trim_words( $desc, 30, '…' ) ) . '">' . "\n";
		}
	},
	3
);

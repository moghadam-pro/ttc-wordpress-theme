<?php
/**
 * Template tags.
 *
 * @package TTC
 */

defined( 'ABSPATH' ) || exit;

/** Site logo, falls back to the site name. */
function ttc_logo() {
	$home = esc_url( home_url( '/' ) );
	if ( has_custom_logo() ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		$img     = wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class'   => 'site-logo__img',
				'alt'     => get_bloginfo( 'name' ),
				'loading' => 'eager',
			)
		);
		echo '<a class="site-logo" href="' . $home . '" rel="home">' . $img . '</a>'; // phpcs:ignore
		return;
	}
	$name = get_bloginfo( 'name' );
	$desc = get_bloginfo( 'description' );
	echo '<a class="site-logo site-logo--text" href="' . $home . '" rel="home"><span class="site-logo__mark">' . esc_html( $name ) . '</span>'; // phpcs:ignore
	if ( $desc && apply_filters( 'ttc_logo_show_tagline', false ) ) {
		echo '<span class="site-logo__name">' . esc_html( $desc ) . '</span>';
	}
	echo '</a>';
}

/**
 * Default menu items when no menu is assigned (from the approved content).
 *
 * @return array<int, array{0:string,1:string,2:string}>  [label, url, key]
 */
function ttc_default_menu_items() {
	$items = array(
		array( __( 'Home', 'ttc' ), ttc_url( 'home' ), 'home' ),
		array( __( 'Courses', 'ttc' ), ttc_url( 'courses' ), 'courses' ),
		array( __( 'Find a Teacher', 'ttc' ), ttc_url( 'teachers' ), 'teachers' ),
		array( __( 'Shop', 'ttc' ), ttc_url( 'shop' ), 'shop' ),
		array( __( 'Learning Hub', 'ttc' ), ttc_url( 'hub' ), 'hub' ),
		array( __( 'About', 'ttc' ), ttc_url( 'about' ), 'about' ),
		array( __( 'Contact', 'ttc' ), ttc_url( 'contact' ), 'contact' ),
	);
	return $items;
}

/** Which default menu key is active on this request? */
function ttc_active_section() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_post_type_archive( 'ttc_course' ) || is_singular( 'ttc_course' ) || is_tax( 'ttc_level' ) ) {
		return 'courses';
	}
	if ( is_post_type_archive( 'ttc_teacher' ) || is_singular( 'ttc_teacher' ) ) {
		return 'teachers';
	}
	if ( ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() ) ) || is_page_template( 'page-templates/shop-landing.php' ) ) {
		return 'shop';
	}
	if ( is_singular( 'post' ) || is_home() || is_category() || is_tag() || is_tax( 'ttc_tip_type' ) || is_page_template( 'page-templates/learning-hub.php' ) ) {
		return 'hub';
	}
	if ( is_page_template( 'page-templates/about.php' ) ) {
		return 'about';
	}
	if ( is_page_template( 'page-templates/contact.php' ) ) {
		return 'contact';
	}
	return '';
}

/**
 * Print a navigation menu for a location base (primary|footer).
 *
 * @param string $base  Location base.
 * @param string $class Menu CSS class.
 */
function ttc_nav( $base, $class = 'menu' ) {
	$location = $base . '_' . ttc_current_lang();
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => $class,
				'depth'          => 'primary' === $base ? 2 : 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	$active = ttc_active_section();
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( ttc_default_menu_items() as $item ) {
		$is = $item[2] === $active;
		printf(
			'<li class="menu-item%s"><a href="%s"%s>%s</a></li>',
			$is ? ' current-menu-item' : '',
			esc_url( $item[1] ),
			$is ? ' aria-current="page"' : '',
			esc_html( $item[0] )
		);
	}
	echo '</ul>';
}

/** EN | FA switcher. */
function ttc_lang_switcher( $class = '' ) {
	$current = ttc_current_lang();
	echo '<nav class="lang-switch ' . esc_attr( $class ) . '" aria-label="' . esc_attr__( 'Language', 'ttc' ) . '">';
	$i = 0;
	foreach ( ttc_languages() as $code => $l ) {
		if ( $i++ ) {
			echo '<span class="lang-switch__sep" aria-hidden="true">|</span>';
		}
		if ( $code === $current ) {
			printf( '<span class="lang-switch__item is-current" lang="%1$s" aria-current="true">%2$s</span>', esc_attr( $l['hreflang'] ), esc_html( $l['native'] ) );
		} else {
			printf( '<a class="lang-switch__item" href="%1$s" lang="%2$s" hreflang="%2$s" title="%3$s">%4$s</a>', esc_url( ttc_switch_url( $code ) ), esc_attr( $l['hreflang'] ), esc_attr( $l['name'] ), esc_html( $l['native'] ) );
		}
	}
	echo '</nav>';
}

/** Social icon list. */
function ttc_social( $class = '' ) {
	$links = ttc_social_links();
	if ( ! $links ) {
		return;
	}
	echo '<ul class="social ' . esc_attr( $class ) . '">';
	foreach ( $links as $icon => $l ) {
		printf(
			'<li><a href="%s" target="_blank" rel="noopener" aria-label="%s">%s</a></li>',
			esc_url( $l['url'] ),
			esc_attr( $l['label'] ),
			ttc_icon( $icon, 20 ) // phpcs:ignore
		);
	}
	echo '</ul>';
}

/** Section heading with optional "view all" link. */
function ttc_section_head( $title, $text = '', $link = '', $link_label = '' ) {
	echo '<div class="section-head">';
	echo '<div class="section-head__text"><h2 class="section-head__title">' . esc_html( $title ) . '</h2>';
	if ( $text ) {
		echo '<p class="section-head__lead">' . esc_html( $text ) . '</p>';
	}
	echo '</div>';
	if ( $link ) {
		printf(
			'<a class="link-more" href="%s">%s <span aria-hidden="true">%s</span></a>',
			esc_url( $link ),
			esc_html( $link_label ? $link_label : __( 'View all', 'ttc' ) ),
			esc_html( ttc_arrow() )
		);
	}
	echo '</div>';
}

/** Breadcrumbs: Rank Math when active, otherwise a simple trail. */
function ttc_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	if ( function_exists( 'rank_math_the_breadcrumbs' ) && ttc_has_rank_math() ) {
		echo '<div class="breadcrumbs">';
		rank_math_the_breadcrumbs();
		echo '</div>';
		return;
	}
	$crumbs = array( array( __( 'Home', 'ttc' ), home_url( '/' ) ) );
	if ( is_singular( 'ttc_course' ) || is_tax( 'ttc_level' ) ) {
		$crumbs[] = array( __( 'Courses', 'ttc' ), ttc_url( 'courses' ) );
	} elseif ( is_singular( 'ttc_teacher' ) ) {
		$crumbs[] = array( __( 'Teachers', 'ttc' ), ttc_url( 'teachers' ) );
	} elseif ( is_singular( 'post' ) || is_category() || is_tag() || is_tax( 'ttc_tip_type' ) ) {
		$crumbs[] = array( __( 'Learning Hub', 'ttc' ), ttc_url( 'hub' ) );
	}
	if ( is_singular() ) {
		$crumbs[] = array( get_the_title(), '' );
	} elseif ( is_archive() ) {
		$crumbs[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	} elseif ( is_search() ) {
		$crumbs[] = array( __( 'Search', 'ttc' ), '' );
	} elseif ( is_404() ) {
		$crumbs[] = array( __( 'Page not found', 'ttc' ), '' );
	}

	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'ttc' ) . '"><ol>';
	$last = count( $crumbs ) - 1;
	foreach ( $crumbs as $i => $c ) {
		if ( $i === $last || ! $c[1] ) {
			echo '<li aria-current="page">' . esc_html( $c[0] ) . '</li>';
		} else {
			echo '<li><a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a></li>';
		}
	}
	echo '</ol></nav>';
}

/** Page hero (title area) for inner pages. */
function ttc_page_hero( $title, $lead = '', $kicker = '' ) {
	echo '<header class="page-hero"><div class="container">';
	ttc_breadcrumbs();
	if ( $kicker ) {
		echo '<p class="page-hero__kicker">' . esc_html( $kicker ) . '</p>';
	}
	echo '<h1 class="page-hero__title">' . esc_html( $title ) . '</h1>';
	if ( $lead ) {
		echo '<p class="page-hero__lead">' . esc_html( $lead ) . '</p>';
	}
	echo '</div></header>';
}

/** Numbered pagination. */
function ttc_pagination( $query = null ) {
	$args = array(
		'mid_size'  => 1,
		'prev_text' => '<span aria-hidden="true">' . ( ttc_is_rtl() ? '→' : '←' ) . '</span><span class="screen-reader-text">' . esc_html__( 'Previous', 'ttc' ) . '</span>',
		'next_text' => '<span aria-hidden="true">' . ( ttc_is_rtl() ? '←' : '→' ) . '</span><span class="screen-reader-text">' . esc_html__( 'Next', 'ttc' ) . '</span>',
	);
	if ( $query instanceof WP_Query ) {
		$args['total']   = $query->max_num_pages;
		$args['current'] = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
	}
	$links = paginate_links( $args );
	if ( $links ) {
		echo '<nav class="pagination" aria-label="' . esc_attr__( 'Pagination', 'ttc' ) . '">' . wp_kses_post( $links ) . '</nav>';
	}
}

/**
 * Parts of a course (Speaking/Writing, Foundation/Booster/Exam).
 *
 * @param int $post_id Course ID.
 * @return string[]
 */
function ttc_course_sections( $post_id ) {
	$raw = get_post_meta( $post_id, '_ttc_sections', true );
	if ( ! $raw ) {
		$terms = get_the_terms( $post_id, 'ttc_level' );
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) {
				$raw = get_term_meta( $t->term_id, 'ttc_sections', true );
				if ( $raw ) {
					break;
				}
			}
		}
	}
	$parts = array_filter( array_map( 'trim', explode( ',', (string) $raw ) ) );
	return array_map(
		function ( $p ) {
			return __( $p, 'ttc' ); // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText
		},
		$parts
	);
}

/** Level badges of a course. */
function ttc_course_levels( $post_id ) {
	$terms = get_the_terms( $post_id, 'ttc_level' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array();
	}
	return array_values(
		array_filter(
			$terms,
			function ( $t ) {
				return 0 !== (int) $t->parent;
			}
		)
	);
}

/**
 * Buy / enroll action for a course.
 *
 * @param int $post_id Course ID.
 * @return array{url:string,label:string,price:string,external:bool,status:string}
 */
function ttc_course_action( $post_id ) {
	$status = get_post_meta( $post_id, '_ttc_status', true );
	$status = $status ? $status : 'open';
	$out    = array(
		'url'      => '',
		'label'    => __( 'Enroll now', 'ttc' ),
		'price'    => (string) get_post_meta( $post_id, '_ttc_price_text', true ),
		'external' => false,
		'status'   => $status,
	);

	$product_id = (int) get_post_meta( $post_id, '_ttc_product_id', true );
	if ( $product_id && ttc_has_wc() ) {
		$product = wc_get_product( $product_id );
		if ( $product && 'publish' === $product->get_status() ) {
			$out['price'] = $product->get_price_html();
			$out['url']   = $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ? $product->add_to_cart_url() : get_permalink( $product_id );
			$out['label'] = $product->is_type( 'simple' ) ? __( 'Add to cart', 'ttc' ) : __( 'View options', 'ttc' );
			if ( $product->is_type( 'simple' ) && $product->is_purchasable() ) {
				$out['url'] = add_query_arg( 'add-to-cart', $product_id, wc_get_cart_url() );
			}
		}
	}

	if ( ! $out['url'] ) {
		$enroll = get_post_meta( $post_id, '_ttc_enroll_url', true );
		if ( $enroll ) {
			$out['url']      = $enroll;
			$out['external'] = 0 !== strpos( $enroll, home_url() );
		} else {
			/* translators: %s: course title */
			$out['url']      = ttc_whatsapp_url( ttc_opt( 'whatsapp_learners' ), sprintf( __( 'Hello! I would like to enroll in: %s', 'ttc' ), get_the_title( $post_id ) ) );
			$out['external'] = true;
			$out['label']    = __( 'Enroll via WhatsApp', 'ttc' );
			if ( ! $out['url'] ) {
				$out['url']      = ttc_url( 'contact' );
				$out['external'] = false;
				$out['label']    = __( 'Contact us to enroll', 'ttc' );
			}
		}
	}

	if ( 'closed' === $status ) {
		$out['label'] = __( 'Enrollment closed', 'ttc' );
		$out['url']   = '';
	} elseif ( 'soon' === $status ) {
		$out['label'] = __( 'Notify me', 'ttc' );
	}
	return $out;
}

/** Human label for a course status. */
function ttc_status_label( $status ) {
	$labels = array(
		'open'   => __( 'Enrolling now', 'ttc' ),
		'soon'   => __( 'Coming soon', 'ttc' ),
		'closed' => __( 'Enrollment closed', 'ttc' ),
	);
	return isset( $labels[ $status ] ) ? $labels[ $status ] : '';
}

/** Tip type (Short Article / Infographic) of a post. */
function ttc_tip_type( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, 'ttc_tip_type' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		return $terms[0];
	}
	return null;
}

/** Contact link for a teacher. */
function ttc_teacher_contact_url( $post_id ) {
	$url = get_post_meta( $post_id, '_ttc_contact_url', true );
	if ( $url ) {
		return $url;
	}
	/* translators: %s: teacher name */
	$wa = ttc_whatsapp_url( ttc_opt( 'whatsapp_learners' ), sprintf( __( 'Hello! I would like to contact %s.', 'ttc' ), get_the_title( $post_id ) ) );
	return $wa ? $wa : ttc_url( 'contact' );
}

/** Featured items of a post type, filled up with the latest ones. */
function ttc_featured_posts( $post_type, $count ) {
	$featured = get_posts(
		array(
			'post_type'      => $post_type,
			'posts_per_page' => $count,
			'meta_key'       => '_ttc_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'suppress_filters' => false,
		)
	);
	if ( count( $featured ) < $count ) {
		$more     = get_posts(
			array(
				'post_type'        => $post_type,
				'posts_per_page'   => $count - count( $featured ),
				'post__not_in'     => wp_list_pluck( $featured, 'ID' ),
				'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
				'suppress_filters' => false,
				'ttc_lang'         => ttc_current_lang(),
			)
		);
		$featured = array_merge( $featured, $more );
	}
	return $featured;
}

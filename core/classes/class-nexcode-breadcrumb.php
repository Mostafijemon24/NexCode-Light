<?php
/**
 * Breadcrumb trail with schema.org markup.
 *
 * Defers to Yoast SEO, Rank Math or SEOPress breadcrumbs when one of them is
 * active and enabled, so the trail matches the structured data they output.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

class NexCode_Breadcrumb {

	/** @return array[] list of array( label, url ) */
	public static function items() {
		$items   = array();
		$items[] = array( nexcode_opt( 'breadcrumb_home' ), home_url( '/' ) );

		if ( is_front_page() ) {
			return $items;
		}

		$blog_page = (int) get_option( 'page_for_posts' );

		if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
			$shop_id = wc_get_page_id( 'shop' );
			if ( $shop_id > 0 && ! is_shop() ) {
				$items[] = array( get_the_title( $shop_id ), get_permalink( $shop_id ) );
			}
			if ( is_shop() ) {
				$items[] = array( $shop_id > 0 ? get_the_title( $shop_id ) : __( 'Shop', 'nexcode-light' ), '' );
			} elseif ( is_product_taxonomy() ) {
				$items = array_merge( $items, self::term_trail( get_queried_object(), true ) );
			} elseif ( is_singular( 'product' ) ) {
				$terms = get_the_terms( get_the_ID(), 'product_cat' );
				if ( $terms && ! is_wp_error( $terms ) ) {
					$items = array_merge( $items, self::term_trail( $terms[0], false ) );
				}
				$items[] = array( get_the_title(), '' );
			}
			return $items;
		}

		if ( is_home() ) {
			$items[] = array( $blog_page ? get_the_title( $blog_page ) : __( 'Blog', 'nexcode-light' ), '' );
		} elseif ( is_singular( 'post' ) ) {
			if ( $blog_page ) {
				$items[] = array( get_the_title( $blog_page ), get_permalink( $blog_page ) );
			}
			$cats = get_the_category();
			if ( $cats ) {
				$items = array_merge( $items, self::term_trail( $cats[0], false ) );
			}
			$items[] = array( get_the_title(), '' );
		} elseif ( is_page() ) {
			foreach ( array_reverse( get_post_ancestors( get_queried_object_id() ) ) as $ancestor ) {
				$items[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
			}
			$items[] = array( get_the_title(), '' );
		} elseif ( is_singular() ) {
			$type = get_post_type_object( get_post_type() );
			if ( $type && $type->has_archive ) {
				$items[] = array( $type->labels->name, get_post_type_archive_link( $type->name ) );
			}
			$items[] = array( get_the_title(), '' );
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$items = array_merge( $items, self::term_trail( get_queried_object(), true ) );
		} elseif ( is_post_type_archive() ) {
			$items[] = array( post_type_archive_title( '', false ), '' );
		} elseif ( is_author() ) {
			$items[] = array( get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) ), '' );
		} elseif ( is_search() ) {
			/* translators: %s: search query */
			$items[] = array( sprintf( __( 'Search: %s', 'nexcode-light' ), get_search_query() ), '' );
		} elseif ( is_date() ) {
			$items[] = array( get_the_archive_title(), '' );
		} elseif ( is_404() ) {
			$items[] = array( __( 'Not found', 'nexcode-light' ), '' );
		}

		return apply_filters( 'nexcode_breadcrumb_items', $items );
	}

	/** Ancestors of a term followed by the term itself. */
	private static function term_trail( $term, $is_current ) {
		$trail = array();
		if ( ! $term instanceof WP_Term ) {
			return $trail;
		}
		foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) ) as $ancestor_id ) {
			$ancestor = get_term( $ancestor_id, $term->taxonomy );
			if ( $ancestor && ! is_wp_error( $ancestor ) ) {
				$trail[] = array( $ancestor->name, get_term_link( $ancestor ) );
			}
		}
		$trail[] = array( $term->name, $is_current ? '' : get_term_link( $term ) );
		return $trail;
	}

	public static function render() {
		if ( function_exists( 'yoast_breadcrumb' ) ) {
			$yoast = yoast_breadcrumb( '<nav class="v-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'nexcode-light' ) . '">', '</nav>', false );
			if ( $yoast ) {
				return $yoast;
			}
		}
		if ( function_exists( 'rank_math_get_breadcrumbs' ) ) {
			$rm = rank_math_get_breadcrumbs();
			if ( $rm ) {
				return '<div class="v-breadcrumb">' . $rm . '</div>';
			}
		}

		$items = self::items();
		if ( count( $items ) < 2 ) {
			return '';
		}

		$separators = array( 'slash' => '/', 'chevron' => '›', 'arrow' => '→', 'dot' => '·', 'pipe' => '|' );
		$sep_key    = nexcode_opt( 'breadcrumb_separator' );
		$sep        = isset( $separators[ $sep_key ] ) ? $separators[ $sep_key ] : '/';
		$max        = (int) nexcode_opt( 'breadcrumb_max_length' );
		$last       = count( $items ) - 1;
		$html       = '';

		foreach ( $items as $i => $item ) {
			$label = wp_strip_all_tags( $item[0] );
			if ( $max > 0 && function_exists( 'mb_strlen' ) && mb_strlen( $label ) > $max ) {
				$label = rtrim( mb_substr( $label, 0, $max ) ) . '…';
			}

			$html .= '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
			if ( $i < $last && ! empty( $item[1] ) && ! is_wp_error( $item[1] ) ) {
				$html .= '<a itemprop="item" href="' . esc_url( $item[1] ) . '"><span itemprop="name">' . esc_html( $label ) . '</span></a>';
			} else {
				$html .= '<span itemprop="name"' . ( $i === $last ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</span>';
			}
			$html .= '<meta itemprop="position" content="' . ( $i + 1 ) . '">';
			if ( $i < $last ) {
				$html .= '<span class="v-breadcrumb__sep" aria-hidden="true">' . esc_html( $sep ) . '</span>';
			}
			$html .= '</li>';
		}

		return '<nav class="v-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'nexcode-light' ) . '"><ol itemscope itemtype="https://schema.org/BreadcrumbList">' . $html . '</ol></nav>';
	}
}

function nexcode_breadcrumb() {
	echo NexCode_Breadcrumb::render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

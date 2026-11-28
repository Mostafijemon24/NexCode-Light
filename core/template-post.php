<?php
/**
 * Post listings (ten layouts from one card renderer) and single post parts.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
 * Small pieces
 * ------------------------------------------------------------------------ */

function nexcode_reading_time( $post = null ) {
	$words   = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post ) ) );
	$minutes = max( 1, (int) ceil( $words / 220 ) );
	/* translators: %d: minutes */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'nexcode-light' ), $minutes );
}

/**
 * Post info line.
 *
 * @param array $show date|author|categories|comments|reading_time => bool
 */
function nexcode_post_meta( $show = array(), $echo = true ) {
	$show = wp_parse_args( $show, array( 'date' => true, 'author' => true, 'categories' => true, 'comments' => false, 'reading_time' => false ) );
	$bits = array();

	if ( $show['date'] ) {
		$bits[] = '<span class="v-meta__item v-meta__date">' . nexcode_icon( 'calendar', 14 ) . '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time></span>';
	}
	if ( $show['author'] && post_type_supports( get_post_type(), 'author' ) ) {
		$bits[] = '<span class="v-meta__item v-meta__author">' . nexcode_icon( 'user', 14 ) . '<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>';
	}
	if ( $show['categories'] && 'post' === get_post_type() ) {
		$cats = get_the_category_list( ', ' );
		if ( $cats ) {
			$bits[] = '<span class="v-meta__item v-meta__cats">' . nexcode_icon( 'folder', 14 ) . $cats . '</span>';
		}
	}
	if ( $show['comments'] && ( comments_open() || get_comments_number() ) ) {
		$bits[] = '<span class="v-meta__item v-meta__comments">' . nexcode_icon( 'comment', 14 ) . '<a href="' . esc_url( get_comments_link() ) . '">' . esc_html( get_comments_number_text( __( 'No comments', 'nexcode-light' ), __( '1 comment', 'nexcode-light' ), __( '% comments', 'nexcode-light' ) ) ) . '</a></span>';
	}
	if ( $show['reading_time'] ) {
		$bits[] = '<span class="v-meta__item v-meta__time">' . nexcode_icon( 'clock', 14 ) . esc_html( nexcode_reading_time() ) . '</span>';
	}

	$html = $bits ? '<div class="v-meta">' . implode( '', $bits ) . '</div>' : '';
	if ( $echo ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	return $html;
}

/** Trimmed excerpt with a custom length that does not affect other excerpts. */
function nexcode_get_excerpt( $length = 28 ) {
	$post = get_post();
	if ( ! $post || post_password_required( $post ) ) {
		return '';
	}
	$text = has_excerpt( $post ) ? $post->post_excerpt : strip_shortcodes( $post->post_content );
	$text = wp_strip_all_tags( excerpt_remove_blocks( $text ) );
	return wp_trim_words( $text, max( 1, (int) $length ), '…' );
}

/* ---------------------------------------------------------------------------
 * Listing
 * ------------------------------------------------------------------------ */

/** Blog layout for the current view. */
function nexcode_blog_layout() {
	$tpl = nexcode_page_template();
	if ( 0 === strpos( $tpl, 'blog-' ) ) {
		$layout = substr( $tpl, 5 );
	} else {
		$layout = nexcode_setting( 'layout', 'classic' );
		if ( 'tax' !== nexcode_context() && 'blog' !== nexcode_context() ) {
			$layout = nexcode_opt( 'blog_layout' );
		}
	}
	$valid = array_keys( nexcode_blog_layouts() );
	return in_array( $layout, $valid, true ) ? $layout : 'classic';
}

/** Default arguments for a listing, read from the Blog options. */
function nexcode_listing_args( $overrides = array() ) {
	$args = array(
		'layout'         => nexcode_blog_layout(),
		'columns'        => (int) nexcode_opt( 'blog_columns' ),
		'columns_tablet' => (int) nexcode_opt( 'blog_columns_tablet' ),
		'columns_mobile' => (int) nexcode_opt( 'blog_columns_mobile' ),
		'card_style'     => nexcode_opt( 'blog_card_style' ),
		'timeline_align' => nexcode_opt( 'blog_timeline_align' ),
		'show_media'     => nexcode_on( 'blog_show_media' ),
		'ratio'          => nexcode_opt( 'blog_image_ratio' ),
		'meta'           => nexcode_on( 'blog_meta' ),
		'meta_position'  => nexcode_opt( 'blog_meta_position' ),
		'meta_parts'     => array(
			'date'       => nexcode_on( 'blog_meta_date' ),
			'author'     => nexcode_on( 'blog_meta_author' ),
			'categories' => nexcode_on( 'blog_meta_categories' ),
			'comments'   => nexcode_on( 'blog_meta_comments' ),
		),
		'content'        => nexcode_opt( 'blog_content' ),
		'excerpt_length' => (int) nexcode_opt( 'blog_excerpt_length' ),
		'footer'         => nexcode_opt( 'blog_footer' ),
		'readmore'       => nexcode_opt( 'blog_readmore_text' ),
		'title_tag'      => 'h2',
		'pagination'     => '',
	);
	return apply_filters( 'nexcode_listing_args', array_merge( $args, $overrides ) );
}

function nexcode_posts_open( $args ) {
	$classes = array( 'v-posts', 'v-posts--' . $args['layout'] );
	if ( in_array( $args['layout'], array( 'grid', 'masonry' ), true ) ) {
		$classes[] = 'v-posts--card-' . $args['card_style'];
	}
	if ( 'timeline' === $args['layout'] ) {
		$classes[] = 'v-posts--tl-' . $args['timeline_align'];
	}

	$style = sprintf( '--v-cols:%d;--v-cols-t:%d;--v-cols-m:%d;', max( 1, $args['columns'] ), max( 1, $args['columns_tablet'] ), max( 1, $args['columns_mobile'] ) );
	if ( 'auto' !== $args['ratio'] && preg_match( '#^\d+/\d+$#', $args['ratio'] ) ) {
		$style .= '--v-ratio:' . $args['ratio'] . ';';
	} else {
		$classes[] = 'v-posts--ratio-auto';
	}

	printf( '<div class="%s" style="%s" data-v-posts>', nexcode_classes( $classes ), esc_attr( $style ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

function nexcode_posts_close() {
	echo '</div>';
}

/** One post card. Must be called inside the loop. */
function nexcode_post_card( $args, $index = 0 ) {
	$layout    = $args['layout'];
	$overlay   = in_array( $layout, array( 'land', 'tiles' ), true );
	$has_thumb = has_post_thumbnail() && $args['show_media'] && 'minimal' !== $layout;
	$is_post   = ( 'post' === get_post_type() );

	$classes = array( 'v-post', 'v-post--' . $layout );
	$classes[] = $has_thumb ? 'has-media' : 'no-media';

	echo '<article id="post-' . (int) get_the_ID() . '" class="' . esc_attr( implode( ' ', get_post_class( $classes ) ) ) . '">';

	if ( 'timeline' === $layout ) {
		echo '<span class="v-post__dot" aria-hidden="true"></span>';
	}

	if ( $has_thumb ) {
		$wide  = in_array( $layout, array( 'classic', 'land' ), true ) || ( 'tiles' === $layout && 0 === $index % 5 );
		$sizes = $wide ? '(max-width:1280px) 100vw, 1200px' : '(max-width:640px) 100vw, (max-width:1024px) 50vw, 33vw';
		$attr  = array(
			'sizes'    => $sizes,
			'loading'  => 0 === $index ? 'eager' : 'lazy',
			'decoding' => 'async',
		);
		if ( 0 === $index ) {
			$attr['fetchpriority'] = 'high';
		}
		echo '<a class="v-post__media" href="' . esc_url( get_permalink() ) . '" tabindex="-1" aria-hidden="true">' . get_the_post_thumbnail( null, $wide ? 'large' : 'medium_large', $attr ) . '</a>';
	}

	echo '<div class="v-post__body">';

	if ( 'minimal' === $layout || 'timeline' === $layout ) {
		echo '<time class="v-post__date" datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>';
	}

	$meta = '';
	if ( $args['meta'] && $is_post ) {
		$parts = $args['meta_parts'];
		if ( 'minimal' === $layout || 'timeline' === $layout ) {
			$parts['date'] = false;
		}
		$meta = nexcode_post_meta( $parts, false );
	}

	if ( $meta && 'before-title' === $args['meta_position'] ) {
		echo $meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	$tag = in_array( $args['title_tag'], array( 'h2', 'h3', 'h4', 'div' ), true ) ? $args['title_tag'] : 'h2';
	the_title( '<' . $tag . ' class="v-post__title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></' . $tag . '>' );

	if ( $meta && 'before-title' !== $args['meta_position'] ) {
		echo $meta; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	if ( ! $overlay ) {
		if ( 'full' === $args['content'] ) {
			echo '<div class="v-post__excerpt entry-content">';
			the_content();
			echo '</div>';
		} elseif ( 'excerpt' === $args['content'] ) {
			$excerpt = nexcode_get_excerpt( $args['excerpt_length'] );
			if ( $excerpt ) {
				echo '<p class="v-post__excerpt">' . esc_html( $excerpt ) . '</p>';
			}
		}

		if ( 'readmore' === $args['footer'] && $args['readmore'] && 'full' !== $args['content'] ) {
			echo '<a class="v-post__more" href="' . esc_url( get_permalink() ) . '">' . esc_html( $args['readmore'] ) . '<span class="screen-reader-text"> – ' . esc_html( get_the_title() ) . '</span>' . nexcode_icon( 'arrow-right', 16 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} elseif ( 'author' === $args['footer'] && $is_post ) {
			echo '<div class="v-post__author">' . get_avatar( get_the_author_meta( 'ID' ), 32, '', '', array( 'loading' => 'lazy' ) ) . '<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></div>';
		}
	}

	echo '</div></article>';
}

/**
 * Print a full post listing with its pagination.
 *
 * @param WP_Query|null $query     Defaults to the main query.
 * @param array         $overrides Listing arguments to override.
 */
function nexcode_render_loop( $query = null, $overrides = array() ) {
	global $wp_query;
	$query = $query ? $query : $wp_query;
	$args  = nexcode_listing_args( $overrides );

	if ( ! $query->have_posts() ) {
		get_template_part( 'templates/parts/none' );
		return;
	}

	nexcode_posts_open( $args );
	$index = 0;
	while ( $query->have_posts() ) {
		$query->the_post();
		nexcode_post_card( $args, $index++ );
	}
	nexcode_posts_close();
	wp_reset_postdata();

	if ( 'none' !== $args['pagination'] ) {
		nexcode_pagination( $query, $args['pagination'] );
	}
}

/** Honour the "exclude posts without a featured image" option on the blog. */
function nexcode_filter_blog_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! ( $query->is_home() || $query->is_category() || $query->is_tag() ) ) {
		return;
	}
	if ( get_theme_mod( 'blog_exclude_no_media' ) ) {
		$meta   = (array) $query->get( 'meta_query' );
		$meta[] = array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' );
		$query->set( 'meta_query', $meta );
	}
}
add_action( 'pre_get_posts', 'nexcode_filter_blog_query' );

/* ---------------------------------------------------------------------------
 * Single post
 * ------------------------------------------------------------------------ */

function nexcode_single_media() {
	if ( ! nexcode_on( 'post_show_media' ) || ! has_post_thumbnail() || nexcode_truthy( nexcode_meta( 'hide_media' ) ) ) {
		return;
	}
	echo '<figure class="v-single__media">';
	the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width:1280px) 100vw, 1200px' ) );
	$caption = get_the_post_thumbnail_caption();
	if ( $caption ) {
		echo '<figcaption>' . wp_kses_post( $caption ) . '</figcaption>';
	}
	echo '</figure>';
}

function nexcode_share_links() {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ) );
	$links = apply_filters(
		'nexcode_share_links',
		array(
			'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
			'x'        => array( 'X', 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title ),
			'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
			'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . $title . '%20' . $url ),
			'mail'     => array( __( 'Email', 'nexcode-light' ), 'mailto:?subject=' . $title . '&body=' . $url ),
		)
	);

	$html = '<div class="v-share"><span class="v-share__label">' . esc_html__( 'Share', 'nexcode-light' ) . '</span><ul>';
	foreach ( $links as $key => $link ) {
		/* translators: %s: network name */
		$label = sprintf( __( 'Share on %s', 'nexcode-light' ), $link[0] );
		$html .= '<li><a href="' . esc_url( $link[1] ) . '" target="_blank" rel="noopener noreferrer nofollow" aria-label="' . esc_attr( $label ) . '">' . nexcode_icon( $key, 16 ) . '</a></li>';
	}
	$html .= '<li><button type="button" data-v-copy="' . esc_url( get_permalink() ) . '" aria-label="' . esc_attr__( 'Copy link', 'nexcode-light' ) . '">' . nexcode_icon( 'link', 16 ) . '</button></li>';
	$html .= '</ul></div>';

	return $html;
}

function nexcode_author_box() {
	$id  = get_the_author_meta( 'ID' );
	$bio = nexcode_on( 'post_author_bio' ) ? get_the_author_meta( 'description' ) : '';

	echo '<section class="v-author">';
	echo get_avatar( $id, 72, '', '', array( 'class' => 'v-author__avatar', 'loading' => 'lazy' ) );
	echo '<div class="v-author__text"><span class="v-author__label">' . esc_html__( 'Written by', 'nexcode-light' ) . '</span>';
	echo '<h3 class="v-author__name"><a href="' . esc_url( get_author_posts_url( $id ) ) . '">' . esc_html( get_the_author() ) . '</a></h3>';
	if ( $bio ) {
		echo '<p class="v-author__bio">' . wp_kses_post( $bio ) . '</p>';
	}
	echo '</div></section>';
}

function nexcode_post_nav() {
	$prev = get_previous_post();
	$next = get_next_post();
	if ( ! $prev && ! $next ) {
		return;
	}

	$skin = sanitize_html_class( nexcode_opt( 'post_nav_skin' ) );
	echo '<nav class="v-postnav v-postnav--' . esc_attr( $skin ) . '" aria-label="' . esc_attr__( 'Post navigation', 'nexcode-light' ) . '">';

	foreach ( array( 'prev' => $prev, 'next' => $next ) as $dir => $p ) {
		if ( ! $p ) {
			echo '<span class="v-postnav__item v-postnav__item--empty"></span>';
			continue;
		}
		$label = ( 'prev' === $dir ) ? __( 'Previous post', 'nexcode-light' ) : __( 'Next post', 'nexcode-light' );
		$thumb = '';
		$style = '';
		if ( 'thumb' === $skin ) {
			$thumb = get_the_post_thumbnail( $p, 'thumbnail', array( 'loading' => 'lazy' ) );
		} elseif ( 'boxed' === $skin && has_post_thumbnail( $p ) ) {
			$style = ' style="background-image:url(' . esc_url( get_the_post_thumbnail_url( $p, 'medium_large' ) ) . ')"';
		}

		echo '<a class="v-postnav__item v-postnav__item--' . esc_attr( $dir ) . ( $style ? ' has-bg' : '' ) . '" href="' . esc_url( get_permalink( $p ) ) . '" rel="' . esc_attr( $dir ) . '"' . $style . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo nexcode_icon( 'prev' === $dir ? 'arrow-left' : 'arrow-right', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<span class="v-postnav__text"><span class="v-postnav__label">' . esc_html( $label ) . '</span><span class="v-postnav__title">' . esc_html( get_the_title( $p ) ) . '</span></span>';
		echo '</a>';
	}

	echo '</nav>';
}

function nexcode_related_posts() {
	$count = max( 2, (int) nexcode_opt( 'post_related_count' ) );
	$cats  = wp_get_post_categories( get_the_ID() );
	if ( ! $cats ) {
		return;
	}

	$related = new WP_Query(
		array(
			'post_type'              => 'post',
			'posts_per_page'         => $count,
			'post__not_in'           => array( get_the_ID() ),
			'category__in'           => $cats,
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_meta_cache' => true,
			'update_post_term_cache' => false,
		)
	);
	if ( ! $related->have_posts() ) {
		return;
	}

	echo '<section class="v-related"><h2 class="v-related__title">' . esc_html__( 'Related posts', 'nexcode-light' ) . '</h2>';
	nexcode_render_loop(
		$related,
		array(
			'layout'         => 'grid',
			'columns'        => $count,
			'columns_tablet' => 2,
			'columns_mobile' => 1,
			'card_style'     => 'plain',
			'content'        => 'none',
			'footer'         => 'none',
			'title_tag'      => 'h3',
			'meta_parts'     => array( 'date' => true, 'author' => false, 'categories' => false, 'comments' => false ),
			'pagination'     => 'none',
		)
	);
	echo '</section>';
}

/** Comment form arguments shaped by the Comments options. */
function nexcode_comment_form_args() {
	$labels = nexcode_on( 'comments_labels' );

	$args = array(
		'class_form'    => 'comment-form v-cform v-cform--' . sanitize_html_class( nexcode_opt( 'comments_skin' ) ),
		'comment_field' => '<p class="comment-form-comment"><label for="comment"' . ( $labels ? '' : ' class="screen-reader-text"' ) . '>' . esc_html__( 'Comment', 'nexcode-light' ) . '</label><textarea id="comment" name="comment" rows="6"' . ( $labels ? '' : ' placeholder="' . esc_attr__( 'Comment', 'nexcode-light' ) . '"' ) . ' required></textarea></p>',
		'class_submit'  => 'v-btn',
	);

	if ( nexcode_opt( 'comments_reply_title' ) ) {
		$args['title_reply'] = nexcode_opt( 'comments_reply_title' );
	}
	if ( nexcode_opt( 'comments_notes' ) ) {
		$args['comment_notes_before'] = '<p class="comment-notes">' . wp_kses_post( nexcode_opt( 'comments_notes' ) ) . '</p>';
	}

	return apply_filters( 'nexcode_comment_form_args', $args );
}

/** Name, email and website fields; the cookie consent box follows its option. */
function nexcode_comment_fields( $fields ) {
	$labels    = nexcode_on( 'comments_labels' );
	$commenter = wp_get_current_commenter();
	$req       = get_option( 'require_name_email' );
	$star      = $req ? ' *' : '';

	$field = function ( $name, $label, $type, $value ) use ( $labels, $req ) {
		$required = ( $req && 'url' !== $name ) ? ' required' : '';
		return '<p class="comment-form-' . $name . '">'
			. '<label for="' . $name . '"' . ( $labels ? '' : ' class="screen-reader-text"' ) . '>' . esc_html( $label ) . '</label>'
			. '<input id="' . $name . '" name="' . $name . '" type="' . $type . '" value="' . esc_attr( $value ) . '"' . ( $labels ? '' : ' placeholder="' . esc_attr( $label ) . '"' ) . $required . '></p>';
	};

	$fields['author'] = $field( 'author', __( 'Name', 'nexcode-light' ) . $star, 'text', $commenter['comment_author'] );
	$fields['email']  = $field( 'email', __( 'Email', 'nexcode-light' ) . $star, 'email', $commenter['comment_author_email'] );

	if ( 'no-url' === nexcode_opt( 'comments_fields' ) ) {
		unset( $fields['url'] );
	} else {
		$fields['url'] = $field( 'url', __( 'Website', 'nexcode-light' ), 'url', $commenter['comment_author_url'] );
	}
	if ( ! nexcode_on( 'comments_cookies' ) ) {
		unset( $fields['cookies'] );
	}

	return $fields;
}
add_filter( 'comment_form_default_fields', 'nexcode_comment_fields', 20 );

<?php
defined( 'ABSPATH' ) || exit;

/** A page field (stored as post meta "wac_<key>"). */
function wac_field( $key, $post_id = 0, $default = '' ) {
	$value = get_post_meta( $post_id ? $post_id : get_the_ID(), 'wac_' . $key, true );
	return ( '' === $value || array() === $value ) ? $default : $value;
}

/** Echo stored rich text with paragraphs and shortcodes applied. */
function wac_rich( $html ) {
	echo do_shortcode( wpautop( wp_kses_post( $html ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/** Image tag from an attachment ID or a URL. */
function wac_img( $image, $size = 'large', $attr = array() ) {
	if ( ! $image ) {
		return '';
	}
	$attr += array( 'loading' => 'lazy', 'alt' => '' );
	if ( is_numeric( $image ) ) {
		if ( '' === $attr['alt'] ) {
			unset( $attr['alt'] ); // Use the alt text from the media library.
		}
		return wp_get_attachment_image( (int) $image, $size, false, $attr );
	}
	$html = '<img src="' . esc_url( $image ) . '"';
	foreach ( $attr as $name => $value ) {
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}
	return $html . '>';
}

function wac_img_url( $image, $size = 'full' ) {
	if ( ! $image ) {
		return '';
	}
	return is_numeric( $image ) ? (string) wp_get_attachment_image_url( (int) $image, $size ) : (string) $image;
}

/** Published pages using a given template, in menu order. */
function wac_pages_by_template( $template ) {
	return get_posts( array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'numberposts' => -1,
		'meta_key'    => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'  => 'templates/' . $template, // phpcs:ignore WordPress.DB.SlowDBQuery
		'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	) );
}

/** The service category pages (Medical Services, Wellbeing Services). */
function wac_hubs() {
	return wac_pages_by_template( 'template-services.php' );
}

function wac_services( $hub_id ) {
	return get_posts( array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'numberposts' => -1,
		'post_parent' => $hub_id,
		'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	) );
}

/** Short name of a page, e.g. "Blood Tests" rather than the SEO title. */
function wac_short_title( $post ) {
	$post = get_post( $post );
	return wac_field( 'card_title', $post->ID, get_the_title( $post ) );
}

function wac_card_image( $post_id, $key = 'card_image' ) {
	$image = wac_field( $key, $post_id );
	if ( ! $image ) {
		$image = wac_field( 'card_image', $post_id, get_post_thumbnail_id( $post_id ) );
	}
	return $image ? $image : wac_field( 'hero_image', $post_id );
}

/** Fallback header menu: one category with its services as a dropdown. */
function wac_hub_menu( $hub ) {
	if ( ! $hub ) {
		return;
	}
	$active = is_page( $hub->ID ) || in_array( $hub->ID, get_post_ancestors( get_queried_object_id() ), true );
	echo '<ul class="menu"><li class="menu-item menu-item-has-children' . ( $active ? ' current-menu-ancestor' : '' ) . '">';
	echo '<a href="' . esc_url( get_permalink( $hub ) ) . '">' . esc_html( wac_short_title( $hub ) ) . '</a><ul class="sub-menu">';
	foreach ( wac_services( $hub->ID ) as $page ) {
		echo '<li class="menu-item"><a href="' . esc_url( get_permalink( $page ) ) . '"' . ( is_page( $page->ID ) ? ' aria-current="page"' : '' ) . '>' . esc_html( wac_short_title( $page ) ) . '</a></li>';
	}
	echo '</ul></li></ul>';
}

function wac_tel_link( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
}

/** Whether the shortcode in a setting is provided by an active plugin. */
function wac_shortcode_ready( $shortcode ) {
	return preg_match( '/^\[([a-zA-Z0-9_-]+)/', trim( (string) $shortcode ), $m ) && shortcode_exists( $m[1] );
}

function wac_book_button( $label = 'Book now', $class = 'btn' ) {
	printf( '<a class="%s" href="%s">%s</a>', esc_attr( $class ), esc_url( wac_opt( 'booking_url' ) ), esc_html( $label ) );
}

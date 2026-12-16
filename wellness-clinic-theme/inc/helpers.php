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

/** Small line icon used in the header and footer. */
function wac_icon( $name ) {
	$paths = array(
		'pin'   => '<path d="M12 21s7-6.3 7-11.5a7 7 0 10-14 0C5 14.7 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z"/>',
	);
	return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}

/** Facebook and Instagram links, where set. */
function wac_social_links( $class = 'social' ) {
	$icons = array(
		'Facebook'  => 'M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v7h4v-7H17l.6-4h-4.1V8.9c0-.6.2-.9.5-.9z',
		'Instagram' => 'M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm0 2a3 3 0 00-3 3v10a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3zm5 3.5a4.5 4.5 0 110 9 4.5 4.5 0 010-9zm0 2a2.5 2.5 0 100 5 2.5 2.5 0 000-5zM17.3 5.5a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z',
	);
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $icons as $label => $path ) {
		$url = wac_opt( strtolower( $label ) . '_url' );
		if ( $url ) {
			echo '<li><a href="' . esc_url( $url ) . '" aria-label="' . esc_attr( $label ) . '"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr( $path ) . '"/></svg></a></li>';
		}
	}
	echo '</ul>';
}

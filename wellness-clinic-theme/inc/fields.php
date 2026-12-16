<?php
/**
 * Editable fields for each page template. Values are saved as "wac_<key>" post meta.
 */

defined( 'ABSPATH' ) || exit;

/** Fields for a template: key => array( label, type ). */
function wac_template_fields( $template ) {
	switch ( basename( (string) $template, '.php' ) ) {
		case 'template-home':
			return array(
				'hero_heading'     => array( 'Main headline', 'text' ),
				'hero_text'        => array( 'Headline text', 'textarea' ),
				'hero_photo'       => array( 'Headline photo', 'image' ),
				'panel1_title'     => array( 'Left panel heading', 'text' ),
				'panel1_image'     => array( 'Left panel image', 'image' ),
				'panel1_page'      => array( 'Left panel links to', 'page' ),
				'panel2_title'     => array( 'Right panel heading', 'text' ),
				'panel2_image'     => array( 'Right panel image', 'image' ),
				'panel2_page'      => array( 'Right panel links to', 'page' ),
				'popular_heading'  => array( 'Treatments heading', 'text' ),
				'popular_intro'    => array( 'Treatments introduction', 'html' ),
				'popular'          => array( 'Popular treatments (number the ones to show, in order)', 'pages' ),
				'features'         => array( 'Highlights strip', 'pairs' ),
				'about_image'      => array( 'About block logo', 'image' ),
				'about_heading'    => array( 'About heading', 'text' ),
				'about_subheading' => array( 'About sub-heading', 'text' ),
				'about_text'       => array( 'About text', 'textarea' ),
				'about_page'       => array( '"Read more" links to', 'page' ),
			);
		case 'template-services':
			return array(
				'card_title'     => array( 'Short name (menus)', 'text' ),
				'intro_title'    => array( 'Top heading', 'text' ),
				'intro_subtitle' => array( 'Top sub-heading', 'text' ),
				'intro'          => array( 'Top introduction', 'html' ),
				'body_title'     => array( 'Lower heading', 'text' ),
				'body_subtitle'  => array( 'Lower sub-heading', 'text' ),
				'body'           => array( 'Lower text', 'html' ),
			);
		case 'template-service':
			return array(
				'card_title'      => array( 'Short name (menus and cards)', 'text' ),
				'hero_title'      => array( 'Banner heading', 'text' ),
				'hero_subtitle'   => array( 'Banner text', 'textarea' ),
				'hero_image'      => array( 'Banner image', 'image' ),
				'banner'          => array( 'Booking strip text', 'text' ),
				'body'            => array( 'Main content', 'html' ),
				'faqs'            => array( 'Popular questions', 'pairs' ),
				'gallery'         => array( 'Photos', 'gallery' ),
				'options_heading' => array( 'Treatment options heading (optional)', 'text' ),
				'options_intro'   => array( 'Treatment options introduction', 'textarea' ),
				'options'         => array( 'Treatment options', 'cards' ),
				'card_image'      => array( 'Card image on the category page', 'image' ),
				'home_image'      => array( 'Card image on the home page', 'image' ),
				'card_text'       => array( 'Summary on the home page', 'textarea' ),
			);
		case 'template-about':
			return array(
				'mission_heading' => array( 'Mission heading', 'text' ),
				'mission_text'    => array( 'Mission text', 'html' ),
				'mission_image'   => array( 'Mission image', 'image' ),
				'about_heading'   => array( 'About heading', 'text' ),
				'about_text'      => array( 'About text', 'html' ),
				'visit_heading'   => array( 'Visit heading', 'text' ),
				'visit_text'      => array( 'Visit text', 'html' ),
			);
		case 'template-contact':
			return array(
				'heading'        => array( 'Heading', 'text' ),
				'intro'          => array( 'Introduction', 'textarea' ),
				'form_shortcode' => array( 'Contact form shortcode', 'text' ),
			);
		case 'template-legal':
			return array( 'body' => array( 'Page text', 'html' ) );
	}
	return array();
}

/** Sub-fields of the repeating types. */
function wac_row_fields( $key, $type ) {
	if ( 'cards' === $type ) {
		return array( 'title' => 'text', 'image' => 'image' );
	}
	return 'faqs' === $key ? array( 'q' => 'text', 'a' => 'textarea' ) : array( 'title' => 'text', 'text' => 'textarea' );
}

add_action( 'add_meta_boxes_page', function ( $post ) {
	if ( wac_template_fields( get_page_template_slug( $post ) ) ) {
		add_meta_box( 'wac-fields', 'Page content', 'wac_render_meta_box', 'page', 'normal', 'high' );
	}
} );

// The fields replace the old page builder content, so hide that editor. The content stays in the database.
add_action( 'load-post.php', function () {
	$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $post_id && get_post_meta( $post_id, 'wac_imported', true ) && wac_template_fields( get_page_template_slug( $post_id ) ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
} );

function wac_image_control( $name, $value ) {
	$url = wac_img_url( $value, 'thumbnail' );
	echo '<span class="wac-image"><img src="' . esc_url( $url ) . '" alt=""' . ( $url ? '' : ' hidden' ) . '>';
	echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
	echo '<button type="button" class="button wac-pick">Choose image</button> <button type="button" class="button-link wac-clear">Remove</button></span>';
}

function wac_row( $name, $sub_fields, $row ) {
	$labels = array( 'q' => 'Question', 'a' => 'Answer', 'title' => 'Title', 'text' => 'Text', 'image' => 'Image' );
	echo '<div class="wac-row">';
	foreach ( $sub_fields as $sub => $type ) {
		$value = isset( $row[ $sub ] ) ? $row[ $sub ] : '';
		$field = $name . '[' . $sub . ']';
		echo '<label>' . esc_html( $labels[ $sub ] ) . '</label>';
		if ( 'textarea' === $type ) {
			echo '<textarea rows="3" name="' . esc_attr( $field ) . '">' . esc_textarea( $value ) . '</textarea>';
		} elseif ( 'image' === $type ) {
			wac_image_control( $field, $value );
		} else {
			echo '<input type="text" name="' . esc_attr( $field ) . '" value="' . esc_attr( $value ) . '">';
		}
	}
	echo '<p><button type="button" class="button-link wac-up">Move up</button> · <button type="button" class="button-link button-link-delete wac-remove">Delete</button></p></div>';
}

function wac_render_meta_box( $post ) {
	wp_nonce_field( 'wac_fields', 'wac_nonce' );

	foreach ( wac_template_fields( get_page_template_slug( $post ) ) as $key => $field ) {
		list( $label, $type ) = $field;
		$value = get_post_meta( $post->ID, 'wac_' . $key, true );
		$name  = 'wac[' . $key . ']';

		echo '<div class="wac-field"><p><strong>' . esc_html( $label ) . '</strong></p>';
		echo '<input type="hidden" name="wac_present[]" value="' . esc_attr( $key ) . '">';
		switch ( $type ) {
			case 'html':
				wp_editor( (string) $value, 'wac_' . $key, array( 'textarea_name' => $name, 'textarea_rows' => 12 ) );
				break;
			case 'textarea':
				echo '<textarea class="widefat" rows="3" name="' . esc_attr( $name ) . '">' . esc_textarea( $value ) . '</textarea>';
				break;
			case 'image':
				wac_image_control( $name, $value );
				break;
			case 'gallery':
				$items = $value ? array_values( (array) $value ) : array();
				for ( $i = 0; $i < max( 2, count( $items ) + 1 ); $i++ ) {
					wac_image_control( $name . '[]', isset( $items[ $i ] ) ? $items[ $i ] : '' );
				}
				break;
			case 'page':
				wp_dropdown_pages( array( 'name' => esc_attr( $name ), 'selected' => (int) $value, 'show_option_none' => '— Select —', 'option_none_value' => '' ) );
				break;
			case 'pages':
				$selected = array_map( 'intval', (array) $value );
				echo '<div class="wac-pages">';
				foreach ( wac_hubs() as $hub ) {
					foreach ( wac_services( $hub->ID ) as $page ) {
						$position = array_search( $page->ID, $selected, true );
						echo '<label><input type="number" min="1" class="small-text" name="' . esc_attr( $name . '[' . $page->ID . ']' ) . '" value="' . esc_attr( false === $position ? '' : $position + 1 ) . '"> ' . esc_html( wac_short_title( $page ) ) . '</label>';
					}
				}
				echo '</div>';
				break;
			case 'pairs':
			case 'cards':
				$sub  = wac_row_fields( $key, $type );
				$rows = is_array( $value ) ? array_values( $value ) : array();
				echo '<div class="wac-rows" data-next="' . count( $rows ) . '">';
				foreach ( $rows as $i => $row ) {
					wac_row( $name . '[' . $i . ']', $sub, $row );
				}
				echo '<template>';
				wac_row( $name . '[__i__]', $sub, array() );
				echo '</template><button type="button" class="button wac-add">Add item</button></div>';
				break;
			default:
				echo '<input type="text" class="widefat" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '</div>';
	}
}

function wac_sanitize( $value, $type, $key ) {
	switch ( $type ) {
		case 'html':
			return wp_kses_post( $value );
		case 'textarea':
			return sanitize_textarea_field( $value );
		case 'image':
		case 'page':
			return is_numeric( $value ) ? (int) $value : esc_url_raw( $value );
		case 'gallery':
			return array_values( array_filter( array_map( function ( $v ) {
				return is_numeric( $v ) ? (int) $v : esc_url_raw( $v );
			}, (array) $value ) ) );
		case 'pages':
			$order = array_filter( array_map( 'intval', (array) $value ) );
			asort( $order );
			return array_keys( $order );
		case 'pairs':
		case 'cards':
			$rows = array();
			foreach ( (array) $value as $row ) {
				$clean = array();
				foreach ( wac_row_fields( $key, $type ) as $sub => $sub_type ) {
					$v             = isset( $row[ $sub ] ) ? $row[ $sub ] : '';
					$clean[ $sub ] = 'textarea' === $sub_type ? wp_kses_post( $v ) : wac_sanitize( $v, $sub_type, $sub );
				}
				if ( array_filter( $clean ) ) {
					$rows[] = $clean;
				}
			}
			return $rows;
	}
	return sanitize_text_field( $value );
}

add_action( 'save_post_page', function ( $post_id ) {
	if ( ! isset( $_POST['wac_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['wac_nonce'] ), 'wac_fields' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$posted = isset( $_POST['wac'] ) ? wp_unslash( $_POST['wac'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	// Only save fields that were on the form, so changing the template cannot blank the new template's fields.
	$present = isset( $_POST['wac_present'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['wac_present'] ) ) : array();

	foreach ( wac_template_fields( get_page_template_slug( $post_id ) ) as $key => $field ) {
		if ( ! in_array( $key, $present, true ) ) {
			continue;
		}
		$value = isset( $posted[ $key ] ) ? $posted[ $key ] : '';
		update_post_meta( $post_id, 'wac_' . $key, wp_slash( wac_sanitize( $value, $field[1], $key ) ) );
	}
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && 'page' === get_post_type() ) {
		wp_enqueue_media();
		wp_enqueue_script( 'wac-admin', get_template_directory_uri() . '/assets/js/admin.js', array( 'jquery' ), WAC_VERSION, true );
		wp_enqueue_style( 'wac-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), WAC_VERSION );
	}
} );

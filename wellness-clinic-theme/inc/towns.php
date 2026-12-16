<?php
/**
 * Town pages. The theme draws their layout from data/towns.json, whatever template or
 * older text the page was saved with.
 */

defined( 'ABSPATH' ) || exit;

function wac_town_data() {
	static $data = null;
	if ( null === $data ) {
		$data = json_decode( (string) file_get_contents( get_template_directory() . '/data/towns.json' ), true );
	}
	return $data;
}

/** The town details for a page under Areas We Cover, or null. */
function wac_town( $post ) {
	$post = get_post( $post );
	if ( ! $post || 'page' !== $post->post_type || ! $post->post_parent || 'areas-we-cover' !== get_post_field( 'post_name', $post->post_parent ) ) {
		return null;
	}
	foreach ( wac_town_data()['towns'] as $town ) {
		if ( sanitize_title( $town['town'] ) === $post->post_name ) {
			return $town;
		}
	}
	return null;
}

/** Treatment details by key, with the matching page where it exists. */
function wac_town_treatments() {
	static $list = null;
	if ( null === $list ) {
		$list = array();
		foreach ( wac_town_data()['treatments'] as $t ) {
			$page              = get_page_by_path( $t['path'] );
			$t['page']         = $page && 'publish' === $page->post_status ? $page : null;
			$list[ $t['key'] ] = $t;
		}
	}
	return $list;
}

/** Picture for a town: taken from the first treatment it features. */
function wac_town_image( $town, $index = 0 ) {
	$treatments = wac_town_treatments();
	$key        = $town['featured'][ $index ][0];
	$page       = isset( $treatments[ $key ] ) ? $treatments[ $key ]['page'] : null;
	return $page ? wac_card_image( $page->ID ) : '';
}

add_filter( 'template_include', function ( $template ) {
	if ( is_page() && wac_town( get_queried_object_id() ) ) {
		return get_template_directory() . '/templates/template-location.php';
	}
	return $template;
} );

// Lets a page show what was typed in the editor in place of the designed layout.
add_action( 'add_meta_boxes_page', function ( $post ) {
	if ( ! wac_town( $post ) ) {
		return;
	}
	add_meta_box( 'wac-town', 'Town page layout', function ( $post ) {
		wp_nonce_field( 'wac_town', 'wac_town_nonce' );
		echo '<p><label><input type="checkbox" name="wac_own_content" value="1"' . checked( (bool) wac_field( 'own_content', $post->ID ), true, false ) . '> Show the text in the editor instead of the designed town layout</label></p>';
	}, 'page', 'side' );
} );

add_action( 'save_post_page', function ( $id ) {
	if ( ! isset( $_POST['wac_town_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wac_town_nonce'] ) ), 'wac_town' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	if ( empty( $_POST['wac_own_content'] ) ) {
		delete_post_meta( $id, 'wac_own_content' );
	} else {
		update_post_meta( $id, 'wac_own_content', '1' );
	}
} );

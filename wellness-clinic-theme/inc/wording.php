<?php
/**
 * One-time rewording of pages already in WordPress, so they speak to the wider area.
 * The old and new sentences are in data/wording.json. Runs once in wp-admin and can be undone.
 */

defined( 'ABSPATH' ) || exit;

/** Apply the sentence swaps to a string, or to every string in an array. */
function wac_reword( $value, $map ) {
	if ( is_array( $value ) ) {
		foreach ( $value as $key => $item ) {
			$value[ $key ] = wac_reword( $item, $map );
		}
		return $value;
	}
	// strtr takes the longest sentence first and never rewrites its own output.
	return is_string( $value ) ? strtr( $value, $map ) : $value;
}

function wac_apply_wording() {
	$map = json_decode( (string) file_get_contents( get_template_directory() . '/data/wording.json' ), true );
	foreach ( $map as $old => $new ) {
		// WordPress may have stored "&" as "&amp;".
		$map += array( str_replace( '&', '&amp;', $old ) => str_replace( '&', '&amp;', $new ) );
	}

	$backup = array();
	$pages  = get_posts( array(
		'post_type'   => 'page',
		'post_status' => array( 'publish', 'draft', 'private' ),
		'numberposts' => -1,
	) );
	foreach ( $pages as $page ) {
		// The clinic travels for home visits, so that page keeps its area.
		if ( 0 === strpos( $page->post_name, 'home-visit' ) ) {
			continue;
		}
		$post = array();
		foreach ( array( 'post_title', 'post_content' ) as $field ) {
			$new = wac_reword( $page->$field, $map );
			if ( $new !== $page->$field ) {
				$post[ $field ]                       = $new;
				$backup[ $page->ID ]['post'][ $field ] = $page->$field;
			}
		}
		if ( $post ) {
			wp_update_post( wp_slash( array( 'ID' => $page->ID ) + $post ) );
		}
		foreach ( array_keys( get_post_meta( $page->ID ) ) as $key ) {
			if ( 0 !== strpos( $key, 'wac_' ) ) {
				continue;
			}
			$old = get_post_meta( $page->ID, $key, true );
			$new = wac_reword( $old, $map );
			if ( $new !== $old ) {
				$backup[ $page->ID ]['meta'][ $key ] = $old;
				update_post_meta( $page->ID, $key, wp_slash( $new ) );
			}
		}
	}
	update_option( 'wac_wording_backup', $backup, false );
	return count( $backup );
}

function wac_undo_wording() {
	foreach ( (array) get_option( 'wac_wording_backup', array() ) as $id => $old ) {
		if ( ! empty( $old['post'] ) ) {
			wp_update_post( wp_slash( array( 'ID' => $id ) + $old['post'] ) );
		}
		foreach ( isset( $old['meta'] ) ? $old['meta'] : array() as $key => $value ) {
			update_post_meta( $id, $key, wp_slash( $value ) );
		}
	}
	delete_option( 'wac_wording_backup' );
}

add_action( 'admin_init', function () {
	if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) || ! get_option( 'wac_import_done' ) ) {
		return;
	}
	if ( isset( $_GET['wac_undo_wording'] ) && check_admin_referer( 'wac_undo_wording' ) ) {
		wac_undo_wording();
		wp_safe_redirect( admin_url( 'edit.php?post_type=page' ) );
		exit;
	}
	if ( ! get_option( 'wac_wording_done' ) ) {
		// Marked first so it cannot run twice.
		update_option( 'wac_wording_done', 1 );
		set_transient( 'wac_wording_count', wac_apply_wording(), DAY_IN_SECONDS );
	}
} );

add_action( 'admin_notices', function () {
	$count = get_transient( 'wac_wording_count' );
	if ( ! $count || ! current_user_can( 'manage_options' ) || ! get_option( 'wac_wording_backup' ) ) {
		return;
	}
	$undo = wp_nonce_url( admin_url( 'index.php?wac_undo_wording=1' ), 'wac_undo_wording' );
	printf(
		'<div class="notice notice-success is-dismissible"><p>Wording updated on %d pages to cover the wider area. <a href="%s">Undo</a></p></div>',
		(int) $count,
		esc_url( $undo )
	);
} );

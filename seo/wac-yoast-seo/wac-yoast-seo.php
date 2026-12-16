<?php
/**
 * Plugin Name: Wellness Clinic SEO Setup
 * Description: Fills the Yoast SEO title, description and focus keyphrase for the clinic's pages, with undo, and creates location pages. Deactivate after use.
 * Version: 1.1.0
 * Author: NK Digital Solutions
 */

defined( 'ABSPATH' ) || exit;

define( 'WACSEO_BACKUP', 'wacseo_backup' );
define( 'WACSEO_KEYS', array(
	'focus' => '_yoast_wpseo_focuskw',
	'title' => '_yoast_wpseo_title',
	'desc'  => '_yoast_wpseo_metadesc',
) );

require __DIR__ . '/locations.php';

add_action( 'admin_menu', function () {
	add_management_page( 'Clinic SEO', 'Clinic SEO', 'manage_options', 'wacseo', 'wacseo_screen' );
} );

/** Rows from data.json, each with the matching page (or null). */
function wacseo_rows() {
	$rows = json_decode( (string) file_get_contents( __DIR__ . '/data.json' ), true );
	foreach ( $rows as $i => $row ) {
		$rows[ $i ]['page'] = '' === $row['path']
			? get_post( (int) get_option( 'page_on_front' ) )
			: get_page_by_path( $row['path'] );
	}
	return $rows;
}

/** Ask Yoast to rebuild its stored copy of the page. */
function wacseo_refresh( $page_id ) {
	clean_post_cache( $page_id );
	do_action( 'wp_insert_post', $page_id, get_post( $page_id ), true );
}

function wacseo_apply() {
	$backup = get_option( WACSEO_BACKUP, array() );
	$count  = 0;
	foreach ( wacseo_rows() as $row ) {
		if ( ! $row['page'] ) {
			continue;
		}
		$id = $row['page']->ID;
		foreach ( WACSEO_KEYS as $field => $meta_key ) {
			// Keep the very first value, so applying twice cannot lose the original.
			if ( ! isset( $backup[ $id ] ) || ! array_key_exists( $meta_key, $backup[ $id ] ) ) {
				$backup[ $id ][ $meta_key ] = metadata_exists( 'post', $id, $meta_key ) ? get_post_meta( $id, $meta_key, true ) : null;
				update_option( WACSEO_BACKUP, $backup, false );
			}
			update_post_meta( $id, $meta_key, wp_slash( $row[ $field ] ) );
		}
		wacseo_refresh( $id );
		$count++;
	}
	return $count;
}

function wacseo_undo() {
	$count = 0;
	foreach ( get_option( WACSEO_BACKUP, array() ) as $id => $values ) {
		foreach ( $values as $meta_key => $value ) {
			if ( null === $value ) {
				delete_post_meta( $id, $meta_key );
			} else {
				update_post_meta( $id, $meta_key, wp_slash( $value ) );
			}
		}
		wacseo_refresh( $id );
		$count++;
	}
	delete_option( WACSEO_BACKUP );
	return $count;
}

function wacseo_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Clinic SEO</h1>';

	if ( ! defined( 'WPSEO_VERSION' ) ) {
		echo '<div class="notice notice-error"><p>Yoast SEO is not active.</p></div></div>';
		return;
	}

	if ( isset( $_POST['wacseo_apply'] ) && check_admin_referer( 'wacseo' ) ) {
		echo '<div class="notice notice-success"><p>Updated ' . (int) wacseo_apply() . ' pages.</p></div>';
	} elseif ( isset( $_POST['wacseo_undo'] ) && check_admin_referer( 'wacseo' ) ) {
		echo '<div class="notice notice-success"><p>Restored ' . (int) wacseo_undo() . ' pages.</p></div>';
	}

	echo '<form method="post">';
	wp_nonce_field( 'wacseo' );
	submit_button( 'Apply to Yoast', 'primary', 'wacseo_apply', false );
	echo ' ';
	if ( get_option( WACSEO_BACKUP ) ) {
		submit_button( 'Undo', 'secondary', 'wacseo_undo', false );
	}
	echo '</form>';

	echo '<table class="widefat striped" style="margin-top:20px"><thead><tr><th>Page</th><th>Current Yoast title and description</th><th>New title and description</th></tr></thead><tbody>';
	foreach ( wacseo_rows() as $row ) {
		if ( ! $row['page'] ) {
			echo '<tr><td>' . esc_html( $row['path'] ) . '</td><td colspan="2">Page not found, will be skipped.</td></tr>';
			continue;
		}
		$id = $row['page']->ID;
		echo '<tr><td><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></td>';
		echo '<td>' . esc_html( get_post_meta( $id, WACSEO_KEYS['title'], true ) ) . '<br>' . esc_html( get_post_meta( $id, WACSEO_KEYS['desc'], true ) ) . '</td>';
		echo '<td><strong>' . esc_html( $row['title'] ) . '</strong><br>' . esc_html( $row['desc'] ) . '</td></tr>';
	}
	echo '</tbody></table>';
	wacseo_locations_screen();
	echo '</div>';
}

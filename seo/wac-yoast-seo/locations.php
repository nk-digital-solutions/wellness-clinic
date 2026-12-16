<?php
/**
 * One page per town, listing every treatment. Data is in locations.json.
 * Plain HTML content, so the pages work with the current theme and the new one.
 */

defined( 'ABSPATH' ) || exit;

function wacseo_locations() {
	return json_decode( (string) file_get_contents( __DIR__ . '/locations.json' ), true );
}

/** Links to treatment pages that exist on this site. */
function wacseo_treatment_list( $treatments, $medical ) {
	$html = '';
	foreach ( $treatments as $t ) {
		$page = $t['medical'] === $medical ? get_page_by_path( $t['path'] ) : null;
		if ( $page ) {
			$html .= '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $t['name'] ) . '</a>: ' . esc_html( $t['line'] ) . "</li>\n";
		}
	}
	return $html ? "<ul>\n" . $html . '</ul>' : '';
}

function wacseo_town_content( $town, $neighbours, $treatments ) {
	$t    = esc_html( $town );
	$here = 'Nelson' === $town
		? 'Our clinic is here in Nelson, at 211-219 Leeds Road, BB9 8EH.'
		: 'Our clinic is at 211-219 Leeds Road, Nelson, BB9 8EH, and we welcome patients from ' . $t . '.';

	$html  = '<h2>Private medical and wellbeing treatments for ' . $t . " patients</h2>\n";
	$html .= '<p>' . $here . " Appointments are available seven days a week, with evenings on weekdays.</p>\n";
	$html .= '<h3>Medical treatments for ' . $t . "</h3>\n" . wacseo_treatment_list( $treatments, true ) . "\n";
	$html .= '<h3>Wellbeing treatments for ' . $t . "</h3>\n" . wacseo_treatment_list( $treatments, false ) . "\n";
	$html .= "<h3>Visiting us</h3>\n<p>We are near Junction 13 of the M65. ";
	$html .= '<a href="https://www.google.com/maps/dir/?api=1&amp;origin=' . rawurlencode( $town . ', Lancashire' ) . '&amp;destination=' . rawurlencode( 'Wellness @ The Clinic, 211-219 Leeds Road, Nelson BB9 8EH' ) . '">Get directions from ' . $t . "</a>.</p>\n";
	if ( $neighbours ) {
		$html .= '<p>We also see patients from ' . esc_html( implode( ' and ', $neighbours ) ) . ".</p>\n";
	}
	$html .= '<p><a href="https://www.phorest.com/salon/wellnesstheclinicltd">Book an appointment</a> or call <a href="tel:01282224501">01282 224 501</a>.</p>';
	return $html;
}

/** The parent page all town pages sit under. */
function wacseo_areas_parent( $status ) {
	$page = get_page_by_path( 'areas-we-cover' );
	if ( $page ) {
		if ( 'publish' === $status && 'publish' !== $page->post_status ) {
			wp_publish_post( $page->ID );
		}
		return $page->ID;
	}
	$id = wp_insert_post( array(
		'post_type'   => 'page',
		'post_status' => $status,
		'post_name'   => 'areas-we-cover',
		'post_title'  => 'Areas We Cover',
	) );
	update_post_meta( $id, '_wacseo_location', 'parent' );
	update_post_meta( $id, '_yoast_wpseo_title', 'Areas We Cover | Private Clinic in East Lancashire' );
	update_post_meta( $id, '_yoast_wpseo_metadesc', 'Our Nelson clinic welcomes patients from Pendle, Burnley, the Ribble Valley, Blackburn, Rossendale and across Lancashire.' );
	return $id;
}

/** List the town pages on the parent page, if the plugin made that page. */
function wacseo_update_parent( $parent_id ) {
	if ( 'parent' !== get_post_meta( $parent_id, '_wacseo_location', true ) ) {
		return;
	}
	$html = '<p>Our clinic is on Leeds Road in Nelson. We welcome patients from across Lancashire.</p>';
	foreach ( wacseo_locations()['groups'] as $group ) {
		$links = array();
		foreach ( $group['towns'] as $town ) {
			$page = get_page_by_path( 'areas-we-cover/' . sanitize_title( $town ) );
			if ( $page && 'publish' === $page->post_status ) {
				$links[] = '<a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $town ) . '</a>';
			}
		}
		if ( $links ) {
			$html .= "\n<h3>" . esc_html( $group['name'] ) . "</h3>\n<p>" . implode( ', ', $links ) . '</p>';
		}
	}
	wp_update_post( array( 'ID' => $parent_id, 'post_content' => wp_slash( $html ) ) );
}

/** Create the pages for one area group. Existing pages are left as they are. */
function wacseo_create_group( $index, $status ) {
	$data = wacseo_locations();
	if ( ! isset( $data['groups'][ $index ] ) ) {
		return 0;
	}
	$towns  = $data['groups'][ $index ]['towns'];
	$total  = count( $towns );
	$parent = wacseo_areas_parent( $status );
	$count  = 0;

	foreach ( $towns as $i => $town ) {
		$slug     = sanitize_title( $town );
		$existing = get_page_by_path( 'areas-we-cover/' . $slug );
		if ( $existing ) {
			// Publishing a group also publishes its earlier drafts.
			if ( 'publish' === $status && 'draft' === $existing->post_status ) {
				wp_publish_post( $existing->ID );
				$count++;
			}
			continue;
		}
		$neighbours = array_values( array_diff( array( $towns[ ( $i + 1 ) % $total ], $towns[ ( $i + 2 ) % $total ] ), array( $town ) ) );
		$id         = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => $status,
			'post_parent'  => $parent,
			'post_name'    => $slug,
			'post_title'   => $town,
			'menu_order'   => $i,
			'post_content' => wp_slash( wacseo_town_content( $town, $neighbours, $data['treatments'] ) ),
		) );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$title = 'Private GP & Treatments for ' . $town . ' | Wellness';
		if ( strlen( $title ) > 60 ) {
			$title = 'Private Treatments for ' . $town . ' | Wellness';
		}
		update_post_meta( $id, '_wacseo_location', $town );
		update_post_meta( $id, '_yoast_wpseo_title', wp_slash( $title ) );
		update_post_meta( $id, '_yoast_wpseo_metadesc', wp_slash( 'Private GP, blood tests, ear wax removal, massage and more for ' . $town . ' patients at our Nelson clinic. Book online.' ) );
		update_post_meta( $id, '_yoast_wpseo_focuskw', wp_slash( 'private GP ' . $town ) );
		wacseo_refresh( $id );
		$count++;
	}

	wacseo_update_parent( $parent );
	return $count;
}

/** Move every page this plugin created to the Trash. */
function wacseo_remove_locations() {
	$ids = get_posts( array(
		'post_type'   => 'page',
		'post_status' => 'any',
		'numberposts' => -1,
		'fields'      => 'ids',
		'meta_key'    => '_wacseo_location', // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	foreach ( $ids as $id ) {
		wp_trash_post( $id );
	}
	return count( $ids );
}

function wacseo_locations_screen() {
	if ( isset( $_POST['wacseo_group'] ) && check_admin_referer( 'wacseo_locations' ) ) {
		$status = empty( $_POST['draft'] ) ? 'publish' : 'draft';
		echo '<div class="notice notice-success"><p>' . (int) wacseo_create_group( (int) $_POST['wacseo_group'], $status ) . ' location pages created or published.</p></div>';
	} elseif ( isset( $_POST['wacseo_remove'] ) && check_admin_referer( 'wacseo_locations' ) ) {
		echo '<div class="notice notice-success"><p>' . (int) wacseo_remove_locations() . ' pages moved to the Trash.</p></div>';
	}

	echo '<h2>Location pages</h2><p>One page per town, listing every treatment, under /areas-we-cover/. Start with the first group.</p><form method="post">';
	wp_nonce_field( 'wacseo_locations' );
	echo '<p><label><input type="checkbox" name="draft" value="1"> Create as drafts so I can check them first</label></p>';
	foreach ( wacseo_locations()['groups'] as $i => $group ) {
		$done = 0;
		foreach ( $group['towns'] as $town ) {
			$done += get_page_by_path( 'areas-we-cover/' . sanitize_title( $town ) ) ? 1 : 0;
		}
		echo '<p><button class="button" name="wacseo_group" value="' . (int) $i . '">Create ' . (int) ( $i + 1 ) . '. ' . esc_html( $group['name'] ) . '</button> ';
		echo (int) $done . ' of ' . count( $group['towns'] ) . ' exist: ' . esc_html( implode( ', ', $group['towns'] ) ) . '</p>';
	}
	submit_button( 'Remove all location pages', 'delete', 'wacseo_remove' );
	echo '</form>';
}

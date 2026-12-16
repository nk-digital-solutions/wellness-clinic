<?php
/**
 * A page for each priority town, each with its own wording (towns.json).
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

function wacseo_towns() {
	return json_decode( (string) file_get_contents( __DIR__ . '/towns.json' ), true );
}

/** Published town page URL, or an empty string. */
function wacseo_town_url( $town ) {
	$page = get_page_by_path( 'areas-we-cover/' . sanitize_title( $town ) );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : '';
}

function wacseo_town_content( $town, $treatments ) {
	$t     = esc_html( $town['town'] );
	$by_key = array_column( $treatments, null, 'key' );

	$html  = '<h2>' . esc_html( $town['heading'] ) . "</h2>\n";
	$html .= '<p>' . esc_html( $town['intro'] ) . "</p>\n";
	$html .= '<h3>Getting here from ' . $t . "</h3>\n<p>" . esc_html( $town['travel'] ) . ' Our address is 211-219 Leeds Road, Nelson, BB9 8EH. ';
	$html .= '<a href="https://www.google.com/maps/dir/?api=1&amp;origin=' . rawurlencode( $town['town'] . ', Lancashire' ) . '&amp;destination=' . rawurlencode( 'Wellness @ The Clinic, 211-219 Leeds Road, Nelson BB9 8EH' ) . '">Get directions from ' . $t . "</a>.</p>\n";

	$html .= '<h3>' . esc_html( $town['featured_heading'] ) . "</h3>\n<ul>\n";
	foreach ( $town['featured'] as $item ) {
		list( $key, $text ) = $item;
		$page = get_page_by_path( $by_key[ $key ]['path'] );
		$name = esc_html( $by_key[ $key ]['name'] );
		$name = $page ? '<a href="' . esc_url( get_permalink( $page ) ) . '">' . $name . '</a>' : $name;
		$html .= '<li><strong>' . $name . '</strong>: ' . esc_html( $text ) . "</li>\n";
	}
	$html .= "</ul>\n<h3>Questions from " . $t . " patients</h3>\n";
	foreach ( $town['faqs'] as $faq ) {
		$html .= '<h4>' . esc_html( $faq[0] ) . "</h4>\n<p>" . esc_html( $faq[1] ) . "</p>\n";
	}
	$html .= "<h3>All our treatments</h3>\n" . wacseo_treatment_list( $treatments, true ) . "\n" . wacseo_treatment_list( $treatments, false ) . "\n";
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
		$names = array();
		foreach ( $group['towns'] as $town ) {
			$url     = wacseo_town_url( $town );
			$names[] = $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $town ) . '</a>' : esc_html( $town );
		}
		$html .= "\n<h3>" . esc_html( $group['name'] ) . "</h3>\n<p>" . implode( ', ', $names ) . '</p>';
	}
	wp_update_post( array( 'ID' => $parent_id, 'post_content' => wp_slash( $html ) ) );
}

/**
 * Put "Areas We Cover" in the footer. Returns true if the link is there.
 *
 * The new theme uses a menu. The current site's Quicklinks are typed into a content block,
 * so the link is added after "Contact" in that block.
 */
function wacseo_footer_link( $parent_id ) {
	if ( 'publish' !== get_post_status( $parent_id ) ) {
		return false;
	}
	$url   = get_permalink( $parent_id );
	$found = false;

	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['footer_quick'] ) && wp_get_nav_menu_object( $locations['footer_quick'] ) ) {
		$items = (array) wp_get_nav_menu_items( $locations['footer_quick'] );
		if ( ! in_array( (int) $parent_id, array_map( 'intval', wp_list_pluck( $items, 'object_id' ) ), true ) ) {
			wp_update_nav_menu_item( $locations['footer_quick'], 0, array(
				'menu-item-type'      => 'post_type',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $parent_id,
				'menu-item-title'     => 'Areas We Cover',
				'menu-item-status'    => 'publish',
			) );
		}
		$found = true;
	}

	foreach ( wacseo_quicklink_blocks() as $block ) {
		if ( false !== strpos( $block->post_content, '/areas-we-cover/' ) ) {
			$found = true;
			continue;
		}
		$content = preg_replace(
			'#<a [^>]*href="[^"]*/contact/?"[^>]*>\s*Contact\s*</a>#',
			'$0<br />' . "\n" . '<a href="' . esc_url( $url ) . '">Areas We Cover</a>',
			$block->post_content,
			1,
			$count
		);
		if ( $count ) {
			wp_update_post( array( 'ID' => $block->ID, 'post_content' => wp_slash( $content ) ) );
			$found = true;
		}
	}
	return $found;
}

/** Content blocks holding the footer's Quicklinks list. */
function wacseo_quicklink_blocks() {
	global $wpdb;
	return $wpdb->get_results( "SELECT ID, post_content FROM {$wpdb->posts} WHERE post_status = 'publish' AND post_type <> 'revision' AND post_content LIKE '%Quicklinks%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
}

/** Create the town pages. Pages you have already edited are left as they are. */
function wacseo_create_towns( $status ) {
	$treatments = wacseo_locations()['treatments'];
	$parent     = wacseo_areas_parent( $status );
	$count      = 0;

	foreach ( wacseo_towns() as $order => $town ) {
		$slug     = sanitize_title( $town['town'] );
		$existing = get_page_by_path( 'areas-we-cover/' . $slug );
		$post     = array(
			'post_type'    => 'page',
			'post_status'  => $status,
			'post_parent'  => $parent,
			'post_name'    => $slug,
			'post_title'   => $town['town'],
			'menu_order'   => $order,
			'post_content' => wp_slash( wacseo_town_content( $town, $treatments ) ),
		);
		if ( $existing ) {
			// Replace only the plain page an earlier version of this plugin made.
			if ( false === strpos( $existing->post_content, 'We also see patients from' ) ) {
				if ( 'publish' === $status && 'draft' === $existing->post_status ) {
					wp_publish_post( $existing->ID );
					$count++;
				}
				continue;
			}
			$post['ID'] = $existing->ID;
		}
		$id = wp_insert_post( $post );
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		update_post_meta( $id, '_wacseo_location', $town['town'] );
		update_post_meta( $id, '_yoast_wpseo_title', wp_slash( $town['title'] ) );
		update_post_meta( $id, '_yoast_wpseo_metadesc', wp_slash( $town['desc'] ) );
		update_post_meta( $id, '_yoast_wpseo_focuskw', wp_slash( 'private clinic ' . $town['town'] ) );
		wacseo_refresh( $id );
		$count++;
	}

	wacseo_update_parent( $parent );
	if ( 'publish' === $status && ! wacseo_footer_link( $parent ) ) {
		echo '<div class="notice notice-warning"><p>Could not find the footer Quicklinks. Please add the Areas We Cover link by hand.</p></div>';
	}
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
	// Take the footer link out again.
	foreach ( wacseo_quicklink_blocks() as $block ) {
		$content = preg_replace( '#<br />\s*<a href="[^"]*/areas-we-cover/">Areas We Cover</a>#', '', $block->post_content, -1, $removed );
		if ( $removed ) {
			wp_update_post( array( 'ID' => $block->ID, 'post_content' => wp_slash( $content ) ) );
		}
	}
	return count( $ids );
}

function wacseo_locations_screen() {
	if ( isset( $_POST['wacseo_towns'] ) && check_admin_referer( 'wacseo_locations' ) ) {
		$status = empty( $_POST['draft'] ) ? 'publish' : 'draft';
		echo '<div class="notice notice-success"><p>' . (int) wacseo_create_towns( $status ) . ' town pages created or published.</p></div>';
	} elseif ( isset( $_POST['wacseo_remove'] ) && check_admin_referer( 'wacseo_locations' ) ) {
		echo '<div class="notice notice-success"><p>' . (int) wacseo_remove_locations() . ' pages moved to the Trash.</p></div>';
	}

	echo '<h2>Town pages</h2><p>' . esc_html( implode( ', ', array_column( wacseo_towns(), 'town' ) ) ) . ', under /areas-we-cover/.</p><ul>';
	foreach ( wacseo_towns() as $town ) {
		$url = wacseo_town_url( $town['town'] );
		if ( $url ) {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $town['town'] ) . '</a></li>';
		}
	}
	echo '</ul><form method="post">';
	wp_nonce_field( 'wacseo_locations' );
	echo '<p><label><input type="checkbox" name="draft" value="1"> Create as drafts so I can check them first</label></p>';
	submit_button( 'Create the town pages', 'primary', 'wacseo_towns', false );
	echo ' ';
	submit_button( 'Remove all location pages', 'delete', 'wacseo_remove', false );
	echo '</form>';
}

<?php
/**
 * Local SEO: target areas, structured data and Yoast titles/descriptions.
 * The wording and area list live in data/seo.json.
 */

defined( 'ABSPATH' ) || exit;

function wac_seo_data() {
	static $data = null;
	if ( null === $data ) {
		$data = json_decode( (string) file_get_contents( get_template_directory() . '/data/seo.json' ), true );
	}
	return $data;
}

/** The "Areas We Cover" page, if it has been created. */
function wac_areas_page() {
	$pages = wac_pages_by_template( 'template-areas.php' );
	return $pages ? $pages[0] : null;
}

// Tell search engines which towns the clinic serves. Added to the home, areas and treatment pages.
add_action( 'wp_head', function () {
	if ( ! is_front_page() && ! is_page_template( array( 'templates/template-areas.php', 'templates/template-service.php' ) ) ) {
		return;
	}
	$towns = array();
	foreach ( wac_seo_data()['areas'] as $group ) {
		$towns = array_merge( $towns, $group['towns'] );
	}
	$address = preg_split( '/\r?\n/', wac_opt( 'address' ) );
	$schema  = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'MedicalClinic',
		'@id'        => home_url( '/#clinic' ),
		'name'       => 'Wellness @ The Clinic',
		'url'        => home_url( '/' ),
		'telephone'  => wac_opt( 'phone' ),
		'address'    => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $address[0],
			'addressLocality' => 'Nelson',
			'addressRegion'   => 'Lancashire',
			'postalCode'      => 'BB9 8EH',
			'addressCountry'  => 'GB',
		),
		'areaServed' => $towns,
		'sameAs'     => array_values( array_filter( array( wac_opt( 'facebook_url' ), wac_opt( 'instagram_url' ) ) ) ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_HEX_TAG ) . '</script>' . "\n";
} );

/** Create the areas page and write each page's SEO details into Yoast, replacing what is there. */
function wac_apply_seo() {
	$log     = array();
	$content = json_decode( (string) file_get_contents( get_template_directory() . '/data/content.json' ), true );

	$areas = get_page_by_path( 'areas-we-cover' );
	if ( ! $areas ) {
		$id    = wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_name'   => 'areas-we-cover',
			'post_title'  => 'Areas We Cover',
		) );
		$areas = get_post( $id );
		$log[] = 'Created page: Areas We Cover';
	}
	update_post_meta( $areas->ID, '_wp_page_template', 'templates/template-areas.php' );

	// Add it to the Quicklinks menu once.
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['footer_quick'] ) ) {
		$items = (array) wp_get_nav_menu_items( $locations['footer_quick'] );
		if ( ! in_array( $areas->ID, array_map( 'intval', wp_list_pluck( $items, 'object_id' ) ), true ) ) {
			wp_update_nav_menu_item( $locations['footer_quick'], 0, array(
				'menu-item-type'      => 'post_type',
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $areas->ID,
				'menu-item-title'     => 'Areas We Cover',
				'menu-item-status'    => 'publish',
			) );
		}
	}

	foreach ( wac_seo_data()['pages'] as $slug => $seo ) {
		if ( 'home' === $slug ) {
			$page = get_post( (int) get_option( 'page_on_front' ) );
		} elseif ( 'areas-we-cover' === $slug ) {
			$page = $areas;
		} else {
			$page = isset( $content[ $slug ] ) ? get_page_by_path( $content[ $slug ]['path'] ) : null;
		}
		if ( ! $page ) {
			$log[] = 'Page not found, skipped: ' . $slug;
			continue;
		}
		update_post_meta( $page->ID, '_yoast_wpseo_title', wp_slash( $seo['title'] ) );
		update_post_meta( $page->ID, '_yoast_wpseo_metadesc', wp_slash( $seo['desc'] ) );
		update_post_meta( $page->ID, '_yoast_wpseo_focuskw', wp_slash( $seo['focus'] ) );
		// Lets Yoast refresh its stored copy without re-saving the page content.
		do_action( 'wp_insert_post', $page->ID, get_post( $page->ID ), true );
		$log[] = 'SEO set: ' . $seo['title'];
	}
	return $log;
}

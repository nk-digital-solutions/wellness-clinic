<?php
/**
 * One-click import of the content captured from the previous (page builder) site.
 *
 * It adds wac_* fields, assigns page templates, sets menu order and the front page.
 * Existing page content is never changed, so switching back to the old theme restores the old site.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_theme_page( 'Import site content', 'Import site content', 'manage_options', 'wac-import', 'wac_import_screen' );
} );

add_action( 'admin_notices', function () {
	if ( current_user_can( 'manage_options' ) && ! get_option( 'wac_import_done' ) && 'appearance_page_wac-import' !== get_current_screen()->id ) {
		echo '<div class="notice notice-info"><p>Wellness Clinic theme: <a href="' . esc_url( admin_url( 'themes.php?page=wac-import' ) ) . '">import your page content</a> to finish setting up.</p></div>';
	}
} );

function wac_import_screen() {
	echo '<div class="wrap"><h1>Import site content</h1>';
	if ( isset( $_POST['wac_import'] ) && check_admin_referer( 'wac_import' ) && current_user_can( 'manage_options' ) ) {
		$log = wac_run_import( ! empty( $_POST['overwrite'] ) );
		echo '<div class="notice notice-success"><p>Import finished.</p></div><ul style="list-style:disc;padding-left:20px">';
		foreach ( $log as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul>';
	}
	if ( isset( $_POST['wac_seo'] ) && check_admin_referer( 'wac_import' ) && current_user_can( 'manage_options' ) ) {
		echo '<div class="notice notice-success"><p>SEO details applied.</p></div><ul style="list-style:disc;padding-left:20px">';
		foreach ( wac_apply_seo() as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul>';
	}
	echo '<p>Fills the new page fields, assigns page templates and links images from your media library. Your original page content is left untouched. Take a backup first all the same.</p>';
	echo '<form method="post">';
	wp_nonce_field( 'wac_import' );
	echo '<p><label><input type="checkbox" name="overwrite" value="1"> Overwrite fields I have already edited</label></p>';
	submit_button( 'Run import', 'primary', 'wac_import' );
	echo '<h2>Local SEO</h2><p>Run the content import first. This creates the Areas We Cover page and replaces the Yoast SEO title, description and focus keyphrase on your main pages.</p>';
	submit_button( 'Apply SEO details', 'secondary', 'wac_seo' );
	echo '</form></div>';
}

/** Find an image in the media library by file name, downloading it only if it is missing. */
function wac_import_image( $url, &$log ) {
	static $cache = array();
	if ( isset( $cache[ $url ] ) ) {
		return $cache[ $url ];
	}

	global $wpdb;
	$file = preg_replace( '#^.*/uploads/#', '', (string) wp_parse_url( $url, PHP_URL_PATH ) );
	$id   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value = %s LIMIT 1", $file ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	// Images downloaded by an earlier run sit in a different folder, so match them by where they came from.
	if ( ! $id ) {
		$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_source_url' AND meta_value = %s LIMIT 1", $url ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	}

	if ( ! $id ) {
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$result = media_sideload_image( $url, 0, null, 'id' );
		if ( is_wp_error( $result ) ) {
			$log[] = 'Could not download ' . $url . ' (linked directly instead): ' . $result->get_error_message();
		} else {
			$id = (int) $result;
		}
	}

	$cache[ $url ] = $id ? $id : $url;
	return $cache[ $url ];
}

/** Find the existing page for an entry, or create it on a fresh install. */
function wac_import_page( $entry, $data ) {
	$page = null;
	if ( 'home' === $entry['slug'] && get_option( 'page_on_front' ) ) {
		$page = get_post( (int) get_option( 'page_on_front' ) );
	}
	if ( ! $page ) {
		$page = get_page_by_path( 'home' === $entry['slug'] ? 'home' : $entry['path'] );
	}
	if ( $page ) {
		// A new WordPress install ships with a draft Privacy Policy page using the same address.
		if ( 'publish' !== $page->post_status ) {
			wp_publish_post( $page->ID );
		}
		return $page->ID;
	}

	$parent     = 0;
	$parent_dir = dirname( $entry['path'] );
	if ( '.' !== $parent_dir && isset( $data[ $parent_dir ] ) ) {
		$parent = wac_import_page( $data[ $parent_dir ], $data );
	}
	return (int) wp_insert_post( array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_name'   => $entry['slug'],
		'post_title'  => wp_slash( $entry['title'] ),
		'post_parent' => $parent,
	) );
}

/** Set a field unless it already exists. */
function wac_import_set( $post_id, $key, $value, $overwrite ) {
	if ( $overwrite || ! metadata_exists( 'post', $post_id, 'wac_' . $key ) ) {
		update_post_meta( $post_id, 'wac_' . $key, wp_slash( $value ) );
	}
}

/** Change menu order only; leaves the page content exactly as it was. */
function wac_import_order( $post_id, $order ) {
	global $wpdb;
	$wpdb->update( $wpdb->posts, array( 'menu_order' => $order ), array( 'ID' => $post_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	clean_post_cache( $post_id );
}

function wac_run_import( $overwrite = false ) {
	$data = json_decode( file_get_contents( get_template_directory() . '/data/content.json' ), true );
	$log  = array();
	$ids  = array();

	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 600 );
	}

	foreach ( $data as $slug => $entry ) {
		$ids[ $slug ] = wac_import_page( $entry, $data );
	}

	// The old internal links use short slugs, e.g. "blood-tests".
	$find = function ( $short ) use ( $data, $ids ) {
		foreach ( $data as $slug => $entry ) {
			if ( 'templates/template-service.php' === $entry['template'] && 0 === strpos( $slug, $short ) ) {
				return $ids[ $slug ];
			}
		}
		return 0;
	};

	foreach ( $data as $slug => $entry ) {
		$id = $ids[ $slug ];
		update_post_meta( $id, '_wp_page_template', $entry['template'] );

		foreach ( $entry['fields'] as $key => $value ) {
			// Fields that already exist are skipped before any image is downloaded.
			if ( ! $overwrite && metadata_exists( 'post', $id, 'wac_' . $key ) ) {
				continue;
			}
			if ( preg_match( '/_(image|photo)$/', $key ) ) {
				$value = wac_import_image( $value, $log );
			} elseif ( 'gallery' === $key ) {
				foreach ( $value as $i => $url ) {
					$value[ $i ] = wac_import_image( $url, $log );
				}
			} elseif ( 'options' === $key ) {
				foreach ( $value as $i => $option ) {
					$value[ $i ]['image'] = wac_import_image( $option['image'], $log );
				}
			}
			update_post_meta( $id, 'wac_' . $key, wp_slash( $value ) );
		}
		update_post_meta( $id, 'wac_imported', 1 );
		$log[] = 'Updated: ' . $entry['title'];
	}

	// Card names, images and order from the two category pages.
	foreach ( $data as $entry ) {
		foreach ( isset( $entry['cards'] ) ? $entry['cards'] : array() as $order => $card ) {
			$id = $find( $card['match'] );
			if ( $id ) {
				wac_import_set( $id, 'card_title', $card['title'], $overwrite );
				wac_import_set( $id, 'card_image', wac_import_image( $card['image'], $log ), $overwrite );
				wac_import_order( $id, $order + 1 );
			}
		}
	}

	$hubs = array(
		'medical-services-nelson-pendle'   => array( 1, 'Medical Services' ),
		'wellbeing-services-nelson-pendle' => array( 2, 'Wellbeing Services' ),
	);
	foreach ( $hubs as $slug => $hub ) {
		wac_import_order( $ids[ $slug ], $hub[0] );
		wac_import_set( $ids[ $slug ], 'card_title', $hub[1], $overwrite );
	}

	$home    = $ids['home'];
	$popular = array();
	foreach ( $data['home']['popular'] as $item ) {
		$id = $find( $item['match'] );
		if ( $id ) {
			$popular[] = $id;
			wac_import_set( $id, 'card_text', $item['text'], $overwrite );
			wac_import_set( $id, 'home_image', wac_import_image( $item['image'], $log ), $overwrite );
		}
	}
	wac_import_set( $home, 'popular', $popular, $overwrite );
	wac_import_set( $home, 'panel1_page', $ids['medical-services-nelson-pendle'], $overwrite );
	wac_import_set( $home, 'panel2_page', $ids['wellbeing-services-nelson-pendle'], $overwrite );
	wac_import_set( $home, 'about_page', $ids['about-wellness-clinic-nelson-pendle'], $overwrite );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );

	// Point the clinic images at the local media library.
	foreach ( wac_setting_fields() as $key => $field ) {
		if ( 'image' === $field[1] && ! get_theme_mod( 'wac_' . $key ) ) {
			$image = wac_import_image( $field[2], $log );
			if ( is_int( $image ) ) {
				set_theme_mod( 'wac_' . $key, wp_get_attachment_url( $image ) );
			}
		}
	}

	wac_import_menus( $ids, $log );

	update_option( 'wac_import_done', 1 );
	return $log;
}

/** Create a menu with these pages, or return the one made by an earlier run untouched. */
function wac_import_menu( $name, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		return (int) $menu->term_id;
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return 0;
	}

	$position = 0;
	$add      = function ( $item, $parent ) use ( $menu_id, &$position ) {
		list( $page_id, $label ) = $item;
		return wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-type'      => 'post_type',
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $page_id,
			'menu-item-title'     => wp_slash( $label ),
			'menu-item-parent-id' => $parent,
			'menu-item-position'  => ++$position,
			'menu-item-status'    => 'publish',
		) );
	};

	foreach ( $items as $item ) {
		$item_id = $add( $item, 0 );
		foreach ( isset( $item[2] ) && ! is_wp_error( $item_id ) ? $item[2] : array() as $child ) {
			$add( $child, $item_id );
		}
	}
	return (int) $menu_id;
}

/** Build the header and footer menus. A location that already has a menu is left alone. */
function wac_import_menus( $ids, &$log ) {
	$item = function ( $page_id, $label = '' ) {
		return array( $page_id, $label ? $label : wac_short_title( $page_id ) );
	};

	$menus = array();
	$hubs  = array(
		'primary_left'  => 'medical-services-nelson-pendle',
		'primary_right' => 'wellbeing-services-nelson-pendle',
	);
	foreach ( $hubs as $location => $slug ) {
		$top                = $item( $ids[ $slug ] );
		$top[2]             = array_map( function ( $page ) use ( $item ) {
			return $item( $page->ID );
		}, wac_services( $ids[ $slug ] ) );
		$menus[ $location ] = array( 'Header: ' . $top[1], array( $top ) );
	}

	$menus['footer_quick'] = array(
		'Footer: Quicklinks',
		array(
			$item( $ids['home'], 'Home' ),
			$item( $ids['medical-services-nelson-pendle'] ),
			$item( $ids['wellbeing-services-nelson-pendle'] ),
			$item( $ids['about-wellness-clinic-nelson-pendle'], 'About' ),
			$item( $ids['contact'], 'Contact' ),
		),
	);

	$policies = array();
	foreach ( array( 'terms-and-conditions', 'refund-policy', 'privacy-policy', 'disclaimer', 'cookies-policy' ) as $slug ) {
		$policies[] = $item( $ids[ $slug ], get_the_title( $ids[ $slug ] ) );
	}
	$menus['footer_policy'] = array( 'Footer: Our Policies', $policies );

	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $location => $menu ) {
		if ( empty( $locations[ $location ] ) || ! wp_get_nav_menu_object( $locations[ $location ] ) ) {
			$locations[ $location ] = wac_import_menu( $menu[0], $menu[1] );
			$log[]                  = 'Menu set up: ' . $menu[0];
		}
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

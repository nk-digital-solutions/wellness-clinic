<?php
/**
 * Mega menu. Items come from the menu assigned to the location (Appearance > Menus);
 * without one they are built from the category page and its treatments.
 */

defined( 'ABSPATH' ) || exit;

/** Top-level entries for a location: label, url, page ID and children. */
function wac_menu_tree( $location, $hub ) {
	$locations = get_nav_menu_locations();
	$items     = empty( $locations[ $location ] ) ? array() : wp_get_nav_menu_items( $locations[ $location ] );

	if ( $items ) {
		$tree = array();
		foreach ( $items as $item ) {
			$entry = array(
				'label'    => $item->title,
				'url'      => $item->url,
				'id'       => 'page' === $item->object ? (int) $item->object_id : 0,
				'children' => array(),
			);
			$parent = (int) $item->menu_item_parent;
			if ( ! $parent ) {
				$tree[ $item->ID ] = $entry;
			} elseif ( isset( $tree[ $parent ] ) ) {
				$tree[ $parent ]['children'][] = $entry;
			}
		}
		return $tree;
	}

	if ( ! $hub ) {
		return array();
	}
	$children = array();
	foreach ( wac_services( $hub->ID ) as $page ) {
		$children[] = array( 'label' => wac_short_title( $page ), 'url' => get_permalink( $page ), 'id' => $page->ID );
	}
	return array( array( 'label' => wac_short_title( $hub ), 'url' => get_permalink( $hub ), 'id' => $hub->ID, 'children' => $children ) );
}

/** Print the list items for one menu location. */
function wac_mega_menu( $location, $hub ) {
	$current = (int) get_queried_object_id();

	foreach ( wac_menu_tree( $location, $hub ) as $top ) {
		if ( ! $top['children'] ) {
			echo '<li class="menu-item"><a href="' . esc_url( $top['url'] ) . '">' . esc_html( $top['label'] ) . '</a></li>';
			continue;
		}
		$active = $current && ( $current === $top['id'] || in_array( $top['id'], get_post_ancestors( $current ), true ) );
		echo '<li class="menu-item menu-item-has-children' . ( $active ? ' current-menu-ancestor' : '' ) . '">';
		echo '<a href="' . esc_url( $top['url'] ) . '">' . esc_html( $top['label'] ) . '</a>';
		echo '<div class="mega"><div class="mega__inner">';

		echo '<div class="mega__intro"><p class="mega__title">' . esc_html( $top['label'] ) . '</p>';
		echo '<p>Care from qualified clinicians and therapists at our Nelson clinic.</p>';
		echo '<a class="text-link" href="' . esc_url( $top['url'] ) . '">View all treatments</a></div>';

		echo '<ul class="mega__list">';
		foreach ( $top['children'] as $child ) {
			echo '<li><a href="' . esc_url( $child['url'] ) . '"' . ( $current === $child['id'] ? ' aria-current="page"' : '' ) . '>';
			if ( $child['id'] ) {
				echo wac_img( wac_card_image( $child['id'] ), 'thumbnail', array( 'class' => 'mega__thumb', 'alt' => ' ' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '<span>' . esc_html( $child['label'] ) . '</span></a></li>';
		}
		echo '</ul></div></div></li>';
	}
}

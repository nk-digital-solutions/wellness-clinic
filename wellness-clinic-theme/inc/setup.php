<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'wac-card', 640, 800, true );

	register_nav_menus( array(
		'primary_left'  => __( 'Header: left of logo', 'wellness-clinic' ),
		'primary_right' => __( 'Header: right of logo', 'wellness-clinic' ),
		'footer_quick'  => __( 'Footer: Quicklinks', 'wellness-clinic' ),
		'footer_policy' => __( 'Footer: Our Policies', 'wellness-clinic' ),
	) );
} );

// WordPress's sizes="auto" reserves a 3000x1500 box for lazy images, which left large gaps on treatment pages.
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'wac-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Jost:wght@300;400;500&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters
	wp_enqueue_style( 'wac-main', get_template_directory_uri() . '/assets/css/main.css', array( 'wac-fonts' ), WAC_VERSION );
	// Only for a town page showing its own editor text in the older layout.
	if ( is_page() && wac_field( 'own_content', get_queried_object_id() ) ) {
		wp_enqueue_style( 'wac-location', get_template_directory_uri() . '/assets/css/location.css', array( 'wac-main' ), WAC_VERSION );
	}
	wp_enqueue_script( 'wac-main', get_template_directory_uri() . '/assets/js/main.js', array(), WAC_VERSION, true );
} );

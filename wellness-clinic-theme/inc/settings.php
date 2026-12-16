<?php
/**
 * Site-wide details, editable under Appearance > Customize > Clinic details.
 */

defined( 'ABSPATH' ) || exit;

function wac_setting_fields() {
	$uploads = 'https://www.wellnessattheclinic.com/wp-content/uploads/2025/';
	return array(
		'booking_url'       => array( 'Booking link (Phorest)', 'url', 'https://www.phorest.com/salon/wellnesstheclinicltd' ),
		'phone'             => array( 'Phone', 'text', '01282 224 501' ),
		'email'             => array( 'Email shown in footer', 'text', 'contact@wellnessattheclinic.com' ),
		'contact_email'     => array( 'Email shown on Contact page', 'text', 'info@wellnessattheclinic.com' ),
		'address'           => array( 'Address', 'textarea', "211-219 Leeds Road\nBB9 8EH, Nelson" ),
		'hours'             => array( 'Opening hours (one line each)', 'textarea', "Monday – Friday 09:00 – 20:00\nSaturday – Sunday 10:00 – 18:00" ),
		'directions_url'    => array( 'Directions link', 'url', 'https://www.google.com/maps/dir/?api=1&destination=Wellness+%40+The+Clinic%2C+211-219+Leeds+Road%2C+Nelson+BB9+8EH' ),
		'facebook_url'      => array( 'Facebook link', 'url', 'https://www.facebook.com/wellnessattheclinic' ),
		'instagram_url'     => array( 'Instagram link', 'url', 'https://www.instagram.com/wellnessattheclinic/' ),
		'footer_about'      => array( 'Footer text', 'textarea', 'A multidisciplinary wellness centre, founded by a group of healthcare professionals who are passionate about a holistic approach and believe in treating the mind and body to optimise health for all our clients.' ),
		'reviews_shortcode' => array( 'Google reviews shortcode', 'text', '[trustindex no-registration=google]' ),
		'cta_heading'       => array( 'Booking banner heading', 'text', 'Book Your Appointment' ),
		'cta_text'          => array( 'Booking banner text', 'textarea', 'Before your transformation begins, one essential step comes first – your consultation. Expert practitioners will perform a thorough assessment, designed to create a personalised treatment plan tailored just for you. Book your consultation today!' ),
		'cta_image'         => array( 'Booking banner image', 'image', $uploads . '08/Untitled-design.png' ),
		'header_logo'       => array( 'Header icon logo', 'image', $uploads . '08/wellness-clinic-nelson-ret-white-1-2048x510.png-1-e1754207563218.webp' ),
		'footer_logo'       => array( 'Footer logo (light)', 'image', $uploads . '08/wellness-clinic-nelson-ret-white-1-2048x510.png.webp' ),
		'map_image'         => array( 'Footer map image', 'image', $uploads . '08/wellness-map.png' ),
	);
}

/** Get a clinic detail, falling back to the default. */
function wac_opt( $key ) {
	$fields = wac_setting_fields();
	return get_theme_mod( 'wac_' . $key, isset( $fields[ $key ] ) ? $fields[ $key ][2] : '' );
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'wac_clinic', array( 'title' => 'Clinic details', 'priority' => 30 ) );

	$sanitize = array(
		'url'      => 'esc_url_raw',
		'image'    => 'esc_url_raw',
		'textarea' => 'sanitize_textarea_field',
		'text'     => 'sanitize_text_field',
	);

	foreach ( wac_setting_fields() as $key => $field ) {
		list( $label, $type, $default ) = $field;

		$wp_customize->add_setting( 'wac_' . $key, array( 'default' => $default, 'sanitize_callback' => $sanitize[ $type ] ) );

		$args = array( 'label' => $label, 'section' => 'wac_clinic' );
		if ( 'image' === $type ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'wac_' . $key, $args ) );
		} else {
			$wp_customize->add_control( 'wac_' . $key, $args + array( 'type' => $type ) );
		}
	}
} );

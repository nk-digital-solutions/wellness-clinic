<?php
/**
 * Template Name: Town page
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();
the_content();
get_template_part( 'template-parts/reviews' );
get_footer();

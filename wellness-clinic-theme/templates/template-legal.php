<?php
/**
 * Template Name: Policy / legal
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();
?>
<article class="section">
	<div class="wrap narrow prose prose--legal">
		<h1><?php the_title(); ?></h1>
		<?php wac_rich( wac_field( 'body', 0, get_the_content() ) ); ?>
	</div>
</article>
<?php
get_footer();

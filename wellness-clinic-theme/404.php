<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="section">
	<div class="wrap narrow prose">
		<h1>Page not found</h1>
		<p>Sorry, we could not find that page.</p>
		<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to home</a></p>
	</div>
</section>
<?php
get_footer();

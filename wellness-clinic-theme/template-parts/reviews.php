<?php
defined( 'ABSPATH' ) || exit;

if ( wac_shortcode_ready( wac_opt( 'reviews_shortcode' ) ) ) : ?>
<section class="section reviews" aria-label="Google reviews">
	<div class="wrap"><?php echo do_shortcode( wac_opt( 'reviews_shortcode' ) ); ?></div>
</section>
<?php endif; ?>

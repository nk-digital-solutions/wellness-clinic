<?php defined( 'ABSPATH' ) || exit; ?>
<section class="cta" style="background-image:url('<?php echo esc_url( wac_opt( 'cta_image' ) ); ?>')">
	<div class="wrap">
		<h2><?php echo esc_html( wac_opt( 'cta_heading' ) ); ?></h2>
		<p><?php echo esc_html( wac_opt( 'cta_text' ) ); ?></p>
		<?php wac_book_button(); ?>
	</div>
</section>

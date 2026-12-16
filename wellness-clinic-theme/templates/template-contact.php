<?php
/**
 * Template Name: Contact
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();

$form  = wac_field( 'form_shortcode' );
$email = wac_opt( 'contact_email' );
?>
<section class="section">
	<div class="wrap split split--top">
		<div class="contact-form">
			<?php if ( wac_shortcode_ready( $form ) ) : ?>
				<?php echo do_shortcode( $form ); ?>
			<?php else : ?>
				<p>Please call us on <a href="<?php echo esc_attr( wac_tel_link( wac_opt( 'phone' ) ) ); ?>"><?php echo esc_html( wac_opt( 'phone' ) ); ?></a> or email <a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a>.</p>
			<?php endif; ?>
		</div>
		<div class="prose">
			<h1 class="h2"><?php echo esc_html( wac_field( 'heading', 0, get_the_title() ) ); ?></h1>
			<h2 class="h4">Wellness @ The Clinic</h2>
			<p><?php echo esc_html( wac_field( 'intro' ) ); ?></p>
			<h2 class="h4">Location</h2>
			<p>
				<?php echo nl2br( esc_html( wac_opt( 'address' ) ) ); ?><br>
				<a href="<?php echo esc_attr( wac_tel_link( wac_opt( 'phone' ) ) ); ?>"><?php echo esc_html( wac_opt( 'phone' ) ); ?></a><br>
				<a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a>
			</p>
			<h2 class="h4">Opening Hours</h2>
			<p><?php echo nl2br( esc_html( wac_opt( 'hours' ) ) ); ?></p>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/reviews' );
get_template_part( 'template-parts/booking-cta' );
get_footer();

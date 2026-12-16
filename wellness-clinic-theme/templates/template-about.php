<?php
/**
 * Template Name: About
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();
?>
<section class="section">
	<div class="wrap split">
		<div class="prose">
			<h1 class="h2"><?php echo esc_html( wac_field( 'mission_heading', 0, get_the_title() ) ); ?></h1>
			<?php wac_rich( wac_field( 'mission_text', 0, get_the_content() ) ); ?>
		</div>
		<div class="split__media"><?php echo wac_img( wac_field( 'mission_image' ), 'large', array( 'alt' => 'Our wellness clinic in Nelson, Lancashire' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
	</div>
</section>

<section class="section section--tint">
	<div class="wrap narrow prose">
		<p class="eyebrow">Our Mission</p>
		<h2><?php echo esc_html( wac_field( 'about_heading' ) ); ?></h2>
		<?php wac_rich( wac_field( 'about_text' ) ); ?>
		<?php wac_book_button(); ?>
	</div>
</section>

<section class="section">
	<div class="wrap narrow prose">
		<p class="eyebrow">You Must Visit</p>
		<h2><?php echo esc_html( wac_field( 'visit_heading' ) ); ?></h2>
		<?php wac_rich( wac_field( 'visit_text' ) ); ?>
		<ul>
			<li><?php echo esc_html( str_replace( array( "\r", "\n" ), array( '', ', ' ), wac_opt( 'address' ) ) ); ?></li>
			<li><a href="<?php echo esc_url( wac_opt( 'directions_url' ) ); ?>">Get directions</a></li>
			<li><a href="<?php echo esc_url( wac_opt( 'booking_url' ) ); ?>">Book an appointment</a></li>
		</ul>
	</div>
</section>
<?php
get_template_part( 'template-parts/reviews' );
get_template_part( 'template-parts/booking-cta' );
get_footer();

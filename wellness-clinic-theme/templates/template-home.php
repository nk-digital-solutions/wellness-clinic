<?php
/**
 * Template Name: Home
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();
?>
<?php
$popular = array_values( array_filter( (array) wac_field( 'popular', 0, array() ), function ( $id ) {
	return 'publish' === get_post_status( $id );
} ) );
$photo   = wac_field( 'hero_photo' );
if ( ! $photo && $popular ) {
	$photo = wac_card_image( $popular[0], 'home_image' );
}
?>
<section class="hero">
	<div class="wrap hero__inner">
		<div>
			<span class="eyebrow">Pendle &middot; Burnley &middot; Ribble Valley &middot; Lancashire</span>
			<h1><?php echo esc_html( wac_field( 'hero_heading', 0, 'Private medical and wellbeing clinic in Nelson, serving Lancashire' ) ); ?></h1>
			<p class="hero__lead"><?php echo esc_html( wac_field( 'hero_text', 0, 'Trusted medical expertise and restorative wellbeing therapies from qualified clinicians and therapists.' ) ); ?></p>
			<div class="hero__actions">
				<?php wac_book_button( 'Book an appointment' ); ?>
				<a class="btn btn--outline" href="#treatments">Explore treatments</a>
			</div>
		</div>
		<div class="hero__media">
			<?php echo wac_img( $photo, 'large', array( 'loading' => 'eager', 'alt' => 'Treatment at Wellness @ The Clinic' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>
</section>

<section class="features">
	<ul class="wrap">
		<?php foreach ( (array) wac_field( 'features', 0, array() ) as $i => $feature ) : ?>
			<li class="feature feature--<?php echo (int) ( $i % 4 ) + 1; ?>">
				<span class="feature__icon" aria-hidden="true"></span>
				<h3><?php echo esc_html( $feature['title'] ); ?></h3>
				<p><?php echo esc_html( $feature['text'] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
</section>

<section class="section" id="treatments">
	<div class="wrap paths">
		<?php foreach ( array( 1, 2 ) as $n ) : ?>
			<?php $target = (int) wac_field( "panel{$n}_page" ); ?>
			<a class="path" href="<?php echo esc_url( $target ? get_permalink( $target ) : '#' ); ?>">
				<?php echo wac_img( wac_field( "panel{$n}_image" ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="path__text">
					<span class="path__title"><?php echo esc_html( wac_field( "panel{$n}_title" ) ); ?></span>
					<span class="text-link">View treatments</span>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section class="section section--white">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow">Our treatments</span>
				<h2><?php echo esc_html( wac_field( 'popular_heading', 0, 'Popular Treatments' ) ); ?></h2>
				<?php wac_rich( wac_field( 'popular_intro' ) ); ?>
			</div>
			<p class="section-head__links">
				<?php foreach ( wac_hubs() as $hub ) : ?>
					<a class="text-link" href="<?php echo esc_url( get_permalink( $hub ) ); ?>">View all <?php echo esc_html( str_replace( ' Services', '', wac_short_title( $hub ) ) ); ?> treatments</a>
				<?php endforeach; ?>
			</p>
		</div>

		<div class="carousel" data-carousel>
			<ul class="carousel__track">
				<?php foreach ( $popular as $id ) : ?>
					<li class="treatment">
						<a href="<?php echo esc_url( get_permalink( $id ) ); ?>">
							<?php echo wac_img( wac_card_image( $id, 'home_image' ), 'wac-card' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<h3><?php echo esc_html( wac_short_title( $id ) ); ?></h3>
						</a>
						<p><?php echo esc_html( wac_field( 'card_text', $id ) ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
			<div class="carousel__controls">
				<button type="button" data-dir="-1" aria-label="Previous treatments">&#8592;</button>
				<button type="button" data-dir="1" aria-label="Next treatments">&#8594;</button>
			</div>
		</div>
	</div>
</section>

<section class="section section--tint center">
	<div class="wrap narrow">
		<?php echo wac_img( wac_field( 'about_image' ), 'medium', array( 'class' => 'about-logo', 'alt' => get_bloginfo( 'name' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<h2><?php echo esc_html( wac_field( 'about_heading' ) ); ?></h2>
		<span class="eyebrow"><?php echo esc_html( wac_field( 'about_subheading' ) ); ?></span>
		<p><?php echo esc_html( wac_field( 'about_text' ) ); ?></p>
		<?php if ( wac_field( 'about_page' ) ) : ?>
			<a class="btn" href="<?php echo esc_url( get_permalink( (int) wac_field( 'about_page' ) ) ); ?>">Read more<span class="screen-reader-text"> about the clinic</span></a>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/reviews' );
get_template_part( 'template-parts/booking-cta' );
get_footer();

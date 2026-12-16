<?php
/**
 * Template Name: Home
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();
?>
<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>

<section class="split-hero">
	<?php foreach ( array( 1, 2 ) as $n ) : ?>
		<?php $target = (int) wac_field( "panel{$n}_page" ); ?>
		<a class="split-hero__panel split-hero__panel--<?php echo (int) $n; ?>" href="<?php echo esc_url( $target ? get_permalink( $target ) : '#' ); ?>">
			<?php echo wac_img( wac_field( "panel{$n}_image" ), 'full', array( 'loading' => 'eager', 'class' => 'split-hero__bg' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span class="split-hero__content">
				<?php echo wac_img( wac_opt( 'header_logo' ), 'thumbnail', array( 'class' => 'split-hero__icon' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="split-hero__title"><?php echo esc_html( wac_field( "panel{$n}_title" ) ); ?></span>
				<span class="text-link">View treatments</span>
			</span>
		</a>
	<?php endforeach; ?>
</section>

<section class="section">
	<div class="wrap">
		<div class="section-head">
			<div>
				<h2><?php echo esc_html( wac_field( 'popular_heading', 0, 'Popular Treatments' ) ); ?></h2>
				<?php wac_rich( wac_field( 'popular_intro' ) ); ?>
			</div>
			<p class="section-head__links">
				<?php foreach ( wac_hubs() as $hub ) : ?>
					<a class="text-link" href="<?php echo esc_url( get_permalink( $hub ) ); ?>">View All <?php echo esc_html( str_replace( ' Services', '', wac_short_title( $hub ) ) ); ?> Treatments</a>
				<?php endforeach; ?>
			</p>
		</div>

		<div class="carousel" data-carousel>
			<ul class="carousel__track">
				<?php foreach ( (array) wac_field( 'popular', 0, array() ) as $id ) : ?>
					<?php
					if ( 'publish' !== get_post_status( $id ) ) {
						continue;
					}
					?>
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

<section class="section">
	<div class="wrap split">
		<div class="split__media">
			<?php echo wac_img( wac_field( 'about_photo' ), 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<div>
			<?php echo wac_img( wac_field( 'about_image' ), 'medium', array( 'class' => 'about-logo', 'alt' => get_bloginfo( 'name' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<h2 class="h3"><?php echo esc_html( wac_field( 'about_heading' ) ); ?></h2>
			<p><strong><em><?php echo esc_html( wac_field( 'about_subheading' ) ); ?></em></strong></p>
			<p><?php echo esc_html( wac_field( 'about_text' ) ); ?></p>
			<?php if ( wac_field( 'about_page' ) ) : ?>
				<a class="btn" href="<?php echo esc_url( get_permalink( (int) wac_field( 'about_page' ) ) ); ?>">Read more<span class="screen-reader-text"> about the clinic</span></a>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/reviews' );
get_template_part( 'template-parts/booking-cta' );
get_footer();

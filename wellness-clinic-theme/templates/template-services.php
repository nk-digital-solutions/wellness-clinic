<?php
/**
 * Template Name: Service category
 *
 * Lists every child page as a card, so new services appear automatically.
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();
?>
<header class="hub-intro">
	<div class="wrap">
		<h1><?php echo esc_html( wac_field( 'intro_title', 0, get_the_title() ) ); ?></h1>
		<?php if ( wac_field( 'intro_subtitle' ) ) : ?>
			<p class="h3"><?php echo esc_html( wac_field( 'intro_subtitle' ) ); ?></p>
		<?php endif; ?>
		<?php wac_rich( wac_field( 'intro' ) ); ?>
	</div>
</header>

<section class="section">
	<ul class="wrap card-grid">
		<?php foreach ( wac_services( get_the_ID() ) as $service ) : ?>
			<li>
				<a class="tile" href="<?php echo esc_url( get_permalink( $service ) ); ?>">
					<?php echo wac_img( wac_card_image( $service->ID ), 'wac-card' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span><?php echo esc_html( wac_short_title( $service ) ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</section>

<section class="section section--flush">
	<div class="wrap prose">
		<h2><?php echo esc_html( wac_field( 'body_title' ) ); ?></h2>
		<?php if ( wac_field( 'body_subtitle' ) ) : ?>
			<h3><?php echo esc_html( wac_field( 'body_subtitle' ) ); ?></h3>
		<?php endif; ?>
		<?php wac_rich( wac_field( 'body', 0, get_the_content() ) ); ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/reviews' );
get_template_part( 'template-parts/booking-cta' );
get_footer();

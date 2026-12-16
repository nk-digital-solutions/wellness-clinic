<?php
/**
 * Template Name: Areas we cover
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();
?>
<header class="hub-intro">
	<div class="wrap">
		<h1>Areas We Cover</h1>
		<p>Our clinic is on Leeds Road in Nelson, near Junction 13 of the M65. We welcome patients from across Pendle, Burnley, the Ribble Valley and the rest of Lancashire.</p>
	</div>
</header>

<section class="section">
	<div class="wrap narrow prose">
		<?php foreach ( wac_seo_data()['areas'] as $group ) : ?>
			<h2 class="h3"><?php echo esc_html( $group['name'] ); ?></h2>
			<p><?php echo esc_html( implode( ', ', $group['towns'] ) ); ?></p>
		<?php endforeach; ?>

		<?php the_content(); ?>

		<?php foreach ( wac_hubs() as $hub ) : ?>
			<h2 class="h3"><a href="<?php echo esc_url( get_permalink( $hub ) ); ?>"><?php echo esc_html( wac_short_title( $hub ) ); ?></a></h2>
			<ul>
				<?php foreach ( wac_services( $hub->ID ) as $service ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $service ) ); ?>"><?php echo esc_html( wac_short_title( $service ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endforeach; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/booking-cta' );
get_footer();

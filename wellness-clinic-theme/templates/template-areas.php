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
			<p>
				<?php
				$names = array();
				foreach ( $group['towns'] as $town ) {
					// Link to the town's own page where one exists.
					$page    = get_page_by_path( 'areas-we-cover/' . sanitize_title( $town ) );
					$names[] = $page && 'publish' === $page->post_status ? '<a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $town ) . '</a>' : esc_html( $town );
				}
				echo implode( ', ', $names ); // phpcs:ignore WordPress.Security.EscapeOutput
				?>
			</p>
		<?php endforeach; ?>

		<?php
		// The SEO plugin writes its own town list into this page; the list above replaces it.
		if ( 'parent' !== get_post_meta( get_the_ID(), '_wacseo_location', true ) ) {
			the_content();
		}
		?>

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

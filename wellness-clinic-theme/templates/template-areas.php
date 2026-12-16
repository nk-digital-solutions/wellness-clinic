<?php
/**
 * Template Name: Areas we cover
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();

$parent_id = get_the_ID();
$towns     = array();
foreach ( wac_town_data()['towns'] as $town ) {
	$page = get_page_by_path( get_page_uri( $parent_id ) . '/' . sanitize_title( $town['town'] ) );
	if ( $page && 'publish' === $page->post_status ) {
		$towns[] = array( $town, get_permalink( $page ) );
	}
}
?>
<header class="hub-intro">
	<div class="wrap">
		<span class="eyebrow">Nelson, Lancashire</span>
		<h1>Areas We Cover</h1>
		<p>Our clinic is on Leeds Road in Nelson, near Junction 13 of the M65. We welcome patients from across Pendle, Burnley, the Ribble Valley and the rest of Lancashire.</p>
	</div>
</header>

<?php if ( $towns ) : ?>
<section class="section">
	<div class="wrap">
		<div class="center town-head">
			<span class="eyebrow">Town guides</span>
			<h2>Find your town</h2>
		</div>
		<ul class="town-tiles">
			<?php foreach ( $towns as list( $town, $url ) ) : ?>
				<li>
					<a class="town-tile" href="<?php echo esc_url( $url ); ?>">
						<?php echo wac_img( wac_town_image( $town ), 'wac-card' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<span class="town-tile__text">
							<span class="town-tile__name"><?php echo esc_html( $town['town'] ); ?></span>
							<span class="town-tile__more">View town guide</span>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<section class="section section--tint">
	<div class="wrap">
		<div class="center town-head">
			<span class="eyebrow">Across Lancashire</span>
			<h2>Where our patients come from</h2>
		</div>
		<div class="regions">
			<?php foreach ( wac_seo_data()['areas'] as $group ) : ?>
				<div class="region">
					<h3><?php echo esc_html( $group['name'] ); ?></h3>
					<ul class="chips chips--small">
						<?php
						foreach ( $group['towns'] as $name ) {
							// Link to the town's own page where one exists.
							$page = get_page_by_path( get_page_uri( $parent_id ) . '/' . sanitize_title( $name ) );
							if ( $page && 'publish' === $page->post_status ) {
								echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $name ) . '</a></li>';
							} else {
								echo '<li><span>' . esc_html( $name ) . '</span></li>';
							}
						}
						?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
// The SEO plugin writes its own town list into this page; the list above replaces it.
if ( 'parent' !== get_post_meta( $parent_id, '_wacseo_location', true ) && trim( get_the_content() ) ) :
	?>
	<section class="section section--flush"><div class="wrap narrow prose"><?php the_content(); ?></div></section>
<?php endif; ?>

<section class="section">
	<div class="wrap">
		<?php foreach ( wac_hubs() as $hub ) : ?>
			<div class="area-hub">
				<div class="section-head">
					<div><h2 class="h3"><?php echo esc_html( wac_short_title( $hub ) ); ?></h2></div>
					<a class="text-link" href="<?php echo esc_url( get_permalink( $hub ) ); ?>">View all</a>
				</div>
				<ul class="mega__list area-services">
					<?php foreach ( wac_services( $hub->ID ) as $service ) : ?>
						<li>
							<a href="<?php echo esc_url( get_permalink( $service ) ); ?>">
								<?php echo wac_img( wac_card_image( $service->ID ), 'thumbnail', array( 'class' => 'mega__thumb' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<span><?php echo esc_html( wac_short_title( $service ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/booking-cta' );
get_footer();

<?php
/**
 * Template Name: Service
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();

$faqs    = (array) wac_field( 'faqs', 0, array() );
$gallery = (array) wac_field( 'gallery', 0, array() );
$options = (array) wac_field( 'options', 0, array() );
$image   = wac_img_url( wac_field( 'hero_image', 0, get_post_thumbnail_id() ) );
?>
<header class="page-hero"<?php echo $image ? ' style="background-image:url(\'' . esc_url( $image ) . '\')"' : ''; ?>>
	<div class="wrap">
		<h1><?php echo esc_html( wac_field( 'hero_title', 0, wac_short_title( get_the_ID() ) ) ); ?></h1>
		<?php if ( wac_field( 'hero_subtitle' ) ) : ?>
			<p><?php echo esc_html( wac_field( 'hero_subtitle' ) ); ?></p>
		<?php endif; ?>
	</div>
</header>

<?php if ( wac_field( 'banner' ) ) : ?>
	<a class="book-strip" href="<?php echo esc_url( wac_opt( 'booking_url' ) ); ?>"><?php echo esc_html( wac_field( 'banner' ) ); ?></a>
<?php endif; ?>

<section class="section">
	<div class="wrap split split--top">
		<div class="prose">
			<?php wac_rich( wac_field( 'body', 0, get_the_content() ) ); ?>
			<p><?php wac_book_button(); ?></p>
		</div>
		<div>
			<?php if ( $faqs ) : ?>
				<h2 class="h3">Popular Questions</h2>
				<div class="faqs">
					<?php foreach ( $faqs as $faq ) : ?>
						<details>
							<summary><?php echo esc_html( $faq['q'] ); ?></summary>
							<?php wac_rich( $faq['a'] ); ?>
						</details>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( $gallery ) : ?>
				<div class="gallery-pair">
					<?php foreach ( $gallery as $photo ) : ?>
						<?php echo wac_img( $photo, 'medium_large', array( 'alt' => wac_short_title( get_the_ID() ) . ' at Wellness @ The Clinic' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php $areas_page = wac_areas_page(); ?>
<section class="section section--tint center">
	<div class="wrap narrow">
		<h2 class="h3"><?php echo esc_html( wac_short_title( get_the_ID() ) ); ?> near you</h2>
		<p>Our clinic is on Leeds Road, Nelson, serving patients from
			<?php
			$towns = array();
			foreach ( array( 'Barrowford', 'Brierfield', 'Colne', 'Burnley', 'Padiham', 'Accrington', 'Clitheroe', 'Whalley', 'Blackburn', 'Bacup' ) as $town ) {
				$page    = get_page_by_path( 'areas-we-cover/' . sanitize_title( $town ) );
				$towns[] = $page && 'publish' === $page->post_status ? '<a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $town ) . '</a>' : esc_html( $town );
			}
			echo implode( ', ', $towns ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
			and across the rest of Lancashire.</p>
		<?php if ( $areas_page ) : ?>
			<a class="text-link" href="<?php echo esc_url( get_permalink( $areas_page ) ); ?>">See all the areas we cover</a>
		<?php endif; ?>
	</div>
</section>

<?php if ( $options ) : ?>
	<section class="section section--grey">
		<div class="wrap">
			<h2><?php echo esc_html( wac_field( 'options_heading' ) ); ?></h2>
			<p><?php echo esc_html( wac_field( 'options_intro' ) ); ?></p>
			<ul class="card-grid card-grid--3">
				<?php foreach ( $options as $option ) : ?>
					<li>
						<a class="tile tile--wide" href="<?php echo esc_url( wac_opt( 'booking_url' ) ); ?>">
							<?php echo wac_img( $option['image'], 'medium_large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<span><?php echo esc_html( $option['title'] ); ?><small>Book now</small></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>
<?php
get_template_part( 'template-parts/reviews' );
get_template_part( 'template-parts/booking-cta' );
get_footer();

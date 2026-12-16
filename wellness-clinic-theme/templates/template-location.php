<?php
/**
 * Template Name: Town page
 */

defined( 'ABSPATH' ) || exit;
get_header();
the_post();

$town = wac_town( get_post() );

if ( ! $town || wac_field( 'own_content' ) ) {
	echo '<article class="section"><div class="wrap prose">';
	the_content();
	echo '</div></article>';
} else {
	$name       = $town['town'];
	$treatments = wac_town_treatments();
	$areas      = get_permalink( wp_get_post_parent_id( get_the_ID() ) );
	$phone      = wac_opt( 'phone' );
	$address    = preg_replace( '/\s*\r?\n\s*/', ', ', trim( wac_opt( 'address' ) ) );
	$map        = 'https://www.google.com/maps/dir/?api=1&origin=' . rawurlencode( $name . ', Lancashire' ) . '&destination=' . rawurlencode( 'Wellness @ The Clinic, ' . $address );
	?>
	<section class="town-hero">
		<div class="wrap town-hero__inner">
			<div>
				<a class="eyebrow town-hero__back" href="<?php echo esc_url( $areas ); ?>">Areas we cover</a>
				<h1><?php echo esc_html( $town['heading'] ); ?></h1>
				<p class="hero__lead"><?php echo esc_html( $town['intro'] ); ?></p>
				<div class="hero__actions">
					<?php wac_book_button( 'Book an appointment' ); ?>
					<a class="btn btn--outline" href="<?php echo esc_url( wac_tel_link( $phone ) ); ?>">Call <?php echo esc_html( $phone ); ?></a>
				</div>
			</div>
			<?php if ( wac_town_image( $town ) ) : ?>
				<div class="hero__media town-hero__media">
					<?php echo wac_img( wac_town_image( $town ), 'wac-card', array( 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="section">
		<div class="wrap">
			<div class="center town-head">
				<span class="eyebrow">Popular with <?php echo esc_html( $name ); ?> patients</span>
				<h2><?php echo esc_html( $town['featured_heading'] ); ?></h2>
			</div>
			<ul class="town-cards">
				<?php foreach ( $town['featured'] as $index => $item ) : ?>
					<?php $t = $treatments[ $item[0] ]; ?>
					<li class="town-card">
						<?php echo wac_img( wac_town_image( $town, $index ), 'wac-card' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<h3><?php echo esc_html( $t['name'] ); ?></h3>
						<p><?php echo esc_html( $item[1] ); ?></p>
						<?php if ( $t['page'] ) : ?>
							<a class="text-link" href="<?php echo esc_url( get_permalink( $t['page'] ) ); ?>">Find out more<span class="screen-reader-text"> about <?php echo esc_html( $t['name'] ); ?></span></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="section section--tint">
		<div class="wrap town-split">
			<div class="town-panel town-panel--dark">
				<span class="eyebrow">Visit us</span>
				<h2 class="h3">Getting here from <?php echo esc_html( $name ); ?></h2>
				<p><?php echo esc_html( $town['travel'] ); ?></p>
				<dl>
					<dt>Address</dt>
					<dd><?php echo esc_html( $address ); ?></dd>
					<dt>Opening hours</dt>
					<dd><?php echo nl2br( esc_html( wac_opt( 'hours' ) ) ); ?></dd>
				</dl>
				<a class="btn btn--light" href="<?php echo esc_url( $map ); ?>" target="_blank" rel="noopener">Get directions</a>
			</div>
			<div class="town-faqs">
				<span class="eyebrow">Good to know</span>
				<h2 class="h3">Questions from <?php echo esc_html( $name ); ?> patients</h2>
				<?php foreach ( $town['faqs'] as $faq ) : ?>
					<details>
						<summary><?php echo esc_html( $faq[0] ); ?></summary>
						<p><?php echo esc_html( $faq[1] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap center">
			<h2 class="h3">All our treatments</h2>
			<?php foreach ( array( 'Medical' => true, 'Wellbeing' => false ) as $label => $medical ) : ?>
				<span class="eyebrow town-chips__label"><?php echo esc_html( $label ); ?></span>
				<ul class="chips">
					<?php foreach ( $treatments as $t ) : ?>
						<?php if ( $t['medical'] === $medical && $t['page'] ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $t['page'] ) ); ?>"><?php echo esc_html( $t['name'] ); ?></a></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}

get_template_part( 'template-parts/reviews' );
get_template_part( 'template-parts/booking-cta' );
get_footer();

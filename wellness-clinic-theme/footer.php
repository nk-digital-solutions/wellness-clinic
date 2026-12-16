<?php
defined( 'ABSPATH' ) || exit;
$about = wac_pages_by_template( 'template-about.php' );
$areas = wac_areas_page();
$towns = array( 'Nelson', 'Colne', 'Barrowford', 'Brierfield', 'Burnley', 'Padiham', 'Accrington', 'Clitheroe', 'Whalley', 'Blackburn', 'Bacup' );
?>
</main>

<footer class="site-footer">
	<div class="wrap footer-top">
		<div>
			<?php echo wac_img( wac_opt( 'footer_logo' ), 'medium', array( 'class' => 'footer-logo', 'alt' => get_bloginfo( 'name' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p><?php echo esc_html( wac_opt( 'footer_about' ) ); ?></p>
		</div>
		<div class="footer-top__actions">
			<?php wac_book_button( 'Book an appointment', 'btn btn--light' ); ?>
			<a class="btn btn--ghost" href="<?php echo esc_attr( wac_tel_link( wac_opt( 'phone' ) ) ); ?>">Call <?php echo esc_html( wac_opt( 'phone' ) ); ?></a>
		</div>
	</div>

	<div class="wrap footer-grid">
		<?php foreach ( wac_hubs() as $hub ) : ?>
			<div>
				<h2><?php echo esc_html( wac_short_title( $hub ) ); ?></h2>
				<ul>
					<?php foreach ( wac_services( $hub->ID ) as $page ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $page ) ); ?>"><?php echo esc_html( wac_short_title( $page ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>

		<div>
			<h2>Quicklinks</h2>
			<?php
			if ( has_nav_menu( 'footer_quick' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer_quick', 'container' => false, 'depth' => 1 ) );
			} else {
				echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li>';
				foreach ( array_merge( wac_hubs(), $about, wac_pages_by_template( 'template-contact.php' ), wac_pages_by_template( 'template-areas.php' ) ) as $page ) {
					$label = 'templates/template-about.php' === get_page_template_slug( $page ) ? 'About' : wac_short_title( $page );
					echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $label ) . '</a></li>';
				}
				echo '</ul>';
			}
			?>
		</div>

		<div class="footer-visit">
			<h2>Visit us</h2>
			<p><?php echo nl2br( esc_html( wac_opt( 'address' ) ) ); ?></p>
			<p><?php echo nl2br( esc_html( wac_opt( 'hours' ) ) ); ?></p>
			<p><a href="mailto:<?php echo esc_attr( antispambot( wac_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( wac_opt( 'email' ) ) ); ?></a></p>
			<a class="footer-map" href="<?php echo esc_url( wac_opt( 'directions_url' ) ); ?>"><?php echo wac_img( wac_opt( 'map_image' ), 'medium', array( 'alt' => 'Map showing Wellness @ The Clinic on Leeds Road, Nelson. Get directions' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<ul class="social">
				<li><a href="<?php echo esc_url( wac_opt( 'facebook_url' ) ); ?>" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v7h4v-7H17l.6-4h-4.1V8.9c0-.6.2-.9.5-.9z"/></svg></a></li>
				<li><a href="<?php echo esc_url( wac_opt( 'instagram_url' ) ); ?>" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm0 2a3 3 0 00-3 3v10a3 3 0 003 3h10a3 3 0 003-3V7a3 3 0 00-3-3zm5 3.5a4.5 4.5 0 110 9 4.5 4.5 0 010-9zm0 2a2.5 2.5 0 100 5 2.5 2.5 0 000-5zM17.3 5.5a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/></svg></a></li>
			</ul>
		</div>
	</div>

	<div class="wrap footer-areas">
		<h2>Serving</h2>
		<ul>
			<?php foreach ( $towns as $town ) : ?>
				<?php $page = get_page_by_path( 'areas-we-cover/' . sanitize_title( $town ) ); ?>
				<li>
					<?php if ( $page && 'publish' === $page->post_status ) : ?>
						<a href="<?php echo esc_url( get_permalink( $page ) ); ?>"><?php echo esc_html( $town ); ?></a>
					<?php else : ?>
						<span><?php echo esc_html( $town ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
			<?php if ( $areas ) : ?>
				<li><a href="<?php echo esc_url( get_permalink( $areas ) ); ?>">All areas &rarr;</a></li>
			<?php endif; ?>
		</ul>
	</div>

	<div class="footer-bar">
		<div class="wrap">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Wellness @ The Clinic | Website by NK Digital Solutions</span>
			<?php
			if ( has_nav_menu( 'footer_policy' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer_policy', 'container' => false, 'depth' => 1 ) );
			} else {
				echo '<ul>';
				foreach ( wac_pages_by_template( 'template-legal.php' ) as $page ) {
					echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( get_the_title( $page ) ) . '</a></li>';
				}
				echo '</ul>';
			}
			?>
			<a href="<?php echo esc_url( home_url( '/sitemap_index.xml' ) ); ?>">Sitemap</a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

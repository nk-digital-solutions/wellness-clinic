<?php
defined( 'ABSPATH' ) || exit;
$about = wac_pages_by_template( 'template-about.php' );
?>
</main>

<footer class="site-footer">
	<div class="wrap footer-grid">
		<div>
			<?php echo wac_img( wac_opt( 'footer_logo' ), 'medium', array( 'class' => 'footer-logo', 'alt' => get_bloginfo( 'name' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p><?php echo esc_html( wac_opt( 'footer_about' ) ); ?></p>
			<?php if ( $about ) : ?>
				<a class="btn btn--light" href="<?php echo esc_url( get_permalink( $about[0] ) ); ?>">Read more<span class="screen-reader-text"> about the clinic</span></a>
			<?php endif; ?>
			<a class="footer-map" href="<?php echo esc_url( wac_opt( 'directions_url' ) ); ?>"><?php echo wac_img( wac_opt( 'map_image' ), 'medium', array( 'alt' => 'Map showing Wellness @ The Clinic on Leeds Road, Nelson. Get directions' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>

		<div>
			<h2>Address</h2>
			<ul>
				<li><?php echo nl2br( esc_html( wac_opt( 'address' ) ) ); ?></li>
				<li><a href="<?php echo esc_attr( wac_tel_link( wac_opt( 'phone' ) ) ); ?>"><?php echo esc_html( wac_opt( 'phone' ) ); ?></a></li>
				<li><a href="mailto:<?php echo esc_attr( antispambot( wac_opt( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( wac_opt( 'email' ) ) ); ?></a></li>
			</ul>
			<h2>Social</h2>
			<ul class="social">
				<li><a href="<?php echo esc_url( wac_opt( 'facebook_url' ) ); ?>">Facebook</a></li>
				<li><a href="<?php echo esc_url( wac_opt( 'instagram_url' ) ); ?>">Instagram</a></li>
			</ul>
		</div>

		<div>
			<?php
			foreach ( wac_hubs() as $hub ) {
				echo '<h2>' . esc_html( wac_short_title( $hub ) ) . '</h2><ul>';
				foreach ( wac_services( $hub->ID ) as $page ) {
					echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( wac_short_title( $page ) ) . '</a></li>';
				}
				echo '</ul>';
			}
			?>
		</div>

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
			<h2>Our Policies</h2>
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
		</div>
	</div>

	<div class="footer-bar">
		<div class="wrap">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Wellness @ The Clinic | Website by NK Digital Solutions</span>
			<a href="<?php echo esc_url( home_url( '/sitemap_index.xml' ) ); ?>">Sitemap</a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

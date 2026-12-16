<?php
defined( 'ABSPATH' ) || exit;
$about  = wac_pages_by_template( 'template-about.php' );
$areas  = wac_areas_page();
$towns  = array( 'Nelson', 'Colne', 'Barrowford', 'Brierfield', 'Burnley', 'Padiham', 'Accrington', 'Clitheroe', 'Whalley', 'Blackburn', 'Bacup' );
$phone  = wac_opt( 'phone' );
$email  = antispambot( wac_opt( 'email' ) );
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<ul class="footer-cards">
			<li class="footer-card">
				<?php echo wac_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h2>Find us</h2>
				<p><?php echo nl2br( esc_html( wac_opt( 'address' ) ) ); ?></p>
				<a class="text-link" href="<?php echo esc_url( wac_opt( 'directions_url' ) ); ?>">Get directions</a>
			</li>
			<li class="footer-card">
				<?php echo wac_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h2>Opening hours</h2>
				<p><?php echo nl2br( esc_html( wac_opt( 'hours' ) ) ); ?></p>
			</li>
			<li class="footer-card">
				<?php echo wac_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h2>Talk to us</h2>
				<p>
					<a href="<?php echo esc_attr( wac_tel_link( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><br>
					<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
				</p>
			</li>
			<li class="footer-card footer-card--book">
				<h2>Ready to book?</h2>
				<p>Choose a time that suits you.</p>
				<?php wac_book_button( 'Book an appointment', 'btn btn--light' ); ?>
			</li>
		</ul>

		<div class="footer-grid">
			<div class="footer-brand">
				<?php echo wac_img( wac_opt( 'footer_logo' ), 'medium', array( 'class' => 'footer-logo', 'alt' => get_bloginfo( 'name' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<p><?php echo esc_html( wac_opt( 'footer_about' ) ); ?></p>
				<?php wac_social_links(); ?>
			</div>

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
		</div>

		<div class="footer-areas">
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
					<li><a class="footer-areas__all" href="<?php echo esc_url( get_permalink( $areas ) ); ?>">All areas &rarr;</a></li>
				<?php endif; ?>
			</ul>
		</div>

		<div class="footer-bar">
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

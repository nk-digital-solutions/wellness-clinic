<?php defined( 'ABSPATH' ) || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
	<div class="site-header__inner">
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><span></span><span class="screen-reader-text">Menu</span></button>

		<a class="site-logo<?php echo get_theme_mod( 'custom_logo' ) ? '' : ' site-logo--light'; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php
			$logo = get_theme_mod( 'custom_logo' ) ? get_theme_mod( 'custom_logo' ) : wac_opt( 'header_logo' );
			echo wac_img( $logo, 'medium', array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</a>

		<nav id="site-nav" class="site-nav" aria-label="Main">
			<?php
			$hubs = wac_hubs();
			foreach ( array( 'primary_left', 'primary_right' ) as $i => $location ) {
				echo '<div class="site-nav__' . ( $i ? 'right' : 'left' ) . '">';
				if ( has_nav_menu( $location ) ) {
					wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'depth' => 2 ) );
				} else {
					wac_hub_menu( isset( $hubs[ $i ] ) ? $hubs[ $i ] : null );
				}
				echo '</div>';
			}
			?>
		</nav>

		<?php wac_book_button( 'Book treatment', 'btn btn--outline header-book' ); ?>
	</div>
</header>

<main id="main">

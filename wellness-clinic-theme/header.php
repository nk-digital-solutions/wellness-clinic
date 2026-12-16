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

<div class="topbar">
	<div class="topbar__inner">
		<span><?php echo esc_html( str_replace( array( "\r", "\n" ), array( '', ', ' ), wac_opt( 'address' ) ) ); ?></span>
		<span><?php echo esc_html( strtok( wac_opt( 'hours' ), "\n" ) ); ?></span>
		<a href="<?php echo esc_attr( wac_tel_link( wac_opt( 'phone' ) ) ); ?>"><?php echo esc_html( wac_opt( 'phone' ) ); ?></a>
	</div>
</div>

<header class="site-header">
	<div class="site-header__inner">
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><span></span><span class="screen-reader-text">Menu</span></button>

		<a class="site-logo<?php echo get_theme_mod( 'custom_logo' ) ? '' : ' site-logo--light'; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php
			$logo = get_theme_mod( 'custom_logo' ) ? get_theme_mod( 'custom_logo' ) : wac_opt( 'header_logo' );
			echo wac_img( $logo, 'medium', array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
			<span class="site-logo__name" aria-hidden="true">Wellness<small>at the clinic</small></span>
		</a>

		<nav id="site-nav" class="site-nav" aria-label="Main">
			<ul class="menu">
				<?php
				$hubs = wac_hubs();
				wac_mega_menu( 'primary_left', isset( $hubs[0] ) ? $hubs[0] : null );
				wac_mega_menu( 'primary_right', isset( $hubs[1] ) ? $hubs[1] : null );

				$extra = array_merge( wac_pages_by_template( 'template-about.php' ), wac_pages_by_template( 'template-areas.php' ), wac_pages_by_template( 'template-contact.php' ) );
				foreach ( $extra as $page ) {
					$label = 'templates/template-about.php' === get_page_template_slug( $page ) ? 'About' : wac_short_title( $page );
					$label = 'Areas We Cover' === $label ? 'Areas' : $label;
					echo '<li class="menu-item"><a href="' . esc_url( get_permalink( $page ) ) . '"' . ( is_page( $page->ID ) ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>';
				}
				?>
			</ul>
		</nav>

		<?php wac_book_button( 'Book treatment', 'btn header-book' ); ?>
	</div>
</header>

<main id="main">

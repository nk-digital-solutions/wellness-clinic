<?php
defined( 'ABSPATH' ) || exit;
get_header();

$heading = 'Blog';
if ( is_search() ) {
	$heading = 'Search results';
} elseif ( is_archive() ) {
	$heading = wp_strip_all_tags( get_the_archive_title() );
}
?>
<section class="section">
	<div class="wrap narrow prose">
		<h1><?php echo esc_html( $heading ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<?php the_excerpt(); ?>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p>Nothing found.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();

<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
	<article class="proje-tekil">
		<h1 class="sayfa-basligi" style="margin-bottom:0.4em"><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<p class="ust-bilgi"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="one-cikan"><?php the_post_thumbnail( 'full' ); ?></div>
		<?php endif; ?>

		<div class="metin"><?php the_content(); ?></div>

		<a class="geri" href="<?php echo esc_url( get_post_type_archive_link( 'proje' ) ); ?>">&larr; Projects</a>
	</article>
<?php endwhile; ?>

<?php get_footer(); ?>

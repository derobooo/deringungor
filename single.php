<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
	<article class="metin">
		<h1 class="sayfa-basligi" style="margin-bottom:0.4em"><?php the_title(); ?></h1>
		<p class="ust-bilgi"><?php echo esc_html( get_the_date() ); ?></p>

		<?php the_content(); ?>

		<?php if ( 'arastirma' === get_post_type() ) : ?>
			<a class="geri" href="<?php echo esc_url( get_post_type_archive_link( 'arastirma' ) ); ?>">&larr; Research</a>
		<?php endif; ?>
	</article>
<?php endwhile; ?>

<?php get_footer(); ?>

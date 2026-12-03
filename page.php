<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
	<article class="metin">
		<h1 class="sayfa-basligi"><?php the_title(); ?></h1>
		<?php the_content(); ?>
	</article>
<?php endwhile; ?>

<?php get_footer(); ?>

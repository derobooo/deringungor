<?php get_header(); ?>

<h1 class="sayfa-basligi">Projects</h1>

<?php if ( have_posts() ) : ?>
	<div class="proje-izgara">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'parts/proje-kart' );
		endwhile;
		?>
	</div>
<?php else : ?>
	<p>No projects yet.</p>
<?php endif; ?>

<?php get_footer(); ?>

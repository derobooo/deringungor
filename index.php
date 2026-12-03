<?php get_header(); ?>

<h1 class="sayfa-basligi"><?php echo is_archive() ? esc_html( get_the_archive_title() ) : esc_html( get_bloginfo( 'name' ) ); ?></h1>

<?php if ( have_posts() ) : ?>
	<ul class="arastirma-liste">
		<?php while ( have_posts() ) : the_post(); ?>
			<li>
				<span class="tarih"><?php echo esc_html( get_the_date( 'Y' ) ); ?></span>
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</li>
		<?php endwhile; ?>
	</ul>
	<div class="sayfalama">
		<?php previous_posts_link( '&larr; Newer' ); ?>
		<?php next_posts_link( 'Older &rarr;' ); ?>
	</div>
<?php else : ?>
	<p>Nothing found.</p>
<?php endif; ?>

<?php get_footer(); ?>

<?php get_header(); ?>

<h1 class="sayfa-basligi">Research</h1>

<?php if ( have_posts() ) : ?>
	<ul class="arastirma-liste">
		<?php while ( have_posts() ) : the_post(); ?>
			<li>
				<span class="tarih"><?php echo esc_html( get_the_date( 'Y' ) ); ?></span>
				<div>
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					<?php if ( has_excerpt() ) : ?>
						<p class="ozet"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
			</li>
		<?php endwhile; ?>
	</ul>
<?php else : ?>
	<p>No research yet.</p>
<?php endif; ?>

<?php get_footer(); ?>

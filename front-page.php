<?php
/* Ana sayfa: slayt gösterisi + haberler */
get_header();
?>
<div class="anasayfa">
<?php

$slaytlar = new WP_Query( array(
	'post_type'      => 'proje',
	'posts_per_page' => 6,
	'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	'meta_key'       => '_thumbnail_id',
) );
?>

<?php if ( $slaytlar->have_posts() ) : ?>
	<section class="slayt" aria-label="Featured projects">
		<div class="slayt-kare">
			<?php $i = 0; while ( $slaytlar->have_posts() ) : $slaytlar->the_post(); ?>
				<a class="slayt-oge<?php echo 0 === $i ? ' aktif' : ''; ?>" href="<?php the_permalink(); ?>">
					<?php the_post_thumbnail( 'full', array( 'loading' => 0 === $i ? 'eager' : 'lazy' ) ); ?>
					<span class="slayt-yazi"><?php the_title(); ?><?php if ( has_excerpt() ) : ?><span class="proje-alt"><?php echo esc_html( get_the_excerpt() ); ?></span><?php endif; ?></span>
				</a>
			<?php $i++; endwhile; wp_reset_postdata(); ?>
		</div>
		<?php if ( $i > 1 ) : ?>
			<div class="slayt-kontrol">
				<button type="button" class="slayt-geri" aria-label="Previous">&larr;</button>
				<span class="slayt-sayac"><span class="slayt-no">1</span> / <?php echo (int) $i; ?></span>
				<button type="button" class="slayt-ileri" aria-label="Next">&rarr;</button>
			</div>
		<?php endif; ?>
	</section>
<?php endif; ?>

<?php
$haberler = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 5,
	'ignore_sticky_posts' => true,
) );
?>
<section class="haberler">
	<h2>News</h2>
	<?php if ( $haberler->have_posts() ) : ?>
		<ul class="arastirma-liste">
			<?php while ( $haberler->have_posts() ) : $haberler->the_post(); ?>
				<li>
					<span class="tarih"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
					<div>
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						<?php if ( has_excerpt() ) : ?>
							<p class="ozet"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endwhile; wp_reset_postdata(); ?>
		</ul>
	<?php else : ?>
		<p>No news yet.</p>
	<?php endif; ?>
</section>

</div>

<?php get_footer(); ?>

<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="saatler">
		<span>London <span data-saat-dilimi="Europe/London">--:--</span></span>
		<span>Istanbul <span data-saat-dilimi="Europe/Istanbul">--:--</span></span>
	</div>
	<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
	<nav class="site-nav" aria-label="Main menu">
		<?php
		wp_nav_menu( array(
			'theme_location' => 'ana-menu',
			'container'      => false,
			'depth'          => 1,
			'fallback_cb'    => 'dg_menu_yedek',
		) );
		?>
	</nav>
</header>

<main class="site-main">

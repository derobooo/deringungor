<?php
/**
 * DG Minimal — tema fonksiyonları
 */

/* Tema özellikleri */
function dg_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );

	register_nav_menus( array( 'ana-menu' => 'Main menu' ) );

	add_image_size( 'dg-kart', 1200, 900, true );
}
add_action( 'after_setup_theme', 'dg_setup' );

/* Stil dosyası */
function dg_stiller() {
	wp_enqueue_style( 'dg-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'dg-site', get_template_directory_uri() . '/js/site.js', array(), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'dg_stiller' );

/* Gereksiz şeyleri kaldır (emoji betikleri vb.) */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

/* Projeler ve Araştırma içerik türleri */
function dg_icerik_turleri() {
	register_post_type( 'proje', array(
		'labels'        => array(
			'name'          => 'Projects',
			'singular_name' => 'Project',
			'add_new'       => 'Add project',
			'add_new_item'  => 'Add new project',
			'edit_item'     => 'Edit project',
			'all_items'     => 'All projects',
		),
		'public'        => true,
		'has_archive'   => 'projects',
		'rewrite'       => array( 'slug' => 'projects' ),
		'menu_icon'     => 'dashicons-building',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		'show_in_rest'  => true,
	) );

	register_post_type( 'arastirma', array(
		'labels'        => array(
			'name'          => 'Research',
			'singular_name' => 'Research',
			'add_new'       => 'Add research',
			'add_new_item'  => 'Add new research',
			'edit_item'     => 'Edit research',
			'all_items'     => 'All research',
		),
		'public'        => true,
		'has_archive'   => 'research',
		'rewrite'       => array( 'slug' => 'research' ),
		'menu_icon'     => 'dashicons-book-alt',
		'menu_position' => 6,
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest'  => true,
	) );
}
add_action( 'init', 'dg_icerik_turleri' );

/* Tema etkinleşince bağlantıları yenile */
function dg_baglanti_yenile() {
	dg_icerik_turleri();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'dg_baglanti_yenile' );

/* Refresh links once after the English slugs update */
function dg_slug_guncelle() {
	if ( get_option( 'dg_slug_surumu' ) !== 'en-1' ) {
		flush_rewrite_rules();
		update_option( 'dg_slug_surumu', 'en-1' );
	}
}
add_action( 'init', 'dg_slug_guncelle', 20 );

/* Projeler: hepsi tek sayfada, "Sıra" alanına göre, sonra tarihe göre */
function dg_sorgu( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'proje' ) ) {
		$q->set( 'posts_per_page', -1 );
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
	if ( $q->is_post_type_archive( 'arastirma' ) ) {
		$q->set( 'posts_per_page', -1 );
	}
}
add_action( 'pre_get_posts', 'dg_sorgu' );

/* Menü atanmadıysa: Projeler / Araştırma / CV */
function dg_menu_yedek() {
	$cv = get_page_by_path( 'cv' );
	$ogeler   = array(
		array( 'Projects', get_post_type_archive_link( 'proje' ), is_post_type_archive( 'proje' ) || is_singular( 'proje' ) ),
		array( 'Research', get_post_type_archive_link( 'arastirma' ), is_post_type_archive( 'arastirma' ) || is_singular( 'arastirma' ) ),
	);
	if ( $cv ) {
		$ogeler[] = array( 'CV', get_permalink( $cv ), is_page( $cv->ID ) );
	}
	echo '<ul>';
	foreach ( $ogeler as $o ) {
		printf(
			'<li%s><a href="%s">%s</a></li>',
			$o[2] ? ' class="aktif"' : '',
			esc_url( $o[1] ),
			esc_html( $o[0] )
		);
	}
	echo '</ul>';
}

/* Bağlantılı projeyi menüde işaretle (özel menü kullanılırsa) */
function dg_menu_aktif( $classes, $item ) {
	if ( is_singular( 'proje' ) && untrailingslashit( $item->url ) === untrailingslashit( get_post_type_archive_link( 'proje' ) ) ) {
		$classes[] = 'current-menu-item';
	}
	if ( is_singular( 'arastirma' ) && untrailingslashit( $item->url ) === untrailingslashit( get_post_type_archive_link( 'arastirma' ) ) ) {
		$classes[] = 'current-menu-item';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'dg_menu_aktif', 10, 2 );

/* "Arşiv:" öneklerini kaldır */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/* "Yazılar" menüsünü "Haberler" olarak adlandır */
function dg_haberler_etiket( $args, $post_type ) {
	if ( 'post' === $post_type ) {
		$args['labels'] = array_merge( (array) ( $args['labels'] ?? array() ), array(
			'name'          => 'News',
			'singular_name' => 'News item',
			'add_new'       => 'Add news',
			'add_new_item'  => 'Add news item',
			'edit_item'     => 'Edit news item',
			'all_items'     => 'All news',
			'menu_name'     => 'News',
		) );
	}
	return $args;
}
add_filter( 'register_post_type_args', 'dg_haberler_etiket', 10, 2 );

/* Hazır kalıp: CV sayfası (Insert → Patterns → "CV page") */
function dg_kaliplar() {
	register_block_pattern( 'dg-minimal/cv', array(
		'title'      => 'CV page',
		'categories' => array( 'text' ),
		'content'    => "<!-- wp:html -->\n" . '<div class="cv"><p class="cv-ust"><a href="mailto:deringungor@proton.me">deringungor@proton.me</a> · <a href="#">CV (PDF)</a></p><p class="cv-profil">Part 1 Architectural Assistant at ritchie*studio, interested in heritage and tectonics, informed by Kenneth Frampton’s critical regionalism, and in structural glazing and building physics. Taking a PEDR-monitored year out before starting Part 2 in September 2027.</p><h2>Education</h2><ul class="arastirma-liste cv-liste"><li><span class="tarih">2026 – 2027</span><div>Beyond Bartlett Year Out Certificate (Stage 1) · The Bartlett, UCL</div></li><li><span class="tarih">2022 – 2025</span><div>BA Architecture (Hons), First Class Honours · Newcastle University<ul class="cv-madde"><li>Dissertation (78/100): “Flow and Form: Choreographic Analysis of Wheelchair Accessibility in Granary Square”. Final-year Design (71/100).</li></ul></div></li><li><span class="tarih">2021 – 2022</span><div>Architecture Foundation (UPCH) · University College London</div></li></ul><h2>Work experience</h2><ul class="arastirma-liste cv-liste"><li><span class="tarih">05/2026 – Ongoing</span><div>Part 1 Architectural Assistant · ritchie*studio (Ian Ritchie Architects), London<p class="ozet">Project 831: a partially earth-sheltered house in Edinburgh’s New Town Conservation Area.</p><ul class="cv-madde"><li>Developing the Revit model and drawing set, including site modelling from a point-cloud survey and custom schedule families.</li><li>Calculated U-values (BuildDesk) and compared cladding, glazing and roofing systems, assessing stone against BS 8298-4.</li><li>Preparing the Non-Material Amendment drawing set and the door/window and openings schedules.</li><li>Coordinating with Arup and specialist consultants; writing design-team minutes and file notes.</li></ul></div></li><li><span class="tarih">11/2025 – 05/2026</span><div>Designer · AIMA Interiors, London<ul class="cv-madde"><li>Technical drawings and material schedules for hospitality fit-outs, liaising with contractors and fabricators.</li></ul></div></li><li><span class="tarih">07/2024 – 08/2024</span><div>Architectural Intern · SPPARC Architecture, London<ul class="cv-madde"><li>Site analysis, concept design and client presentations for residential feasibility studies.</li></ul></div></li><li><span class="tarih">02/2024 – 03/2024</span><div>RIBA Student Mentee · JDDK Architecture, Newcastle upon Tyne<ul class="cv-madde"><li>Observed residential projects across all RIBA stages through mentoring sessions.</li></ul></div></li><li><span class="tarih">06/2023 – 08/2023</span><div>Architectural Intern · IDEA Architecture, Turkey<ul class="cv-madde"><li>Technical drawings, models and site visits for residential and hospitality projects.</li></ul></div></li></ul><h2>Professional development</h2><ul class="arastirma-liste cv-liste"><li><span class="tarih">08/2026</span><div>Insulation fundamentals · Building Design</div></li><li><span class="tarih">08/2026</span><div>Healthy Urbanism · UCL</div></li><li><span class="tarih">08/2026</span><div>Stone as a Structural Material · Webb Yates</div></li><li><span class="tarih">07/2026</span><div>Zinc as a Building Envelope · VMZINC</div></li><li><span class="tarih">05/2026</span><div>Architectural Solar Options · GB-Sol</div></li></ul><h2>Writing and research</h2><ul class="arastirma-liste cv-liste"><li><span class="tarih"></span><div>Writes <a href="https://substack.com/@dgplus">DG+T</a>, an architecture criticism newsletter, and maintains <a href="https://hayalimdekiantalya.com">HayalimdekiAntalya.com</a>, documenting Antalya’s architecture and heritage.</div></li></ul><h2>Skills</h2><ul class="arastirma-liste cv-liste"><li><span class="tarih">Software</span><div>AutoCAD · Revit · Enscape · SketchUp · U-Build · QGIS · BuildDesk · Adobe Suite · MS Office · Python · Processing</div></li><li><span class="tarih">Other</span><div>Hand drawing · model-making · technical writing (file notes, minutes, specifications)</div></li><li><span class="tarih">Languages</span><div>Turkish (native) · English (C2) · German (B1)</div></li></ul><h2>Interests</h2><ul class="arastirma-liste cv-liste"><li><span class="tarih"></span><div>Oil painting · birds · learning jewellery making · Ottoman, Roman and Anatolian history · critiques of Eurocentric historiography · neuroarchitecture and embodied cognition · architecture tours</div></li></ul><h2>References</h2><ul class="arastirma-liste cv-liste"><li><span class="tarih"></span><div>Available on request.</div></li></ul></div>' . "\n<!-- /wp:html -->",
	) );
}
add_action( 'init', 'dg_kaliplar' );

<?php
/**
 * Configuration générale du thème :
 * supports, menus, images, scripts/styles, widgets, extrait.
 *
 * @package Agence_Voyages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Support des fonctionnalités WordPress de base.
 */
function av_theme_setup() {
	load_theme_textdomain( 'agence-voyages', AV_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'align-wide' );

	// Tailles d'image utilisées par le thème.
	add_image_size( 'av-carte', 600, 400, true );   // Cartes destinations / actualités.
	add_image_size( 'av-hero', 1600, 900, true );   // Bannières.
	add_image_size( 'av-avatar', 150, 150, true );  // Photos de témoignages.

	// Menus de navigation.
	register_nav_menus( array(
		'menu-principal' => __( 'Menu principal', 'agence-voyages' ),
		'menu-pied-page' => __( 'Menu pied de page', 'agence-voyages' ),
	) );
}
add_action( 'after_setup_theme', 'av_theme_setup' );

/**
 * Longueur et texte personnalisés de l'extrait automatique.
 */
function av_longueur_extrait( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'av_longueur_extrait' );

function av_fin_extrait( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'av_fin_extrait' );

/**
 * Chargement des styles et scripts (CDN pour Bootstrap 5 et Google Fonts,
 * fichiers locaux pour le CSS/JS propres au thème).
 */
function av_charger_assets() {
	// Google Fonts - Poppins.
	wp_enqueue_style( 'av-google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap', array(), null );

	// Bootstrap Icons.
	wp_enqueue_style( 'bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css', array(), '1.11.3' );

	// Bootstrap 5 CSS.
	wp_enqueue_style( 'bootstrap-5', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3' );

	// Feuille de style principale du thème (contient tout le CSS personnalisé).
	wp_enqueue_style( 'av-style', get_stylesheet_uri(), array( 'bootstrap-5' ), AV_THEME_VERSION );

	// Bootstrap 5 JS (bundle avec Popper).
	wp_enqueue_script( 'bootstrap-5', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true );

	// Script personnalisé du thème.
	wp_enqueue_script( 'av-custom', AV_THEME_URI . '/assets/js/custom.js', array( 'bootstrap-5' ), AV_THEME_VERSION, true );

	if ( is_singular() ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'av_charger_assets' );

/**
 * Zones de widgets (pied de page).
 */
function av_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Pied de page - Colonne 1', 'agence-voyages' ),
		'id'            => 'footer-1',
		'description'   => __( 'Widgets affichés dans la première colonne du pied de page.', 'agence-voyages' ),
		'before_widget' => '<div class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4>',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'av_widgets_init' );

/**
 * Nettoyage du <head> WordPress (bonnes pratiques SEO / allègement).
 */
function av_nettoyage_head() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
}
add_action( 'init', 'av_nettoyage_head' );

/**
 * Ajoute la classe "active" au lien du menu correspondant à la page courante
 * (utile car nous stylons .nav-link.active en CSS).
 */
function av_menu_lien_actif( $classes, $item ) {
	if ( in_array( 'current-menu-item', $classes, true ) ) {
		$classes[] = 'active';
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'av_menu_lien_actif', 10, 2 );

/**
 * wp_nav_menu() n'ajoute pas nativement la classe Bootstrap "nav-link" sur
 * les balises <a> : on l'ajoute ici pour que le style du menu (soulignement,
 * état actif...) s'applique correctement.
 */
function av_menu_lien_classe_bootstrap( $atts, $item, $args ) {
	if ( empty( $args->menu_class ) || false === strpos( $args->menu_class, 'navbar-nav' ) ) {
		return $atts;
	}
	$atts['class'] = isset( $atts['class'] ) ? $atts['class'] . ' nav-link' : 'nav-link';
	if ( in_array( 'current-menu-item', $item->classes, true ) ) {
		$atts['class'] .= ' active';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'av_menu_lien_classe_bootstrap', 10, 3 );

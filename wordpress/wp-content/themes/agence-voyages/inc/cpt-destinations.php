<?php
/**
 * Custom Post Type "Destinations" + taxonomie "Catégorie de destination".
 *
 * @package Agence_Voyages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enregistrement du CPT Destination.
 */
function av_cpt_destination() {
	$labels = array(
		'name'                  => __( 'Destinations', 'agence-voyages' ),
		'singular_name'         => __( 'Destination', 'agence-voyages' ),
		'menu_name'             => __( 'Destinations', 'agence-voyages' ),
		'add_new'               => __( 'Ajouter une destination', 'agence-voyages' ),
		'add_new_item'          => __( 'Ajouter une nouvelle destination', 'agence-voyages' ),
		'edit_item'             => __( 'Modifier la destination', 'agence-voyages' ),
		'new_item'              => __( 'Nouvelle destination', 'agence-voyages' ),
		'view_item'             => __( 'Voir la destination', 'agence-voyages' ),
		'view_items'            => __( 'Voir les destinations', 'agence-voyages' ),
		'search_items'          => __( 'Rechercher une destination', 'agence-voyages' ),
		'not_found'             => __( 'Aucune destination trouvée', 'agence-voyages' ),
		'not_found_in_trash'    => __( 'Aucune destination dans la corbeille', 'agence-voyages' ),
		'all_items'             => __( 'Toutes les destinations', 'agence-voyages' ),
		'featured_image'        => __( 'Image principale', 'agence-voyages' ),
		'set_featured_image'    => __( 'Définir l\'image principale', 'agence-voyages' ),
		'remove_featured_image' => __( 'Retirer l\'image principale', 'agence-voyages' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'has_archive'        => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true, // Nécessaire pour Gutenberg et ACF.
		'menu_icon'          => 'dashicons-location-alt',
		'menu_position'      => 5,
		'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'rewrite'            => array( 'slug' => 'destinations', 'with_front' => false ),
		'capability_type'    => 'post',
		'hierarchical'       => false,
		'exclude_from_search'=> false,
	);

	register_post_type( 'destination', $args );
}
add_action( 'init', 'av_cpt_destination' );

/**
 * Taxonomie "Catégorie de destination" (Europe, Afrique, Asie, Amérique, Moyen-Orient...).
 */
function av_taxonomie_categorie_destination() {
	$labels = array(
		'name'          => __( 'Catégories de destination', 'agence-voyages' ),
		'singular_name' => __( 'Catégorie de destination', 'agence-voyages' ),
		'search_items'  => __( 'Rechercher une catégorie', 'agence-voyages' ),
		'all_items'     => __( 'Toutes les catégories', 'agence-voyages' ),
		'edit_item'     => __( 'Modifier la catégorie', 'agence-voyages' ),
		'add_new_item'  => __( 'Ajouter une catégorie', 'agence-voyages' ),
		'menu_name'     => __( 'Catégories', 'agence-voyages' ),
	);

	register_taxonomy( 'categorie_destination', array( 'destination' ), array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'categorie-destination' ),
	) );
}
add_action( 'init', 'av_taxonomie_categorie_destination' );

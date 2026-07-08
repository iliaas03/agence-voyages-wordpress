<?php
/**
 * Custom Post Type "Témoignages" (avis clients).
 * Type non public : les témoignages n'ont pas de page individuelle,
 * ils sont affichés uniquement via des requêtes (accueil, page Témoignages).
 *
 * @package Agence_Voyages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function av_cpt_temoignage() {
	$labels = array(
		'name'               => __( 'Témoignages', 'agence-voyages' ),
		'singular_name'      => __( 'Témoignage', 'agence-voyages' ),
		'menu_name'          => __( 'Témoignages', 'agence-voyages' ),
		'add_new'            => __( 'Ajouter un témoignage', 'agence-voyages' ),
		'add_new_item'       => __( 'Ajouter un nouveau témoignage', 'agence-voyages' ),
		'edit_item'          => __( 'Modifier le témoignage', 'agence-voyages' ),
		'new_item'           => __( 'Nouveau témoignage', 'agence-voyages' ),
		'view_item'          => __( 'Voir le témoignage', 'agence-voyages' ),
		'search_items'       => __( 'Rechercher un témoignage', 'agence-voyages' ),
		'not_found'          => __( 'Aucun témoignage trouvé', 'agence-voyages' ),
		'not_found_in_trash' => __( 'Aucun témoignage dans la corbeille', 'agence-voyages' ),
		'all_items'          => __( 'Tous les témoignages', 'agence-voyages' ),
	);

	$args = array(
		'labels'          => $labels,
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'show_in_rest'    => true,
		'menu_icon'       => 'dashicons-format-quote',
		'menu_position'   => 6,
		'supports'        => array( 'title', 'editor', 'thumbnail' ),
		'capability_type' => 'post',
		'hierarchical'    => false,
	);

	register_post_type( 'temoignage', $args );
}
add_action( 'init', 'av_cpt_temoignage' );

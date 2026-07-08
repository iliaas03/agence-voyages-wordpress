<?php
/**
 * Champs personnalisés (Advanced Custom Fields - version gratuite).
 *
 * Ces groupes de champs ne s'activent QUE si le plugin ACF est installé
 * et actif (acf_add_local_field_group existe). Le thème reste fonctionnel
 * sans ACF : les valeurs sont alors lues directement via get_post_meta()
 * (voir inc/template-tags.php), mais l'interface d'édition pratique dans
 * l'administration nécessite ACF.
 *
 * @package Agence_Voyages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function av_champs_acf() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	/**
	 * Groupe de champs : Destination.
	 */
	acf_add_local_field_group( array(
		'key'    => 'group_destination',
		'title'  => 'Informations sur la destination',
		'fields' => array(
			array(
				'key'           => 'field_dest_pays',
				'label'         => 'Pays',
				'name'          => 'pays',
				'type'          => 'text',
				'instructions'  => 'Ex : Grèce',
				'required'      => 1,
			),
			array(
				'key'          => 'field_dest_ville',
				'label'        => 'Ville',
				'name'         => 'ville',
				'type'         => 'text',
				'instructions' => 'Ex : Santorin',
				'required'     => 1,
			),
			array(
				'key'           => 'field_dest_prix',
				'label'         => 'Prix (à partir de, en euros)',
				'name'          => 'prix',
				'type'          => 'number',
				'instructions'  => 'Prix par personne, en euros, sans le symbole €.',
				'required'      => 1,
				'append'        => '€',
				'min'           => 0,
			),
			array(
				'key'          => 'field_dest_duree',
				'label'        => 'Durée du séjour',
				'name'         => 'duree',
				'type'         => 'text',
				'instructions' => 'Ex : 7 jours / 6 nuits',
				'required'     => 1,
			),
			array(
				'key'          => 'field_dest_galerie',
				'label'        => 'Galerie photos',
				'name'         => 'galerie_photos',
				'type'         => 'gallery',
				'instructions' => 'Photos complémentaires affichées sur la fiche de la destination.',
				'required'     => 0,
				'min'          => 0,
				'max'          => 8,
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'destination',
				),
			),
		),
		'menu_order'    => 0,
		'position'      => 'normal',
		'style'         => 'default',
		'label_placement' => 'top',
		'instruction_placement' => 'label',
	) );

	/**
	 * Groupe de champs : Témoignage.
	 */
	acf_add_local_field_group( array(
		'key'    => 'group_temoignage',
		'title'  => 'Informations sur le client',
		'fields' => array(
			array(
				'key'      => 'field_temoin_nom',
				'label'    => 'Nom du client',
				'name'     => 'nom_client',
				'type'     => 'text',
				'required' => 1,
			),
			array(
				'key'      => 'field_temoin_ville',
				'label'    => 'Ville du client',
				'name'     => 'ville_client',
				'type'     => 'text',
				'required' => 1,
			),
			array(
				'key'           => 'field_temoin_note',
				'label'         => 'Note (sur 5)',
				'name'          => 'note',
				'type'          => 'number',
				'default_value' => 5,
				'min'           => 1,
				'max'           => 5,
				'required'      => 1,
			),
			array(
				'key'          => 'field_temoin_destination',
				'label'        => 'Destination concernée (optionnel)',
				'name'         => 'destination_liee',
				'type'         => 'post_object',
				'post_type'    => array( 'destination' ),
				'required'     => 0,
				'return_format'=> 'id',
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'temoignage',
				),
			),
		),
		'menu_order' => 0,
		'position'   => 'normal',
	) );
}
add_action( 'acf/init', 'av_champs_acf' );

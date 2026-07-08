<?php
/**
 * Fonctions d'aide utilisées dans les templates.
 *
 * @package Agence_Voyages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lit un champ personnalisé, en utilisant ACF s'il est actif,
 * sinon en repliant sur get_post_meta() (le thème reste fonctionnel
 * même si le plugin ACF n'est pas installé).
 */
function av_champ( $selector, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( function_exists( 'get_field' ) ) {
		return get_field( $selector, $post_id );
	}

	return get_post_meta( $post_id, $selector, true );
}

/**
 * Affiche le prix d'une destination formaté (ex : 899 €).
 */
function av_prix_formate( $post_id = null ) {
	$prix = av_champ( 'prix', $post_id );
	if ( ! $prix ) {
		return '';
	}
	// Séparateur des milliers "espace", convention française (ex : 1 290 €).
	return number_format( (float) $prix, 0, ',', ' ' ) . ' &euro;';
}

/**
 * Affiche des étoiles (pleines/vides) à partir d'une note sur 5.
 */
function av_afficher_etoiles( $note ) {
	$note   = max( 0, min( 5, (int) $note ) );
	$html   = '';
	for ( $i = 1; $i <= 5; $i++ ) {
		$html .= $i <= $note ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
	}
	return $html;
}

/**
 * Fil d'ariane simple.
 */
function av_fil_ariane() {
	echo '<nav class="av-fil-ariane" aria-label="Fil d\'ariane"><a href="' . esc_url( home_url( '/' ) ) . '">Accueil</a>';

	if ( is_singular( 'destination' ) ) {
		echo ' <i class="bi bi-chevron-right"></i> <a href="' . esc_url( get_post_type_archive_link( 'destination' ) ) . '">Destinations</a> <i class="bi bi-chevron-right"></i> ' . esc_html( get_the_title() );
	} elseif ( is_post_type_archive( 'destination' ) ) {
		echo ' <i class="bi bi-chevron-right"></i> Destinations';
	} elseif ( is_tax( 'categorie_destination' ) ) {
		echo ' <i class="bi bi-chevron-right"></i> <a href="' . esc_url( get_post_type_archive_link( 'destination' ) ) . '">Destinations</a> <i class="bi bi-chevron-right"></i> ' . esc_html( single_term_title( '', false ) );
	} elseif ( is_singular( 'post' ) ) {
		echo ' <i class="bi bi-chevron-right"></i> <a href="' . esc_url( get_permalink( get_option( 'page_for_posts' ) ) ) . '">Actualités</a> <i class="bi bi-chevron-right"></i> ' . esc_html( get_the_title() );
	} elseif ( is_page() ) {
		echo ' <i class="bi bi-chevron-right"></i> ' . esc_html( get_the_title() );
	} elseif ( is_search() ) {
		echo ' <i class="bi bi-chevron-right"></i> Résultats de recherche';
	}

	echo '</nav>';
}

/**
 * Retourne la liste des catégories de destination sous forme de filtres cliquables.
 */
function av_filtres_categories_destination() {
	$termes = get_terms( array(
		'taxonomy'   => 'categorie_destination',
		'hide_empty' => true,
	) );

	if ( empty( $termes ) || is_wp_error( $termes ) ) {
		return;
	}

	echo '<div class="av-filtre-categories">';
	$classe_toutes = ( is_post_type_archive( 'destination' ) ) ? ' active' : '';
	echo '<a class="' . esc_attr( trim( $classe_toutes ) ) . '" href="' . esc_url( get_post_type_archive_link( 'destination' ) ) . '">Toutes</a>';

	foreach ( $termes as $terme ) {
		$classe = ( is_tax( 'categorie_destination', $terme->slug ) ) ? ' active' : '';
		echo '<a class="' . esc_attr( trim( $classe ) ) . '" href="' . esc_url( get_term_link( $terme ) ) . '">' . esc_html( $terme->name ) . '</a>';
	}
	echo '</div>';
}

<?php
/**
 * Fichier principal du thème Agence Voyages.
 * Ce fichier ne fait que charger les modules du thème rangés dans /inc.
 *
 * @package Agence_Voyages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Sécurité : accès direct interdit.
}

define( 'AV_THEME_VERSION', '1.0.0' );
define( 'AV_THEME_DIR', get_template_directory() );
define( 'AV_THEME_URI', get_template_directory_uri() );

/**
 * Modules du thème.
 */
require_once AV_THEME_DIR . '/inc/theme-setup.php';
require_once AV_THEME_DIR . '/inc/template-tags.php';
require_once AV_THEME_DIR . '/inc/cpt-destinations.php';
require_once AV_THEME_DIR . '/inc/cpt-temoignages.php';
require_once AV_THEME_DIR . '/inc/acf-fields.php';
require_once AV_THEME_DIR . '/inc/demo-content.php';
